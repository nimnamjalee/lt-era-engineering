<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    // Manage Videos
    public function index()
    {
        $videos = Video::latest()->get();

        return view('admin.videos.index', compact('videos'));
    }

    // Public Videos Page
    public function publicIndex()
    {
        $videos = Video::where('is_published', true)
            ->latest()
            ->get();

        return view('videos.index', compact('videos'));
    }

    // Add Video Page
    public function create()
    {
        return view('admin.videos.create');
    }

    // Store Video
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'video' => 'required|file|mimes:mp4,mov,webm|max:30720',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $videoPath = $request->file('video')->store('videos', 'public');

        $thumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('video-thumbnails', 'public');
        }

        $slug = Str::slug($request->title);

        $originalSlug = $slug;
        $count = 1;

        while (Video::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        Video::create([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category,
            'description' => $request->description,
            'video_path' => $videoPath,
            'thumbnail' => $thumbnailPath,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video uploaded successfully!');
    }

    // Delete Video
    public function destroy(Video $video)
    {
        if ($video->video_path) {
            Storage::disk('public')->delete($video->video_path);
        }

        if ($video->thumbnail) {
            Storage::disk('public')->delete($video->thumbnail);
        }

        $video->delete();

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video deleted successfully!');
    }
}
