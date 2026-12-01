<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DashboardMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DashboardMediaController extends Controller
{
    public function index()
    {
        return view('admin.media', ['items' => DashboardMedia::latest('id')->paginate(10)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'image' => ['nullable', 'required_without:youtube_url', Rule::prohibitedIf($request->filled('youtube_url')), 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
            'youtube_url' => ['nullable', 'required_without:image', Rule::prohibitedIf($request->hasFile('image')), 'string', 'url', 'max:500'],
        ]);
        $video = ! empty($data['youtube_url']) ? DashboardMedia::youtubeId($data['youtube_url']) : null;
        if (! empty($data['youtube_url']) && ! $video) {
            throw ValidationException::withMessages(['youtube_url' => 'Masukkan tautan video YouTube yang valid (watch, youtu.be, shorts, atau live).']);
        }
        $path = $request->file('image')?->store('dashboard-media', 'local');
        abort_if($path === false, 500, 'Gambar gagal disimpan.');
        try {
            DashboardMedia::create(['title' => $data['title'], 'image_path' => $path, 'youtube_id' => $video, 'created_by' => $request->user()->id]);
        } catch (\Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }

        return back()->with('success', 'Media berhasil ditampilkan di dashboard.');
    }

    public function destroy(Request $request, DashboardMedia $media)
    {
        $request->validate(['confirmation' => ['accepted']]);
        $path = $media->image_path;
        $media->delete();
        if ($path) {
            Storage::disk('local')->delete($path);
        }

        return back()->with('success', 'Media dihapus dari dashboard.');
    }

    public function image(DashboardMedia $media)
    {
        abort_unless($media->image_path && Storage::disk('local')->exists($media->image_path), 404);

        return response()->file(Storage::disk('local')->path($media->image_path), ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }
}
