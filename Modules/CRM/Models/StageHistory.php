<?php

namespace Modules\CRM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StageHistory extends Model
{
    protected $table = 'crm_stage_histories';

    protected $fillable = [
        'opportunity_id',
        'from_stage',
        'to_stage',
        'actor_id',
        'reason',
        'source_version',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'opportunity_id' => 'integer',
            'actor_id' => 'integer',
            'source_version' => 'integer',
            'changed_at' => 'datetime',
        ];
    }

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class, 'opportunity_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
