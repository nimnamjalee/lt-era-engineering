<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Blog;
use App\Models\Division;
use App\Models\WebsiteSetting;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaLibraryController extends Controller
{
    /**
     * Display all images from public storage.
     */
    public function index(Request $request)
    {
        $disk = Storage::disk('public');

        // Get all image paths recursively.
        $allowedExtensions = [
            'jpg',
            'jpeg',
            'png',
            'webp',
            'gif',
            'svg',
            'avif',
            'bmp',
        ];

        $files = collect($disk->allFiles())
            ->filter(function ($path) use ($allowedExtensions) {
                return in_array(
                    strtolower(pathinfo($path, PATHINFO_EXTENSION)),
                    $allowedExtensions
                );
            })
            ->map(function ($path) use ($disk) {

                $size = $disk->size($path);

                return [
                    'path' => $path,
                    'name' => basename($path),
                    'url' => asset('storage/' . $path),
                    'size' => $size,
                    'formatted_size' => $this->formatSize($size),
                    'modified' => $disk->lastModified($path),
                ];
            })
            ->sortByDesc('modified')
            ->values();

        // Collect image paths currently used by database records.
        $usedImages = $this->getUsedImages();

        // Mark images as used or unused.
        $files = $files->map(function ($file) use ($usedImages) {

            $file['is_used'] = in_array(
                $file['path'],
                $usedImages,
                true
            );

            return $file;
        });

        // Search by filename or path.
        if ($request->filled('search')) {

            $search = strtolower($request->search);

            $files = $files->filter(function ($file) use ($search) {

                return Str::contains(
                    strtolower($file['name'] . ' ' . $file['path']),
                    $search
                );
            });
        }

        // Filter by usage.
        if ($request->usage === 'used') {
            $files = $files->where('is_used', true);
        } elseif ($request->usage === 'unused') {
            $files = $files->where('is_used', false);
        }

        $totalImages = $files->count();

        // Pagination.
        $images = $files
            ->values()
            ->forPage($request->integer('page', 1), 24);

        $images = new \Illuminate\Pagination\LengthAwarePaginator(
            $images,
            $totalImages,
            24,
            $request->integer('page', 1),
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $settings = WebsiteSetting::first();

        return view('admin.media-library.index', compact(
            'images',
            'settings',
            'totalImages'
        ));
    }

    /**
     * Delete an unused image.
     */
    public function destroy(string $media)
    {
        $path = base64_decode($media, true);

        if (!$path || !is_string($path)) {
            return back()->with('error', 'Invalid image path.');
        }

        $disk = Storage::disk('public');

        // Security: only allow deleting existing image files.
        $allowedExtensions = [
            'jpg',
            'jpeg',
            'png',
            'webp',
            'gif',
            'svg',
            'avif',
            'bmp',
        ];

        if (
            !in_array(
                strtolower(pathinfo($path, PATHINFO_EXTENSION)),
                $allowedExtensions
            ) ||
            !$disk->exists($path) ||
            str_contains($path, '..') ||
            str_starts_with($path, '/')
        ) {
            return back()->with('error', 'Invalid image file.');
        }

        // Never delete an image currently used by the website.
        $usedImages = $this->getUsedImages();

        if (in_array($path, $usedImages, true)) {
            return back()->with(
                'error',
                'This image is currently used by the website and cannot be deleted.'
            );
        }

        $disk->delete($path);

        return redirect()
            ->route('admin.media-library')
            ->with('success', 'Image deleted successfully!');
    }

    /**
     * Get all image paths currently referenced by database records.
     */
    private function getUsedImages(): array
    {
        $usedImages = [];

        // Project cover images.
        Project::whereNotNull('cover_image')
            ->pluck('cover_image')
            ->each(function ($path) use (&$usedImages) {
                $usedImages[] = $path;
            });

        // Project gallery images.
        ProjectImage::whereNotNull('image_path')
            ->pluck('image_path')
            ->each(function ($path) use (&$usedImages) {
                $usedImages[] = $path;
            });

        // Blog images.
        Blog::whereNotNull('image')
            ->pluck('image')
            ->each(function ($path) use (&$usedImages) {
                $usedImages[] = $path;
            });

        // Division cover images.
        Division::whereNotNull('cover_image')
            ->pluck('cover_image')
            ->each(function ($path) use (&$usedImages) {
                $usedImages[] = $path;
            });

        // Website settings images.
        $settings = WebsiteSetting::first();

        if ($settings) {

            foreach ([
                'logo',
                'about_image',
                'hero_background_image',
            ] as $field) {

                if ($settings->$field) {
                    $usedImages[] = $settings->$field;
                }
            }
        }

        // Video thumbnails.
        Video::whereNotNull('thumbnail')
            ->pluck('thumbnail')
            ->each(function ($path) use (&$usedImages) {
                $usedImages[] = $path;
            });

        return array_values(array_unique($usedImages));
    }

    /**
     * Format file size.
     */
    private function formatSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' Bytes';
    }
}
