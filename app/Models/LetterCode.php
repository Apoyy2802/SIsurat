<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LetterCode extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'letter_codes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'division_id',
        'code',
        'name',
        'description',
        'format',
        'last_number',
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
            'last_number' => 'integer',
        ];
    }

    /**
     * Get the division that owns this letter code.
     *
     * @return BelongsTo
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    /**
     * Get all letters using this letter code.
     *
     * @return HasMany
     */
    public function letters(): HasMany
    {
        return $this->hasMany(Letter::class, 'letter_code_id');
    }
}
