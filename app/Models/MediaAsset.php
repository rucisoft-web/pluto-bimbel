<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class MediaAsset extends Model
{
    use HasUlids;

    protected $table = 'media_assets';
    protected $guarded = [];
}
