
@php
    $siteName = $settings?->site_name ?: 'LT ERA ENGINEERING GROUP';
    $siteTagline = $settings?->tagline ?: 'ENGINEERING GROUP';
    $logoInitials = strtoupper(substr($siteName, 0, 2));
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | {{ $siteName }}</title>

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
            border-radius: 5px;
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
            overflow-wrap: anywhere;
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
            transition: 0.3s;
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

        .menu a.active .notification-badge,
        .menu a:hover .notification-badge {
            background: #07182e;
            color: #fff;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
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

        .welcome {
            background: linear-gradient(120deg, #07182e, #193b5d);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .welcome h2 {
            color: #c6a15b;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #d3dce7;
            font-size: 14px;
        }

        .notification-alert {
            background: #fff;
            border-left: 5px solid #c6a15b;
            padding: 18px 22px;
            margin-bottom: 25px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .notification-alert h3 {
            color: #07182e;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .notification-alert p {
            color: #64748b;
            font-size: 13px;
        }

        .notification-alert a {
            background: #07182e;
            color: white;
            padding: 11px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
        }

        .notification-alert a:hover {
            background: #c6a15b;
            color: #07182e;
        }

        .section-title {
            margin-bottom: 20px;
            font-size: 19px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            display: block;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            border-left: 4px solid #c6a15b;
            text-decoration: none;
            transition: 0.3s;
        }

        .card h3 {
            font-size: 15px;
            color: #64748b;
            margin-bottom: 15px;
        }

        .card p {
            color: #07182e;
            font-size: 16px;
            font-weight: bold;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .message-card {
            border-left-color: #193b5d;
        }

        .message-number {
            font-size: 28px !important;
            color: #07182e !important;
            margin-bottom: 5px;
        }

        .quick-actions {
            margin-top: 35px;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .action {
            display: block;
            background: white;
            padding: 20px;
            border-radius: 8px;
            color: #07182e;
            border: 1px solid #e5e7eb;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
        }

        .action span {
            display: block;
            color: #b18b45;
            margin-bottom: 10px;
            font-size: 23px;
        }

        .action:hover {
            transform: translateY(-4px);
            border-color: #c6a15b;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .coming-soon {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .logout-form {
            margin-top: 25px;
        }

        .logout-form button {
            width: 100%;
            padding: 12px;
            border: 1px solid #c6a15b;
            background: transparent;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-form button:hover {
            background: #c6a15b;
            color: #07182e;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            color: #8491a2;
            font-size: 12px;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }

            .cards,
            .action-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .cards,
            .action-grid {
                grid-template-columns: 1fr;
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
                class="brand-logo">
        @else
            <div class="brand-initials">
                {{ $logoInitials }}
            </div>
        @endif

        <h2>{{ $siteName }}</h2>
        <p>{{ $siteTagline }}</p>

    </div>

    <p class="menu-title">MAIN MENU</p>

    <nav class="menu">

        <a href="{{ route('admin.dashboard') }}" class="active">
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

        <a href="{{ route('admin.services') }}">
            Services
        </a>

        <a href="{{ route('admin.projects.index') }}">
            Projects
        </a>

        {{-- EMPLOYEES CONNECTED TO CAREERS --}}
        <a href="{{ route('admin.careers.index') }}">
            Employees
        </a>

        <a href="{{ route('admin.blogs.index') }}">
            Blogs
        </a>

        <a href="{{ route('admin.videos.index') }}">
            Videos
        </a>

        <a href="#" class="coming-soon" onclick="return false;">
            Media Library
        </a>

        <a href="{{ route('admin.contact-messages.index') }}">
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

        <button type="submit">
            Sign Out
        </button>

    </form>

</aside>


<main class="main">

    <header class="topbar">

        <h1>Dashboard Overview</h1>

        <div class="admin-info">
            Welcome, {{ auth()->user()->name }}
        </div>

    </header>


    <section class="welcome">

        <h2>Welcome to {{ $siteName }} Admin Panel</h2>

        <p>
            {{ $siteTagline }} -
            Manage your company's website
            from one central dashboard.
        </p>

    </section>


    {{-- NEW MESSAGE NOTIFICATION --}}

    @if($unreadMessages > 0)

        <div class="notification-alert">

            <div>
                <h3>
                    🔔 You have {{ $unreadMessages }} unread message(s)!
                </h3>

                <p>
                    New messages have been received through your Contact Us form.
                </p>
            </div>

            <a href="{{ route('admin.contact-messages.index') }}">
                View Messages →
            </a>

        </div>

    @endif


    {{-- CONTACT MESSAGE STATISTICS --}}

    <h2 class="section-title">
        Contact Message Overview
    </h2>

    <section class="cards">

        <a href="{{ route('admin.contact-messages.index') }}"
           class="card message-card">

            <h3>Total Inbox Messages</h3>

            <p class="message-number">
                {{ $totalMessages }}
            </p>

            <p>View All Messages →</p>

        </a>

        <a href="{{ route('admin.contact-messages.index') }}"
           class="card message-card">

            <h3>Unread Messages</h3>

            <p class="message-number">
                {{ $unreadMessages }}
            </p>

            <p>Check New Messages →</p>

        </a>

        <a href="{{ route('admin.contact-messages.archived') }}"
           class="card message-card">

            <h3>Archived Messages</h3>

            <p class="message-number">
                {{ $archivedMessages }}
            </p>

            <p>View Archived Messages →</p>

        </a>

    </section>


    {{-- WEBSITE MANAGEMENT --}}

    <h2 class="section-title" style="margin-top:35px;">
        Website Management
    </h2>

    <section class="cards">

        <a href="{{ route('admin.projects.index') }}" class="card">
            <h3>Engineering Projects</h3>
            <p>Manage Projects →</p>
        </a>

        <a href="{{ route('admin.divisions.index') }}" class="card">
            <h3>Engineering Divisions</h3>
            <p>Manage Categories & Details →</p>
        </a>

        <a href="{{ route('admin.services') }}" class="card">
            <h3>Why Choose Us Section</h3>
            <p>Manage Services →</p>
        </a>

        {{-- EMPLOYEES / CAREERS CARD --}}

        <a href="{{ route('admin.careers.index') }}" class="card">
            <h3>Our Employees</h3>
            <p>Manage Team & Careers →</p>
        </a>

        <a href="{{ route('admin.blogs.index') }}" class="card">
            <h3>Blog Articles</h3>
            <p>Manage Blogs →</p>
        </a>

        <a href="{{ route('admin.videos.index') }}" class="card">
            <h3>Video Gallery</h3>
            <p>Manage Videos →</p>
        </a>

        <div class="card">
            <h3>Media Library</h3>
            <p>Manage Images</p>
        </div>

        <a href="{{ route('admin.branding') }}" class="card">
            <h3>Website Branding</h3>
            <p>Manage Logo & Name →</p>
        </a>

        <a href="{{ route('admin.settings') }}" class="card">
            <h3>Website Color Settings</h3>
            <p>Manage Website Colors →</p>
        </a>

    </section>


    {{-- QUICK ACTIONS --}}

    <section class="quick-actions">

        <h2 class="section-title">
            Quick Actions
        </h2>

        <div class="action-grid">

            <a href="{{ route('admin.projects.create') }}" class="action">
                <span>＋</span>
                Add New Project
            </a>

            <a href="{{ route('admin.divisions.create') }}" class="action">
                <span>＋</span>
                Add Engineering Division
            </a>

            <a href="{{ route('admin.blogs.create') }}" class="action">
                <span>＋</span>
                Write New Blog
            </a>

            <a href="{{ route('admin.videos.create') }}" class="action">
                <span>＋</span>
                Upload New Video
            </a>

            <a href="{{ route('admin.services') }}" class="action">
                <span>⚙</span>
                Edit Why Choose Us Section
            </a>

            {{-- EMPLOYEE MANAGEMENT CONNECTED TO CAREERS --}}

            <a href="{{ route('admin.careers.index') }}" class="action">
                <span>＋</span>
                Manage Employees & Careers
            </a>

            <a href="#" class="action coming-soon" onclick="return false;">
                <span>＋</span>
                Upload Images
            </a>

            <a href="{{ route('admin.branding') }}" class="action">
                <span>⚙</span>
                Edit Website Branding
            </a>

            <a href="{{ route('admin.settings') }}" class="action">
                <span>⚙</span>
                Edit Website Colors
            </a>

            <a href="{{ route('admin.contact-messages.index') }}" class="action">
                <span>✉</span>
                Open Contact Messages
            </a>

            <a href="{{ route('admin.contact-messages.archived') }}" class="action">
                <span>▣</span>
                View Archived Messages
            </a>

        </div>

    </section>


    <div class="footer">
        © {{ date('Y') }} {{ $siteName }}.
        All Rights Reserved.
    </div>

</main>

</body>
</html>
