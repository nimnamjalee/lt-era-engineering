
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Blogs | {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</title>

    <meta name="description" content="Latest engineering news, company updates and articles from LT ERA Engineering Group.">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @include('partials.website-colors')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --blogs-background: var(--site-background-color, #F3F5F8);
            --blogs-header: var(--site-header-color, #07182E);
            --blogs-footer: var(--site-footer-color, #04101F);
            --blogs-primary: var(--site-primary-button-color, #C6A15B);
            --blogs-secondary: var(--site-secondary-button-color, #07182E);
            --blogs-text: var(--site-text-color, #10243C);
            --blogs-hover: var(--site-hover-color, #D8B875);
            --blogs-muted: #68758A;
            --blogs-card: #FFFFFF;
            --blogs-image-background: #E5E9EF;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--blogs-background);
            color: var(--blogs-text);
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar {
            background: var(--blogs-header);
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
            color: var(--blogs-primary);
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

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--blogs-hover);
        }

        /* PAGE HERO */

        .page-hero {
            background: linear-gradient(
                135deg,
                var(--blogs-header),
                var(--blogs-secondary)
            );
            padding: 75px 7%;
            text-align: center;
            color: white;
        }

        .page-hero h1 {
            font-size: 42px;
            color: var(--blogs-primary);
            margin-bottom: 15px;
        }

        .page-hero p {
            font-size: 16px;
            line-height: 1.7;
            max-width: 700px;
            margin: auto;
            color: #E0E7F0;
        }

        /* BLOG SECTION */

        .blogs-section {
            padding: 65px 7%;
            min-height: 400px;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-heading h2 {
            font-size: 32px;
            color: var(--blogs-text);
            margin-bottom: 12px;
        }

        .section-heading span {
            display: block;
            width: 65px;
            height: 4px;
            background: var(--blogs-primary);
            margin: auto;
        }

        .blogs-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 28px;
        }

        .blog-card {
            background: var(--blogs-card);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.07);
            transition: 0.3s;
            display: flex;
            flex-direction: column;
        }

        .blog-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .blog-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: var(--blogs-image-background);
        }

        .blog-content {
            padding: 24px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .blog-category {
            display: inline-block;
            background: var(--blogs-primary);
            color: var(--blogs-secondary);
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            width: fit-content;
            margin-bottom: 13px;
        }

        .blog-date {
            color: var(--blogs-muted);
            font-size: 13px;
            margin-bottom: 12px;
        }

        .blog-content h3 {
            color: var(--blogs-text);
            font-size: 21px;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .blog-description {
            color: var(--blogs-muted);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
            flex: 1;
        }

        .read-more {
            display: inline-block;
            background: var(--blogs-primary);
            color: var(--blogs-secondary);
            padding: 11px 19px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            width: fit-content;
            transition: 0.3s;
        }

        .read-more:hover {
            background: var(--blogs-hover);
            color: var(--blogs-header);
            transform: translateY(-2px);
        }

        /* EMPTY STATE */

        .no-blogs {
            text-align: center;
            padding: 55px 20px;
            background: var(--blogs-card);
            border-radius: 12px;
            max-width: 700px;
            margin: auto;
        }

        .no-blogs h3 {
            color: var(--blogs-text);
            font-size: 23px;
            margin-bottom: 12px;
        }

        .no-blogs p {
            color: var(--blogs-muted);
            line-height: 1.7;
        }

        /* FOOTER */

        .footer {
            background: var(--blogs-footer);
            color: white;
            padding: 35px 7%;
            text-align: center;
        }

        .footer p {
            color: #C5CCD7;
            font-size: 14px;
            line-height: 1.8;
        }

        .footer a {
            color: var(--blogs-primary);
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .blogs-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .navbar {
                justify-content: center;
            }

            .nav-links {
                justify-content: center;
                gap: 15px;
            }

            .page-hero h1 {
                font-size: 30px;
            }

            .blogs-grid {
                grid-template-columns: 1fr;
            }

            .blogs-section {
                padding: 45px 5%;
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
            <a href="{{ route('blogs.index') }}" class="active">Blogs</a>
            <a href="{{ route('home') }}#contact">Contact</a>
        </nav>

    </header>


    <!-- PAGE HERO -->

    <section class="page-hero">

        <h1>Our Blogs & News</h1>

        <p>
            Explore our latest company updates, engineering insights,
            project news and informative articles.
        </p>

    </section>


    <!-- BLOGS -->

    <section class="blogs-section">

        <div class="section-heading">
            <h2>Latest Articles</h2>
            <span></span>
        </div>

        @if($blogs->count() > 0)

            <div class="blogs-grid">

                @foreach($blogs as $blog)

                    <article class="blog-card">

                        @if($blog->image)

                            <img
                                src="{{ asset('storage/' . $blog->image) }}"
                                alt="{{ $blog->title }}"
                                class="blog-image"
                            >

                        @else

                            <div class="blog-image"></div>

                        @endif

                        <div class="blog-content">

                            @if($blog->category)
                                <span class="blog-category">
                                    {{ $blog->category }}
                                </span>
                            @endif

                            <p class="blog-date">
                                {{ $blog->published_at?->format('d M Y') }}
                            </p>

                            <h3>
                                {{ $blog->title }}
                            </h3>

                            <p class="blog-description">
                                {{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 130) }}
                            </p>

                            <a
                                href="{{ route('blogs.show', $blog->slug) }}"
                                class="read-more"
                            >
                                Read More →
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

        @else

            <div class="no-blogs">

                <h3>No Blog Articles Yet</h3>

                <p>
                    We are preparing informative articles and company updates.
                    Please visit us again soon.
                </p>

            </div>

        @endif

    </section>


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
