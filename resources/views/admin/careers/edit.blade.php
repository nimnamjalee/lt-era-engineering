
@php
    $siteName = $settings?->site_name ?: 'LT ERA ENGINEERING GROUP';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Job Vacancy | {{ $siteName }}</title>

    @include('partials.website-colors')

    <style>
        :root {
            --vacancy-background: var(--site-background-color, #F3F5F8);
            --vacancy-header: var(--site-header-color, #07182E);
            --vacancy-footer: var(--site-footer-color, #04101F);
            --vacancy-primary: var(--site-primary-button-color, #C6A15B);
            --vacancy-secondary: var(--site-secondary-button-color, #07182E);
            --vacancy-text: var(--site-text-color, #10243C);
            --vacancy-hover: var(--site-hover-color, #D8B875);
            --vacancy-card: #FFFFFF;
            --vacancy-border: #DCE2EA;
            --vacancy-muted: #758198;
            --vacancy-danger: #C84444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: var(--vacancy-background);
            color: var(--vacancy-text);
            min-height: 100vh;
        }

        .header {
            background: var(--vacancy-header);
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .header h2 {
            color: var(--vacancy-primary);
            font-size: 21px;
        }

        .header p {
            color: #FFFFFF;
            font-size: 12px;
            margin-top: 5px;
        }

        .header a {
            color: #FFFFFF;
            text-decoration: none;
            font-size: 14px;
        }

        .header a:hover {
            color: var(--vacancy-primary);
        }

        .container {
            max-width: 950px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            color: var(--vacancy-header);
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: var(--vacancy-muted);
            font-size: 14px;
        }

        .form-card {
            background: var(--vacancy-card);
            border: 1px solid var(--vacancy-border);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        }

        .form-section {
            margin-bottom: 25px;
        }

        .form-section h3 {
            color: var(--vacancy-primary);
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--vacancy-border);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: var(--vacancy-header);
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--vacancy-border);
            border-radius: 7px;
            font-size: 14px;
            color: var(--vacancy-text);
            background: #FFFFFF;
            outline: none;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        input:focus,
        textarea:focus {
            border-color: var(--vacancy-primary);
            box-shadow: 0 0 0 3px rgba(198,161,91,0.15);
        }

        .hint {
            color: var(--vacancy-muted);
            font-size: 12px;
            margin-top: 6px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkbox-group input {
            width: 17px;
            height: 17px;
            accent-color: var(--vacancy-primary);
        }

        .checkbox-group label {
            margin: 0;
            cursor: pointer;
        }

        .error-list {
            background: #FFF0F0;
            color: var(--vacancy-danger);
            border: 1px solid #F2CACA;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .field-error {
            color: var(--vacancy-danger);
            font-size: 12px;
            margin-top: 6px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-save {
            background: var(--vacancy-primary);
            color: var(--vacancy-secondary);
        }

        .btn-save:hover {
            background: var(--vacancy-hover);
        }

        .btn-cancel {
            background: var(--vacancy-secondary);
            color: #FFFFFF;
        }

        .btn-cancel:hover {
            background: var(--vacancy-header);
        }

        @media (max-width: 600px) {
            .container {
                margin: 25px auto;
            }

            .form-card {
                padding: 20px;
            }

            .page-title h1 {
                font-size: 23px;
            }

            .buttons .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div>
        <h2>{{ $siteName }}</h2>
        <p>{{ $settings?->tagline ?: 'ENGINEERING GROUP' }}</p>
    </div>

    <a href="{{ route('admin.careers.index') }}">
        ← Back to Careers
    </a>
</header>

<main class="container">

    <div class="page-title">
        <h1>Edit Job Vacancy</h1>
        <p>Update the job vacancy information below.</p>
    </div>

    <div class="form-card">

        @if ($errors->any())
            <div class="error-list">
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 10px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.careers.vacancies.update', $career->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-section">
                <h3>Job Information</h3>

                <div class="form-group">
                    <label for="job_title">Job Title *</label>
                    <input
                        type="text"
                        id="job_title"
                        name="job_title"
                        value="{{ old('job_title', $career->job_title) }}"
                        required
                    >
                    @error('job_title')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="department">Department *</label>
                    <input
                        type="text"
                        id="department"
                        name="department"
                        value="{{ old('department', $career->department) }}"
                        required
                    >
                    @error('department')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="location">Location *</label>
                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="{{ old('location', $career->location) }}"
                        required
                    >
                    @error('location')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="employment_type">Employment Type *</label>
                    <input
                        type="text"
                        id="employment_type"
                        name="employment_type"
                        value="{{ old('employment_type', $career->employment_type) }}"
                        required
                    >
                    @error('employment_type')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h3>Job Description</h3>

                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea
                        id="description"
                        name="description"
                        required
                    >{{ old('description', $career->description) }}</textarea>
                    @error('description')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="responsibilities">Responsibilities</label>
                    <textarea
                        id="responsibilities"
                        name="responsibilities"
                    >{{ old('responsibilities', $career->responsibilities) }}</textarea>
                    @error('responsibilities')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="qualifications">Qualifications</label>
                    <textarea
                        id="qualifications"
                        name="qualifications"
                    >{{ old('qualifications', $career->qualifications) }}</textarea>
                    @error('qualifications')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h3>Application Settings</h3>

                <div class="form-group">
                    <label for="application_deadline">
                        Application Deadline *
                    </label>

                    <input
                        type="date"
                        id="application_deadline"
                        name="application_deadline"
                        value="{{ old('application_deadline', $career->application_deadline ? \Illuminate\Support\Carbon::parse($career->application_deadline)->format('Y-m-d') : '') }}"
                        required
                    >

                    @error('application_deadline')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="checkbox-group">
                        <input
                            type="checkbox"
                            id="is_active"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $career->is_active))
                        >

                        <label for="is_active">
                            Active Vacancy
                        </label>
                    </div>

                    <p class="hint">
                        Active vacancies can be displayed on the public Careers page.
                    </p>

                    @error('is_active')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="buttons">
                <button type="submit" class="btn btn-save">
                    Update Vacancy
                </button>

                <a href="{{ route('admin.careers.index') }}"
                   class="btn btn-cancel">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</main>

</body>
</html>
