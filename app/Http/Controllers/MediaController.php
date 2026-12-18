<?php

namespace App\Http\Controllers;

use App\Models\MediaAsset;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /** Gambar soal dari disk privat. SVG hanya buatan sistem dan tetap dikirim dengan CSP sandbox. */
    public function show(MediaAsset $asset)
    {
        abort_unless(Storage::disk('local')->exists($asset->path), 404);
        $headers = ['Content-Type' => $asset->mime, 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, max-age=604800', 'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox"];

        return Storage::disk('local')->response($asset->path, null, $headers);
    }

    public function store(Request $request, MediaService $media)
    {
        $request->validate(['image' => 'required|file|max:'.intdiv(config('bimbel.media_max_bytes'), 1024), 'alt' => 'required|string|max:255']);
        $a = $media->upload($request->file('image'), $request->user(), $request->input('alt'));

        return response()->json(['id' => $a->id, 'url' => MediaService::url($a), 'alt' => $a->alt_text, 'width' => $a->width, 'height' => $a->height]);
    }
}
