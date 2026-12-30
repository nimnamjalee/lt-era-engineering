
@php
    $settings = \App\Models\WebsiteSetting::first();
    $siteName = $settings?->site_name ?: 'LT ERA ENGINEERING GROUP';
    $siteTagline = $settings?->tagline ?: 'ENGINEERING GROUP';
    $logo = $settings?->logo;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Applications | {{ $siteName }}</title>

    @include('partials.website-colors')

    <style>
        :root {
            --application-background: var(--site-background-color, #F3F5F8);
            --application-header: var(--site-header-color, #07182E);
            --application-footer: var(--site-footer-color, #04101F);
            --application-primary: var(--site-primary-button-color, #C6A15B);
            --application-secondary: var(--site-secondary-button-color, #07182E);
            --application-text: var(--site-text-color, #10243C);
            --application-hover: var(--site-hover-color, #D8B875);

            --application-muted: #758198;
            --application-border: #E5E9F0;
            --application-card: #FFFFFF;
            --application-table-header: #F7F8FB;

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
            background: var(--application-background);
            color: var(--application-text);
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 255px;
            height: 100vh;
            background: var(--application-header);
            padding: 28px 18px;
            color: white;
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
            color: var(--application-primary);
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
            background: var(--application-primary);
            color: var(--application-secondary);
        }

        .main {
            margin-left: 255px;
            padding: 30px;
        }

        .topbar {
            background: var(--application-card);
            border: 1px solid var(--application-border);
            border-radius: 12px;
            padding: 19px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
        }

        .topbar h1 {
            color: var(--application-header);
            font-size: 21px;
        }

        .topbar p {
            font-size: 12px;
            color: var(--application-muted);
            margin-top: 5px;
        }

        .back-btn {
            text-decoration: none;
            background: var(--application-secondary);
            color: white;
            padding: 11px 17px;
            border: 1px solid var(--application-primary);
            border-radius: 7px;
            font-size: 12px;
            transition: .2s;
        }

        .back-btn:hover {
            background: var(--application-primary);
            color: var(--application-secondary);
        }

        .panel {
            background: var(--application-card);
            border: 1px solid var(--application-border);
            border-radius: 12px;
            padding: 25px;
        }

        .panel h3 {
            color: var(--application-header);
            font-size: 16px;
            margin-bottom: 7px;
        }

        .description {
            color: var(--application-muted);
            font-size: 12px;
            margin-bottom: 22px;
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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th {
            text-align: left;
            padding: 14px 12px;
            font-size: 11px;
            color: var(--application-header);
            background: var(--application-table-header);
            border-bottom: 1px solid var(--application-border);
        }

        td {
            padding: 15px 12px;
            font-size: 12px;
            border-bottom: 1px solid var(--application-border);
            vertical-align: top;
            color: var(--application-text);
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .pending {
            background: #fff3df;
            color: #a86b14;
        }

        .reviewed {
            background: #e8f0ff;
            color: #2456a6;
        }

        .shortlisted {
            background: #e6f7ef;
            color: #16865b;
        }

        .rejected {
            background: #fff0f0;
            color: #c84444;
        }

        .btn {
            border: none;
            padding: 9px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: .2s;
        }

        .btn-navy {
            background: var(--application-secondary);
            color: white;
        }

        .btn-navy:hover {
            background: var(--application-primary);
            color: var(--application-secondary);
        }

        .btn-gold {
            background: var(--application-primary);
            color: var(--application-secondary);
        }

        .btn-gold:hover {
            background: var(--application-hover);
        }

        .btn-red {
            background: #fff0f0;
            color: var(--red);
        }

        .btn-red:hover {
            background: #ffe0e0;
        }

        select {
            border: 1px solid var(--application-border);
            padding: 8px;
            border-radius: 6px;
            font-size: 11px;
            color: var(--application-text);
            background: var(--application-card);
            outline: none;
        }

        select:focus {
            border-color: var(--application-primary);
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 125px;
        }

        .actions form {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .empty {
            text-align: center;
            color: var(--application-muted);
            padding: 35px;
        }

        .pagination {
            margin-top: 22px;
        }

        .pagination nav > div:first-child {
            margin-bottom: 12px;
        }

        .pagination a,
        .pagination span {
            padding: 7px 11px;
            border-radius: 5px;
            font-size: 12px;
            text-decoration: none;
        }

        .pagination a {
            color: var(--application-header);
        }

        .pagination span[aria-current="page"] span {
            background: var(--application-primary);
            color: var(--application-secondary);
        }

        .page-footer {
            text-align: center;
            padding: 25px;
            color: #c2cbd8;
            font-size: 11px;
            background: var(--application-footer);
            margin-top: 25px;
            border-radius: 8px;
        }

        @media(max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .panel {
                padding: 16px;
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

        <a href="{{ route('admin.careers.index') }}">
            Manage Team & Careers
        </a>

        <a href="{{ route('admin.careers.applications') }}" class="active">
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
            <h1>Job Applications</h1>
            <p>Review and manage applications submitted by candidates.</p>
        </div>

        <a href="{{ route('admin.careers.index') }}" class="back-btn">
            ← Back to Careers
        </a>
    </header>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <section class="panel">

        <h3>All Applications</h3>

        <p class="description">
            View candidate information, download CVs and update application statuses.
        </p>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Contact Details</th>
                        <th>Job Position</th>
                        <th>Cover Letter</th>
                        <th>CV</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($applications as $application)

                        @php
                            $statusClass = strtolower($application->status ?? 'pending');
                        @endphp

                        <tr>

                            <td>
                                <strong>
                                    {{ $application->applicant_name }}
                                </strong>
                            </td>

                            <td>
                                {{ $application->email }}
                                <br><br>
                                {{ $application->phone }}
                            </td>

                            <td>
                                {{ $application->vacancy?->job_title ?? 'Vacancy deleted' }}
                            </td>

                            <td style="max-width:250px;line-height:1.6;">
                                {{ $application->cover_letter ?: 'Not provided' }}
                            </td>

                            <td>
                                @if($application->cv_path)
                                    <a
                                        href="{{ route('admin.careers.applications.cv', $application) }}"
                                        class="btn btn-navy"
                                    >
                                        Download CV
                                    </a>
                                @else
                                    Not available
                                @endif
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $application->status }}
                                </span>
                            </td>

                            <td>
                                <div class="actions">

                                    <form
                                        action="{{ route('admin.careers.applications.status', $application) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select name="status">
                                            <option value="Pending" @selected($application->status === 'Pending')>
                                                Pending
                                            </option>

                                            <option value="Reviewed" @selected($application->status === 'Reviewed')>
                                                Reviewed
                                            </option>

                                            <option value="Shortlisted" @selected($application->status === 'Shortlisted')>
                                                Shortlisted
                                            </option>

                                            <option value="Rejected" @selected($application->status === 'Rejected')>
                                                Rejected
                                            </option>
                                        </select>

                                        <button type="submit" class="btn btn-gold">
                                            Update Status
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('admin.careers.applications.destroy', $application) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this application?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-red">
                                            Delete Application
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty">
                                No job applications have been received yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $applications->links() }}
        </div>

    </section>

    <footer class="page-footer">
        © {{ date('Y') }} {{ $siteName }}. All Rights Reserved.
    </footer>

</main>

</body>
</html>
