<?php

namespace App\Services;

use App\Models\ReferenceBook;
use App\Models\ReferenceBookDownload;
use App\Models\User;
use App\Support\Audit;
use App\Support\DomainError;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Perpustakaan buku referensi PDF: unggah (admin/editor/guru), telusuri, dan unduh (peserta). */
class LibraryService
{
    public const MANAGER_ROLES = ['platform_admin', 'editor', 'teacher', 'school_admin'];

    public static function canManage(?User $u): bool
    {
        return $u && collect(self::MANAGER_ROLES)->contains(fn ($r) => $u->hasRole($r));
    }

    public static function canEdit(?User $u, ReferenceBook $b): bool
    {
        return $u && ($u->hasRole('platform_admin') || $u->hasRole('editor') || $b->uploaded_by === $u->id);
    }

    public function store(array $meta, ?UploadedFile $pdf, User $actor, ?ReferenceBook $book = null): ReferenceBook
    {
        $data = collect($meta)->only(['title', 'author', 'publisher', 'year', 'isbn', 'edition', 'level_id', 'grade_id', 'subject_id', 'curriculum_id', 'book_type', 'description', 'license_code', 'rights_note', 'official_url', 'access', 'status', 'cover_color'])->all();
        if (! $book && ! $pdf && empty($data['official_url'])) {
            throw new DomainError('PDF_REQUIRED', 'Unggah berkas PDF atau isi tautan resmi.', 422, ['pdf' => ['Pilih berkas PDF.']]);
        }
        if (! $actor->hasRole('platform_admin') && ! $actor->hasRole('editor')) {
            // Guru dan admin sekolah tidak dapat membuka akses publik tanpa penelaahan.
            $data['access'] = in_array($data['access'] ?? 'members', ['members', 'subscribers'], true) ? ($data['access'] ?? 'members') : 'members';
        }

        return DB::transaction(function () use ($data, $pdf, $actor, $book) {
            if ($pdf) {
                $data += $this->putPdf($pdf);
                if ($book?->file_path) {
                    Storage::disk('local')->delete($book->file_path);
                }
            }
            if ($book) {
                $book->update($data);
                Audit::log('library.updated', $book, ['title' => $book->title], $actor);
            } else {
                $book = ReferenceBook::create($data + ['uploaded_by' => $actor->id]);
                Audit::log('library.created', $book, ['title' => $book->title], $actor);
            }

            return $book;
        });
    }

    /** Simpan PDF; periksa tanda tangan berkas "%PDF-" agar berkas lain tidak lolos. */
    public function putPdf(UploadedFile $pdf): array
    {
        if (! $pdf->isValid()) {
            throw new DomainError('PDF_UPLOAD_FAILED', 'Berkas gagal diunggah. Periksa batas upload_max_filesize di hosting.', 422, ['pdf' => ['Berkas gagal diunggah.']]);
        }
        if ($pdf->getSize() > config('bimbel.library_max_bytes')) {
            throw new DomainError('PDF_TOO_LARGE', 'Ukuran PDF melebihi batas.', 422, ['pdf' => ['Maksimal '.intdiv(config('bimbel.library_max_bytes'), 1048576).' MB.']]);
        }
        $fh = fopen($pdf->getRealPath(), 'rb');
        $head = fread($fh, 5);
        fclose($fh);
        if ($head !== '%PDF-') {
            throw new DomainError('PDF_INVALID', 'Berkas bukan PDF yang sah.', 422, ['pdf' => ['Berkas bukan PDF.']]);
        }
        $path = 'library/'.Str::ulid().'.pdf';
        Storage::disk('local')->putFileAs('library', $pdf, basename($path));

        return ['file_path' => $path, 'file_name' => $this->safeName($pdf->getClientOriginalName()), 'file_size' => $pdf->getSize(), 'page_count' => self::countPages(Storage::disk('local')->path($path))];
    }

    public function putPdfBytes(string $bytes, string $name): array
    {
        $path = 'library/'.Str::ulid().'.pdf';
        Storage::disk('local')->put($path, $bytes);

        return ['file_path' => $path, 'file_name' => $this->safeName($name), 'file_size' => strlen($bytes), 'page_count' => self::countPages(Storage::disk('local')->path($path))];
    }

    public static function countPages(string $file): ?int
    {
        $s = @file_get_contents($file, false, null, 0, 40 * 1024 * 1024);
        if ($s === false) {
            return null;
        }
        $n = preg_match_all('#/Type\s*/Page(?![s\w])#', $s);

        return $n ?: null;
    }

    private function safeName(string $n): string
    {
        $base = Str::slug(pathinfo($n, PATHINFO_FILENAME)) ?: 'buku';

        return Str::limit($base, 80, '').'.pdf';
    }

    public static function canDownload(?User $u, ReferenceBook $b): bool
    {
        if ($b->status !== 'published' && ! self::canEdit($u, $b)) {
            return false;
        }

        return match ($b->access) {
            'public' => true,
            'members' => (bool) $u,
            'subscribers' => $u && (self::canManage($u) || $u->hasRole('finance') || $u->activeSubscription('student') || $u->activeSubscription('guardian') || $u->activeSubscription('teacher')),
            default => false,
        };
    }

    public function download(ReferenceBook $b, ?User $u, string $ip, bool $inline = false): StreamedResponse
    {
        if (! self::canDownload($u, $b)) {
            throw new DomainError($u ? 'SUBSCRIPTION_REQUIRED' : 'AUTH_REQUIRED', $u ? 'Buku ini khusus pelanggan aktif.' : 'Masuk terlebih dahulu untuk mengunduh.', $u ? 403 : 401);
        }
        if (! $b->file_path || ! Storage::disk('local')->exists($b->file_path)) {
            throw new DomainError('FILE_MISSING', 'Berkas PDF tidak ditemukan di server.', 404);
        }
        ReferenceBookDownload::create(['reference_book_id' => $b->id, 'user_id' => $u?->id, 'ip_hash' => hash('sha256', $ip.config('app.key'))]);
        $b->increment('download_count');
        $headers = ['Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff'];

        return $inline
            ? Storage::disk('local')->response($b->file_path, $b->file_name, $headers)
            : Storage::disk('local')->download($b->file_path, $b->file_name, $headers);
    }

    public function delete(ReferenceBook $b, User $actor): void
    {
        $b->update(['status' => 'archived']);
        $b->delete();
        Audit::log('library.archived', $b, ['title' => $b->title], $actor);
    }
}
