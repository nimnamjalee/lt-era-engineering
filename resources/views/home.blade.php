<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</title>

    <meta name="description"
          content="{{ $settings?->about_text ?? 'LT ERA Engineering Group - Civil, Mechanical, Electrical and Technology Engineering Solutions.' }}">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        :root {
            --site-background-color: {{ $settings?->background_color ?? '#F3F5F8' }};
            --site-header-color: {{ $settings?->header_color ?? '#07182E' }};
            --site-footer-color: {{ $settings?->footer_color ?? '#04101F' }};
            --site-primary-button-color: {{ $settings?->primary_button_color ?? '#C6A15B' }};
            --site-secondary-button-color: {{ $settings?->secondary_button_color ?? '#07182E' }};
            --site-text-color: {{ $settings?->text_color ?? '#10243C' }};
            --site-hover-color: {{ $settings?->button_hover_color ?? '#D8B875' }};

            /* WHY CHOOSE US CARD COLORS */

            --why-card-background: {{ $settings?->why_card_background_color ?? '#182B46' }};
            --why-card-title: {{ $settings?->why_card_title_color ?? '#FFFFFF' }};
            --why-card-description: {{ $settings?->why_card_description_color ?? '#C5CCD6' }};
            --why-card-icon: {{ $settings?->why_card_icon_color ?? '#D6B66A' }};
            --why-card-number: {{ $settings?->why_card_number_color ?? '#C6A15B' }};
            --why-card-border: {{ $settings?->why_card_border_color ?? '#C6A15B' }};
            --why-card-hover: {{ $settings?->why_card_hover_background_color ?? '#203653' }};
        }

        /* LOGOS */

        .navbar .site-logo {
            width: 65px;
            height: 55px;
            max-width: 65px;
            max-height: 55px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }

        .about-image-placeholder .about-logo {
            width: 220px;
            height: 180px;
            max-width: 80%;
            max-height: 80%;
            object-fit: contain;
            display: block;
            margin: auto;
        }

        .footer .site-logo {
            width: 55px;
            height: 45px;
            max-width: 55px;
            max-height: 45px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }

        .about-image-placeholder {
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* ABOUT BUTTONS */

        .about-buttons {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 18px;
            margin-top: 25px;
        }

        .about-buttons .blogs-view-button {
            margin-top: 0;
        }

        /* HERO SECTION */

        .hero {
            min-height: 650px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            isolation: isolate;
            background: var(--site-header-color);
        }

        .hero-background {
            position: absolute;
            inset: -25px;
            z-index: 0;
            overflow: hidden;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(var(--hero-background-blur, 0px));
            transform: scale(1.05);
            pointer-events: none;
        }

        /* HERO BACKGROUND VIDEO */

        .hero-background video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(
                90deg,
                rgba(5, 20, 39, 0.45),
                rgba(5, 20, 39, 0.80)
            );
        }

        .hero-content {
            position: relative;
            z-index: 2;
            width: 90%;
            max-width: 1200px;
            margin-left: auto;
            margin-right: 5%;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            text-align: right;
            color: #ffffff;
            padding-top: 80px;
            padding-bottom: 80px;
        }

        .hero-label {
            color: var(--site-primary-button-color);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 4px;
            text-align: right;
        }

        .hero h1 {
            max-width: 850px;
            text-align: right;
            margin: 25px 0;
        }

        .hero h1 span {
            color: var(--site-primary-button-color);
        }

        .hero-content > p {
            max-width: 580px;
            width: 100%;
            text-align: right;
            color: #D5DCE5;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            width: 100%;
        }

        .hero-bottom {
            position: relative;
            z-index: 2;
            width: 100%;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 25px;
            padding-top: 22px;
            color: var(--site-primary-button-color);
            background: transparent;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-align: right;
        }

        /* PROJECT CATEGORY SECTIONS */

        .project-category-section {
            margin-top: 45px;
        }

        .project-category-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--site-primary-button-color);
        }

        .project-category-heading h3 {
            font-size: 23px;
            color: var(--site-text-color);
        }

        .project-category-heading span {
            color: var(--site-primary-button-color);
            font-size: 13px;
            font-weight: bold;
        }

        .project-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .project-card {
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }

        .project-card:hover {
            transform: translateY(-5px);
        }

        .project-card-image {
            height: 220px;
            position: relative;
            overflow: hidden;
            background: var(--site-header-color);
        }

        .project-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .project-no-image {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--site-primary-button-color);
            gap: 8px;
        }

        .project-no-image span {
            font-size: 28px;
            font-weight: bold;
        }

        .project-no-image small {
            font-size: 11px;
            letter-spacing: 2px;
        }

        .project-status {
            position: absolute;
            top: 14px;
            right: 14px;
            background: var(--site-primary-button-color);
            color: var(--site-secondary-button-color);
            padding: 7px 12px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .project-card-content {
            padding: 22px;
        }

        .project-category-label {
            color: var(--site-primary-button-color);
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .project-card-content h3 {
            color: var(--site-text-color);
            font-size: 19px;
            margin: 10px 0;
        }

        .project-location,
        .project-description,
        .project-client {
            color: #777;
            font-size: 13px;
            line-height: 1.7;
            margin-top: 10px;
        }

        .no-projects {
            text-align: center;
            background: var(--site-background-color);
            padding: 45px 20px;
            border-radius: 10px;
        }

        .no-projects h3 {
            color: var(--site-text-color);
            margin-bottom: 10px;
        }

        .no-projects p {
            color: #777;
        }

        /* BLOGS AND VIDEOS BUTTONS */

        .blogs-button-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 40px;
        }

        .blogs-view-button,
        .project-videos-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 32px;
            background: var(--site-primary-button-color);
            color: var(--site-secondary-button-color);
            border: 2px solid var(--site-primary-button-color);
            border-radius: 5px;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .blogs-view-button:hover,
        .project-videos-btn:hover {
            background: var(--site-hover-color);
            color: var(--site-secondary-button-color);
            border-color: var(--site-hover-color);
            transform: translateY(-3px);
        }

        /* WHY CHOOSE US */

        .why-us {
            background: var(--site-header-color);
            position: relative;
            overflow: hidden;
        }

        .why-us .section-heading h2 {
            color: #ffffff;
        }

        .why-us .section-heading p {
            color: #c5ccd6;
            max-width: 650px;
            margin: 15px auto 0;
            line-height: 1.8;
        }

        .why-us .section-label {
            color: var(--site-primary-button-color);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
            margin-top: 45px;
        }

        /* DYNAMIC WHY CHOOSE US CARD BACKGROUND */

        .why-us .feature {
            background: var(--why-card-background);
            border: 1px solid var(--why-card-border);
            border-radius: 12px;
            padding: 32px 25px;
            min-height: 260px;
            position: relative;
            transition: all 0.3s ease;
        }

        .why-us .feature:hover {
            transform: translateY(-8px);
            border-color: var(--why-card-border);
            background: var(--why-card-hover);
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
        }

        .why-us .feature-icon {
            width: 55px;
            height: 55px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: color-mix(
                in srgb,
                var(--why-card-icon) 12%,
                transparent
            );
            border: 1px solid var(--why-card-border);
            border-radius: 10px;
            color: var(--why-card-icon);
            font-size: 28px;
            margin-bottom: 22px;
        }

        .why-us .feature-number {
            position: absolute;
            top: 35px;
            right: 25px;
            color: var(--why-card-number);
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .why-us .feature h3 {
            color: var(--why-card-title);
            font-size: 18px;
            margin-bottom: 14px;
            line-height: 1.5;
        }

        .why-us .feature p {
            color: var(--why-card-description);
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        /* CAREERS SECTION */

        .careers-section {
            background: #ffffff;
            text-align: center;
        }

        .careers-section .section-heading {
            max-width: 850px;
            margin-left: auto;
            margin-right: auto;
        }

        .careers-section .section-heading p {
            margin: 15px auto 25px;
            line-height: 1.8;
        }

        /* CONTACT FORM */

        .contact-layout {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 40px;
            align-items: start;
            margin-top: 35px;
        }

        .contact-info-card {
            background: var(--site-header-color);
            color: #ffffff;
            border-radius: 12px;
            padding: 32px;
        }

        .contact-info-card h3 {
            color: var(--site-primary-button-color);
            margin-bottom: 15px;
        }

        .contact-info-card p {
            color: #e2e8f0;
            line-height: 1.8;
            margin: 12px 0;
        }

        .contact-info-card a {
            color: var(--site-primary-button-color);
            text-decoration: none;
        }

        .contact-form-card {
            background: #ffffff;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 5px 22px rgba(0,0,0,0.07);
        }

        .contact-form-card h3 {
            color: var(--site-text-color);
            margin-bottom: 22px;
        }

        .contact-form-card label {
            display: block;
            font-weight: 600;
            color: var(--site-text-color);
            margin-bottom: 8px;
        }

        .contact-form-card input,
        .contact-form-card textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d7dee8;
            border-radius: 6px;
            margin-bottom: 18px;
            font: inherit;
            box-sizing: border-box;
        }

        .contact-form-card textarea {
            min-height: 150px;
            resize: vertical;
        }

        .contact-form-card input:focus,
        .contact-form-card textarea:focus {
            outline: none;
            border-color: var(--site-primary-button-color);
        }

        .contact-submit {
            border: 0;
            cursor: pointer;
            padding: 14px 28px;
            border-radius: 5px;
            background: var(--site-primary-button-color);
            color: var(--site-secondary-button-color);
            font-weight: bold;
            font-size: 15px;
            transition: 0.3s ease;
        }

        .contact-submit:hover {
            background: var(--site-hover-color);
            transform: translateY(-2px);
        }

        .form-success {
            background: #e8f7ed;
            color: #176b37;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .form-error {
            color: #c0392b;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 12px;
            display: block;
        }

        /* DYNAMIC COLORS */

        body {
            background: var(--site-background-color);
            color: var(--site-text-color);
        }

        .navbar {
            background: var(--site-header-color);
        }

        .about,
        .projects,
        .services,
        .contact {
            background: var(--site-background-color);
        }

        .about-content h2,
        .section-heading h2,
        .contact-content h2 {
            color: var(--site-text-color);
        }

        .service-card {
            background: #ffffff;
            display: block;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-7px);
        }

        .service-card .division-link {
            display: inline-block;
            margin-top: 15px;
            color: var(--site-primary-button-color);
            font-weight: bold;
            text-decoration: none;
        }

        .btn-primary,
        .nav-button {
            background: var(--site-primary-button-color);
            color: var(--site-secondary-button-color);
        }

        .btn-primary:hover,
        .nav-button:hover {
            background: var(--site-hover-color);
        }

        .btn-outline:hover {
            background: var(--site-secondary-button-color);
            color: #ffffff;
        }

        .footer {
            background: var(--site-footer-color);
        }

        /* RESPONSIVE DESIGN */

        @media(max-width: 900px) {
            .project-cards-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .features-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 800px) {
            .contact-layout {
                grid-template-columns: 1fr;
            }

            .contact-form-card,
            .contact-info-card {
                padding: 24px;
            }
        }

        @media(max-width: 768px) {
            .hero {
                min-height: 600px;
            }

            .hero-content {
                width: 90%;
                margin-left: auto;
                margin-right: 5%;
                align-items: flex-end;
                padding-top: 60px;
                padding-bottom: 60px;
            }

            .hero h1 {
                font-size: 42px;
            }

            .hero-content > p {
                font-size: 14px;
            }
        }

        @media(max-width: 600px) {
            .project-cards-grid,
            .features-grid {
                grid-template-columns: 1fr;
            }

            .project-category-heading h3 {
                font-size: 18px;
            }

            .project-category-heading span {
                font-size: 11px;
            }

            .blogs-button-wrapper {
                flex-direction: column;
                align-items: stretch;
            }

            .blogs-view-button,
            .project-videos-btn {
                width: 100%;
                padding: 13px 22px;
                font-size: 14px;
            }

            .about-buttons {
                flex-direction: column;
                align-items: flex-start;
            }

            .feature {
                min-height: auto;
                padding: 28px 22px;
            }

            .why-us .section-heading h2 {
                font-size: 25px;
            }

            .contact-submit {
                width: 100%;
            }
        }

        @media(max-width: 480px) {
            .hero h1 {
                font-size: 34px;
            }

            .hero-label {
                font-size: 10px;
            }

            .hero-buttons {
                gap: 10px;
            }

            .hero-buttons .btn {
                padding: 12px 16px;
                font-size: 10px;
            }

            .hero-bottom {
                gap: 12px;
                font-size: 8px;
                letter-spacing: 1px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION BAR -->

    <header class="navbar">
        <div class="container nav-container">

            <a href="{{ route('home') }}" class="logo">

                @if($settings?->logo)
                    <img src="{{ asset('storage/' . $settings->logo) }}"
                         alt="{{ $settings->site_name }}"
                         class="site-logo">
                @else
                    <span class="logo-mark">LT</span>
                @endif

                <span class="logo-text">
                    <strong>{{ $settings?->site_name ?? 'LT ERA' }}</strong>
                    <small>ENGINEERING GROUP</small>
                </span>

            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}" class="active">Home</a>
                <a href="{{ route('about') }}">About Us</a>
                <a href="#services">Services</a>
                <a href="#projects">Projects</a>
                <a href="{{ route('blogs.index') }}">Blogs</a>
                <a href="{{ route('videos.index') }}">Videos</a>
                <a href="{{ url('/careers') }}">Join Our Team</a>
                <a href="#contact">Contact</a>
            </nav>

            <a href="#contact" class="nav-button">Get In Touch</a>

        </div>
    </header>


    <!-- HERO SECTION -->

    @php
        $heroImageUrl = $settings?->hero_background_image
            ? asset('storage/' . $settings->hero_background_image)
            : null;

        $heroVideoUrl = $settings?->hero_background_video
            ? asset('storage/' . $settings->hero_background_video)
            : null;

        $heroVideoExtension = $settings?->hero_background_video
            ? strtolower(pathinfo($settings->hero_background_video, PATHINFO_EXTENSION))
            : null;

        $heroVideoMimeType = $heroVideoExtension === 'webm'
            ? 'video/webm'
            : 'video/mp4';

        // Admin selected background type
        $heroBackgroundType = $settings?->hero_background_type ?? 'image';
    @endphp

    <section
        class="hero"
        id="home"
        style="--hero-background-blur: {{ (int) ($settings?->hero_background_blur ?? 0) }}px;"
    >

        {{-- DISPLAY ONLY THE SELECTED BACKGROUND TYPE --}}

        @if($heroBackgroundType === 'video')

            {{-- VIDEO BACKGROUND --}}

            @if($heroVideoUrl)

                <div class="hero-background">

                    <video
                        autoplay
                        muted
                        loop
                        playsinline
                        preload="auto"
                        @if($heroImageUrl)
                            poster="{{ $heroImageUrl }}"
                        @endif
                        aria-hidden="true"
                    >
                        <source
                            src="{{ $heroVideoUrl }}"
                            type="{{ $heroVideoMimeType }}"
                        >

                        Your browser does not support HTML5 video.
                    </video>

                </div>

            @endif

        @else

            {{-- IMAGE BACKGROUND --}}

            @if($heroImageUrl)

                <div
                    class="hero-background"
                    style="background-image: url('{{ $heroImageUrl }}');"
                ></div>

            @endif

        @endif

        <div class="hero-overlay"></div>

        <div class="container hero-content">

            <span class="hero-label">ENGINEERING EXCELLENCE</span>

            <h1>
                Building Today.<br>
                <span>Engineering Tomorrow.</span>
            </h1>

            <p>
                Delivering innovative, reliable and sustainable
                engineering solutions through expertise,
                technology and commitment.
            </p>

            <div class="hero-buttons">
                <a href="#services" class="btn btn-primary">
                    Explore Our Services
                </a>

                <a href="#projects" class="btn btn-outline">
                    View Our Projects
                </a>
            </div>

            <div class="hero-bottom">
                <span>BUILDING OUR FUTURE</span>
                <span>ENGINEERING GROUP</span>
            </div>

        </div>

    </section>


    <!-- ABOUT SECTION -->

    <section class="about section-padding" id="about">

        <div class="container about-grid">

            <div class="about-content">

                <span class="section-label">WHO WE ARE</span>

                <h2>
                    Engineering a Better
                    <span>Tomorrow</span>
                </h2>

                <p>
                    {{ $settings?->about_text ?? 'LT ERA Engineering Group is committed to delivering professional engineering solutions with a focus on quality, innovation and reliability.' }}
                </p>

                <div class="about-buttons">

                    <a href="{{ route('about') }}" class="text-link">
                        Discover More →
                    </a>

                    <div>
                        <a href="{{ route('blogs.index') }}" class="blogs-view-button">
                            View Our Blogs →
                        </a>
                    </div>

                </div>

            </div>

            <div class="about-visual">

                <div class="about-image-placeholder">

                    @if($settings?->logo)
                        <img src="{{ asset('storage/' . $settings->logo) }}"
                             alt="{{ $settings->site_name }}"
                             class="about-logo">
                    @else
                        <div>
                            <span>LT ERA</span>
                            <small>ENGINEERING GROUP</small>
                        </div>
                    @endif

                </div>

                <div class="about-caption">
                    <strong>{{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</strong>
                    <span>{{ $settings?->tagline ?? 'BUILDING THE FUTURE' }}</span>
                </div>

            </div>

        </div>

    </section>


    <!-- SERVICES / ENGINEERING DIVISIONS SECTION -->

    <section class="services section-padding" id="services">

        <div class="container">

            <div class="section-heading">

                <span class="section-label">WHAT WE DO</span>

                <h2>Our Engineering Divisions</h2>

                <p>
                    Integrated engineering expertise across our key disciplines.
                </p>

            </div>

            <div class="service-grid">

                @forelse($divisions as $division)

                    <a href="{{ route('divisions.show', $division->slug) }}"
                       class="service-card">

                        <span class="service-number">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <div class="service-icon">
                            {{ $division->icon ?? '⚙' }}
                        </div>

                        <h3>{{ $division->name }}</h3>

                        <p>
                            {{ $division->description ?? 'Professional engineering solutions delivered with quality and reliability.' }}
                        </p>

                        <span class="division-link">Learn More →</span>

                    </a>

                @empty

                    <p>No engineering divisions available at the moment.</p>

                @endforelse

            </div>

        </div>

    </section>


    <!-- PROJECTS SECTION -->

    <section class="projects section-padding" id="projects">

        <div class="container">

            <div class="section-heading">

                <span class="section-label">OUR WORK</span>

                <h2>Featured Projects</h2>

                <p>
                    Explore our engineering work and project achievements.
                </p>

            </div>

            @php
                $categories = $divisions->pluck('name')->all();
            @endphp

            @forelse($categories as $category)

                @php
                    $categoryProjects = $projects->where('category', $category);
                @endphp

                @if($categoryProjects->isNotEmpty())

                    <div class="project-category-section">

                        <div class="project-category-heading">

                            <h3>{{ $category }}</h3>

                            <span>
                                {{ $categoryProjects->count() }}
                                {{ $categoryProjects->count() === 1 ? 'Project' : 'Projects' }}
                            </span>

                        </div>

                        <div class="project-cards-grid">

                            @foreach($categoryProjects as $project)

                                <a href="{{ route('projects.show', $project->slug) }}"
                                   class="project-card"
                                   style="text-decoration: none; color: inherit; display: block;">

                                    <div class="project-card-image">

                                        @if($project->cover_image)

                                            <img
                                                src="{{ asset('storage/' . $project->cover_image) }}"
                                                alt="{{ $project->title }}"
                                                loading="lazy">

                                        @else

                                            <div class="project-no-image">
                                                <span>LT ERA</span>
                                                <small>ENGINEERING GROUP</small>
                                            </div>

                                        @endif

                                        <span class="project-status">
                                            {{ ucfirst($project->status) }}
                                        </span>

                                    </div>

                                    <div class="project-card-content">

                                        <span class="project-category-label">
                                            {{ $project->category }}
                                        </span>

                                        <h3>{{ $project->title }}</h3>

                                        @if($project->location)
                                            <p class="project-location">
                                                📍 {{ $project->location }}
                                            </p>
                                        @endif

                                        @if($project->description)
                                            <p class="project-description">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($project->description), 130) }}
                                            </p>
                                        @endif

                                        @if($project->client_name)
                                            <p class="project-client">
                                                Client: {{ $project->client_name }}
                                            </p>
                                        @endif

                                    </div>

                                </a>

                            @endforeach

                        </div>

                    </div>

                @endif

            @empty

                <div class="no-projects">
                    <h3>Our Projects Are Coming Soon</h3>
                    <p>We are preparing to showcase our engineering projects here.</p>
                </div>

            @endforelse

            @if($projects->isEmpty())

                <div class="no-projects">
                    <h3>Our Projects Are Coming Soon</h3>
                    <p>We are preparing to showcase our engineering projects here.</p>
                </div>

            @endif

        </div>

    </section>


    <!-- BLOGS AND PROJECT VIDEOS SECTION -->

    <section class="blogs-section section-padding" id="blogs">

        <div class="container">

            <div class="section-heading">

                <span class="section-label">EXPLORE MORE</span>

                <h2>Discover Our Latest Updates</h2>

                <p>
                    Explore our engineering articles, company updates
                    and project videos.
                </p>

            </div>

            <div class="blogs-button-wrapper">

                <a href="{{ route('blogs.index') }}" class="blogs-view-button">
                    View Our Blogs →
                </a>

                <a href="{{ route('videos.index') }}" class="project-videos-btn">
                    ▶ Our Project Videos
                </a>

            </div>

        </div>

    </section>


    <!-- WHY CHOOSE US SECTION -->

    <section class="why-us section-padding" id="why-us">

        <div class="container">

            <div class="section-heading">

                <span class="section-label">
                    WHY {{ strtoupper($settings?->site_name ?? 'LT ERA ENGINEERING GROUP') }}
                </span>

                <h2>
                    {{ $settings?->why_us_heading ?? 'Why Choose Our Engineering Group?' }}
                </h2>

                <p>
                    {{ $settings?->why_us_description ?? "We are committed to delivering reliable, practical and quality engineering solutions that meet our clients' needs." }}
                </p>

            </div>

            <div class="features-grid">

                @forelse($features as $feature)

                    <div class="feature">

                        <div class="feature-icon">
                            {{ $feature->icon ?? '✦' }}
                        </div>

                        <span class="feature-number">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <h3>{{ $feature->title }}</h3>

                        <p>{{ $feature->description }}</p>

                    </div>

                @empty

                    <p style="color: #ffffff; text-align: center; grid-column: 1 / -1;">
                        Why Choose Us features will be available soon.
                    </p>

                @endforelse

            </div>

        </div>

    </section>


    <!-- JOIN OUR TEAM SECTION -->

    <section class="careers-section section-padding" id="careers">

        <div class="container">

            <div class="section-heading">

                <span class="section-label">JOIN OUR TEAM</span>

                <h2>
                    Build Your Future With
                    {{ $settings?->site_name ?? 'LT ERA Engineering Group' }}
                </h2>

                <p>
                    Be part of a team working on innovative engineering
                    solutions and meaningful projects.
                </p>

                <a href="{{ url('/careers') }}" class="btn btn-primary">
                    Explore Career Opportunities →
                </a>

            </div>

        </div>

    </section>


    <!-- CONTACT SECTION -->

    <section class="contact section-padding" id="contact">

        <div class="container">

            <div class="section-heading">

                <span class="section-label">LET'S WORK TOGETHER</span>

                <h2>Have a Project in Mind?</h2>

                <p>
                    Get in touch with
                    {{ $settings?->site_name ?? 'LT ERA Engineering Group' }}
                    to discuss your engineering requirements.
                </p>

            </div>

            <div class="contact-layout">

                <!-- CONTACT INFORMATION -->

                <div class="contact-info-card">

                    <h3>Get In Touch</h3>

                    <p>
                        Have a question or a project idea?
                        Send us a message using the contact form.
                        Our team will get back to you.
                    </p>

                    @if($settings?->email)
                        <p>
                            <strong>Email:</strong><br>
                            <a href="mailto:{{ $settings->email }}">
                                {{ $settings->email }}
                            </a>
                        </p>
                    @endif

                    @if($settings?->phone)
                        <p>
                            <strong>Phone:</strong><br>
                            <a href="tel:{{ $settings->phone }}">
                                {{ $settings->phone }}
                            </a>
                        </p>
                    @endif

                    @if($settings?->address)
                        <p>
                            <strong>Address:</strong><br>
                            {{ $settings->address }}
                        </p>
                    @endif

                </div>


                <!-- CONTACT FORM -->

                <div class="contact-form-card">

                    <h3>Send Us a Message</h3>

                    @if(session('success'))
                        <div class="form-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="form-success"
                             style="background:#fdecec; color:#a93226;">
                            Please check the form and correct the errors below.
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">

                        @csrf

                        <label for="name">Full Name *</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            maxlength="255"
                            required>

                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror


                        <label for="email">Email Address *</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email address"
                            maxlength="255"
                            required>

                        @error('email')
                            <span class="form-error">{{ $message }}</span>
                        @enderror


                        <label for="phone">Phone Number</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Enter your phone number"
                            maxlength="30">

                        @error('phone')
                            <span class="form-error">{{ $message }}</span>
                        @enderror


                        <label for="subject">Subject *</label>

                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            value="{{ old('subject') }}"
                            placeholder="Enter message subject"
                            maxlength="255"
                            required>

                        @error('subject')
                            <span class="form-error">{{ $message }}</span>
                        @enderror


                        <label for="message">Your Message *</label>

                        <textarea
                            id="message"
                            name="message"
                            placeholder="Write your message here..."
                            maxlength="5000"
                            required>{{ old('message') }}</textarea>

                        @error('message')
                            <span class="form-error">{{ $message }}</span>
                        @enderror


                        <button type="submit" class="contact-submit">
                            Send Message →
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>


    <!-- FOOTER -->

    <footer class="footer">

        <div class="container footer-content">

            <!-- FOOTER BRAND -->

            <div class="footer-brand">

                <a href="{{ route('home') }}" class="logo">

                    @if($settings?->logo)

                        <img
                            src="{{ asset('storage/' . $settings->logo) }}"
                            alt="{{ $settings->site_name }}"
                            class="site-logo">

                    @else

                        <span class="logo-mark">LT</span>

                    @endif

                    <span class="logo-text">

                        <strong>
                            {{ $settings?->site_name ?? 'LT ERA' }}
                        </strong>

                        <small>ENGINEERING GROUP</small>

                    </span>

                </a>

                <p>
                    {{ $settings?->tagline ?? 'Building the Future Through Engineering Excellence.' }}
                </p>

            </div>


            <!-- QUICK LINKS -->

            <div class="footer-links">

                <h4>Quick Links</h4>

                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About Us</a>
                <a href="#services">Services</a>
                <a href="#projects">Projects</a>
                <a href="{{ route('blogs.index') }}">Blogs</a>
                <a href="{{ route('videos.index') }}">Project Videos</a>
                <a href="{{ url('/careers') }}">Join Our Team</a>
                <a href="#contact">Contact</a>

            </div>


            <!-- ENGINEERING DIVISIONS -->

            <div class="footer-links">

                <h4>Our Divisions</h4>

                @forelse($divisions as $division)

                    <a href="{{ route('divisions.show', $division->slug) }}">
                        {{ $division->name }}
                    </a>

                @empty

                    <span>No divisions available</span>

                @endforelse

            </div>

        </div>


        <!-- FOOTER BOTTOM -->

        <div class="container footer-bottom">

            <p>
                © {{ date('Y') }}
                {{ $settings?->site_name ?? 'LT ERA Engineering Group' }}.
                All Rights Reserved.
            </p>

            <span>
                {{ $settings?->tagline ?? 'BUILDING THE FUTURE' }}
            </span>

        </div>

    </footer>

</body>
</html>