<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    // Display all blogs in Admin Panel
    public function index()
    {
        $blogs = Blog::latest()->get();

        return view('admin.blogs.index', compact('blogs'));
    }

    // Show Add Blog Page
    public function create()
    {
        return view('admin.blogs.create');
    }

    // Store a new blog
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $slug = Str::slug($request->title) ?: 'blog';
        $originalSlug = $slug;
        $count = 1;

        while (Blog::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        $isPublished = $request->boolean('is_published');

        Blog::create([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category,
            'content' => $request->content,
            'image' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog created successfully!');
    }

    // Show Edit Blog Page
    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    // Update an existing blog
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $slug = Str::slug($request->title) ?: 'blog';
        $originalSlug = $slug;
        $count = 1;

        while (
            Blog::where('slug', $slug)
                ->where('id', '!=', $blog->id)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $count++;
        }

        $imagePath = $blog->image;

        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }

            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        $isPublished = $request->boolean('is_published');

        // Keep original publish date when editing.
        // Set a date when publishing for the first time.
        $publishedAt = null;

        if ($isPublished) {
            $publishedAt = $blog->published_at ?? now();
        }

        $blog->update([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category,
            'content' => $request->content,
            'image' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully!');
    }

    // Delete a blog
    public function destroy(Blog $blog)
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully!');
    }


    // ==========================================
    // PUBLIC BLOG PAGES
    // ==========================================

    // Display Published Blogs on Public Website
    public function publicIndex()
    {
        $settings = WebsiteSetting::first();

        $blogs = Blog::where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->get();

        return view('blogs.index', compact('settings', 'blogs'));
    }


    // Display Single Blog Details
    public function show(Blog $blog)
    {
        // Only published blogs can be viewed publicly
        if (!$blog->is_published || !$blog->published_at) {
            abort(404);
        }

        $settings = WebsiteSetting::first();

        return view('blogs.show', compact('settings', 'blog'));
    }
}
