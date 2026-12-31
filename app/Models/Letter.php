<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Letter extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'letters';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'letter_number',
        'letter_code_id',
        'division_id',
        'created_by',
        'type',
        'subject',
        'content',
        'recipient',
        'sender',
        'letter_date',
        'status',
        'attachment',
        'qr_code',
        'notes',
        'signature_type',
        'signer_1_name',
        'signer_1_position',
        'signer_2_name',
        'signer_2_position',
        'signer_3_name',
        'signer_3_position',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'letter_date' => 'date',
        ];
    }

    /**
     * Get the letter code of this letter.
     *
     * @return BelongsTo
     */
    public function letterCode(): BelongsTo
    {
        return $this->belongsTo(LetterCode::class, 'letter_code_id');
    }

    /**
     * Get the division that owns this letter.
     *
     * @return BelongsTo
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    /**
     * Get the user who created this letter.
     *
     * @return BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all approvals for this letter.
     *
     * @return HasMany
     */
    public function approvals(): HasMany
    {
        return $this->hasMany(LetterApproval::class, 'letter_id');
    }

    /**
     * Get the archive record for this letter.
     *
     * @return HasOne
     */
    public function archive(): HasOne
    {
        return $this->hasOne(Archive::class, 'letter_id');
    }

    /**
     * Ubah isi surat dari editor (HTML) menjadi teks biasa dengan baris baru.
     *
     * Dipakai agar <div>/<br> hasil tombol Enter di editor tidak ikut tersimpan,
     * sehingga isi surat terbaca bersih oleh Atasan Divisi dan Admin Pusat.
     */
    public static function htmlToPlainText(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $text = $html;

        // <br> menjadi baris baru
        $text = preg_replace('/<br\s*\/?>/i', "\n", $text);

        // Penutup blok yang langsung diikuti blok baru dibuang,
        // karena baris barunya sudah dibuat oleh pembuka blok di bawah.
        $text = preg_replace('#</(div|p|li|tr|h[1-6]|blockquote)>\s*(?=<(?:div|p|li|tr|h[1-6]|blockquote)\b)#i', '', $text);

        // Sisa penutup blok menjadi baris baru
        $text = preg_replace('#</(div|p|li|tr|h[1-6]|blockquote)>#i', "\n", $text);

        // Pembuka blok menjadi baris baru (inilah yang membuat tombol Enter
        // di editor menjadi baris baru, bukan tag <div> di dalam isi surat)
        $text = preg_replace('#<(div|p|li|tr|h[1-6]|blockquote)\b[^>]*>#i', "\n", $text);

        // tag lain (termasuk sisa tag dari editor) dibuang
        $text = strip_tags($text);

        // entitas HTML dikembalikan ke karakter aslinya (&amp; -> &)
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // rapikan spasi dan baris kosong
        $text = str_replace(["\r\n", "\r", "\xC2\xA0"], ["\n", "\n", ' '], $text);
        $text = preg_replace('/[ \t]+\n/', "\n", $text);
        $text = preg_replace("/\n{3,}/", "\n\n", $text);

        return trim($text);
    }

    /**
     * Isi surat dalam bentuk teks bersih, siap ditampilkan atau dimuat ke editor.
     */
    public function getContentPlainAttribute(): string
    {
        return static::htmlToPlainText($this->attributes['content'] ?? null);
    }
}
