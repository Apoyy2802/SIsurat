<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Division extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'divisions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'description',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get all users in this division.
     *
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'division_id');
    }

    /**
     * Get all letter codes for this division.
     *
     * @return HasMany
     */
    public function letterCodes(): HasMany
    {
        return $this->hasMany(LetterCode::class, 'division_id');
    }

    /**
     * Get all letters from this division.
     *
     * @return HasMany
     */
    public function letters(): HasMany
    {
        return $this->hasMany(Letter::class, 'division_id');
    }

    /**
     * Get all meeting notes from this division.
     *
     * @return HasMany
     */
    public function meetingNotes(): HasMany
    {
        return $this->hasMany(MeetingNote::class, 'division_id');
    }
}
