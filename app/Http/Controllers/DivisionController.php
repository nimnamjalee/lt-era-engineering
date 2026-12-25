<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Project;
use App\Models\WebsiteSetting;

class DivisionController extends Controller
{
    public function show(Division $division)
    {
        // Inactive divisions cannot be viewed publicly
        abort_unless($division->is_active, 404);

        // Get projects belonging to this division
        $projects = Project::where('category', $division->name)
            ->where('is_published', true)
            ->latest()
            ->get();

        // Website settings
        $settings = WebsiteSetting::first();

        return view('divisions.show', compact(
            'division',
            'projects',
            'settings'
        ));
    }
}
