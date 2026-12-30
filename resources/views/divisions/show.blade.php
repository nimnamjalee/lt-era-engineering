
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $division->name }} | {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</title>

    <meta name="description" content="{{ $division->description }}">

    @include('partials.website-colors')

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --division-background: var(--site-background-color, #F3F5F8);
            --division-header: var(--site-header-color, #07182E);
            --division-footer: var(--site-footer-color, #04101F);
            --division-primary: var(--site-primary-button-color, #C6A15B);
            --division-secondary: var(--site-secondary-button-color, #07182E);
            --division-text: var(--site-text-color, #10243C);
            --division-hover: var(--site-hover-color, #D8B875);
            --division-muted: #68758A;
            --division-section: #EEF2F7;
            --division-card: #FFFFFF;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--division-background);
            color: var(--division-text);
        }

        /* Division Hero */

        .division-hero {
            position: relative;
            background-color: var(--division-header);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
            padding: 80px 8%;
            min-height: 550px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .breadcrumb {
            margin-bottom: 35px;
            color: #ffffff;
            position: relative;
            z-index: 2;
        }

        .breadcrumb a {
            color: var(--division-primary);
            text-decoration: none;
            font-weight: bold;
        }

        .breadcrumb a:hover {
            color: var(--division-hover);
        }

        .hero-content {
            max-width: 850px;
            position: relative;
            z-index: 2;
        }

        .hero-content .icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .hero-content h1 {
            font-size: clamp(32px, 5vw, 52px);
            margin: 0 0 20px;
        }

        .hero-content p {
            color: #ffffff;
            font-size: 17px;
            line-height: 1.8;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
        }

        .gold-line {
            width: 75px;
            height: 4px;
            background: var(--division-primary);
            margin: 20px 0;
        }

        /* Back Button */

        .back-button {
            position: relative;
            z-index: 2;
            display: inline-block;
            align-self: flex-start;
            margin-top: 30px;
            padding: 13px 25px;
            background: var(--division-primary);
            color: var(--division-secondary);
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-button:hover {
            background: var(--division-hover);
            color: var(--division-header);
            transform: translateY(-2px);
        }

        /* Description */

        .description-section {
            max-width: 1100px;
            margin: 55px auto;
            padding: 0 25px;
        }

        .section-title {
            color: var(--division-text);
            font-size: 32px;
            margin-bottom: 15px;
        }

        .description-text {
            color: var(--division-muted);
            line-height: 1.9;
            font-size: 16px;
            white-space: pre-line;
        }

        /* Projects */

        .projects-section {
            background: var(--division-section);
            padding: 65px 25px;
        }

        .projects-container {
            max-width: 1200px;
            margin: auto;
        }

        .projects-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .projects-heading h2 {
            color: var(--division-text);
            font-size: 34px;
            margin-bottom: 12px;
        }

        .projects-heading p {
            color: var(--division-muted);
        }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .project-card {
            background: var(--division-card);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            transition: 0.3s;
            text-decoration: none;
            color: inherit;
        }

        .project-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.12);
        }

        .project-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .project-no-image {
            height: 220px;
            background: #DCE3ED;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #718096;
        }

        .project-info {
            padding: 22px;
        }

        .project-info h3 {
            color: var(--division-text);
            margin: 0 0 12px;
            font-size: 21px;
        }

        .project-info p {
            color: var(--division-muted);
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .project-link {
            color: var(--division-primary);
            font-weight: bold;
            transition: 0.3s;
        }

        .project-card:hover .project-link {
            color: var(--division-hover);
        }

        .empty-projects {
            background: var(--division-card);
            padding: 45px 20px;
            text-align: center;
            border-radius: 12px;
            color: var(--division-muted);
        }

        .empty-projects h3 {
            color: var(--division-text);
        }

        /* Footer */

        footer {
            background: var(--division-footer);
            color: #DCE3ED;
            padding: 30px 20px;
            text-align: center;
        }

        footer p {
            margin: 5px;
        }

        /* Responsive */

        @media(max-width: 768px) {
            .division-hero {
                padding: 55px 7%;
                min-height: 480px;
            }

            .hero-content h1 {
                font-size: 34px;
            }

            .hero-content p {
                font-size: 15px;
            }

            .section-title {
                font-size: 27px;
            }

            .projects-heading h2 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

    <!-- Division Hero with Uploaded Background Image -->

    <section
        class="division-hero"
        @if($division->cover_image)
            style="background-image:
                linear-gradient(
                    90deg,
                    rgba(7, 27, 53, 0.40),
                    rgba(7, 27, 53, 0.15)
                ),
                url('{{ asset('storage/' . $division->cover_image) }}');"
        @endif
    >

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            /
            {{ $division->name }}
        </div>

        <div class="hero-content">

            <div class="icon">
                {{ $division->icon ?? '⚙️' }}
            </div>

            <h1>{{ $division->name }}</h1>

            <div class="gold-line"></div>

            <p>
                {{ $division->description ?? 'Professional engineering solutions delivered with quality and reliability.' }}
            </p>

        </div>

        <a href="{{ route('home') }}" class="back-button">
            ← Back to Home
        </a>

    </section>


    <!-- Division Description -->

    <section class="description-section">

        <h2 class="section-title">
            About {{ $division->name }}
        </h2>

        <div class="gold-line"></div>

        <div class="description-text">
            {{ $division->description ?? 'More information about this engineering division will be available soon.' }}
        </div>

    </section>


    <!-- Division Projects -->

    <section class="projects-section">

        <div class="projects-container">

            <div class="projects-heading">

                <h2>Our {{ $division->name }} Projects</h2>

                <p>
                    Explore the projects completed under this engineering division.
                </p>

            </div>

            @if($projects->count() > 0)

                <div class="project-grid">

                    @foreach($projects as $project)

                        @php
                            // Remove HTML tags and decode HTML entities
                            $description = html_entity_decode(
                                strip_tags(
                                    html_entity_decode(
                                        $project->description ?? '',
                                        ENT_QUOTES | ENT_HTML5,
                                        'UTF-8'
                                    )
                                ),
                                ENT_QUOTES | ENT_HTML5,
                                'UTF-8'
                            );

                            // Clean extra spaces and line breaks
                            $description = trim(
                                preg_replace('/\s+/', ' ', $description)
                            );

                            // Remove project title if repeated at the beginning
                            $description = preg_replace(
                                '/^\s*' . preg_quote($project->title, '/') . '\s*[:\-–—]?\s*/iu',
                                '',
                                $description
                            );

                            $description = trim($description);
                        @endphp

                        <a
                            href="{{ route('projects.show', $project->slug) }}"
                            class="project-card"
                        >

                            @if($project->cover_image)

                                <img
                                    src="{{ asset('storage/' . $project->cover_image) }}"
                                    alt="{{ $project->title }}"
                                >

                            @else

                                <div class="project-no-image">
                                    Project Image
                                </div>

                            @endif

                            <div class="project-info">

                                <h3>{{ $project->title }}</h3>

                                <p>
                                    {{ \Illuminate\Support\Str::limit($description, 120) }}
                                </p>

                                <span class="project-link">
                                    View Project →
                                </span>

                            </div>

                        </a>

                    @endforeach

                </div>

            @else

                <div class="empty-projects">

                    <h3>No Projects Available Yet</h3>

                    <p>
                        Projects under this engineering division will be displayed here soon.
                    </p>

                </div>

            @endif

        </div>

    </section>


    <!-- Footer -->

    <footer>

        <p>
            &copy; {{ date('Y') }}
            {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}.
            All Rights Reserved.
        </p>

        <p>
            {{ $settings?->tagline ?? 'Engineering Excellence and Innovation' }}
        </p>

    </footer>

</body>
</html>
