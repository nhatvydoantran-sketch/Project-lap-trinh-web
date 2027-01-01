<?php

namespace Modules\CRM\Http\Controllers;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Modules\CRM\Http\Requests\StoreActivityRequest;
use Modules\CRM\Models\Activity;
use Modules\CRM\Models\Opportunity;

class ActivityController
{
    public const TIMEZONE = 'Asia/Ho_Chi_Minh';

    public const TYPES = [
        'call' => 'Cuộc gọi',
        'meeting' => 'Cuộc họp',
        'email' => 'Email',
        'other' => 'Khác',
    ];

    public const STATUSES = [
        'scheduled' => 'Dự kiến',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy',
        'canceled' => 'Đã hủy',
    ];

    private function context(): array
    {
        $config = require __DIR__ . '/../../Config/activity-context.php';

        // No mapping means no access, rather than guessing a tenant/team.
        $scopes = array_filter($config['scopes'] ?? [],
            fn ($id) => is_int($id) && $id > 0);
        $teams = array_filter($config['teams'] ?? [],
            fn ($id) => is_int($id) && $id > 0);

        return ['scopes' => $scopes, 'teams' => $teams];
    }

    private function ownOpportunities(int $userId, array $context): Builder
    {
        return Opportunity::query()
            ->where('owner_id', $userId)
            ->where('customer_id', '>', 0)
            ->whereIn('scope_key', array_map('strval', array_keys($context['scopes'])))
            ->whereIn('team_id', array_map('strval', array_keys($context['teams'])));
    }

    private function ownActivities(int $userId, array $context): Builder
    {
        $query = Activity::query()->where('assignee_id', $userId);

        if (!$context['scopes'] || !$context['teams']) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas('opportunity', function (Builder $opportunity) use ($userId, $context) {
            $opportunity->where('owner_id', $userId)
                ->whereColumn('crm_opportunities.customer_id', 'crm_activities.customer_id')
                ->where(function (Builder $pairs) use ($context) {
                    foreach ($context['scopes'] as $scopeKey => $scopeId) {
                        foreach ($context['teams'] as $teamKey => $teamId) {
                            $pairs->orWhere(function (Builder $pair) use ($scopeKey, $scopeId, $teamKey, $teamId) {
                                $pair->where('crm_opportunities.scope_key', (string) $scopeKey)
                                    ->where('crm_activities.scope_id', $scopeId)
                                    ->where('crm_opportunities.team_id', (string) $teamKey)
                                    ->where('crm_activities.team_id', $teamId);
                            });
                        }
                    }
                });
        });
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'assignee_id' => ['nullable', 'integer', Rule::in([$user->id])],
            'status' => ['nullable', Rule::in(array_keys(self::STATUSES))],
        ]);

        $context = $this->context();
        $query = $this->ownActivities((int) $user->id, $context)
            ->with(['opportunity:id,title', 'assignee:id,name']);

        if (!empty($filters['date'])) {
            $day = CarbonImmutable::parse($filters['date'], self::TIMEZONE)->startOfDay();
            $query->where('start_at', '<', $day->addDay()->utc()->toDateTimeString())
                ->where('due_at', '>', $day->utc()->toDateTimeString());
        }
        if (!empty($filters['assignee_id'])) {
            $query->where('assignee_id', $filters['assignee_id']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return view('crm::activities.index', [
            'activities' => $query->orderBy('start_at')->orderBy('id')
                ->paginate(15)->withQueryString(),
            'filters' => $filters,
            'assignee' => $user,
            'types' => self::TYPES,
            'statuses' => self::STATUSES,
            'contextReady' => (bool) ($context['scopes'] && $context['teams']),
            'timezone' => self::TIMEZONE,
        ]);
    }

    public function calendar(Request $request): View
{
    $user = $request->user();

    $filters = $request->validate([
        'month' => ['nullable', 'date_format:Y-m'],
    ]);

    $monthStart = CarbonImmutable::parse(
        ($filters['month'] ?? CarbonImmutable::now(self::TIMEZONE)->format('Y-m')) . '-01',
        self::TIMEZONE
    )->startOfMonth();

    $monthEnd = $monthStart->addMonth();

    $context = $this->context();

    // Chỉ lấy lịch hẹn thuộc phạm vi được phép
    $activities = $this->ownActivities((int) $user->id, $context)
        ->with(['opportunity:id,title'])
        ->where('start_at', '<', $monthEnd->utc()->toDateTimeString())
        ->where('due_at', '>', $monthStart->utc()->toDateTimeString())
        ->orderBy('start_at')
        ->get();

    // Tuần bắt đầu từ thứ hai
    $firstDay = $monthStart->subDays(
        $monthStart->dayOfWeekIso - 1
    );

    $days = [];

    for ($i = 0; $i < 42; $i++) {

        $date = $firstDay->addDays($i);

        $items = $activities->filter(function ($activity) use ($date) {

            $start = CarbonImmutable::parse(
                $activity->getRawOriginal('start_at'),
                'UTC'
            )->setTimezone(self::TIMEZONE);

            $end = CarbonImmutable::parse(
                $activity->getRawOriginal('due_at'),
                'UTC'
            )->setTimezone(self::TIMEZONE);

            return $start->lt($date->addDay())
                && $end->gt($date);
        });

        $days[] = [
            'date' => $date,
            'activities' => $items,
            'currentMonth' => $date->month === $monthStart->month,
        ];
    }

    return view('crm::activities.calendar', [
        'days' => $days,
        'monthStart' => $monthStart,
        'timezone' => self::TIMEZONE,
        'types' => self::TYPES,
        'statuses' => self::STATUSES,
        'contextReady' => (bool) ($context['scopes'] && $context['teams']),
    ]);
}
public function create(Request $request): View
    {
        $user = $request->user();
        $context = $this->context();
        $query = $this->ownOpportunities((int) $user->id, $context);
        $selected = $request->validate([
            'opportunity_id' => ['nullable', 'integer', 'min:1'],
        ])['opportunity_id'] ?? null;

        if ($selected !== null) {
            (clone $query)->whereKey($selected)->firstOrFail();
        }

        return view('crm::activities.create', [
            'opportunities' => $query->orderBy('title')->get(['id', 'title', 'customer_id']),
            'selectedOpportunity' => $selected,
            'assignee' => $user,
            'types' => self::TYPES,
            'timezone' => self::TIMEZONE,
            'requestId' => (string) Str::uuid(),
            'contextReady' => (bool) ($context['scopes'] && $context['teams']),
        ]);
    }

    public function store(StoreActivityRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $context = $this->context();

        if (!$context['scopes'] || !$context['teams']) {
            throw ValidationException::withMessages([
                'opportunity_id' => 'Chưa chốt ánh xạ phạm vi và đội CRM.',
            ]);
        }

        $start = CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $data['start_at'], self::TIMEZONE)->utc();
        $due = CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $data['due_at'], self::TIMEZONE)->utc();
        if (!$due->greaterThan($start)) {
            throw ValidationException::withMessages(['due_at' => 'Giờ kết thúc phải sau giờ bắt đầu.']);
        }

        $activity = DB::transaction(function () use ($user, $data, $context, $start, $due) {
            // Serialize bookings for the same assignee. Every future booking writer
            // should acquire the same lock before checking overlaps.
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            $opportunity = $this->ownOpportunities((int) $user->id, $context)
                ->whereKey($data['opportunity_id'])->lockForUpdate()->first();

            if (!$opportunity
                || !array_key_exists($opportunity->scope_key, $context['scopes'])
                || !array_key_exists($opportunity->team_id, $context['teams'])) {
                throw ValidationException::withMessages([
                    'opportunity_id' => 'Cơ hội không hợp lệ hoặc không thuộc phạm vi được phép.',
                ]);
            }

            $scopeId = $context['scopes'][$opportunity->scope_key];
            $teamId = $context['teams'][$opportunity->team_id];

            $existing = Activity::query()->where('scope_id', $scopeId)
                ->where('request_id', $data['request_id'])->first();
            if ($existing) {
                if ((int) $existing->assignee_id === (int) $user->id
                    && (int) $existing->opportunity_id === (int) $opportunity->id) {
                    return $existing;
                }
                throw ValidationException::withMessages(['request_id' => 'Yêu cầu không hợp lệ; hãy mở lại form.']);
            }

            // Half-open time intervals: adjacent appointments are permitted.
            $conflicts = Activity::query()->where('assignee_id', $user->id)
                ->where('status', 'scheduled')
                ->where('start_at', '<', $due->toDateTimeString())
                ->where('due_at', '>', $start->toDateTimeString());

            $lastEnd = $conflicts->max('due_at');
            if ($lastEnd !== null) {
                $suggestion = CarbonImmutable::parse($lastEnd, 'UTC')
                    ->setTimezone(self::TIMEZONE)->format('d/m/Y H:i');

                throw ValidationException::withMessages([
                    'start_at' => 'Lịch bị trùng. Hãy thử giờ từ ' . $suggestion
                        . ' trở đi hoặc chọn giờ khác; hệ thống sẽ kiểm tra lại.',
                ]);
            }

            return Activity::create([
                'scope_id' => $scopeId,
                'team_id' => $teamId,
                'customer_id' => $opportunity->customer_id,
                'opportunity_id' => $opportunity->id,
                'assignee_id' => $user->id,
                'created_by' => $user->id,
                'type' => $data['type'],
                'objective' => $data['objective'],
                'start_at' => $start->toDateTimeString(),
                'due_at' => $due->toDateTimeString(),
                'timezone' => self::TIMEZONE,
                'private_note' => $data['private_note'] ?? null,
                'status' => 'scheduled',
                'request_id' => $data['request_id'],
                'version' => 1,
            ]);
        }, 3);

        return redirect()->route('crm.activities.index')
            ->with('success', 'Đã lưu hoạt động #' . $activity->id . '.');
    }
}
