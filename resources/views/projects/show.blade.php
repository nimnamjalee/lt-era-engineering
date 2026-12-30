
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

    <title>{{ $project->title }} | {{ $siteName }}</title>

    <meta name="description" content="{{ Str::limit(strip_tags($project->description ?? ''), 160) }}">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @include('partials.website-colors')

    <style>
        :root {
            --navy: var(--site-header-color, #07182E);
            --gold: var(--site-primary-button-color, #C6A15B);
            --light-gold: var(--site-secondary-button-color, #D8B875);
            --light-bg: var(--site-background-color, #F3F5F8);
            --text: var(--site-text-color, #10243C);
            --muted: var(--site-text-color, #68758A);
            --footer: var(--site-footer-color, #04101F);
            --hover: var(--site-hover-color, #D8B875);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--light-bg);
            color: var(--text);
            font-family: Arial, sans-serif;
            line-height: 1.7;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        /* Navigation */

        .project-navbar {
            background: var(--navy);
            padding: 18px 0;
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            overflow-wrap: anywhere;
        }

        .brand-logo {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 4px;
            background: transparent;
            padding: 0;
            flex-shrink: 0;
            display: block;
        }

        .brand-initials {
            width: 45px;
            height: 45px;
            border: 2px solid var(--gold);
            color: var(--gold);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            font-size: 17px;
        }

        .brand-text {
            color: white;
        }

        .back-button {
            color: var(--light-gold);
            border: 1px solid var(--gold);
            padding: 10px 20px;
            border-radius: 5px;
            transition: 0.3s;
            flex-shrink: 0;
        }

        .back-button:hover {
            background: var(--hover);
            color: var(--navy);
        }

        /* Hero */

        .project-hero {
            background: linear-gradient(
                135deg,
                var(--navy),
                var(--site-secondary-button-color, #102D50)
            );
            color: white;
            padding: 65px 0 85px;
        }

        .project-label {
            color: var(--gold);
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .project-hero h1 {
            font-size: 42px;
            line-height: 1.3;
            margin: 18px 0;
            color: white;
        }

        .project-hero p {
            color: #d5dbe5;
            max-width: 750px;
            margin-top: 12px;
            margin-bottom: 16px;
        }

        .project-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 25px;
        }

        .meta-item {
            border: 1px solid var(--gold);
            padding: 10px 18px;
            border-radius: 5px;
            font-size: 13px;
            color: white;
        }

        .meta-item strong {
            color: var(--light-gold);
        }

        .status-badge {
            display: inline-block;
            background: var(--gold);
            color: var(--navy);
            padding: 6px 15px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Cover Image */

        .cover-wrapper {
            margin-top: -45px;
            position: relative;
            z-index: 2;
        }

        .cover-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            display: block;
            border-radius: 12px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        }

        .cover-placeholder {
            min-height: 350px;
            background: var(--navy);
            color: var(--gold);
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 12px;
            padding: 30px;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
        }

        .cover-placeholder img {
            max-width: 120px;
            max-height: 90px;
            object-fit: contain;
        }

        /* Main Content */

        .project-content {
            padding: 65px 0;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 35px;
            align-items: start;
        }

        .details-card {
            background: white;
            border-radius: 10px;
            padding: 35px;
            margin-bottom: 25px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.04);
        }

        .details-card h2 {
            color: var(--navy);
            font-size: 25px;
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--gold);
        }

        .details-card h3 {
            color: var(--navy);
        }

        .details-card p {
            color: var(--text);
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* Rich Project Description */

        .project-description {
            color: var(--text);
            font-size: 15px;
            line-height: 1.85;
            overflow-wrap: anywhere;
        }

        .project-description h1,
        .project-description h2,
        .project-description h3,
        .project-description h4 {
            color: var(--navy);
            line-height: 1.35;
            margin: 22px 0 12px;
        }

        .project-description h1 {
            font-size: 28px;
        }

        .project-description h2 {
            font-size: 24px;
        }

        .project-description h3 {
            font-size: 20px;
        }

        .project-description h4 {
            font-size: 17px;
        }

        .project-description p {
            color: var(--text);
            margin: 0 0 16px;
            line-height: 1.85;
        }

        .project-description ul,
        .project-description ol {
            margin: 0 0 18px;
            padding-left: 28px;
        }

        .project-description li {
            margin-bottom: 7px;
            padding-left: 3px;
        }

        .project-description a {
            color: var(--gold);
            text-decoration: underline;
            overflow-wrap: anywhere;
        }

        .project-description blockquote {
            margin: 18px 0;
            padding: 12px 18px;
            border-left: 4px solid var(--gold);
            background: var(--light-bg);
        }

        .project-description img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .project-description table {
            width: 100%;
            border-collapse: collapse;
            margin: 18px 0;
        }

        .project-description th,
        .project-description td {
            border: 1px solid #dce1e8;
            padding: 9px 12px;
            text-align: left;
            color: var(--text);
        }

        /* Sidebar */

        .sidebar-card {
            background: var(--navy);
            color: white;
            border-radius: 10px;
            padding: 30px;
            position: sticky;
            top: 25px;
        }

        .sidebar-card h3 {
            color: var(--gold);
            margin-top: 0;
        }

        .sidebar-item {
            padding: 15px 0;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .sidebar-item:last-child {
            border-bottom: none;
        }

        .sidebar-item small {
            display: block;
            color: #aeb8c7;
            font-size: 12px;
        }

        .sidebar-item strong {
            display: block;
            margin-top: 5px;
            overflow-wrap: anywhere;
        }

        /* Gallery */

        .gallery-section {
            padding: 20px 0 70px;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-heading span {
            color: var(--gold);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .section-heading h2 {
            color: var(--navy);
            font-size: 32px;
        }

        .section-heading p {
            color: var(--text);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .gallery-image {
            width: 100%;
            height: 260px;
            object-fit: contain;
            object-position: center;
            background: white;
            border-radius: 8px;
            display: block;
            transition: transform 0.3s;
        }

        .gallery-image:hover {
            transform: scale(1.03);
        }

        /* Footer */

        .project-footer {
            background: var(--footer);
            color: #cbd2dc;
            text-align: center;
            padding: 25px 15px;
            font-size: 13px;
        }

        .project-footer strong {
            color: var(--gold);
        }

        /* Responsive */

        @media(max-width: 900px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .sidebar-card {
                position: static;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .cover-image {
                height: 350px;
            }
        }

        @media(max-width: 600px) {
            .project-hero h1 {
                font-size: 30px;
            }

            .project-hero {
                padding: 45px 0 70px;
            }

            .details-card {
                padding: 22px;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .gallery-image {
                height: 240px;
            }

            .cover-image {
                height: 250px;
            }

            .nav-content {
                flex-direction: column;
            }

            .brand {
                font-size: 16px;
            }

            .section-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->

    <header class="project-navbar">
        <div class="container nav-content">

            <a href="{{ route('home') }}" class="brand">

                @if($settings?->logo)
                    <img
                        src="{{ asset('storage/' . $settings->logo) }}"
                        alt="{{ $siteName }} Logo"
                        class="brand-logo">
                @else
                    <span class="brand-initials">
                        {{ $logoInitials }}
                    </span>
                @endif

                <span class="brand-text">
                    {{ $siteName }}
                </span>

            </a>

            <a href="{{ route('home') }}#projects" class="back-button">
                ← Back to Projects
            </a>

        </div>
    </header>

    <!-- Project Hero -->

    <section class="project-hero">
        <div class="container">

            <span class="project-label">
                {{ $project->category }}
            </span>

            <h1>{{ $project->title }}</h1>

            @if($project->description)
                @php
                    $heroDescription = str_replace(
                        ['</p>', '</h1>', '</h2>', '</h3>', '</h4>', '</li>', '<br>', '<br/>', '<br />'],
                        ' ',
                        $project->description
                    );

                    $heroDescription = html_entity_decode(
                        strip_tags($heroDescription),
                        ENT_QUOTES | ENT_HTML5,
                        'UTF-8'
                    );

                    $heroDescription = preg_replace('/\s+/', ' ', $heroDescription);
                @endphp

                <p>{{ Str::limit(trim($heroDescription), 220) }}</p>
            @endif

            <span class="status-badge">
                {{ ucfirst($project->status) }}
            </span>

            <div class="project-meta">

                @if($project->location)
                    <div class="meta-item">
                        <strong>Location:</strong>
                        {{ $project->location }}
                    </div>
                @endif

                @if($project->client_name)
                    <div class="meta-item">
                        <strong>Client:</strong>
                        {{ $project->client_name }}
                    </div>
                @endif

                @if($project->start_date)
                    <div class="meta-item">
                        <strong>Start Date:</strong>
                        {{ $project->start_date->format('d M Y') }}
                    </div>
                @endif

                @if($project->completion_date)
                    <div class="meta-item">
                        <strong>Completion:</strong>
                        {{ $project->completion_date->format('d M Y') }}
                    </div>
                @endif

            </div>

        </div>
    </section>

    <!-- Cover Image -->

    <div class="container cover-wrapper">

        @if($project->cover_image)

            <img
                src="{{ asset('storage/' . $project->cover_image) }}"
                alt="{{ $project->title }}"
                class="cover-image">

        @else

            <div class="cover-placeholder">

                @if($settings?->logo)
                    <img
                        src="{{ asset('storage/' . $settings->logo) }}"
                        alt="{{ $siteName }} Logo">
                @endif

                {{ $siteName }}

            </div>

        @endif

    </div>

    <!-- Project Details -->

    <section class="project-content">

        <div class="container content-grid">

            <div class="project-main-details">

                @if($project->description)
                    <div class="details-card">

                        <h2>Project Overview</h2>

                        <div class="project-description">
                            {!! $project->description !!}
                        </div>

                    </div>
                @endif

                @if($project->objectives)
                    <div class="details-card">
                        <h2>Project Objectives</h2>
                        <p>{{ $project->objectives }}</p>
                    </div>
                @endif

                @if($project->scope_of_work)
                    <div class="details-card">
                        <h2>Scope of Work</h2>
                        <p>{{ $project->scope_of_work }}</p>
                    </div>
                @endif

                @if($project->engineering_solutions)
                    <div class="details-card">
                        <h2>Engineering Solutions</h2>
                        <p>{{ $project->engineering_solutions }}</p>
                    </div>
                @endif

                @if($project->challenges)
                    <div class="details-card">
                        <h2>Project Challenges</h2>
                        <p>{{ $project->challenges }}</p>
                    </div>
                @endif

                @if($project->outcomes)
                    <div class="details-card">
                        <h2>Project Outcomes</h2>
                        <p>{{ $project->outcomes }}</p>
                    </div>
                @endif

                @if($project->technologies)
                    <div class="details-card">
                        <h2>Technologies Used</h2>
                        <p>{{ $project->technologies }}</p>
                    </div>
                @endif

            </div>

            <!-- Project Information Sidebar -->

            <aside class="sidebar-card">

                <h3>Project Information</h3>

                <div class="sidebar-item">
                    <small>Project Name</small>
                    <strong>{{ $project->title }}</strong>
                </div>

                <div class="sidebar-item">
                    <small>Engineering Division</small>
                    <strong>{{ $project->category }}</strong>
                </div>

                <div class="sidebar-item">
                    <small>Project Status</small>
                    <strong>{{ ucfirst($project->status) }}</strong>
                </div>

                @if($project->location)
                    <div class="sidebar-item">
                        <small>Location</small>
                        <strong>{{ $project->location }}</strong>
                    </div>
                @endif

                @if($project->client_name)
                    <div class="sidebar-item">
                        <small>Client</small>
                        <strong>{{ $project->client_name }}</strong>
                    </div>
                @endif

                @if($project->start_date)
                    <div class="sidebar-item">
                        <small>Project Start Date</small>
                        <strong>{{ $project->start_date->format('d M Y') }}</strong>
                    </div>
                @endif

                @if($project->completion_date)
                    <div class="sidebar-item">
                        <small>Project Completion Date</small>
                        <strong>{{ $project->completion_date->format('d M Y') }}</strong>
                    </div>
                @endif

            </aside>

        </div>

    </section>

    <!-- Project Gallery -->

    @if($project->images->isNotEmpty())

        <section class="gallery-section">

            <div class="container">

                <div class="section-heading">
                    <span>PROJECT GALLERY</span>
                    <h2>Project Images</h2>
                    <p>A closer look at our engineering work.</p>
                </div>

                <div class="gallery-grid">

                    @foreach($project->images as $image)

                        <img
                            src="{{ asset('storage/' . $image->image_path) }}"
                            alt="{{ $image->alt_text ?? $project->title }}"
                            class="gallery-image"
                            loading="lazy">

                    @endforeach

                </div>

            </div>

        </section>

    @endif

    <!-- Footer -->

    <footer class="project-footer">

        <p>
            © {{ date('Y') }}
            <strong>{{ $siteName }}</strong>.
            All Rights Reserved.
        </p>

        <p>{{ $siteTagline }}</p>

    </footer>

</body>
</html>
