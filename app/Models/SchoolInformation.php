<?php

namespace App\Models;

use App\Services\SchoolImageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SchoolInformation extends Model
{
    use HasFactory;

    protected $table = 'school_informations';

    protected $fillable = [
        'school_name',
        'address',
        'phone',
        'email',
        'website',
        'logo_path',
        'logo', // BLOB in database (kept for backward compatibility)
        'motto',
        'vision',
        'mission',
        'principal_name',
        'principal_signature',
        'principal_signature_data', // BLOB in database (kept for backward compatibility)
        'stamp_signature',
        'stamp_signature_data', // BLOB in database (kept for backward compatibility)
        'logo_file_path', // NEW: File path to logo in storage
        'principal_signature_file_path', // NEW: File path to principal signature
        'stamp_signature_file_path', // NEW: File path to stamp signature
        'images_migrated_to_storage', // NEW: Flag to track migration status
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'images_migrated_to_storage' => 'boolean',
    ];

    public static function getActive()
    {
        return static::query()
            ->orderByDesc('is_active')
            ->orderByDesc('updated_at')
            ->first();
    }

    protected function toImageDataUrl(?string $binary, string $fallbackMime = 'image/jpeg'): ?string
    {
        if (empty($binary)) {
            return null;
        }

        if (str_starts_with($binary, 'data:image/')) {
            return $binary;
        }

        $mime = $fallbackMime;
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $detected = $finfo ? finfo_buffer($finfo, $binary) : null;
            if ($finfo) {
                finfo_close($finfo);
            }
            if (!is_string($detected) || !str_starts_with($detected, 'image/')) {
                return null;
            }
            $mime = $detected;
        }

        return 'data:'.$mime.';base64,'.base64_encode($binary);
    }

    /**
     * Get logo URL - prioritizes BLOB data over file storage
     * Returns BLOB data URL if available, falls back to file storage for backward compatibility
     */
    public function getLogoUrlAttribute(): ?string
    {
        $logo = $this->attributes['logo'] ?? null;
        if ($logo) {
            $dataUrl = $this->toImageDataUrl($logo);
            if ($dataUrl) {
                return $dataUrl;
            }

            $legacyUrl = $this->resolveLegacyImageUrl($logo);
            if ($legacyUrl) {
                return $legacyUrl;
            }
        }

        return $this->resolveLegacyImageUrl($this->attributes['logo_file_path'] ?? null)
            ?? $this->resolveLegacyImageUrl($this->attributes['logo_path'] ?? null);
    }

    /**
     * Get principal signature URL - prioritizes BLOB data over file storage
     * Returns BLOB data URL if available, falls back to file storage for backward compatibility
     */
    public function getPrincipalSignatureUrlAttribute(): ?string
    {
        // Prioritize BLOB data stored directly in database
        $signature = $this->attributes['principal_signature_data'] ?? null;
        if ($signature) {
            $dataUrl = $this->toImageDataUrl($signature);
            if ($dataUrl) {
                return $dataUrl;
            }

            $legacyUrl = $this->resolveLegacyImageUrl($signature);
            if ($legacyUrl) {
                return $legacyUrl;
            }
        }

        return $this->resolveLegacyImageUrl($this->attributes['principal_signature_file_path'] ?? null)
            ?? $this->resolveLegacyImageUrl($this->attributes['principal_signature'] ?? null);
    }

    /**
     * Get stamp signature URL - prioritizes BLOB data over file storage
     * Returns BLOB data URL if available, falls back to file storage for backward compatibility
     */
    public function getStampSignatureUrlAttribute(): ?string
    {
        // Prioritize BLOB data stored directly in database
        $signature = $this->attributes['stamp_signature_data'] ?? null;
        if ($signature) {
            $dataUrl = $this->toImageDataUrl($signature);
            if ($dataUrl) {
                return $dataUrl;
            }

            $legacyUrl = $this->resolveLegacyImageUrl($signature);
            if ($legacyUrl) {
                return $legacyUrl;
            }
        }

        return $this->resolveLegacyImageUrl($this->attributes['stamp_signature_file_path'] ?? null)
            ?? $this->resolveLegacyImageUrl($this->attributes['stamp_signature'] ?? null);
    }

    private function resolveLegacyImageUrl(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        if (strlen($value) > 512 || str_contains($value, "\0")) {
            return null;
        }

        $path = ltrim($value, '/');
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        if (Storage::disk('public')->exists($path)) {
            return app(SchoolImageService::class)->getImageUrl($path);
        }

        return is_file(public_path($path)) ? asset($path) : null;
    }
}
