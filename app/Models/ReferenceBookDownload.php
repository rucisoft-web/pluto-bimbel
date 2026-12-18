<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferenceBookDownload extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = [];

    public function book()
    {
        return $this->belongsTo(ReferenceBook::class, 'reference_book_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
