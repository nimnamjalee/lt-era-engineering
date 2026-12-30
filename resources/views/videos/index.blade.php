
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Project Videos | {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @include('partials.website-colors')

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --video-background: var(--site-background-color, #F3F5F8);
            --video-header: var(--site-header-color, #07182E);
            --video-footer: var(--site-footer-color, #04101F);
            --video-primary: var(--site-primary-button-color, #C6A15B);
            --video-secondary: var(--site-secondary-button-color, #102D50);
            --video-text: var(--site-text-color, #10243C);
            --video-hover: var(--site-hover-color, #D8B875);
        }

        body {
            margin: 0;
            background: var(--video-background);
            font-family: Arial, sans-serif;
            color: var(--video-text);
        }

        /* Header */

        .video-header {
            background: var(--video-header);
            padding: 15px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .video-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .video-logo {
            width: 75px;
            height: 65px;
            object-fit: contain;
            object-position: center;
            display: block;
            background: transparent;
            padding: 0;
            border-radius: 0;
            flex-shrink: 0;
        }

        .video-brand-name {
            color: var(--video-primary);
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .video-header a.back-home {
            color: var(--video-text);
            background: var(--video-primary);
            padding: 11px 22px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }

        .video-header a.back-home:hover {
            background: var(--video-hover);
            color: var(--video-header);
        }

        /* Hero Section */

        .video-hero {
            background: linear-gradient(
                135deg,
                var(--video-header),
                var(--video-secondary)
            );
            text-align: center;
            padding: 75px 20px;
            color: white;
        }

        .video-hero span {
            color: var(--video-primary);
            font-size: 13px;
            letter-spacing: 3px;
            font-weight: bold;
        }

        .video-hero h1 {
            font-size: 38px;
            margin: 18px 0;
            color: white;
        }

        .video-hero p {
            color: #d5dce6;
            line-height: 1.7;
        }

        /* Videos Section */

        .videos-container {
            max-width: 1200px;
            margin: auto;
            padding: 60px 20px;
        }

        .video-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .video-heading h2 {
            font-size: 30px;
            color: var(--video-text);
        }

        .video-heading p {
            color: var(--video-text);
            opacity: 0.7;
        }

        /* Video Grid */

        .video-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .video-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 7px 22px rgba(0,0,0,0.12);
        }

        .video-player {
            width: 100%;
            height: 230px;
            display: block;
            background: var(--video-header);
            object-fit: contain;
        }

        .video-info {
            padding: 22px;
        }

        .video-category {
            color: var(--video-primary);
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .video-info h3 {
            font-size: 19px;
            margin: 12px 0;
            color: var(--video-text);
            overflow-wrap: anywhere;
        }

        .video-info p {
            font-size: 13px;
            color: var(--video-text);
            opacity: 0.7;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        /* Empty Videos */

        .empty-videos {
            text-align: center;
            background: white;
            padding: 55px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.05);
        }

        .empty-videos h3 {
            color: var(--video-text);
            font-size: 22px;
        }

        .empty-videos p {
            color: var(--video-text);
            opacity: 0.7;
            line-height: 1.7;
        }

        /* Footer */

        .video-footer {
            background: var(--video-footer);
            text-align: center;
            padding: 25px;
            color: white;
            font-size: 13px;
        }

        /* Responsive Design */

        @media(max-width: 900px) {
            .video-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {

            .video-header {
                padding: 15px 5%;
            }

            .video-logo {
                width: 45px;
                height: 45px;
            }

            .video-brand-name {
                font-size: 15px;
            }

            .video-header a.back-home {
                padding: 9px 14px;
                font-size: 12px;
            }

            .video-grid {
                grid-template-columns: 1fr;
            }

            .video-hero {
                padding: 55px 15px;
            }

            .video-hero h1 {
                font-size: 28px;
            }

            .video-hero p {
                font-size: 13px;
            }

            .videos-container {
                padding: 40px 15px;
            }

            .video-heading h2 {
                font-size: 25px;
            }

            .video-player {
                height: 220px;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->

    <header class="video-header">

        <a href="{{ route('home') }}" class="video-brand">

            @if($settings?->logo)
                <img
                    src="{{ asset('storage/' . $settings->logo) }}"
                    alt="{{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }} Logo"
                    class="video-logo">
            @endif

            <span class="video-brand-name">
                {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}
            </span>

        </a>

        <a href="{{ route('home') }}" class="back-home">
            ← Back to Home
        </a>

    </header>

    <!-- Hero Section -->

    <section class="video-hero">

        <span>OUR WORK IN ACTION</span>

        <h1>Our Project Videos</h1>

        <p>
            Discover our engineering projects, activities
            and achievements through videos.
        </p>

    </section>

    <!-- Videos Section -->

    <section class="videos-container">

        <div class="video-heading">

            <h2>Explore Our Videos</h2>

            <p>
                Watch our engineering work and project highlights.
            </p>

        </div>

        @if($videos->isNotEmpty())

            <div class="video-grid">

                @foreach($videos as $video)

                    <div class="video-card">

                        <video
                            class="video-player"
                            controls
                            preload="metadata"
                            @if($video->thumbnail)
                                poster="{{ asset('storage/' . $video->thumbnail) }}"
                            @endif
                        >

                            <source src="{{ asset('storage/' . $video->video_path) }}">

                            Your browser does not support video playback.

                        </video>

                        <div class="video-info">

                            @if($video->category)
                                <span class="video-category">
                                    {{ $video->category }}
                                </span>
                            @endif

                            <h3>
                                {{ $video->title }}
                            </h3>

                            @if($video->description)
                                <p>
                                    {{ $video->description }}
                                </p>
                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty-videos">

                <h3>Videos Coming Soon</h3>

                <p>
                    We are preparing our project videos.
                    Please visit us again soon.
                </p>

            </div>

        @endif

    </section>

    <!-- Footer -->

    <footer class="video-footer">

        © {{ date('Y') }}
        {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}.
        All Rights Reserved.

    </footer>

</body>
</html>
```