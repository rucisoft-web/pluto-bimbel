<?php

namespace App\Services;

use App\Models\MediaAsset;
use App\Models\User;
use App\Support\DomainError;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Penyimpanan gambar soal. Berkas disimpan di disk privat dan disajikan lewat /media/{id}
 * (hanya untuk pengguna yang masuk), sehingga tidak bergantung pada storage:link di hosting.
 */
class MediaService
{
    public const MIMES = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp', 'image/gif' => 'gif'];

    public function upload(UploadedFile $file, ?User $owner, string $alt): MediaAsset
    {
        if (! $file->isValid()) {
            throw new DomainError('MEDIA_UPLOAD_FAILED', 'Berkas gambar gagal diunggah.', 422, ['image' => ['Berkas gambar gagal diunggah.']]);
        }
        if ($file->getSize() > config('bimbel.media_max_bytes')) {
            throw new DomainError('MEDIA_TOO_LARGE', 'Ukuran gambar melebihi batas.', 422, ['image' => ['Maksimal '.intdiv(config('bimbel.media_max_bytes'), 1024).' KB.']]);
        }
        $info = @getimagesize($file->getRealPath());
        $mime = $info['mime'] ?? '';
        if (! isset(self::MIMES[$mime])) {
            throw new DomainError('MEDIA_TYPE_NOT_ALLOWED', 'Hanya PNG, JPG, WEBP, atau GIF.', 422, ['image' => ['Hanya PNG, JPG, WEBP, atau GIF.']]);
        }
        if (trim($alt) === '') {
            throw new DomainError('MEDIA_ALT_REQUIRED', 'Teks alternatif gambar wajib diisi.', 422, ['alt' => ['Jelaskan isi gambar secara singkat.']]);
        }
        $sha = hash_file('sha256', $file->getRealPath());
        if ($dup = MediaAsset::where('sha256', $sha)->first()) {
            return $dup;
        }
        $path = 'media/'.now()->format('Y/m').'/'.Str::ulid().'.'.self::MIMES[$mime];
        Storage::disk('local')->put($path, file_get_contents($file->getRealPath()));

        return MediaAsset::create([
            'owner_id' => $owner?->id, 'path' => $path, 'mime' => $mime, 'size' => $file->getSize(),
            'alt_text' => mb_substr($alt, 0, 255), 'width' => $info[0] ?? null, 'height' => $info[1] ?? null,
            'origin' => 'upload', 'sha256' => $sha, 'rights_status' => 'pending',
        ]);
    }

    /** SVG buatan sistem (generator bank soal). Tidak tersedia untuk unggahan pengguna. */
    public function storeGeneratedSvg(string $svg, string $alt): MediaAsset
    {
        $sha = hash('sha256', $svg);
        if ($dup = MediaAsset::where('sha256', $sha)->first()) {
            return $dup;
        }
        $path = 'media/gen/'.substr($sha, 0, 2).'/'.$sha.'.svg';
        Storage::disk('local')->put($path, $svg);
        preg_match('/viewBox="0 0 ([\d.]+) ([\d.]+)"/', $svg, $m);

        return MediaAsset::create([
            'path' => $path, 'mime' => 'image/svg+xml', 'size' => strlen($svg), 'alt_text' => mb_substr($alt, 0, 255),
            'width' => isset($m[1]) ? (int) $m[1] : null, 'height' => isset($m[2]) ? (int) $m[2] : null,
            'origin' => 'generated', 'sha256' => $sha, 'rights_status' => 'cleared',
        ]);
    }

    public static function url(MediaAsset $a): string
    {
        return '/media/'.$a->id;
    }

    /** Ubah media berformat {svg, alt, placement} menjadi rujukan aset {asset_id, url, alt, placement}. */
    public function materialize(?array $media): ?array
    {
        if (! $media) {
            return null;
        }

        return array_map(function ($m) {
            if (isset($m['svg'])) {
                $a = $this->storeGeneratedSvg($m['svg'], $m['alt'] ?? 'Gambar soal');

                return ['asset_id' => $a->id, 'url' => self::url($a), 'alt' => $m['alt'] ?? $a->alt_text, 'placement' => $m['placement'] ?? 'stem'];
            }

            return $m;
        }, $media);
    }
}
