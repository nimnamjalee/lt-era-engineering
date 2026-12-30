<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Division;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    // Display all projects in Admin Panel
    public function index()
    {
        $projects = Project::latest()->get();

        $settings = WebsiteSetting::first();

        return view('admin.projects.index', compact(
            'projects',
            'settings'
        ));
    }

    // Show create project form
    public function create()
    {
        $divisions = Division::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $settings = WebsiteSetting::first();

        return view('admin.projects.create', compact(
            'divisions',
            'settings'
        ));
    }

    // Store new project
    public function store(Request $request)
    {
        $validated = $request->validate([

            'title' => 'required|string|max:255',

            'category' => [
                'required',
                Rule::exists('divisions', 'name')
                    ->where('is_active', true),
            ],

            'location' => 'nullable|string|max:255',

            'client_name' => 'nullable|string|max:255',

            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'description' => 'nullable|string',

            'start_date' => 'nullable|date',

            'completion_date' => 'nullable|date|after_or_equal:start_date',

            'status' => 'nullable|in:ongoing,completed',

            'objectives' => 'nullable|string',

            'scope_of_work' => 'nullable|string',

            'engineering_solutions' => 'nullable|string',

            'challenges' => 'nullable|string',

            'outcomes' => 'nullable|string',

            'technologies' => 'nullable|string',

            'gallery_images' => 'nullable|array',

            'gallery_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

            'is_published' => 'nullable|boolean',

        ]);

        // Generate unique project slug
        $slug = Str::slug($validated['title']);

        $originalSlug = $slug;
        $count = 1;

        while (Project::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        // Prepare project data
        $data = collect($validated)->except([
            'cover_image',
            'gallery_images',
            'is_published',
        ])->toArray();

        $data['slug'] = $slug;

        // Default status when not selected
        $data['status'] = $data['status'] ?? 'ongoing';

        $data['is_published'] = $request->boolean('is_published');

        // Upload cover image
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('projects', 'public');
        }

        // Save project
        $project = Project::create($data);

        // Upload gallery images
        if ($request->hasFile('gallery_images')) {

            foreach ($request->file('gallery_images') as $index => $image) {

                $imagePath = $image->store('project-gallery', 'public');

                $project->images()->create([
                    'image_path' => $imagePath,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project created successfully!');
    }

    // Display individual public project details
    public function show(Project $project)
    {
        abort_unless($project->is_published, 404);

        $project->load('images');

        $settings = WebsiteSetting::first();

        return view('projects.show', compact(
            'project',
            'settings'
        ));
    }

    // Show edit project form
    public function edit(Project $project)
    {
        $project->load('images');

        // Show active divisions and retain the project's current category
        $divisions = Division::where('is_active', true)
            ->orWhere('name', $project->category)
            ->orderBy('sort_order')
            ->get();

        $settings = WebsiteSetting::first();

        return view('admin.projects.edit', compact(
            'project',
            'divisions',
            'settings'
        ));
    }

    // Update existing project
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([

            'title' => 'required|string|max:255',

            'category' => [
                'required',
                Rule::exists('divisions', 'name')
                    ->where(function ($query) use ($project) {
                        $query->where('is_active', true)
                            ->orWhere('name', $project->category);
                    }),
            ],

            'location' => 'nullable|string|max:255',

            'client_name' => 'nullable|string|max:255',

            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'description' => 'nullable|string',

            'start_date' => 'nullable|date',

            'completion_date' => 'nullable|date|after_or_equal:start_date',

            'status' => 'nullable|in:ongoing,completed',

            'objectives' => 'nullable|string',

            'scope_of_work' => 'nullable|string',

            'engineering_solutions' => 'nullable|string',

            'challenges' => 'nullable|string',

            'outcomes' => 'nullable|string',

            'technologies' => 'nullable|string',

            'gallery_images' => 'nullable|array',

            'gallery_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

            'is_published' => 'nullable|boolean',

        ]);

        // Generate unique slug
        $slug = Str::slug($validated['title']);

        $originalSlug = $slug;
        $count = 1;

        while (
            Project::where('slug', $slug)
                ->where('id', '!=', $project->id)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $count++;
        }

        // Prepare project data
        $data = collect($validated)->except([
            'cover_image',
            'gallery_images',
            'is_published',
        ])->toArray();

        $data['slug'] = $slug;

        // Keep existing status if no new status is selected
        $data['status'] = $data['status']
            ?? $project->status
            ?? 'ongoing';

        $data['is_published'] = $request->boolean('is_published');

        // Replace cover image
        if ($request->hasFile('cover_image')) {

            if ($project->cover_image) {
                Storage::disk('public')->delete($project->cover_image);
            }

            $data['cover_image'] = $request->file('cover_image')
                ->store('projects', 'public');
        }

        // Update project details
        $project->update($data);

        // Add new gallery images
        if ($request->hasFile('gallery_images')) {

            $nextOrder = $project->images()->max('sort_order') ?? -1;

            foreach ($request->file('gallery_images') as $image) {

                $nextOrder++;

                $imagePath = $image->store('project-gallery', 'public');

                $project->images()->create([
                    'image_path' => $imagePath,
                    'sort_order' => $nextOrder,
                ]);
            }
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated successfully!');
    }

    // Upload images directly from Editor
    public function uploadEditorImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $path = $request->file('file')->store(
            'project-editor-images',
            'public'
        );

        return response()->json([
            'location' => Storage::url($path),
        ]);
    }

    // Delete project
    public function destroy(Project $project)
    {
        if ($project->cover_image) {
            Storage::disk('public')->delete($project->cover_image);
        }

        foreach ($project->images as $image) {

            Storage::disk('public')->delete($image->image_path);

            $image->delete();
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted successfully!');
    }
}
