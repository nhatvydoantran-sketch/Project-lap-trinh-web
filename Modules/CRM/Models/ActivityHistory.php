<?php

namespace Modules\CRM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityHistory extends Model
{
    protected $table = 'crm_activity_histories';

    public const UPDATED_AT = null;

    protected $fillable = [
        'activity_id',
        'event',
        'actor_id',
        'old_status',
        'new_status',
        'from_user_id',
        'to_user_id',
        'reason',
        'activity_version',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'activity_id' => 'integer',
            'actor_id' => 'integer',
            'from_user_id' => 'integer',
            'to_user_id' => 'integer',
            'activity_version' => 'integer',
            'occurred_at' => 'datetime',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(
            Activity::class,
            'activity_id'
        );
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'actor_id'
        );
    }

    public function fromUser(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'from_user_id'
        );
    }

    public function toUser(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'to_user_id'
        );
    }
}