<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Buku referensi PDF di perpustakaan Pluto Bimbel. */
class ReferenceBook extends Model
{
    use HasUlids, SoftDeletes;

    public const TYPES = ['siswa' => 'Buku siswa', 'guru' => 'Buku guru', 'latihan' => 'Buku latihan', 'ringkasan' => 'Ringkasan materi', 'lainnya' => 'Lainnya'];

    public const ACCESS = ['public' => 'Publik', 'members' => 'Pengguna terdaftar', 'subscribers' => 'Pelanggan aktif'];

    protected $guarded = [];

    protected $casts = ['year' => 'integer', 'file_size' => 'integer', 'download_count' => 'integer'];

    public function level()
    {
        return $this->belongsTo(EducationLevel::class, 'level_id');
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function downloads()
    {
        return $this->hasMany(ReferenceBookDownload::class);
    }

    public function sizeLabel(): string
    {
        $b = $this->file_size;

        return $b >= 1048576 ? number_format($b / 1048576, 1, ',', '.').' MB' : number_format(max(1, $b / 1024), 0, ',', '.').' KB';
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->book_type] ?? $this->book_type;
    }

    public function scopePublished($q)
    {
        return $q->where('status', 'published');
    }
}
