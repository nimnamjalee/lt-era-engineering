
@php
    $siteName = $settings?->site_name ?: 'LT ERA ENGINEERING GROUP';
    $siteTagline = $settings?->tagline ?: 'ENGINEERING GROUP';
    $logo = $settings?->logo;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Team & Careers | {{ $siteName }}</title>

    <style>
        :root {
            --navy: #071a35;
            --navy-light: #102b50;
            --gold: #d5ad55;
            --gold-light: #f0d58e;
            --white: #ffffff;
            --background: #f3f5f9;
            --text: #26344a;
            --muted: #758198;
            --border: #e5e9f0;
            --green: #16865b;
            --red: #c84444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 255px;
            height: 100vh;
            background: var(--navy);
            padding: 28px 18px;
            color: white;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 28px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
        }

        .brand h2 {
            font-size: 13px;
            line-height: 1.5;
            color: var(--gold-light);
        }

        .brand p {
            font-size: 10px;
            color: #c2cbd8;
            margin-top: 3px;
        }

        .menu-title {
            font-size: 10px;
            color: #91a2bb;
            margin: 30px 10px 12px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #dce4ef;
            padding: 13px 14px;
            margin: 5px 0;
            border-radius: 7px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(213,173,85,.16);
            color: var(--gold-light);
        }

        .main {
            margin-left: 255px;
            padding: 30px;
        }

        .topbar {
            background: white;
            border-radius: 12px;
            padding: 19px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 28px;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
        }

        .topbar h1 {
            color: var(--navy);
            font-size: 21px;
        }

        .topbar p {
            font-size: 12px;
            color: var(--muted);
            margin-top: 5px;
        }

        .back-btn {
            text-decoration: none;
            background: var(--navy);
            color: white;
            padding: 11px 17px;
            border-radius: 7px;
            font-size: 12px;
        }

        .section-heading {
            margin: 27px 0 16px;
        }

        .section-heading h2 {
            font-size: 18px;
            color: var(--navy);
        }

        .section-heading p {
            font-size: 12px;
            color: var(--muted);
            margin-top: 6px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .stat-card {
            background: white;
            padding: 21px;
            border-radius: 11px;
            border: 1px solid var(--border);
        }

        .stat-card p {
            font-size: 12px;
            color: var(--muted);
        }

        .stat-card h2 {
            color: var(--navy);
            font-size: 27px;
            margin-top: 12px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 22px;
        }

        .panel h3 {
            color: var(--navy);
            font-size: 16px;
            margin-bottom: 7px;
        }

        .panel-description {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            color: var(--text);
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 12px;
            font-family: inherit;
            font-size: 13px;
            color: var(--text);
            outline: none;
        }

        input:focus,
        textarea:focus {
            border-color: var(--gold);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .btn {
            border: none;
            padding: 12px 19px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--navy);
        }

        .btn-navy {
            background: var(--navy);
            color: white;
        }

        .btn-red {
            background: #fff0f0;
            color: var(--red);
        }

        .btn:hover {
            opacity: .85;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            text-align: left;
            padding: 14px 12px;
            font-size: 11px;
            color: var(--muted);
            background: #f7f8fb;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 15px 12px;
            font-size: 12px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .status-active {
            background: #e6f7ef;
            color: var(--green);
        }

        .status-inactive {
            background: #fff0f0;
            color: var(--red);
        }

        .status-expired {
            background: #fff3df;
            color: #a86b14;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .actions .btn {
            padding: 8px 11px;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #e7f7ee;
            color: #176c43;
        }

        .alert-error {
            background: #fff0f0;
            color: #a92e2e;
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 35px;
        }

        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 18px;
        }

        .checkbox-row input {
            width: auto;
        }

        .checkbox-row label {
            margin: 0;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
            }

            .menu-title {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .form-grid,
            .stats {
                grid-template-columns: 1fr;
            }

            .panel {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        @if($logo)
            <img src="{{ asset('storage/' . $logo) }}" alt="Logo">
        @endif

        <div>
            <h2>{{ $siteName }}</h2>
            <p>{{ $siteTagline }}</p>
        </div>
    </div>

    <p class="menu-title">Main Menu</p>

    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.careers.index') }}" class="active">
            Manage Team & Careers
        </a>
        <a href="{{ route('admin.careers.applications') }}">
            Job Applications
        </a>
        <a href="{{ route('careers') }}" target="_blank">
            View Careers Page ↗
        </a>
    </nav>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Manage Team & Job Vacancies</h1>
            <p>Manage your team information and recruitment opportunities.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            ← Back to Dashboard
        </a>
    </header>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Please check the following errors:</strong>
            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTICS --}}

    <div class="stats">

        <div class="stat-card">
            <p>Total Job Vacancies</p>
            <h2>{{ $totalVacancies }}</h2>
        </div>

        <div class="stat-card">
            <p>Active Vacancies</p>
            <h2>{{ $activeVacancies }}</h2>
        </div>

        <div class="stat-card">
            <p>Expired Vacancies</p>
            <h2>{{ $expiredVacancies }}</h2>
        </div>

        <div class="stat-card">
            <p>Total Applications</p>
            <h2>{{ $totalApplications }}</h2>
        </div>

    </div>

    {{-- TEAM INFORMATION --}}

    <div class="section-heading">
        <h2>Team Information</h2>
        <p>Update your company's team size and team description.</p>
    </div>

    <section class="panel">

        <h3>Manage Team Details</h3>

        <p class="panel-description">
            These details will be displayed on your public Join Our Team page.
        </p>

        <form action="{{ route('admin.careers.team.update') }}" method="POST">

            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Page Heading</label>
                    <input
                        type="text"
                        name="heading"
                        value="{{ old('heading', $careerSettings->heading) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Current Team Size</label>
                    <input
                        type="number"
                        name="team_size"
                        min="0"
                        value="{{ old('team_size', $careerSettings->team_size) }}"
                        required
                    >
                </div>

                <div class="form-group full">
                    <label>Introduction</label>
                    <textarea name="introduction">{{ old('introduction', $careerSettings->introduction) }}</textarea>
                </div>

                <div class="form-group full">
                    <label>Team Description</label>
                    <textarea
                        name="team_description"
                        placeholder="Write about your team, work culture and environment..."
                    >{{ old('team_description', $careerSettings->team_description) }}</textarea>
                </div>

            </div>

            <button type="submit" class="btn btn-gold">
                Save Team Information
            </button>

        </form>

    </section>

    {{-- VACANCIES --}}

    <div class="section-heading">
        <h2>Job Vacancies</h2>
        <p>Add, update and manage available job opportunities.</p>
    </div>

    <section class="panel">

        <div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:20px;">

            <div>
                <h3>All Job Vacancies</h3>
                <p class="panel-description" style="margin:6px 0 0;">
                    Manage published and expired job advertisements.
                </p>
            </div>

            <a href="{{ route('admin.careers.vacancies.create') }}" class="btn btn-gold">
                + Add New Vacancy
            </a>

        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Department</th>
                        <th>Location</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($vacancies as $vacancy)

                        @php
                            $expired = $vacancy->application_deadline->toDateString()
                                < now()->toDateString();
                        @endphp

                        <tr>

                            <td>
                                <strong>{{ $vacancy->job_title }}</strong>
                                <br>
                                <small style="color:#758198;">
                                    {{ $vacancy->employment_type ?: 'Not specified' }}
                                </small>
                            </td>

                            <td>{{ $vacancy->department ?: '—' }}</td>

                            <td>{{ $vacancy->location ?: '—' }}</td>

                            <td>
                                {{ $vacancy->application_deadline->format('d M Y') }}
                            </td>

                            <td>

                                @if($expired)
                                    <span class="status status-expired">Expired</span>
                                @elseif($vacancy->is_active)
                                    <span class="status status-active">Active</span>
                                @else
                                    <span class="status status-inactive">Inactive</span>
                                @endif

                            </td>

                            <td>

                                <div class="actions">

                                    <a
                                        href="{{ route('admin.careers.vacancies.edit', $vacancy) }}"
                                        class="btn btn-navy"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.careers.vacancies.destroy', $vacancy) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this vacancy? Its applications will also be deleted.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-red">
                                            Delete
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                No job vacancies have been added yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    {{-- APPLICATIONS --}}

    <div class="section-heading">
        <h2>Job Applications</h2>
        <p>Review applications submitted by candidates.</p>
    </div>

    <section class="panel">

        <h3>Manage Applications</h3>

        <p class="panel-description">
            View candidate details, review applications and manage their status.
        </p>

        <a href="{{ route('admin.careers.applications') }}" class="btn btn-navy">
            View All Applications →
        </a>

    </section>

    <footer style="text-align:center;padding:25px;color:#8791a2;font-size:11px;">
        © {{ date('Y') }} {{ $siteName }}. All Rights Reserved.
    </footer>

</main>

</body>
</html>
