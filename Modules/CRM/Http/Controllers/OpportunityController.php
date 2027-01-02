<?php

namespace Modules\CRM\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\CRM\Models\Opportunity;

class OpportunityController
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'stage' => ['nullable', Rule::in(Opportunity::STAGES)],
        ]);

        // Chưa có nguồn xác định đội của người dùng, nên mọi vai trò (kể cả quản lý)
        // chỉ thấy cơ hội mình phụ trách. Mở rộng theo đội sau khi nhóm chốt.
        $opportunities = Opportunity::query()
            ->ownedBy((int) $request->user()->id)
            ->when($filters['q'] ?? null, fn ($query, $q) => $query->where('title', 'like', '%'.$q.'%'))
            ->when($filters['stage'] ?? null, fn ($query, $stage) => $query->where('stage', $stage))
            ->with('owner:id,name')
            ->orderBy('expected_close_date')
            ->orderBy('id')
            ->get();

        $stages = empty($filters['stage'])
            ? Opportunity::STAGE_LABELS
            : [$filters['stage'] => Opportunity::STAGE_LABELS[$filters['stage']]];

        return view('crm::opportunities.index', [
            'columns' => $opportunities->groupBy('stage'),
            'isEmpty' => $opportunities->isEmpty(),
            'stages' => $stages,
            'filters' => $filters,
            'closedStages' => [Opportunity::STAGE_WON, Opportunity::STAGE_LOST],
        ]);
    }
}
