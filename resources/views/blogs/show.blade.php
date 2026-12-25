
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $blog->title }} | {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</title>

    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 160) }}">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #17243b;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */
        .navbar {
            background: #071a35;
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
            color: #d8b45a;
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
            color: #d8b45a;
        }

        /* BLOG DETAILS */
        .blog-container {
            max-width: 1000px;
            margin: 55px auto;
            padding: 0 25px;
        }

        .back-link {
            display: inline-block;
            color: #8b6a1d;
            font-weight: bold;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .back-link:hover {
            color: #071a35;
        }

        .blog-article {
            background: white;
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
            background: #f8edcf;
            color: #8b6a1d;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .blog-title {
            font-size: 36px;
            line-height: 1.35;
            color: #071a35;
            margin-bottom: 18px;
        }

        .blog-date {
            color: #777;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .blog-content {
            color: #39465a;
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
            color: #071a35;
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
            color: #98751e;
            text-decoration: underline;
        }

        .blog-content blockquote {
            border-left: 4px solid #d8b45a;
            padding: 12px 20px;
            margin: 20px 0;
            background: #f8f7f2;
        }

        .blog-footer {
            border-top: 1px solid #e5e8ed;
            margin-top: 35px;
            padding-top: 25px;
        }

        .back-button {
            display: inline-block;
            background: #071a35;
            color: #d8b45a;
            padding: 13px 22px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        .back-button:hover {
            background: #d8b45a;
            color: #071a35;
        }

        /* FOOTER */
        .footer {
            background: #071a35;
            color: white;
            padding: 35px 7%;
            text-align: center;
            margin-top: 60px;
        }

        .footer p {
            color: #c5ccd7;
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
            Engineering Excellence | Innovation | Quality
        </p>

    </footer>

</body>
</html>
