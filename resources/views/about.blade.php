
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        About Us | {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}
    </title>

    <meta name="description"
          content="{{ $settings?->company_introduction ?? 'Learn more about LT ERA Engineering Group.' }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #263449;
            line-height: 1.7;
        }

        :root {
            --navy: #071b35;
            --navy-light: #102d50;
            --gold: #c9a44c;
            --white: #ffffff;
            --light: #f5f7fa;
        }

        /* HEADER */

        header {
            background: var(--navy);
            padding: 15px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-area img {
            width: 65px;
            height: 65px;
            object-fit: contain;
        }

        .logo-text h2 {
            color: var(--white);
            font-size: 19px;
            letter-spacing: 1px;
        }

        .logo-text p {
            color: var(--gold);
            font-size: 11px;
        }

        nav {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav a {
            color: var(--white);
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        nav a:hover,
        nav a.active {
            color: var(--gold);
        }

        /* PAGE HERO */

        .page-hero {
            background:
                linear-gradient(rgba(7, 27, 53, 0.88),
                                rgba(7, 27, 53, 0.92)),
                linear-gradient(135deg, #102d50, #071b35);

            padding: 85px 7%;
            text-align: center;
            color: white;
        }

        .page-hero h1 {
            font-size: 43px;
            margin-bottom: 12px;
        }

        .page-hero h1 span {
            color: var(--gold);
        }

        .page-hero p {
            color: #dce3ec;
            font-size: 15px;
        }

        .breadcrumb {
            margin-top: 18px;
            font-size: 13px;
        }

        .breadcrumb a {
            color: var(--gold);
            text-decoration: none;
        }

        /* COMMON SECTION */

        .section {
            padding: 75px 8%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-heading span {
            color: var(--gold);
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 13px;
        }

        .section-heading h2 {
            color: var(--navy);
            font-size: 32px;
            margin-top: 8px;
        }

        .gold-line {
            width: 65px;
            height: 4px;
            background: var(--gold);
            margin: 15px auto;
            border-radius: 5px;
        }

        /* INTRODUCTION */

        .about-container {
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            gap: 55px;
            align-items: center;
        }

        .about-image {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.12);
        }

        .image-placeholder {
            width: 100%;
            height: 420px;
            background: linear-gradient(135deg, #102d50, #071b35);
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--gold);
            font-size: 25px;
            font-weight: bold;
            text-align: center;
            padding: 20px;
        }

        .about-content h2 {
            color: var(--navy);
            font-size: 30px;
            margin-bottom: 20px;
        }

        .about-content h2 span {
            color: var(--gold);
        }

        .about-content p {
            color: #596779;
            font-size: 15px;
            white-space: pre-line;
        }

        /* VISION MISSION */

        .vision-mission {
            background: var(--navy);
        }

        .vision-mission .section-heading h2 {
            color: white;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .info-card {
            background: #102d50;
            padding: 35px;
            border-radius: 12px;
            border: 1px solid rgba(201,164,76,0.35);
            transition: 0.3s;
        }

        .info-card:hover {
            transform: translateY(-6px);
            border-color: var(--gold);
        }

        .info-icon {
            width: 55px;
            height: 55px;
            background: rgba(201,164,76,0.15);
            color: var(--gold);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .info-card h3 {
            color: var(--gold);
            font-size: 22px;
            margin-bottom: 12px;
        }

        .info-card p {
            color: #dce3ec;
            font-size: 15px;
            white-space: pre-line;
        }

        /* CORE VALUES */

        .values-card {
            max-width: 950px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            border-left: 5px solid var(--gold);
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }

        .values-card p {
            color: #596779;
            font-size: 16px;
            white-space: pre-line;
            text-align: center;
        }

        /* CTA */

        .cta {
            background: #e9edf3;
            text-align: center;
            padding: 65px 8%;
        }

        .cta h2 {
            color: var(--navy);
            font-size: 30px;
            margin-bottom: 12px;
        }

        .cta p {
            color: #596779;
            margin-bottom: 25px;
        }

        .cta a {
            display: inline-block;
            background: var(--gold);
            color: var(--navy);
            text-decoration: none;
            padding: 13px 30px;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }

        .cta a:hover {
            background: var(--navy);
            color: white;
        }

        /* FOOTER */

        footer {
            background: var(--navy);
            color: white;
            padding: 35px 7%;
            text-align: center;
        }

        footer h3 {
            color: var(--gold);
            margin-bottom: 10px;
        }

        footer p {
            font-size: 13px;
            color: #cbd4df;
        }

        footer .footer-contact {
            margin-top: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {

            header {
                justify-content: center;
                text-align: center;
            }

            nav {
                justify-content: center;
            }

            .about-container {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .page-hero h1 {
                font-size: 32px;
            }

            .about-image,
            .image-placeholder {
                height: 300px;
            }
        }

        @media(max-width: 500px) {

            .section {
                padding: 50px 6%;
            }

            .page-hero {
                padding: 60px 5%;
            }

            .section-heading h2 {
                font-size: 26px;
            }

            .logo-text h2 {
                font-size: 16px;
            }

            nav {
                gap: 15px;
            }

            .values-card {
                padding: 25px;
            }
        }

    </style>
</head>

<body>

    <!-- HEADER -->

    <header>

        <div class="logo-area">

            @if($settings?->logo)
                <img src="{{ asset('storage/' . $settings->logo) }}"
                     alt="Company Logo">
            @endif

            <div class="logo-text">
                <h2>{{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</h2>

                <p>{{ $settings?->tagline ?? 'Engineering Excellence' }}</p>
            </div>

        </div>


        <nav>

            <a href="{{ route('home') }}">Home</a>

            <a href="{{ route('about') }}" class="active">About Us</a>

            <a href="{{ route('home') }}#services">Services</a>

            <a href="{{ route('home') }}#projects">Projects</a>

            <a href="{{ route('blogs.index') }}">Blogs</a>

            <a href="{{ route('videos.index') }}">Videos</a>

            <a href="{{ route('home') }}#contact">Contact</a>

        </nav>

    </header>


    <!-- PAGE HERO -->

    <section class="page-hero">

        <h1>About <span>Us</span></h1>

        <p>
            Discover our company, our vision and our commitment to engineering excellence.
        </p>

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            &nbsp; / &nbsp;
            About Us
        </div>

    </section>


    <!-- COMPANY INTRODUCTION -->

    <section class="section">

        <div class="about-container">

            <div>

                @if($settings?->about_image)

                    <img
                        src="{{ asset('storage/' . $settings->about_image) }}"
                        alt="About LT ERA Engineering Group"
                        class="about-image"
                    >

                @else

                    <div class="image-placeholder">
                        LT ERA ENGINEERING GROUP
                    </div>

                @endif

            </div>


            <div class="about-content">

                <h2>
                    {{ $settings?->about_heading ?? 'Engineering a Better Tomorrow' }}
                </h2>

                <div class="gold-line" style="margin-left:0;"></div>

                <p>{{ $settings?->company_introduction ?? $settings?->about_text ?? 'Welcome to LT ERA Engineering Group. We are committed to delivering quality engineering solutions.' }}</p>

            </div>

        </div>

    </section>


    <!-- VISION AND MISSION -->

    <section class="section vision-mission">

        <div class="section-heading">

            <span>Our Purpose</span>

            <h2>Our Vision & Mission</h2>

            <div class="gold-line"></div>

        </div>


        <div class="info-grid">


            <!-- VISION -->

            <div class="info-card">

                <div class="info-icon">◎</div>

                <h3>Our Vision</h3>

                <p>
                    {{ $settings?->vision ?? 'To become a trusted engineering company delivering innovative and sustainable solutions.' }}
                </p>

            </div>


            <!-- MISSION -->

            <div class="info-card">

                <div class="info-icon">✦</div>

                <h3>Our Mission</h3>

                <p>
                    {{ $settings?->mission ?? 'To provide reliable, high-quality engineering services through innovation, professionalism and dedication.' }}
                </p>

            </div>


        </div>

    </section>


    <!-- CORE VALUES -->

    <section class="section">

        <div class="section-heading">

            <span>What We Believe In</span>

            <h2>Our Core Values</h2>

            <div class="gold-line"></div>

        </div>


        <div class="values-card">

            <p>
                {{ $settings?->core_values ?? 'Quality | Integrity | Innovation | Teamwork | Customer Satisfaction' }}
            </p>

        </div>

    </section>


    <!-- CALL TO ACTION -->

    <section class="cta">

        <h2>Building the Future Together</h2>

        <p>
            Contact LT ERA Engineering Group to discuss your next engineering project.
        </p>

        <a href="{{ route('home') }}#contact">
            Contact Us
        </a>

    </section>


    <!-- FOOTER -->

    <footer>

        <h3>{{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</h3>

        <p>
            {{ $settings?->tagline ?? 'Engineering Excellence' }}
        </p>

        <div class="footer-contact">

            @if($settings?->email)
                <p>Email: {{ $settings->email }}</p>
            @endif

            @if($settings?->phone)
                <p>Phone: {{ $settings->phone }}</p>
            @endif

            @if($settings?->address)
                <p>Address: {{ $settings->address }}</p>
            @endif

        </div>

        <p style="margin-top:20px;">
            &copy; {{ date('Y') }}
            {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}.
            All Rights Reserved.
        </p>

    </footer>

</body>
</html>
