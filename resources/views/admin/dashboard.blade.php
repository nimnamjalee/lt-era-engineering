
@php
    $settings = $settings ?? \App\Models\WebsiteSetting::first();

    $siteName = $settings?->site_name ?: 'LT ERA ENGINEERING GROUP';
    $siteTagline = $settings?->tagline ?: 'ENGINEERING GROUP';
    $logoInitials = strtoupper(substr($siteName, 0, 2));

    $totalVisitors = $totalVisitors ?? 0;
    $totalPageViews = $totalPageViews ?? 0;
    $todayVisitors = $todayVisitors ?? 0;
    $monthlyVisitors = $monthlyVisitors ?? 0;
    $todayPageViews = $todayPageViews ?? 0;

    $visitorChart = $visitorChart ?? collect();
    $monthlyVisitorChart = $monthlyVisitorChart ?? collect();
    $thisYearMonthlyChart = $thisYearMonthlyChart ?? collect();
    $popularPages = $popularPages ?? collect();

    $maxVisitors = $visitorChart->max('visitors') ?: 1;
    $maxMonthlyViews = $monthlyVisitorChart->max('views') ?: 1;
    $maxYearlyViews = $thisYearMonthlyChart->max('views') ?: 1;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | {{ $siteName }}</title>

    @include('partials.website-colors')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --dashboard-background: var(--site-background-color, #F3F5F8);
            --dashboard-header: var(--site-header-color, #07182E);
            --dashboard-footer: var(--site-footer-color, #04101F);
            --dashboard-primary: var(--site-primary-button-color, #C6A15B);
            --dashboard-secondary: var(--site-secondary-button-color, #07182E);
            --dashboard-text: var(--site-text-color, #10243C);
            --dashboard-hover: var(--site-hover-color, #D8B875);
            --dashboard-muted: #64748B;
            --dashboard-card: #FFFFFF;
            --dashboard-border: #E5E7EB;
        }

        body {
            background: var(--dashboard-background);
            color: var(--dashboard-text);
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: var(--dashboard-header);
            padding: 30px 20px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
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
            border: 2px solid var(--dashboard-primary);
            color: var(--dashboard-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 24px;
            font-weight: bold;
        }

        .brand h2 {
            color: var(--dashboard-primary);
            font-size: 17px;
            letter-spacing: 1px;
            overflow-wrap: anywhere;
        }

        .brand p {
            color: var(--dashboard-primary);
            font-size: 10px;
            letter-spacing: 2px;
            margin-top: 7px;
            overflow-wrap: anywhere;
        }

        .menu-title {
            color: #9CAEC2;
            font-size: 11px;
            margin: 30px 0 15px;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #D4DCE7;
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
            background: var(--dashboard-primary);
            color: var(--dashboard-secondary);
        }

        .notification-badge {
            background: #DC3545;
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
            background: var(--dashboard-secondary);
            color: #fff;
        }

        /* MAIN */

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
            color: var(--dashboard-text);
        }

        .admin-info {
            color: var(--dashboard-muted);
            font-size: 14px;
        }

        /* WELCOME */

        .welcome {
            background: linear-gradient(
                120deg,
                var(--dashboard-header),
                var(--dashboard-secondary)
            );
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .welcome h2 {
            color: var(--dashboard-primary);
            margin-bottom: 10px;
        }

        .welcome p {
            color: #D3DCE7;
            font-size: 14px;
        }

        /* NOTIFICATION */

        .notification-alert {
            background: var(--dashboard-card);
            border-left: 5px solid var(--dashboard-primary);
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
            color: var(--dashboard-text);
            font-size: 16px;
            margin-bottom: 5px;
        }

        .notification-alert p {
            color: var(--dashboard-muted);
            font-size: 13px;
        }

        .notification-alert a {
            background: var(--dashboard-secondary);
            color: white;
            padding: 11px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }

        .notification-alert a:hover {
            background: var(--dashboard-hover);
            color: var(--dashboard-header);
        }

        /* SECTION TITLES */

        .section-title {
            margin-bottom: 20px;
            font-size: 19px;
            color: var(--dashboard-text);
        }

        /* STATISTIC CARDS */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            display: block;
            background: var(--dashboard-card);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            border-left: 4px solid var(--dashboard-primary);
            text-decoration: none;
            transition: 0.3s;
        }

        .card h3 {
            font-size: 15px;
            color: var(--dashboard-muted);
            margin-bottom: 15px;
        }

        .card p {
            color: var(--dashboard-text);
            font-size: 16px;
            font-weight: bold;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .message-card {
            border-left-color: var(--dashboard-secondary);
        }

        .message-number {
            font-size: 28px !important;
            color: var(--dashboard-text) !important;
            margin-bottom: 5px;
        }

        /* VISITOR ANALYTICS */

        .analytics-section {
            margin-top: 35px;
        }

        .analytics-description {
            color: var(--dashboard-muted);
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 20px;
        }

        .visitor-card {
            border-left-color: #278A9B;
        }

        .visitor-card .message-number {
            color: #278A9B !important;
        }

        .analytics-panels {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            margin-top: 25px;
        }

        .analytics-panel {
            background: var(--dashboard-card);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            min-width: 0;
        }

        .analytics-panel h3 {
            font-size: 16px;
            margin-bottom: 8px;
            color: var(--dashboard-text);
        }

        .panel-description {
            color: var(--dashboard-muted);
            font-size: 12px;
            margin-bottom: 25px;
        }

        /* LAST 7 DAYS VISITOR CHART */

        .chart {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 12px;
            height: 210px;
            padding: 15px 5px 0;
            border-bottom: 1px solid var(--dashboard-border);
        }

        .chart-column {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            height: 100%;
            min-width: 0;
        }

        .chart-number {
            font-size: 12px;
            color: var(--dashboard-muted);
            margin-bottom: 7px;
        }

        .chart-bar {
            width: 100%;
            max-width: 42px;
            min-height: 3px;
            background: var(--dashboard-primary);
            border-radius: 5px 5px 0 0;
            transition: 0.3s;
        }

        .chart-bar:hover {
            background: var(--dashboard-hover);
        }

        .chart-date {
            font-size: 11px;
            color: var(--dashboard-muted);
            margin-top: 10px;
            white-space: nowrap;
        }

        .empty-chart {
            width: 100%;
            text-align: center;
            color: var(--dashboard-muted);
            font-size: 13px;
            align-self: center;
        }

        /* POPULAR PAGES */

        .popular-list {
            list-style: none;
        }

        .popular-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid var(--dashboard-border);
            font-size: 13px;
        }

        .popular-list li:last-child {
            border-bottom: none;
        }

        .popular-page-name {
            color: var(--dashboard-text);
            overflow-wrap: anywhere;
        }

        .popular-page-views {
            color: var(--dashboard-primary);
            font-weight: bold;
            white-space: nowrap;
        }

        .empty-pages {
            color: var(--dashboard-muted);
            font-size: 13px;
            padding: 15px 0;
        }

        /* MONTHLY ANALYTICS */

        .monthly-analytics {
            margin-top: 25px;
        }

        .monthly-chart-wrapper {
            width: 100%;
            overflow-x: auto;
            padding-bottom: 10px;
        }

        .monthly-chart {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            min-width: 650px;
            height: 250px;
            padding: 15px 10px 0;
            border-bottom: 1px solid var(--dashboard-border);
        }

        .monthly-column {
            flex: 1;
            height: 100%;
            min-width: 35px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
        }

        .monthly-number {
            font-size: 11px;
            color: var(--dashboard-muted);
            margin-bottom: 7px;
        }

        .monthly-bar {
            width: 100%;
            max-width: 42px;
            background: #278A9B;
            border-radius: 5px 5px 0 0;
            min-height: 0;
            transition: 0.3s;
        }

        .monthly-bar:hover {
            background: var(--dashboard-primary);
        }

        .monthly-label {
            font-size: 11px;
            color: var(--dashboard-muted);
            margin-top: 10px;
            white-space: nowrap;
        }

        .monthly-summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .monthly-summary-item {
            background: var(--dashboard-background);
            padding: 15px;
            border-radius: 7px;
        }

        .monthly-summary-item span {
            display: block;
            color: var(--dashboard-muted);
            font-size: 12px;
            margin-bottom: 7px;
        }

        .monthly-summary-item strong {
            color: var(--dashboard-text);
            font-size: 21px;
        }

        /* YEARLY MONTHLY TABLE */

        .yearly-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .yearly-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        .yearly-table th {
            background: var(--dashboard-header);
            color: #fff;
            text-align: left;
            padding: 14px 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .yearly-table td {
            padding: 14px 15px;
            border-bottom: 1px solid var(--dashboard-border);
            font-size: 13px;
            color: var(--dashboard-text);
        }

        .yearly-table tr:hover td {
            background: var(--dashboard-background);
        }

        .yearly-table th:last-child,
        .yearly-table th:nth-child(2),
        .yearly-table td:last-child,
        .yearly-table td:nth-child(2) {
            text-align: right;
        }

        .yearly-visitors {
            color: #278A9B;
            font-weight: bold;
        }

        .yearly-views {
            color: var(--dashboard-primary);
            font-weight: bold;
        }

        .yearly-table tfoot td {
            background: var(--dashboard-background);
            font-weight: bold;
            border-bottom: none;
        }

        .yearly-note {
            color: var(--dashboard-muted);
            font-size: 11px;
            margin-top: 15px;
            line-height: 1.6;
        }

        /* QUICK ACTIONS */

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
            background: var(--dashboard-card);
            padding: 20px;
            border-radius: 8px;
            color: var(--dashboard-text);
            border: 1px solid var(--dashboard-border);
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
        }

        .action span {
            display: block;
            color: var(--dashboard-primary);
            margin-bottom: 10px;
            font-size: 23px;
        }

        .action:hover {
            transform: translateY(-4px);
            border-color: var(--dashboard-primary);
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        /* LOGOUT */

        .logout-form {
            margin-top: 25px;
        }

        .logout-form button {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--dashboard-primary);
            background: transparent;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .logout-form button:hover {
            background: var(--dashboard-primary);
            color: var(--dashboard-secondary);
        }

        /* FOOTER */

        .footer {
            margin-top: 40px;
            text-align: center;
            background: var(--dashboard-footer);
            color: #FFFFFF;
            font-size: 12px;
            padding: 18px;
            border-radius: 8px;
        }

        /* RESPONSIVE */

        @media(max-width: 1100px) {
            .analytics-panels {
                grid-template-columns: 1fr;
            }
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

            .chart {
                gap: 5px;
            }

            .chart-date {
                font-size: 9px;
            }

            .analytics-panel {
                padding: 18px;
            }

            .monthly-summary {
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

        <a href="{{ route('admin.account.edit') }}">
            <span>My Account</span>
            <span>⚙</span>
        </a>

        <a href="{{ route('admin.services') }}">
            Services
        </a>

        <a href="{{ route('admin.projects.index') }}">
            Projects
        </a>

        <a href="{{ route('admin.careers.index') }}">
            Careers & Vacancies
        </a>

        <a href="{{ route('admin.blogs.index') }}">
            Blogs
        </a>

        <a href="{{ route('admin.videos.index') }}">
            Videos
        </a>

        <a href="{{ route('admin.media-library') }}">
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

    {{-- VISITOR ANALYTICS --}}

    <section class="analytics-section">

        <h2 class="section-title">
            Website Visitor Analytics
        </h2>

        <p class="analytics-description">
            Website traffic statistics collected from public website visits.
        </p>

        <section class="cards">

            <div class="card visitor-card">

                <h3>Total Unique Visitors</h3>

                <p class="message-number">
                    {{ number_format($totalVisitors) }}
                </p>

                <p>All-time visitors</p>

            </div>

            <div class="card visitor-card">

                <h3>Total Page Views</h3>

                <p class="message-number">
                    {{ number_format($totalPageViews) }}
                </p>

                <p>All-time page views</p>

            </div>

            <div class="card visitor-card">

                <h3>Today's Visitors</h3>

                <p class="message-number">
                    {{ number_format($todayVisitors) }}
                </p>

                <p>{{ number_format($todayPageViews) }} page views today</p>

            </div>

            <div class="card visitor-card">

                <h3>This Month's Visitors</h3>

                <p class="message-number">
                    {{ number_format($monthlyVisitors) }}
                </p>

                <p>Unique visitors this month</p>

            </div>

        </section>

        {{-- LAST 7 DAYS AND POPULAR PAGES --}}

        <div class="analytics-panels">

            <div class="analytics-panel">

                <h3>Visitors - Last 7 Days</h3>

                <p class="panel-description">
                    Daily unique visitor count
                </p>

                <div class="chart">

                    @forelse($visitorChart as $day)

                        <div class="chart-column">

                            <span class="chart-number">
                                {{ $day['visitors'] }}
                            </span>

                            <div
                                class="chart-bar"
                                title="{{ $day['visitors'] }} visitors"
                                style="height: {{ max(3, ($day['visitors'] / $maxVisitors) * 150) }}px;">
                            </div>

                            <span class="chart-date">
                                {{ $day['date'] }}
                            </span>

                        </div>

                    @empty

                        <div class="empty-chart">
                            No visitor data available yet.
                        </div>

                    @endforelse

                </div>

            </div>

            <div class="analytics-panel">

                <h3>Most Visited Pages</h3>

                <p class="panel-description">
                    Pages with the highest number of views
                </p>

                @if($popularPages->count() > 0)

                    <ul class="popular-list">

                        @foreach($popularPages as $page)

                            <li>

                                <span class="popular-page-name">
                                    {{ $page->page }}
                                </span>

                                <span class="popular-page-views">
                                    {{ number_format($page->views) }} views
                                </span>

                            </li>

                        @endforeach

                    </ul>

                @else

                    <p class="empty-pages">
                        No page view data available yet.
                    </p>

                @endif

            </div>

        </div>

        {{-- LAST 12 MONTHS ANALYTICS --}}

        <section class="analytics-panel monthly-analytics">

            <h3>Website Analytics - Last 12 Months</h3>

            <p class="panel-description">
                Monthly page views during the last 12 calendar months.
            </p>

            <div class="monthly-chart-wrapper">

                <div class="monthly-chart">

                    @forelse($monthlyVisitorChart as $month)

                        <div class="monthly-column">

                            <span class="monthly-number">
                                {{ number_format($month['views']) }}
                            </span>

                            <div
                                class="monthly-bar"
                                title="{{ $month['month'] }}: {{ $month['views'] }} page views"
                                style="height: {{ $month['views'] > 0 ? max(3, ($month['views'] / $maxMonthlyViews) * 160) : 0 }}px;">
                            </div>

                            <span class="monthly-label">
                                {{ $month['month'] }}
                            </span>

                        </div>

                    @empty

                        <div class="empty-chart">
                            No monthly analytics available yet.
                        </div>

                    @endforelse

                </div>

            </div>

            <div class="monthly-summary">

                <div class="monthly-summary-item">

                    <span>Total Visitors Across Displayed Months</span>

                    <strong>
                        {{ number_format($monthlyVisitorChart->sum('visitors')) }}
                    </strong>

                </div>

                <div class="monthly-summary-item">

                    <span>Total Page Views Across Displayed Months</span>

                    <strong>
                        {{ number_format($monthlyVisitorChart->sum('views')) }}
                    </strong>

                </div>

            </div>

            <p class="yearly-note">
                Visitors are counted uniquely within each month.
                The same visitor may be counted again in another month.
            </p>

        </section>

        {{-- THIS YEAR MONTHLY ANALYTICS TABLE --}}

        <section class="analytics-panel monthly-analytics">

            <h3>
                {{ date('Y') }} - Monthly Website Analytics
            </h3>

            <p class="panel-description">
                Number of unique visitors and total page views for each month of this year.
            </p>

            <div class="yearly-table-wrapper">

                <table class="yearly-table">

                    <thead>

                        <tr>
                            <th>Month</th>
                            <th>Unique Visitors</th>
                            <th>Page Views</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($thisYearMonthlyChart as $month)

                            <tr>

                                <td>
                                    {{ $month['month'] }}
                                </td>

                                <td class="yearly-visitors">
                                    {{ number_format($month['visitors']) }}
                                </td>

                                <td class="yearly-views">
                                    {{ number_format($month['views']) }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" style="text-align:center;">
                                    No monthly analytics available yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    @if($thisYearMonthlyChart->count() > 0)

                        <tfoot>

                            <tr>

                                <td>
                                    Total
                                </td>

                                <td class="yearly-visitors">
                                    {{ number_format($thisYearMonthlyChart->sum('visitors')) }}
                                </td>

                                <td class="yearly-views">
                                    {{ number_format($thisYearMonthlyChart->sum('views')) }}
                                </td>

                            </tr>

                        </tfoot>

                    @endif

                </table>

            </div>

            <p class="yearly-note">
                Note: Monthly visitor totals count unique visitors separately
                for each month. A visitor who visits in multiple months is
                counted once in each of those months.
            </p>

        </section>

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

        <a href="{{ route('admin.careers.index') }}" class="card">
            <h3>Careers & Team</h3>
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

        <a href="{{ route('admin.media-library') }}" class="card">
            <h3>Media Library</h3>
            <p>Manage Uploaded Images →</p>
        </a>

        <a href="{{ route('admin.branding') }}" class="card">
            <h3>Website Branding</h3>
            <p>Manage Logo & Name →</p>
        </a>

        <a href="{{ route('admin.settings') }}" class="card">
            <h3>Website Color Settings</h3>
            <p>Manage Website Colors →</p>
        </a>

        <a href="{{ route('admin.account.edit') }}" class="card">
            <h3>Admin Account Settings</h3>
            <p>Change Username & Password →</p>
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

            <a href="{{ route('admin.careers.index') }}" class="action">
                <span>＋</span>
                Manage Careers & Vacancies
            </a>

            <a href="{{ route('admin.media-library') }}" class="action">
                <span>▧</span>
                Open Media Library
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

            <a href="{{ route('admin.account.edit') }}" class="action">
                <span>⚙</span>
                Change Username & Password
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
