<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MeetingNote extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'meeting_notes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'division_id',
        'created_by',
        'meeting_number',
        'title',
        'meeting_date',
        'start_time',
        'end_time',
        'location',
        'attendees',
        'agenda',
        'discussion',
        'decisions',
        'notes',
        'attachment',
        'status',
        'rejection_notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'meeting_date' => 'date',
        ];
    }

    /**
     * Get the division that owns this meeting note.
     *
     * @return BelongsTo
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    /**
     * Get the user who created this meeting note.
     *
     * @return BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all follow-ups for this meeting.
     *
     * @return HasMany
     */
    public function followUps(): HasMany
    {
        return $this->hasMany(MeetingFollowUp::class, 'meeting_note_id');
    }
}
