<?php

namespace Modules\CRM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityReminder extends Model
{
    protected $table = 'crm_activity_reminders';

    protected $fillable = [
        'activity_id',
        'recipient_id',
        'remind_at',
        'channel',
        'status',
        'sent_at',
        'attempts',
        'dedupe_key',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'activity_id' => 'integer',
            'recipient_id' => 'integer',
            'remind_at' => 'datetime',
            'sent_at' => 'datetime',
            'attempts' => 'integer',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(
            Activity::class,
            'activity_id'
        );
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'recipient_id'
        );
    }
}