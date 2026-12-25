<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DivisionController extends Controller
{
    // Display all engineering divisions
    public function index()
    {
        $divisions = Division::orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.divisions.index', compact('divisions'));
    }

    // Show create division form
    public function create()
    {
        return view('admin.divisions.create');
    }

    // Save new division
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:divisions,name',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('divisions', 'public');
        }

        Division::create($validated);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Engineering division added successfully!');
    }

    // Show edit division form
    public function edit(Division $division)
    {
        return view('admin.divisions.edit', compact('division'));
    }

    // Update division
    public function update(Request $request, Division $division)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('divisions', 'name')->ignore($division->id),
            ],
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $oldName = $division->name;

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('cover_image')) {

            // Delete previous image
            if ($division->cover_image) {
                Storage::disk('public')->delete($division->cover_image);
            }

            // Upload new image
            $validated['cover_image'] = $request->file('cover_image')
                ->store('divisions', 'public');
        }

        $division->update($validated);

        // Update existing project categories if division name changes
        if ($oldName !== $division->name) {
            Project::where('category', $oldName)
                ->update(['category' => $division->name]);
        }

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Engineering division updated successfully!');
    }

    // Delete division
    public function destroy(Division $division)
    {
        // Check whether projects are assigned to this division
        $hasProjects = Project::where('category', $division->name)->exists();

        if ($hasProjects) {
            return redirect()
                ->route('admin.divisions.index')
                ->with('error', 'Cannot delete this division because projects are assigned to it.');
        }

        // Delete division image
        if ($division->cover_image) {
            Storage::disk('public')->delete($division->cover_image);
        }

        $division->delete();

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Engineering division deleted successfully!');
    }
}
