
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

    <title>View Message | {{ $siteName }}</title>

    @include('partials.website-colors')

    <style>
        :root {
            --message-background: var(--site-background-color, #F3F5F8);
            --message-header: var(--site-header-color, #07182E);
            --message-footer: var(--site-footer-color, #04101F);
            --message-primary: var(--site-primary-button-color, #C6A15B);
            --message-secondary: var(--site-secondary-button-color, #07182E);
            --message-text: var(--site-text-color, #10243C);
            --message-hover: var(--site-hover-color, #D8B875);

            --message-muted: #64748B;
            --message-card: #FFFFFF;
            --message-border: #E5E7EB;
            --message-detail-background: #F8FAFC;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: var(--message-background);
            color: var(--message-text);
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: var(--message-header);
            padding: 30px 20px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.18);
        }

        .brand-logo,
        .brand-initials {
            width: 65px;
            height: 65px;
            margin: 0 auto 12px;
        }

        .brand-logo {
            object-fit: contain;
        }

        .brand-initials {
            border: 2px solid var(--message-primary);
            color: var(--message-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }

        .brand h2 {
            color: var(--message-primary);
            font-size: 17px;
            letter-spacing: 1px;
            overflow-wrap: anywhere;
        }

        .brand p {
            color: var(--message-primary);
            font-size: 10px;
            letter-spacing: 2px;
            margin-top: 7px;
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
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--message-primary);
            color: var(--message-secondary);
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
            color: var(--message-header);
            font-size: 25px;
        }

        .admin-info {
            color: var(--message-muted);
            font-size: 14px;
        }

        /* CONTENT CARD */

        .content-card {
            background: var(--message-card);
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .card-header {
            padding: 22px;
            border-bottom: 1px solid var(--message-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .card-header h2 {
            color: var(--message-header);
            font-size: 19px;
        }

        .message-body {
            padding: 30px;
        }

        /* MESSAGE DETAILS */

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
            margin-bottom: 30px;
        }

        .detail {
            padding: 18px;
            background: var(--message-detail-background);
            border-left: 3px solid var(--message-primary);
            border-radius: 5px;
        }

        .detail label {
            display: block;
            color: var(--message-muted);
            font-size: 12px;
            margin-bottom: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .detail p {
            color: var(--message-text);
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .detail a {
            color: var(--message-primary);
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .detail a:hover {
            color: var(--message-hover);
            text-decoration: underline;
        }

        /* MESSAGE CONTENT */

        .message-content {
            background: var(--message-detail-background);
            border: 1px solid var(--message-border);
            padding: 25px;
            border-radius: 8px;
            margin-top: 12px;
        }

        .message-content p {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            line-height: 1.8;
            color: var(--message-text);
            font-size: 15px;
        }

        .section-heading {
            color: var(--message-header);
            font-size: 17px;
            margin-bottom: 12px;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .read {
            background: #D9F2E2;
            color: #198754;
        }

        .unread {
            background: #FFF0C2;
            color: #856404;
        }

        /* ACTION BUTTONS */

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 28px;
        }

        .buttons form {
            display: inline;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-blue {
            background: var(--message-secondary);
            color: white;
        }

        .btn-blue:hover {
            background: var(--message-hover);
            color: var(--message-secondary);
        }

        .btn-gold {
            background: var(--message-primary);
            color: var(--message-secondary);
        }

        .btn-gold:hover {
            background: var(--message-hover);
        }

        /* STATUS BUTTONS */

        .btn-success {
            background: #D9F2E2;
            color: #198754;
        }

        .btn-warning {
            background: #FFF0C2;
            color: #856404;
        }

        .btn-danger {
            background: #FDEAEA;
            color: #DC3545;
        }

        /* LOGOUT */

        .logout-form {
            margin-top: 25px;
        }

        .logout-form button {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--message-primary);
            background: transparent;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout-form button:hover {
            background: var(--message-primary);
            color: var(--message-secondary);
        }

        /* FOOTER */

        .footer {
            margin-top: 40px;
            text-align: center;
            color: var(--message-muted);
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .message-body {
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

        <h1>Message Details</h1>

        <div class="admin-info">
            Welcome, {{ auth()->user()->name }}
        </div>

    </header>

    <section class="content-card">

        <div class="card-header">

            <h2>Contact Message</h2>

            <span class="status {{ $contactMessage->is_read ? 'read' : 'unread' }}">
                {{ $contactMessage->is_read ? 'Read' : 'Unread' }}
            </span>

        </div>

        <div class="message-body">

            <div class="details-grid">

                <div class="detail">
                    <label>Customer Name</label>
                    <p>{{ $contactMessage->name }}</p>
                </div>

                <div class="detail">
                    <label>Email Address</label>
                    <p>
                        <a href="mailto:{{ $contactMessage->email }}">
                            {{ $contactMessage->email }}
                        </a>
                    </p>
                </div>

                <div class="detail">
                    <label>Phone Number</label>
                    <p>{{ $contactMessage->phone ?: 'Not Provided' }}</p>
                </div>

                <div class="detail">
                    <label>Subject</label>
                    <p>{{ $contactMessage->subject }}</p>
                </div>

                <div class="detail">
                    <label>Date Received</label>
                    <p>{{ $contactMessage->created_at->format('d F Y - h:i A') }}</p>
                </div>

                <div class="detail">
                    <label>Read Status</label>
                    <p>
                        {{ $contactMessage->is_read ? 'Read' : 'Unread' }}
                    </p>
                </div>

            </div>

            <h3 class="section-heading">Message Content</h3>

            <div class="message-content">
                <p>{{ $contactMessage->message }}</p>
            </div>

            <div class="buttons">

                <a href="{{ route('admin.contact-messages.index') }}"
                   class="btn btn-blue">
                    ← Back to Inbox
                </a>

                <a href="mailto:{{ $contactMessage->email }}?subject={{ urlencode('Re: ' . $contactMessage->subject) }}"
                   class="btn btn-gold">
                    Reply by Email
                </a>

                @if($contactMessage->is_read)

                    <form action="{{ route('admin.contact-messages.unread', $contactMessage->id) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-warning">
                            Mark as Unread
                        </button>
                    </form>

                @else

                    <form action="{{ route('admin.contact-messages.read', $contactMessage->id) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-success">
                            Mark as Read
                        </button>
                    </form>

                @endif

                @if(!$contactMessage->is_archived)

                    <form action="{{ route('admin.contact-messages.archive', $contactMessage->id) }}"
                          method="POST"
                          onsubmit="return confirm('Archive this message?');">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-warning">
                            Archive Message
                        </button>
                    </form>

                @else

                    <form action="{{ route('admin.contact-messages.restore', $contactMessage->id) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-success">
                            Restore Message
                        </button>
                    </form>

                @endif

                <form action="{{ route('admin.contact-messages.destroy', $contactMessage->id) }}"
                      method="POST"
                      onsubmit="return confirm('Permanently delete this message?');">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete Message
                    </button>
                </form>

            </div>

        </div>

    </section>

    <div class="footer">
        © {{ date('Y') }} {{ $siteName }}. All Rights Reserved.
    </div>

</main>

</body>
</html>
