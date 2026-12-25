<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhyChooseUsFeature;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class WhyChooseUsFeatureController extends Controller
{
    // Display all features
    public function index()
    {
        $features = WhyChooseUsFeature::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $settings = WebsiteSetting::first();

        return view('admin.services.index', compact(
            'features',
            'settings'
        ));
    }

    // Show create form
    public function create()
    {
        return view('admin.services.create');
    }

    // Store new feature
    public function store(Request $request)
    {
        $validated = $request->validate([
            'icon' => 'nullable|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        WhyChooseUsFeature::create($validated);

        return redirect()
            ->route('admin.services')
            ->with('success', 'Feature added successfully!');
    }

    // Show edit form
    public function edit(WhyChooseUsFeature $feature)
    {
        return view('admin.services.edit', compact('feature'));
    }

    // Update feature
    public function update(Request $request, WhyChooseUsFeature $feature)
    {
        $validated = $request->validate([
            'icon' => 'nullable|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $feature->update($validated);

        return redirect()
            ->route('admin.services')
            ->with('success', 'Feature updated successfully!');
    }

    // Delete feature
    public function destroy(WhyChooseUsFeature $feature)
    {
        $feature->delete();

        return redirect()
            ->route('admin.services')
            ->with('success', 'Feature deleted successfully!');
    }
}
