<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerSetting;
use App\Models\JobVacancy;
use App\Models\JobApplication;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CareerController extends Controller
{
    /**
     * Display team information and job vacancies.
     */
    public function index()
    {
        $settings = WebsiteSetting::first();

        $careerSettings = CareerSetting::firstOrCreate(
            ['id' => 1],
            [
                'heading' => 'Join Our Team',
                'introduction' => 'Be a part of LT ERA ENGINEERING GROUP.',
                'team_size' => 0,
                'team_description' => '',
            ]
        );

        $vacancies = JobVacancy::latest()->get();

        $totalVacancies = JobVacancy::count();

        $activeVacancies = JobVacancy::where('is_active', true)
            ->whereDate('application_deadline', '>=', now()->toDateString())
            ->count();

        $expiredVacancies = JobVacancy::whereDate(
            'application_deadline',
            '<',
            now()->toDateString()
        )->count();

        $totalApplications = JobApplication::count();

        return view('admin.careers.index', compact(
            'settings',
            'careerSettings',
            'vacancies',
            'totalVacancies',
            'activeVacancies',
            'expiredVacancies',
            'totalApplications'
        ));
    }

    /**
     * Update team information.
     */
    public function updateTeam(Request $request)
    {
        $validated = $request->validate([
            'heading' => 'required|string|max:255',
            'introduction' => 'nullable|string',
            'team_size' => 'required|integer|min:0',
            'team_description' => 'nullable|string',
        ]);

        CareerSetting::updateOrCreate(
            ['id' => 1],
            $validated
        );

        return redirect()
            ->route('admin.careers.index')
            ->with('success', 'Team details updated successfully!');
    }

    /**
     * Show create vacancy form.
     */
    public function create()
    {
        $settings = WebsiteSetting::first();

        return view('admin.careers.create', compact('settings'));
    }

    /**
     * Store a new job vacancy.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'employment_type' => 'nullable|string|max:100',
            'description' => 'required|string',
            'responsibilities' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'application_deadline' => 'required|date|after_or_equal:today',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        JobVacancy::create($validated);

        return redirect()
            ->route('admin.careers.index')
            ->with('success', 'Job vacancy added successfully!');
    }

    /**
     * Show edit vacancy form.
     */
    public function edit(JobVacancy $career)
    {
        $settings = WebsiteSetting::first();

        return view(
            'admin.careers.edit',
            compact('career', 'settings')
        );
    }

    /**
     * Update an existing vacancy.
     */
    public function update(Request $request, JobVacancy $career)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'employment_type' => 'nullable|string|max:100',
            'description' => 'required|string',
            'responsibilities' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'application_deadline' => 'required|date',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $career->update($validated);

        return redirect()
            ->route('admin.careers.index')
            ->with('success', 'Job vacancy updated successfully!');
    }

    /**
     * Delete a vacancy and its applications.
     */
    public function destroy(JobVacancy $career)
    {
        foreach ($career->applications as $application) {
            if ($application->cv_path) {
                Storage::disk('local')->delete($application->cv_path);
            }
        }

        $career->delete();

        return redirect()
            ->route('admin.careers.index')
            ->with('success', 'Job vacancy deleted successfully!');
    }

    /**
     * Display all job applications.
     */
    public function applications()
    {
        $settings = WebsiteSetting::first();

        $applications = JobApplication::with('vacancy')
            ->latest()
            ->paginate(15);

        return view(
            'admin.careers.applications',
            compact('applications', 'settings')
        );
    }

    /**
     * Download applicant CV securely.
     */
    public function downloadCv(JobApplication $application)
    {
        if (
            !$application->cv_path ||
            !Storage::disk('local')->exists($application->cv_path)
        ) {
            abort(404, 'CV file not found.');
        }

        return Storage::disk('local')->download(
            $application->cv_path
        );
    }

    /**
     * Update application status.
     */
    public function updateApplicationStatus(
        Request $request,
        JobApplication $application
    ) {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Reviewed,Shortlisted,Rejected',
        ]);

        $application->update($validated);

        return back()->with(
            'success',
            'Application status updated successfully!'
        );
    }

    /**
     * Delete a job application.
     */
    public function destroyApplication(JobApplication $application)
    {
        if ($application->cv_path) {
            Storage::disk('local')->delete($application->cv_path);
        }

        $application->delete();

        return back()->with(
            'success',
            'Job application deleted successfully!'
        );
    }
}
