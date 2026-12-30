
@php
    $siteName = $settings?->site_name ?: 'Engineering Group';
    $siteTagline = $settings?->tagline ?: '';
    $siteLogo = $settings?->logo;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Careers | {{ $siteName }}</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @include('partials.website-colors')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: var(--site-header-color, #07182E);
            --navy-light: #102b50;
            --gold: var(--site-primary-button-color, #C6A15B);
            --white: #ffffff;
            --background: var(--site-background-color, #F3F5F8);
            --text: var(--site-text-color, #10243C);
            --muted: #68758a;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.7;
        }

        a {
            text-decoration: none;
        }

        /* NAVIGATION */

        .navbar {
            background: var(--site-header-color, #07182E);
            padding: 15px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            color: white;
            min-width: 0;
        }

        .brand img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            background: white;
            border-radius: 6px;
            padding: 4px;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .brand-text strong {
            color: white;
            font-size: 17px;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .brand-text small {
            color: var(--gold);
            font-size: 11px;
            letter-spacing: 1.5px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            color: white;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--site-hover-color, #D8B875);
        }

        /* HERO */

        .hero {
            background:
                linear-gradient(
                    120deg,
                    color-mix(in srgb, var(--site-header-color, #07182E) 97%, transparent),
                    color-mix(in srgb, var(--site-header-color, #07182E) 80%, #ffffff 20%)
                );
            padding: 100px 7%;
            text-align: center;
            color: white;
        }

        .hero-label {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 4px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 58px);
            margin-bottom: 18px;
            color: white;
        }

        .hero h1 span {
            color: var(--gold);
        }

        .hero p {
            max-width: 720px;
            margin: auto;
            color: #d5deeb;
            font-size: 16px;
        }

        .hero-button {
            display: inline-block;
            margin-top: 30px;
            padding: 13px 28px;
            background: var(--site-primary-button-color, #C6A15B);
            color: var(--site-secondary-button-color, #07182E);
            font-weight: bold;
            border-radius: 5px;
            transition: .3s;
        }

        .hero-button:hover {
            background: var(--site-hover-color, #D8B875);
            transform: translateY(-3px);
        }

        /* SECTIONS */

        .section {
            padding: 75px 7%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-heading small {
            color: var(--site-primary-button-color, #C6A15B);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: bold;
        }

        .section-heading h2 {
            color: var(--site-header-color, #07182E);
            font-size: 34px;
            margin-top: 8px;
        }

        .section-heading p {
            color: var(--muted);
            max-width: 700px;
            margin: 10px auto 0;
        }

        /* TEAM */

        .team-section {
            background: var(--site-background-color, #F3F5F8);
        }

        .team-card {
            max-width: 950px;
            margin: auto;
            padding: 35px;
            background: white;
            border-left: 5px solid var(--site-primary-button-color, #C6A15B);
            border-radius: 8px;
            box-shadow: 0 8px 30px rgba(7,27,54,.06);
        }

        .team-card h3 {
            color: var(--site-header-color, #07182E);
            font-size: 25px;
            margin-bottom: 12px;
        }

        .team-card p {
            color: var(--muted);
            margin-bottom: 12px;
            white-space: pre-line;
        }

        .team-size {
            display: inline-block;
            background: var(--site-header-color, #07182E);
            color: var(--site-primary-button-color, #C6A15B);
            padding: 7px 17px;
            border-radius: 30px;
            font-weight: bold;
            margin: 5px 0 20px;
        }

        /* ALERTS */

        .alert {
            max-width: 950px;
            margin: 25px auto;
            padding: 16px 20px;
            border-radius: 7px;
            font-size: 14px;
        }

        .alert-success {
            background: #e8f7ed;
            color: #176b35;
            border: 1px solid #b9e6c7;
        }

        .alert-error {
            background: #fff0f0;
            color: #a12626;
            border: 1px solid #f0c5c5;
        }

        .alert ul {
            padding-left: 20px;
        }

        /* VACANCIES */

        .vacancies-section {
            background: var(--background);
        }

        .vacancy-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 25px;
        }

        .vacancy-card {
            background: white;
            padding: 30px;
            border-radius: 9px;
            border: 1px solid #e5e9f0;
            border-top: 4px solid var(--site-primary-button-color, #C6A15B);
            box-shadow: 0 8px 25px rgba(7,27,54,.05);
            display: flex;
            flex-direction: column;
            transition: .3s;
        }

        .vacancy-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(7,27,54,.10);
        }

        .vacancy-card h3 {
            color: var(--site-header-color, #07182E);
            font-size: 22px;
            margin-bottom: 15px;
        }

        .job-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }

        .job-meta span {
            background: #edf1f7;
            color: #34445f;
            padding: 5px 11px;
            font-size: 12px;
            border-radius: 20px;
        }

        .vacancy-card h4 {
            color: var(--site-header-color, #07182E);
            margin: 18px 0 7px;
            font-size: 15px;
        }

        .vacancy-card .job-description {
            color: var(--muted);
            font-size: 14px;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .deadline {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e5e9f0;
            color: #9a7428;
            font-size: 13px;
            font-weight: bold;
        }

        .apply-area {
            margin-top: auto;
            padding-top: 22px;
        }

        .apply-button {
            display: block;
            width: 100%;
            text-align: center;
            background: var(--site-secondary-button-color, #07182E);
            color: white;
            padding: 13px 20px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }

        .apply-button:hover {
            background: var(--site-primary-button-color, #C6A15B);
            color: var(--site-secondary-button-color, #07182E);
        }

        .apply-unavailable {
            display: block;
            text-align: center;
            background: #edf1f7;
            color: var(--muted);
            padding: 12px;
            border-radius: 5px;
            font-size: 13px;
        }

        /* APPLICATION FORM */

        .application-form {
            margin-top: 18px;
            padding: 22px;
            background: #f8f9fc;
            border: 1px solid #e3e8f0;
            border-radius: 8px;
        }

        .application-form h4 {
            margin: 0 0 5px;
            font-size: 19px;
            color: var(--site-header-color, #07182E);
        }

        .application-form .form-description {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            color: var(--site-header-color, #07182E);
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d7deea;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            background: white;
            color: var(--text);
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--site-primary-button-color, #C6A15B);
            box-shadow: 0 0 0 3px rgba(214,173,85,.15);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 110px;
        }

        .form-group input[type="file"] {
            font-size: 12px;
            padding: 9px;
        }

        .file-help {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .field-error {
            display: block;
            color: #b42318;
            font-size: 12px;
            margin-top: 5px;
        }

        .submit-application {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 5px;
            background: var(--site-primary-button-color, #C6A15B);
            color: var(--site-secondary-button-color, #07182E);
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }

        .submit-application:hover {
            background: var(--site-hover-color, #D8B875);
        }

        .form-note {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            margin-top: 12px;
        }

        .no-vacancies {
            background: white;
            text-align: center;
            padding: 45px 25px;
            border-radius: 8px;
            border: 1px solid #e5e9f0;
        }

        .no-vacancies h3 {
            color: var(--site-header-color, #07182E);
            margin-bottom: 10px;
        }

        .no-vacancies p {
            color: var(--muted);
        }

        /* FOOTER */

        footer {
            background: var(--site-footer-color, #04101F);
            color: #cbd5e1;
            text-align: center;
            padding: 30px 7%;
            font-size: 13px;
        }

        footer strong {
            color: var(--site-primary-button-color, #C6A15B);
        }

        /* RESPONSIVE */

        @media(max-width: 750px) {
            .navbar {
                flex-direction: column;
            }

            .nav-links {
                justify-content: center;
                flex-wrap: wrap;
                gap: 15px;
            }

            .hero {
                padding: 75px 6%;
            }

            .section {
                padding: 55px 6%;
            }

            .section-heading h2 {
                font-size: 27px;
            }

            .team-card {
                padding: 25px;
            }
        }

        @media(max-width: 420px) {
            .brand-text strong {
                font-size: 14px;
            }

            .brand img {
                width: 45px;
                height: 45px;
            }

            .vacancy-card {
                padding: 22px;
            }

            .application-form {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->

    <nav class="navbar">

        <a href="{{ route('home') }}" class="brand">

            @if($siteLogo)
                <img
                    src="{{ asset('storage/' . $siteLogo) }}"
                    alt="{{ $siteName }} Logo"
                >
            @endif

            <span class="brand-text">
                <strong>{{ $siteName }}</strong>

                @if($siteTagline)
                    <small>{{ $siteTagline }}</small>
                @endif
            </span>

        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('home') }}#projects">Projects</a>
            <a href="{{ route('blogs.index') }}">Blogs</a>
            <a href="{{ route('videos.index') }}">Videos</a>
            <a href="{{ route('careers') }}" class="active">Careers</a>
        </div>

    </nav>


    <!-- HERO SECTION -->

    <section class="hero">

        <div class="hero-label">Career Opportunities</div>

        <h1>
            Join Our <span>Team</span>
        </h1>

        <p>
            Be a part of {{ $siteName }}.
            Explore career opportunities, develop your skills
            and grow with our engineering team.
        </p>

        <a href="#vacancies" class="hero-button">
            Explore Job Opportunities
        </a>

    </section>


    <!-- SUCCESS MESSAGE -->

    @if(session('application_success'))
        <div class="alert alert-success">
            <strong>Application Submitted!</strong><br>
            {{ session('application_success') }}
        </div>
    @endif


    <!-- VALIDATION ERRORS -->

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Please check the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- TEAM DETAILS -->

    <section class="section team-section">

        <div class="section-heading">
            <small>Our People</small>
            <h2>Meet Our Team</h2>

            <p>
                Learn more about our team and the people
                behind our engineering services.
            </p>
        </div>

        <div class="team-card">

            @if($careerSettings)

                <h3>
                    {{ $careerSettings->heading ?: 'Our Team' }}
                </h3>

                @if($careerSettings->team_size)
                    <div class="team-size">
                        {{ $careerSettings->team_size }} Team Members
                    </div>
                @endif

                @if($careerSettings->introduction)
                    <p>{{ $careerSettings->introduction }}</p>
                @endif

                @if($careerSettings->team_description)
                    <p>{{ $careerSettings->team_description }}</p>
                @endif

            @else

                <h3>Our Team</h3>

                <p>
                    Our team is dedicated to delivering quality
                    engineering solutions through teamwork,
                    knowledge and professional commitment.
                </p>

            @endif

        </div>

    </section>


    <!-- JOB VACANCIES -->

    <section class="section vacancies-section" id="vacancies">

        <div class="section-heading">

            <small>Build Your Future</small>

            <h2>Current Job Vacancies</h2>

            <p>
                Explore our current career opportunities
                and find a position that matches your skills.
            </p>

        </div>


        @if(isset($vacancies) && $vacancies->count() > 0)

            <div class="vacancy-grid">

                @foreach($vacancies as $vacancy)

                    <article class="vacancy-card">

                        <h3>{{ $vacancy->job_title }}</h3>

                        <div class="job-meta">

                            @if($vacancy->department)
                                <span>{{ $vacancy->department }}</span>
                            @endif

                            @if($vacancy->location)
                                <span>{{ $vacancy->location }}</span>
                            @endif

                            @if($vacancy->employment_type)
                                <span>{{ $vacancy->employment_type }}</span>
                            @endif

                        </div>


                        @if($vacancy->description)
                            <h4>Job Description</h4>

                            <div class="job-description">
                                {{ $vacancy->description }}
                            </div>
                        @endif


                        @if($vacancy->responsibilities)
                            <h4>Responsibilities</h4>

                            <div class="job-description">
                                {{ $vacancy->responsibilities }}
                            </div>
                        @endif


                        @if($vacancy->qualifications)
                            <h4>Qualifications</h4>

                            <div class="job-description">
                                {{ $vacancy->qualifications }}
                            </div>
                        @endif


                        @if($vacancy->application_deadline)
                            <div class="deadline">
                                Application Deadline:
                                {{ \Carbon\Carbon::parse($vacancy->application_deadline)->format('d M Y') }}
                            </div>
                        @endif


                        <!-- APPLY FORM -->

                        <div class="apply-area">

                            @if(
                                $vacancy->is_active &&
                                $vacancy->application_deadline &&
                                \Carbon\Carbon::parse($vacancy->application_deadline)->endOfDay()->isFuture()
                            )

                                <details
                                    class="application-details"
                                    @if($errors->any() && old('job_vacancy_id') == $vacancy->id)
                                        open
                                    @endif
                                >

                                    <summary class="apply-button">
                                        Apply Now
                                    </summary>

                                    <div class="application-form">

                                        <h4>Job Application</h4>

                                        <p class="form-description">
                                            Apply for {{ $vacancy->job_title }}.
                                            Please complete the form below.
                                        </p>

                                        <form
                                            action="{{ route('careers.apply') }}"
                                            method="POST"
                                            enctype="multipart/form-data"
                                        >

                                            @csrf

                                            <input
                                                type="hidden"
                                                name="job_vacancy_id"
                                                value="{{ $vacancy->id }}"
                                            >

                                            <div class="form-group">

                                                <label for="applicant_name_{{ $vacancy->id }}">
                                                    Full Name *
                                                </label>

                                                <input
                                                    type="text"
                                                    id="applicant_name_{{ $vacancy->id }}"
                                                    name="applicant_name"
                                                    value="{{ old('applicant_name') }}"
                                                    placeholder="Enter your full name"
                                                    maxlength="255"
                                                    required
                                                >

                                                @error('applicant_name')
                                                    <span class="field-error">{{ $message }}</span>
                                                @enderror

                                            </div>


                                            <div class="form-group">

                                                <label for="email_{{ $vacancy->id }}">
                                                    Email Address *
                                                </label>

                                                <input
                                                    type="email"
                                                    id="email_{{ $vacancy->id }}"
                                                    name="email"
                                                    value="{{ old('email') }}"
                                                    placeholder="Enter your email address"
                                                    maxlength="255"
                                                    required
                                                >

                                                @error('email')
                                                    <span class="field-error">{{ $message }}</span>
                                                @enderror

                                            </div>


                                            <div class="form-group">

                                                <label for="phone_{{ $vacancy->id }}">
                                                    Phone Number *
                                                </label>

                                                <input
                                                    type="tel"
                                                    id="phone_{{ $vacancy->id }}"
                                                    name="phone"
                                                    value="{{ old('phone') }}"
                                                    placeholder="Enter your phone number"
                                                    maxlength="30"
                                                    required
                                                >

                                                @error('phone')
                                                    <span class="field-error">{{ $message }}</span>
                                                @enderror

                                            </div>


                                            <div class="form-group">

                                                <label for="cover_letter_{{ $vacancy->id }}">
                                                    Cover Letter
                                                </label>

                                                <textarea
                                                    id="cover_letter_{{ $vacancy->id }}"
                                                    name="cover_letter"
                                                    placeholder="Tell us why you are interested in this position..."
                                                >{{ old('cover_letter') }}</textarea>

                                                @error('cover_letter')
                                                    <span class="field-error">{{ $message }}</span>
                                                @enderror

                                            </div>


                                            <div class="form-group">

                                                <label for="cv_{{ $vacancy->id }}">
                                                    Upload Your CV (PDF) *
                                                </label>

                                                <input
                                                    type="file"
                                                    id="cv_{{ $vacancy->id }}"
                                                    name="cv"
                                                    accept=".pdf,application/pdf"
                                                    required
                                                >

                                                <span class="file-help">
                                                    PDF files only. Maximum file size: 5MB.
                                                </span>

                                                @error('cv')
                                                    <span class="field-error">{{ $message }}</span>
                                                @enderror

                                            </div>


                                            <button
                                                type="submit"
                                                class="submit-application"
                                            >
                                                Submit Application
                                            </button>

                                            <p class="form-note">
                                                Your application will be sent to the recruitment team.
                                            </p>

                                        </form>

                                    </div>

                                </details>

                            @else

                                <span class="apply-unavailable">
                                    Applications are closed for this vacancy.
                                </span>

                            @endif

                        </div>

                    </article>

                @endforeach

            </div>

        @else

            <div class="no-vacancies">

                <h3>No Current Vacancies</h3>

                <p>
                    There are currently no active job vacancies.
                    Please visit this page again for future opportunities.
                </p>

            </div>

        @endif

    </section>


    <!-- FOOTER -->

    <footer>

        <p>
            &copy; {{ date('Y') }}
            <strong>{{ $siteName }}</strong>.
            All Rights Reserved.
        </p>

    </footer>

</body>
</html>
