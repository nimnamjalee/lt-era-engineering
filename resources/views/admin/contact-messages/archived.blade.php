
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

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f5f8;
            color: #172b43;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #07182e;
            padding: 30px 20px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #34465d;
        }

        .brand-logo, .brand-initials {
            width: 65px;
            height: 65px;
            margin: 0 auto 12px;
        }

        .brand-logo {
            object-fit: contain;
            display: block;
        }

        .brand-initials {
            border: 2px solid #c6a15b;
            color: #c6a15b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }

        .brand h2 {
            color: #c6a15b;
            font-size: 17px;
            letter-spacing: 1px;
            overflow-wrap: anywhere;
        }

        .brand p {
            color: #c6a15b;
            font-size: 10px;
            letter-spacing: 2px;
            margin-top: 7px;
        }

        .menu-title {
            color: #9caec2;
            font-size: 11px;
            margin: 30px 0 15px;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #d4dce7;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 6px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .menu a:hover, .menu a.active {
            background: #c6a15b;
            color: #07182e;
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
            border: 1px solid #c6a15b;
            background: transparent;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .logout-form button:hover {
            background: #c6a15b;
            color: #07182e;
        }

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
            color: #07182e;
        }

        .page-description {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
        }

        .admin-info {
            color: #64748b;
            font-size: 14px;
        }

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

        .content-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .card-header {
            padding: 22px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .card-header h2 {
            color: #07182e;
            font-size: 18px;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 10px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-gold {
            background: #c6a15b;
            color: #07182e;
        }

        .btn-blue {
            background: #07182e;
            color: white;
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
            color: #07182e;
            border: 1px solid #cbd5e1;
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
            background: #f8fafc;
            color: #475569;
            text-align: left;
            font-size: 12px;
            padding: 15px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
            color: #334155;
        }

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

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .empty-state {
            text-align: center;
            padding: 65px 20px;
        }

        .empty-state h3 {
            color: #07182e;
            margin: 15px 0 8px;
        }

        .empty-state p {
            color: #64748b;
            font-size: 14px;
        }

        .pagination {
            padding: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            color: #8491a2;
            font-size: 12px;
        }

        @media(max-width: 1000px) {
            .sidebar { width: 200px; }
            .main { margin-left: 200px; }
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
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">

        @if($settings?->logo)
            <img src="{{ asset('storage/' . $settings->logo) }}"
                 alt="{{ $siteName }} Logo"
                 class="brand-logo">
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

    <form class="logout-form"
          method="POST"
          action="{{ route('admin.logout') }}">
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
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <section class="content-card">

        <div class="card-header">
            <h2>Archived Messages</h2>

            <a href="{{ route('admin.contact-messages.index') }}"
               class="btn btn-gold">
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
                                        <span class="status status-read">Read</span>
                                    @else
                                        <span class="status status-new">Unread</span>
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
                                    <small>{{ $message->updated_at->format('h:i A') }}</small>
                                </td>

                                <td>
                                    <div class="actions">

                                        <a href="{{ route('admin.contact-messages.show', $message->id) }}"
                                           class="btn btn-blue">
                                            View
                                        </a>

                                        <form action="{{ route('admin.contact-messages.restore', $message->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Restore this message to inbox?');">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn btn-success">
                                                Restore
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.contact-messages.destroy', $message->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Permanently delete this message?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger">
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
