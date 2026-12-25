
@php
    $settings = \App\Models\WebsiteSetting::first();

    $siteName = $settings?->site_name ?: 'LT ERA ENGINEERING GROUP';
    $siteTagline = $settings?->tagline ?: 'ENGINEERING GROUP';
    $logoInitials = strtoupper(substr($siteName, 0, 2));

    $unreadMessages = \App\Models\ContactMessage::where('is_read', false)
        ->where('is_archived', false)
        ->count();

    $totalMessages = \App\Models\ContactMessage::where('is_archived', false)->count();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Messages | {{ $siteName }}</title>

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

        .brand-logo {
            width: 65px;
            height: 65px;
            object-fit: contain;
            display: block;
            margin: 0 auto 12px;
        }

        .brand-initials {
            width: 65px;
            height: 65px;
            border: 2px solid #c6a15b;
            color: #c6a15b;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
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
            gap: 8px;
        }

        .menu a:hover,
        .menu a.active {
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

        .admin-info {
            color: #64748b;
            font-size: 14px;
        }

        .page-description {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            border-left: 4px solid #c6a15b;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-card p {
            color: #07182e;
            font-size: 28px;
            font-weight: bold;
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

        .btn-gold:hover {
            background: #b18b45;
        }

        .btn-blue {
            background: #07182e;
            color: white;
        }

        .btn-outline {
            background: white;
            color: #07182e;
            border: 1px solid #cbd5e1;
        }

        .btn-success {
            color: #198754;
            background: #e8f5ed;
        }

        .btn-warning {
            color: #856404;
            background: #fff3cd;
        }

        .btn-danger {
            color: #dc3545;
            background: #fdeaea;
        }

        .btn-secondary {
            color: #475569;
            background: #e9edf2;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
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

        tr.unread {
            background: #f0f5fc;
            font-weight: 600;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-new {
            background: #fff0c2;
            color: #856404;
        }

        .status-read {
            background: #d9f2e2;
            color: #198754;
        }

        .email-link {
            color: #193b5d;
            text-decoration: none;
        }

        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .actions form {
            display: inline;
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

        @media(max-width: 1000px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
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

            .stats {
                grid-template-columns: 1fr;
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

        <a href="{{ route('admin.dashboard') }}">
            Dashboard
        </a>

        <a href="{{ route('admin.branding') }}">
            Website Branding
        </a>

        <a href="{{ route('admin.settings') }}">
            Website Color Settings
        </a>

        <a href="{{ route('admin.divisions.index') }}">
            Engineering Divisions
        </a>

        <a href="{{ route('admin.projects.index') }}">
            Projects
        </a>

        <a href="{{ route('admin.blogs.index') }}">
            Blogs
        </a>

        <a href="{{ route('admin.videos.index') }}">
            Videos
        </a>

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
            <h1>Contact Messages</h1>
            <p class="page-description">
                Manage messages received from your website visitors.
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


    {{-- STATISTICS --}}

    <section class="stats">

        <div class="stat-card">
            <h3>Total Inbox Messages</h3>
            <p>{{ $totalMessages }}</p>
        </div>

        <div class="stat-card">
            <h3>Unread Messages</h3>
            <p>{{ $unreadMessages }}</p>
        </div>

        <div class="stat-card">
            <h3>Read Messages</h3>
            <p>{{ max(0, $totalMessages - $unreadMessages) }}</p>
        </div>

    </section>


    {{-- INBOX --}}

    <section class="content-card">

        <div class="card-header">

            <h2>Inbox Messages</h2>

            <a href="{{ route('admin.contact-messages.archived') }}"
               class="btn btn-gold">
                Archived Messages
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
                            <th>Phone</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($messages as $message)

                            <tr class="{{ !$message->is_read ? 'unread' : '' }}">

                                <td>
                                    @if($message->is_read)
                                        <span class="status status-read">Read</span>
                                    @else
                                        <span class="status status-new">New</span>
                                    @endif
                                </td>

                                <td>{{ $message->name }}</td>

                                <td>
                                    <a class="email-link"
                                       href="mailto:{{ $message->email }}">
                                        {{ $message->email }}
                                    </a>
                                </td>

                                <td>{{ $message->phone ?: 'N/A' }}</td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit($message->subject, 30) }}
                                </td>

                                <td>
                                    {{ $message->created_at->format('d M Y') }}
                                    <br>
                                    <small>{{ $message->created_at->format('h:i A') }}</small>
                                </td>

                                <td>

                                    <div class="actions">

                                        {{-- VIEW --}}
                                        <a href="{{ route('admin.contact-messages.show', $message->id) }}"
                                           class="btn btn-blue"
                                           title="View">
                                            View
                                        </a>

                                        {{-- READ / UNREAD --}}
                                        @if($message->is_read)

                                            <form action="{{ route('admin.contact-messages.unread', $message->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button class="btn btn-warning"
                                                        type="submit">
                                                    Unread
                                                </button>
                                            </form>

                                        @else

                                            <form action="{{ route('admin.contact-messages.read', $message->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button class="btn btn-success"
                                                        type="submit">
                                                    Read
                                                </button>
                                            </form>

                                        @endif

                                        {{-- ARCHIVE --}}
                                        <form action="{{ route('admin.contact-messages.archive', $message->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Archive this message?');">
                                            @csrf
                                            @method('PATCH')

                                            <button class="btn btn-secondary"
                                                    type="submit">
                                                Archive
                                            </button>
                                        </form>

                                        {{-- DELETE --}}
                                        <form action="{{ route('admin.contact-messages.destroy', $message->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Permanently delete this message?');">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-danger"
                                                    type="submit">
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
                <div style="font-size:55px;">✉</div>

                <h3>No Messages Yet</h3>

                <p>
                    Messages submitted through the Contact Us form
                    will appear here.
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
