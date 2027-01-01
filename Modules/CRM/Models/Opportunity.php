<?php

namespace Modules\CRM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opportunity extends Model
{
    public const STAGE_DISCOVERY = 'discovery';
    public const STAGE_PROPOSAL = 'proposal';
    public const STAGE_NEGOTIATION = 'negotiation';
    public const STAGE_WON = 'won';
    public const STAGE_LOST = 'lost';

    public const STAGES = [
        self::STAGE_DISCOVERY,
        self::STAGE_PROPOSAL,
        self::STAGE_NEGOTIATION,
        self::STAGE_WON,
        self::STAGE_LOST,
    ];

    public const STAGE_LABELS = [
        self::STAGE_DISCOVERY => 'Khảo sát',
        self::STAGE_PROPOSAL => 'Đề xuất',
        self::STAGE_NEGOTIATION => 'Đàm phán',
        self::STAGE_WON => 'Thắng',
        self::STAGE_LOST => 'Thua',
    ];

    protected $table = 'crm_opportunities';

    protected $fillable = [
        'scope_key',
        'lead_id',
        'customer_id',
        'owner_id',
        'team_id',
        'title',
        'demand',
        'stage',
        'expected_value',
        'currency',
        'probability',
        'expected_close_date',
        'next_step',
        'outcome_reason',
        'conversion_request_key',
        'version',
    ];

    protected function casts(): array
    {
        return [
            'lead_id' => 'integer',
            'customer_id' => 'integer',
            'owner_id' => 'integer',
            'expected_value' => 'decimal:2',
            'probability' => 'integer',
            'expected_close_date' => 'date',
            'version' => 'integer',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function stageHistories(): HasMany
    {
        return $this->hasMany(StageHistory::class, 'opportunity_id')
            ->orderByDesc('changed_at')
            ->orderByDesc('id');
    }

    public function stageLabel(): string
    {
        return self::STAGE_LABELS[$this->stage] ?? $this->stage;
    }

    public function scopeInScope(Builder $query, string $scopeKey = 'default'): Builder
    {
        return $query->where('scope_key', $scopeKey);
    }

    public function scopeOwnedBy(Builder $query, int $userId): Builder
    {
        return $query->where('owner_id', $userId);
    }

    public function scopeForTeam(Builder $query, string $teamId): Builder
    {
        return $query->where('team_id', $teamId);
    }
}
