<?php

namespace Modules\CRM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    protected $table = 'crm_activities';

    protected $fillable = [
        'scope_id',
        'team_id',
        'customer_id',
        'opportunity_id',
        'assignee_id',
        'created_by',
        'type',
        'objective',
        'start_at',
        'due_at',
        'timezone',
        'private_note',
        'status',
        'result',
        'previous_activity_id',
        'request_id',
        'version',
    ];

    protected $hidden = [
        'private_note',
    ];

    protected function casts(): array
    {
        return [
            'scope_id' => 'integer',
            'team_id' => 'integer',
            'customer_id' => 'integer',
            'opportunity_id' => 'integer',
            'assignee_id' => 'integer',
            'created_by' => 'integer',
            'start_at' => 'datetime',
            'due_at' => 'datetime',
            'previous_activity_id' => 'integer',
            'version' => 'integer',
        ];
    }

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(
            Opportunity::class,
            'opportunity_id'
        );
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'assignee_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function previousActivity(): BelongsTo
    {
        return $this->belongsTo(
            self::class,
            'previous_activity_id'
        );
    }

    public function histories(): HasMany
    {
        return $this->hasMany(
            ActivityHistory::class,
            'activity_id'
        );
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(
            ActivityReminder::class,
            'activity_id'
        );
    }
}