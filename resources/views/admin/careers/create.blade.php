
@php
    $siteName = \App\Models\WebsiteSetting::first()?->site_name
        ?: 'LT ERA ENGINEERING GROUP';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Job Vacancy | {{ $siteName }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #26344a;
        }

        .header {
            background: #071a35;
            padding: 22px 35px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .header h2 {
            color: #e5c477;
            font-size: 19px;
        }

        .header p {
            color: #c3cede;
            font-size: 12px;
            margin-top: 5px;
        }

        .back {
            color: white;
            background: #19385e;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
        }

        .container {
            max-width: 1050px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-title {
            margin-bottom: 23px;
        }

        .page-title h1 {
            color: #071a35;
            font-size: 25px;
        }

        .page-title p {
            color: #758198;
            font-size: 13px;
            margin-top: 8px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #e5e9f0;
            box-shadow: 0 5px 20px rgba(0,0,0,.03);
        }

        .card h3 {
            color: #071a35;
            font-size: 17px;
            margin-bottom: 8px;
        }

        .description {
            font-size: 12px;
            color: #758198;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #26344a;
            margin-bottom: 9px;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #dfe4ed;
            border-radius: 7px;
            outline: none;
            font-family: Arial, sans-serif;
            font-size: 13px;
            background: white;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #d5ad55;
        }

        textarea {
            min-height: 125px;
            resize: vertical;
            line-height: 1.6;
        }

        .hint {
            color: #8791a2;
            font-size: 11px;
            margin-top: 6px;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0 25px;
        }

        .checkbox input {
            width: 17px;
            height: 17px;
            accent-color: #d5ad55;
        }

        .checkbox label {
            margin: 0;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 13px 22px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: #d5ad55;
            color: #071a35;
        }

        .btn-secondary {
            background: #edf0f5;
            color: #26344a;
        }

        .errors {
            background: #fff0f0;
            color: #a92e2e;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .errors ul {
            margin: 8px 0 0 20px;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #8791a2;
            font-size: 11px;
        }

        @media(max-width: 650px) {
            .header {
                padding: 20px;
                flex-direction: column;
                align-items: flex-start;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .full {
                grid-column: auto;
            }

            .card {
                padding: 20px;
            }

            .container {
                margin-top: 25px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div>
        <h2>{{ $siteName }}</h2>
        <p>Admin Panel | Recruitment Management</p>
    </div>

    <a href="{{ route('admin.careers.index') }}" class="back">
        ← Back to Careers
    </a>
</header>

<main class="container">

    <div class="page-title">
        <h1>Add New Job Vacancy</h1>
        <p>Create a new job opportunity for potential candidates.</p>
    </div>

    @if($errors->any())
        <div class="errors">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="card">

        <h3>Job Vacancy Information</h3>

        <p class="description">
            Complete the information below to create a job advertisement.
        </p>

        <form action="{{ route('admin.careers.vacancies.store') }}" method="POST">

            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Job Title *</label>
                    <input
                        type="text"
                        name="job_title"
                        value="{{ old('job_title') }}"
                        placeholder="Example: Civil Engineer"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Department</label>
                    <input
                        type="text"
                        name="department"
                        value="{{ old('department') }}"
                        placeholder="Example: Civil Engineering"
                    >
                </div>

                <div class="form-group">
                    <label>Job Location</label>
                    <input
                        type="text"
                        name="location"
                        value="{{ old('location') }}"
                        placeholder="Example: Colombo, Sri Lanka"
                    >
                </div>

                <div class="form-group">
                    <label>Employment Type</label>
                    <select name="employment_type">
                        <option value="">Select Employment Type</option>
                        <option value="Full Time" {{ old('employment_type') == 'Full Time' ? 'selected' : '' }}>Full Time</option>
                        <option value="Part Time" {{ old('employment_type') == 'Part Time' ? 'selected' : '' }}>Part Time</option>
                        <option value="Contract" {{ old('employment_type') == 'Contract' ? 'selected' : '' }}>Contract</option>
                        <option value="Internship" {{ old('employment_type') == 'Internship' ? 'selected' : '' }}>Internship</option>
                        <option value="Temporary" {{ old('employment_type') == 'Temporary' ? 'selected' : '' }}>Temporary</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Job Description *</label>
                    <textarea
                        name="description"
                        placeholder="Describe the job role and position..."
                        required
                    >{{ old('description') }}</textarea>
                </div>

                <div class="form-group full">
                    <label>Responsibilities</label>
                    <textarea
                        name="responsibilities"
                        placeholder="Enter the main responsibilities..."
                    >{{ old('responsibilities') }}</textarea>
                    <p class="hint">You can write each responsibility on a separate line.</p>
                </div>

                <div class="form-group full">
                    <label>Qualifications & Requirements</label>
                    <textarea
                        name="qualifications"
                        placeholder="Enter required qualifications, skills and experience..."
                    >{{ old('qualifications') }}</textarea>
                </div>

                <div class="form-group full">
                    <label>Application Deadline *</label>
                    <input
                        type="date"
                        name="application_deadline"
                        value="{{ old('application_deadline') }}"
                        min="{{ date('Y-m-d') }}"
                        required
                    >
                    <p class="hint">
                        Applications will close after this deadline.
                    </p>
                </div>

            </div>

            <div class="checkbox">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    id="is_active"
                    {{ old('is_active', '1') ? 'checked' : '' }}
                >

                <label for="is_active">
                    Publish this vacancy as an active job advertisement
                </label>
            </div>

            <div class="buttons">

                <button type="submit" class="btn btn-primary">
                    Save Job Vacancy
                </button>

                <a
                    href="{{ route('admin.careers.index') }}"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>

            </div>

        </form>

    </section>

</main>

<footer>
    © {{ date('Y') }} {{ $siteName }}. All Rights Reserved.
</footer>

</body>
</html>
