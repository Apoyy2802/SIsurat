<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetingFollowUp extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'meeting_follow_ups';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'meeting_note_id',
        'assigned_to',
        'assigned_by',
        'task',
        'due_date',
        'status',
        'notes',
        'completed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the meeting note this follow-up belongs to.
     *
     * @return BelongsTo
     */
    public function meetingNote(): BelongsTo
    {
        return $this->belongsTo(MeetingNote::class, 'meeting_note_id');
    }

    /**
     * Get the user assigned to this follow-up.
     *
     * @return BelongsTo
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Alias for assignedUser (for backward compatibility).
     *
     * @return BelongsTo
     */
    public function assignedTo(): BelongsTo
    {
        return $this->assignedUser();
    }

    /**
     * Get the user who assigned this follow-up.
     *
     * @return BelongsTo
     */
    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
