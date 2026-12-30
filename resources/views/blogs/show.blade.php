
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $blog->title }} | {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</title>

    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 160) }}">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @include('partials.website-colors')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --blog-background: var(--site-background-color, #F3F5F8);
            --blog-header: var(--site-header-color, #07182E);
            --blog-footer: var(--site-footer-color, #04101F);
            --blog-primary: var(--site-primary-button-color, #C6A15B);
            --blog-secondary: var(--site-secondary-button-color, #07182E);
            --blog-text: var(--site-text-color, #10243C);
            --blog-hover: var(--site-hover-color, #D8B875);
            --blog-muted: #68758A;
            --blog-card: #FFFFFF;
            --blog-border: #E5E8ED;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--blog-background);
            color: var(--blog-text);
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar {
            background: var(--blog-header);
            padding: 15px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }

        .brand h2 {
            color: var(--blog-primary);
            font-size: 20px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: white;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--blog-hover);
        }

        /* BLOG DETAILS */

        .blog-container {
            max-width: 1000px;
            margin: 55px auto;
            padding: 0 25px;
        }

        .back-link {
            display: inline-block;
            color: var(--blog-primary);
            font-weight: bold;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .back-link:hover {
            color: var(--blog-hover);
        }

        .blog-article {
            background: var(--blog-card);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,0.07);
        }

        .blog-cover {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            display: block;
        }

        .blog-body {
            padding: 45px;
        }

        .blog-category {
            display: inline-block;
            background: var(--blog-primary);
            color: var(--blog-secondary);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .blog-title {
            font-size: 36px;
            line-height: 1.35;
            color: var(--blog-text);
            margin-bottom: 18px;
        }

        .blog-date {
            color: var(--blog-muted);
            font-size: 14px;
            margin-bottom: 30px;
        }

        .blog-content {
            color: var(--blog-text);
            font-size: 16px;
            line-height: 1.9;
            overflow-wrap: anywhere;
        }

        .blog-content p {
            margin-bottom: 18px;
        }

        .blog-content h1,
        .blog-content h2,
        .blog-content h3 {
            color: var(--blog-text);
            margin: 25px 0 15px;
        }

        .blog-content ul,
        .blog-content ol {
            margin: 15px 0 20px 25px;
        }

        .blog-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .blog-content a {
            color: var(--blog-primary);
            text-decoration: underline;
        }

        .blog-content a:hover {
            color: var(--blog-hover);
        }

        .blog-content blockquote {
            border-left: 4px solid var(--blog-primary);
            padding: 12px 20px;
            margin: 20px 0;
            background: var(--blog-background);
        }

        .blog-footer {
            border-top: 1px solid var(--blog-border);
            margin-top: 35px;
            padding-top: 25px;
        }

        .back-button {
            display: inline-block;
            background: var(--blog-primary);
            color: var(--blog-secondary);
            padding: 13px 22px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        .back-button:hover {
            background: var(--blog-hover);
            color: var(--blog-header);
            transform: translateY(-2px);
        }

        /* FOOTER */

        .footer {
            background: var(--blog-footer);
            color: white;
            padding: 35px 7%;
            text-align: center;
            margin-top: 60px;
        }

        .footer p {
            color: #C5CCD7;
            font-size: 14px;
            line-height: 1.8;
        }

        /* RESPONSIVE */

        @media (max-width: 600px) {
            .navbar {
                justify-content: center;
            }

            .nav-links {
                justify-content: center;
                gap: 15px;
            }

            .blog-container {
                margin: 30px auto;
                padding: 0 15px;
            }

            .blog-body {
                padding: 25px 20px;
            }

            .blog-title {
                font-size: 27px;
            }

            .blog-cover {
                max-height: 300px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <header class="navbar">

        <a href="{{ route('home') }}" class="brand">

            @if($settings?->logo)
                <img
                    src="{{ asset('storage/' . $settings->logo) }}"
                    alt="Company Logo"
                >
            @endif

            <h2>
                {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}
            </h2>

        </a>

        <nav class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('home') }}#about">About Us</a>
            <a href="{{ route('home') }}#services">Services</a>
            <a href="{{ route('home') }}#projects">Projects</a>
            <a href="{{ route('videos.index') }}">Videos</a>
            <a href="{{ route('blogs.index') }}">Blogs</a>
            <a href="{{ route('home') }}#contact">Contact</a>
        </nav>

    </header>


    <!-- BLOG DETAILS -->

    <main class="blog-container">

        <a href="{{ route('blogs.index') }}" class="back-link">
            ← Back to All Blogs
        </a>

        <article class="blog-article">

            @if($blog->image)
                <img
                    src="{{ asset('storage/' . $blog->image) }}"
                    alt="{{ $blog->title }}"
                    class="blog-cover"
                >
            @endif

            <div class="blog-body">

                @if($blog->category)
                    <span class="blog-category">
                        {{ $blog->category }}
                    </span>
                @endif

                <h1 class="blog-title">
                    {{ $blog->title }}
                </h1>

                <p class="blog-date">
                    Published on
                    {{ $blog->published_at?->format('d F Y') }}
                </p>

                <div class="blog-content">
                    {!! $blog->content !!}
                </div>

                <div class="blog-footer">

                    <a href="{{ route('blogs.index') }}" class="back-button">
                        ← Back to Blogs
                    </a>

                </div>

            </div>

        </article>

    </main>


    <!-- FOOTER -->

    <footer class="footer">

        <p>
            &copy; {{ date('Y') }}
            {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}.
            All Rights Reserved.
        </p>

        <p>
            {{ $settings?->tagline ?? 'Engineering Excellence | Innovation | Quality' }}
        </p>

    </footer>

</body>
</html>
