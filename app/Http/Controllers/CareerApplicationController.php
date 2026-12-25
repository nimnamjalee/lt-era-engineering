<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use Illuminate\Http\Request;

class CareerApplicationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_vacancy_id' => 'required|exists:job_vacancies,id',
            'applicant_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'cover_letter' => 'nullable|string',
            'cv' => 'required|file|mimes:pdf|max:5120',
        ]);

        $vacancy = JobVacancy::where('id', $validated['job_vacancy_id'])
            ->where('is_active', true)
            ->whereDate('application_deadline', '>=', now()->toDateString())
            ->first();

        if (!$vacancy) {
            return back()
                ->withInput()
                ->withErrors([
                    'job_vacancy_id' => 'This vacancy is no longer accepting applications.',
                ]);
        }

        // Store CV privately
        $cvPath = $request->file('cv')->store('job-applications', 'local');

        JobApplication::create([
            'job_vacancy_id' => $vacancy->id,
            'applicant_name' => $validated['applicant_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'cover_letter' => $validated['cover_letter'] ?? null,
            'cv_path' => $cvPath,
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('careers')
            ->with(
                'application_success',
                'Your application has been submitted successfully!'
            );
    }
}
