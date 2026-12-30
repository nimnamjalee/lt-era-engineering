
@php
    $settings = \App\Models\WebsiteSetting::first();

    $siteName = $settings?->site_name ?: 'LT ERA ENGINEERING GROUP';
    $siteTagline = $settings?->tagline ?: 'ENGINEERING GROUP';
    $logoInitials = strtoupper(substr($siteName, 0, 2));

    $unreadMessages = \App\Models\ContactMessage::where('is_read', false)
        ->where('is_archived', false)
        ->count();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Archived Messages | {{ $siteName }}</title>

    @include('partials.website-colors')

    <style>
        :root {
            --archive-background: var(--site-background-color, #F3F5F8);
            --archive-header: var(--site-header-color, #07182E);
            --archive-footer: var(--site-footer-color, #04101F);
            --archive-primary: var(--site-primary-button-color, #C6A15B);
            --archive-secondary: var(--site-secondary-button-color, #07182E);
            --archive-text: var(--site-text-color, #10243C);
            --archive-hover: var(--site-hover-color, #D8B875);

            --archive-muted: #64748B;
            --archive-card: #FFFFFF;
            --archive-border: #E5E7EB;
            --archive-sidebar-text: #D4DCE7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: var(--archive-background);
            color: var(--archive-text);
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: var(--archive-header);
            padding: 30px 20px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .brand-logo,
        .brand-initials {
            width: 65px;
            height: 65px;
            margin: 0 auto 12px;
        }

        .brand-logo {
            object-fit: contain;
            display: block;
        }

        .brand-initials {
            border: 2px solid var(--archive-primary);
            color: var(--archive-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }

        .brand h2 {
            color: var(--archive-primary);
            font-size: 17px;
            letter-spacing: 1px;
            overflow-wrap: anywhere;
        }

        .brand p {
            color: var(--archive-primary);
            font-size: 10px;
            letter-spacing: 2px;
            margin-top: 7px;
        }

        .menu-title {
            color: rgba(255,255,255,0.6);
            font-size: 11px;
            margin: 30px 0 15px;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--archive-sidebar-text);
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 6px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--archive-primary);
            color: var(--archive-secondary);
        }

        .notification-badge {
            background: #dc3545;
            color: white;
            min-width: 22px;
            height: 22px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
            padding: 0 6px;
        }

        .logout-form {
            margin-top: 25px;
        }

        .logout-form button {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--archive-primary);
            background: transparent;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout-form button:hover {
            background: var(--archive-primary);
            color: var(--archive-secondary);
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
            color: var(--archive-text);
        }

        .page-description {
            color: var(--archive-muted);
            margin-top: 7px;
            font-size: 14px;
        }

        .admin-info {
            color: var(--archive-muted);
            font-size: 14px;
        }

        /* ALERTS */

        .alert {
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-size: 14px;
        }

        .alert-success {
            background: #d9f2e2;
            color: #155724;
        }

        .alert-danger {
            background: #fdeaea;
            color: #842029;
        }

        /* CONTENT CARD */

        .content-card {
            background: var(--archive-card);
            border: 1px solid var(--archive-border);
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .card-header {
            padding: 22px;
            border-bottom: 1px solid var(--archive-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .card-header h2 {
            color: var(--archive-text);
            font-size: 18px;
        }

        /* BUTTONS */

        .btn {
            display: inline-block;
            border: none;
            padding: 10px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-gold {
            background: var(--archive-primary);
            color: var(--archive-secondary);
        }

        .btn-gold:hover {
            background: var(--archive-hover);
        }

        .btn-blue {
            background: var(--archive-secondary);
            color: white;
        }

        .btn-blue:hover {
            background: var(--archive-hover);
            color: var(--archive-secondary);
        }

        .btn-success {
            background: #e8f5ed;
            color: #198754;
        }

        .btn-danger {
            background: #fdeaea;
            color: #dc3545;
        }

        .btn-outline {
            background: white;
            color: var(--archive-text);
            border: 1px solid var(--archive-border);
        }

        /* TABLE */

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: var(--archive-background);
            color: var(--archive-text);
            text-align: left;
            font-size: 12px;
            padding: 15px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid var(--archive-border);
            font-size: 13px;
            color: var(--archive-text);
        }

        tbody tr:hover {
            background: rgba(127,127,127,0.05);
        }

        /* MESSAGE STATUS */

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-read {
            background: #d9f2e2;
            color: #198754;
        }

        .status-new {
            background: #fff0c2;
            color: #856404;
        }

        /* ACTIONS */

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        /* EMPTY STATE */

        .empty-state {
            text-align: center;
            padding: 65px 20px;
        }

        .empty-state h3 {
            color: var(--archive-text);
            margin: 15px 0 8px;
        }

        .empty-state p {
            color: var(--archive-muted);
            font-size: 14px;
        }

        /* PAGINATION */

        .pagination {
            padding: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination a {
            color: var(--archive-primary);
        }

        /* FOOTER */

        .footer {
            margin-top: 40px;
            text-align: center;
            color: var(--archive-footer);
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 1000px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .topbar h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">

        @if($settings?->logo)
            <img
                src="{{ asset('storage/' . $settings->logo) }}"
                alt="{{ $siteName }} Logo"
                class="brand-logo"
            >
        @else
            <div class="brand-initials">{{ $logoInitials }}</div>
        @endif

        <h2>{{ $siteName }}</h2>
        <p>{{ $siteTagline }}</p>

    </div>

    <p class="menu-title">MAIN MENU</p>

    <nav class="menu">

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>

        <a href="{{ route('admin.branding') }}">Website Branding</a>

        <a href="{{ route('admin.settings') }}">Website Color Settings</a>

        <a href="{{ route('admin.divisions.index') }}">Engineering Divisions</a>

        <a href="{{ route('admin.projects.index') }}">Projects</a>

        <a href="{{ route('admin.blogs.index') }}">Blogs</a>

        <a href="{{ route('admin.videos.index') }}">Videos</a>

        <a href="{{ route('admin.contact-messages.index') }}" class="active">
            <span>Contact Messages</span>

            @if($unreadMessages > 0)
                <span class="notification-badge">
                    {{ $unreadMessages > 99 ? '99+' : $unreadMessages }}
                </span>
            @endif
        </a>

    </nav>

    <form
        class="logout-form"
        method="POST"
        action="{{ route('admin.logout') }}"
    >
        @csrf

        <button type="submit">Sign Out</button>
    </form>

</aside>


<main class="main">

    <header class="topbar">

        <div>
            <h1>Archived Messages</h1>

            <p class="page-description">
                View and restore previously archived contact messages.
            </p>
        </div>

        <div class="admin-info">
            Welcome, {{ auth()->user()->name }}
        </div>

    </header>


    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif


    <section class="content-card">

        <div class="card-header">

            <h2>Archived Messages</h2>

            <a
                href="{{ route('admin.contact-messages.index') }}"
                class="btn btn-gold"
            >
                Back to Inbox
            </a>

        </div>


        @if($messages->count() > 0)

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Archived Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($messages as $message)

                            <tr>

                                <td>
                                    @if($message->is_read)
                                        <span class="status status-read">
                                            Read
                                        </span>
                                    @else
                                        <span class="status status-new">
                                            Unread
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $message->name }}</td>

                                <td>{{ $message->email }}</td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit($message->subject, 35) }}
                                </td>

                                <td>
                                    {{ $message->updated_at->format('d M Y') }}
                                    <br>
                                    <small>
                                        {{ $message->updated_at->format('h:i A') }}
                                    </small>
                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="{{ route('admin.contact-messages.show', $message->id) }}"
                                            class="btn btn-blue"
                                        >
                                            View
                                        </a>


                                        <form
                                            action="{{ route('admin.contact-messages.restore', $message->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Restore this message to inbox?');"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="btn btn-success"
                                            >
                                                Restore
                                            </button>
                                        </form>


                                        <form
                                            action="{{ route('admin.contact-messages.destroy', $message->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Permanently delete this message?');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger"
                                            >
                                                Delete
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            <div class="pagination">
                {{ $messages->links() }}
            </div>

        @else

            <div class="empty-state">

                <div style="font-size:55px;">🗂️</div>

                <h3>No Archived Messages</h3>

                <p>
                    Messages you archive from your inbox will appear here.
                </p>

            </div>

        @endif

    </section>


    <div class="footer">
        © {{ date('Y') }} {{ $siteName }}. All Rights Reserved.
    </div>

</main>

</body>
</html>
