<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoredFile extends Model
{
    /**
     * @var string
     */
    protected $table = 'stored_files';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'path',
        'mime_type',
        'original_name',
        'size',
        'content',
    ];

    /**
     * Persist an uploaded file to database storage (and public disk when writable).
     */
    public static function storeUploadedFile(UploadedFile $file, string $directory = 'attachments'): string
    {
        $extension = $file->getClientOriginalExtension();
        $filename = Str::random(40).($extension ? '.'.$extension : '');
        $path = trim($directory, '/').'/'.$filename;

        $binary = file_get_contents($file->getRealPath());
        $mimeType = $file->getMimeType() ?: self::guessMimeType($path);

        self::putContent($path, $binary, $mimeType, $file->getClientOriginalName());

        return $path;
    }

    /**
     * Persist raw file content to database storage and public disk.
     */
    public static function putContent(
        string $path,
        string $contents,
        string $mimeType = 'application/octet-stream',
        ?string $originalName = null
    ): void {
        $normalizedPath = ltrim($path, '/');

        try {
            Storage::disk('public')->put($normalizedPath, $contents);
        } catch (\Throwable) {
            // Disk writes are best-effort on read-only/ephemeral serverless filesystems
        }

        static::updateOrCreate(
            ['path' => $normalizedPath],
            [
                'mime_type' => $mimeType,
                'original_name' => $originalName ?? basename($normalizedPath),
                'size' => strlen($contents),
                'content' => base64_encode($contents),
            ]
        );
    }

    /**
     * Delete file from both public disk and database storage.
     */
    public static function deleteByPath(?string $path): void
    {
        if (! $path) {
            return;
        }

        $normalizedPath = ltrim($path, '/');

        try {
            Storage::disk('public')->delete($normalizedPath);
        } catch (\Throwable) {
            // Ignore filesystem errors on serverless environments
        }

        static::where('path', $normalizedPath)->delete();
    }

    /**
     * Retrieve binary content and metadata from database or public disk.
     *
     * @return array{content: string, mime_type: string, original_name: string}|null
     */
    public static function getContent(string $path): ?array
    {
        $normalizedPath = ltrim($path, '/');

        $record = static::where('path', $normalizedPath)->first();
        if ($record) {
            $decoded = base64_decode($record->content, true);
            if ($decoded !== false) {
                return [
                    'content' => $decoded,
                    'mime_type' => $record->mime_type ?: self::guessMimeType($normalizedPath),
                    'original_name' => $record->original_name ?: basename($normalizedPath),
                ];
            }
        }

        $diskPath = storage_path('app/public/'.$normalizedPath);
        if (is_file($diskPath) && is_readable($diskPath)) {
            $content = file_get_contents($diskPath);
            if ($content !== false) {
                return [
                    'content' => $content,
                    'mime_type' => self::guessMimeType($normalizedPath),
                    'original_name' => basename($normalizedPath),
                ];
            }
        }

        return null;
    }

    /**
     * Generate, persist, and attach an SVG QR code to an approved letter.
     */
    public static function generateAndStoreLetterQr(Letter $letter): void
    {
        $letter->loadMissing('division');

        $qrSvg = self::buildLetterQrSvg($letter);
        $filename = 'qrcodes/'.str_replace('/', '_', $letter->letter_number).'.svg';

        self::putContent($filename, $qrSvg, 'image/svg+xml', basename($filename));

        $letter->update([
            'qr_code' => $filename,
        ]);
    }

    /**
     * Build SVG QR code string for a letter without requiring imagick.
     */
    public static function buildLetterQrSvg(Letter $letter): string
    {
        $letter->loadMissing('division');

        $qrContent = route('letter.verify', ['letter' => $letter->id])."\n";
        $qrContent .= "Nomor: {$letter->letter_number}\n";
        $qrContent .= 'Divisi: '.($letter->division->name ?? '-')."\n";
        $qrContent .= 'Tanggal: '.($letter->letter_date ? $letter->letter_date->format('d/m/Y') : '-');

        return (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(300)
            ->margin(1)
            ->generate($qrContent);
    }

    /**
     * Return an inline HTTP response for a stored attachment or QR file.
     */
    public static function inlineResponse(string $path): Response
    {
        $file = self::getContent($path);

        if (! $file) {
            abort(404, 'File tidak ditemukan');
        }

        return response($file['content'], 200, [
            'Content-Type' => $file['mime_type'],
            'Content-Disposition' => 'inline; filename="'.addslashes($file['original_name']).'"',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /**
     * Guess MIME type from file extension.
     */
    public static function guessMimeType(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($extension) {
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'svg' => 'image/svg+xml',
            default => 'application/octet-stream',
        };
    }
}
