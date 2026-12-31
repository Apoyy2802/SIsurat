<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'role_id',
        'division_id',
        'name',
        'email',
        'phone',
        'bio',
        'password',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the role of the user.
     *
     * @return BelongsTo
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Get the division of the user.
     *
     * @return BelongsTo
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    /**
     * Get all letters created by this user.
     *
     * @return HasMany
     */
    public function letters(): HasMany
    {
        return $this->hasMany(Letter::class, 'created_by');
    }

    /**
     * Get all letter approvals by this user.
     *
     * @return HasMany
     */
    public function letterApprovals(): HasMany
    {
        return $this->hasMany(LetterApproval::class, 'approver_id');
    }

    /**
     * Get all meeting notes created by this user.
     *
     * @return HasMany
     */
    public function meetingNotes(): HasMany
    {
        return $this->hasMany(MeetingNote::class, 'created_by');
    }

    /**
     * Get all meeting follow-ups assigned to this user.
     *
     * @return HasMany
     */
    public function assignedFollowUps(): HasMany
    {
        return $this->hasMany(MeetingFollowUp::class, 'assigned_to');
    }

    /**
     * Get all meeting follow-ups assigned by this user.
     *
     * @return HasMany
     */
    public function createdFollowUps(): HasMany
    {
        return $this->hasMany(MeetingFollowUp::class, 'assigned_by');
    }

    /**
     * Get all archives created by this user.
     *
     * @return HasMany
     */
    public function archives(): HasMany
    {
        return $this->hasMany(Archive::class, 'archived_by');
    }
}
