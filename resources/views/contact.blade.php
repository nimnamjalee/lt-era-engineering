
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us | {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @include('partials.website-colors')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #172b43;
        }

        :root {
            --navy: #07182e;
            --gold: #c6a15b;
            --white: #ffffff;
        }

        /* HEADER */

        header {
            background: var(--navy);
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: var(--gold);
            font-size: 21px;
            font-weight: bold;
            text-decoration: none;
        }

        nav {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        nav a:hover,
        nav a.active {
            color: var(--gold);
        }

        /* PAGE TITLE */

        .page-heading {
            background: linear-gradient(120deg, #07182e, #15375b);
            text-align: center;
            padding: 65px 20px;
            color: white;
        }

        .page-heading h1 {
            color: var(--gold);
            font-size: 38px;
            margin-bottom: 13px;
        }

        .page-heading p {
            font-size: 15px;
            color: #e1e8f0;
            line-height: 1.7;
        }

        /* MAIN CONTENT */

        .contact-container {
            max-width: 1150px;
            margin: 55px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 0.85fr 1.4fr;
            gap: 30px;
        }

        /* CONTACT INFORMATION */

        .contact-info {
            background: var(--navy);
            color: white;
            padding: 35px;
            border-radius: 12px;
        }

        .contact-info h2 {
            color: var(--gold);
            font-size: 25px;
            margin-bottom: 15px;
        }

        .contact-info > p {
            color: #d4deea;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .info-item {
            margin-bottom: 25px;
        }

        .info-item h3 {
            color: var(--gold);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .info-item p,
        .info-item a {
            color: white;
            font-size: 14px;
            line-height: 1.7;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        /* CONTACT FORM */

        .contact-form {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }

        .contact-form h2 {
            color: var(--navy);
            font-size: 25px;
            margin-bottom: 10px;
        }

        .contact-form .subtitle {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            color: var(--navy);
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce2e9;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
            background: #fafbfc;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--gold);
            background: white;
            box-shadow: 0 0 0 3px rgba(198,161,91,0.12);
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .required {
            color: #d93025;
        }

        .submit-btn {
            width: 100%;
            background: var(--navy);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: var(--gold);
            color: var(--navy);
        }

        /* ALERTS */

        .alert-success {
            background: #e8f7ed;
            color: #176b37;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: #fff0f0;
            color: #b42318;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .field-error {
            color: #c0392b;
            font-size: 12px;
            margin-top: 6px;
            display: block;
        }

        /* FOOTER */

        footer {
            background: var(--navy);
            color: white;
            padding: 25px 20px;
            text-align: center;
            font-size: 13px;
            line-height: 1.8;
        }

        footer span {
            color: var(--gold);
        }

        footer a {
            color: var(--gold);
            text-decoration: none;
        }

        /* RESPONSIVE */

        @media(max-width: 800px) {
            .contact-container {
                grid-template-columns: 1fr;
                margin: 30px auto;
            }
        }

        @media(max-width: 550px) {
            header {
                justify-content: center;
                text-align: center;
            }

            nav {
                justify-content: center;
                gap: 14px;
            }

            .page-heading {
                padding: 45px 15px;
            }

            .page-heading h1 {
                font-size: 29px;
            }

            .contact-info,
            .contact-form {
                padding: 25px 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->

<header>

    <a href="{{ route('home') }}" class="logo">
        {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}
    </a>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('home') }}#services">Services</a>
        <a href="{{ route('home') }}#projects">Projects</a>
        <a href="{{ route('blogs.index') }}">Blogs</a>
        <a href="{{ route('videos.index') }}">Videos</a>
        <a href="{{ route('contact') }}" class="active">Contact</a>
    </nav>

</header>


<!-- PAGE HEADING -->

<section class="page-heading">

    <h1>Contact Us</h1>

    <p>
        Have a project in mind or need engineering solutions?
        Get in touch with our team.
    </p>

</section>


<!-- CONTACT CONTENT -->

<div class="contact-container">


    <!-- COMPANY INFORMATION -->

    <div class="contact-info">

        <h2>Get In Touch</h2>

        <p>
            We are ready to assist you with your engineering
            requirements. Contact us for inquiries, project
            discussions and professional support.
        </p>


        <div class="info-item">

            <h3>Company Name</h3>

            <p>
                {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}
            </p>

        </div>


        <div class="info-item">

            <h3>Email Address</h3>

            @if($settings?->email)
                <a href="mailto:{{ $settings->email }}">
                    {{ $settings->email }}
                </a>
            @else
                <p>Email address not available</p>
            @endif

        </div>


        <div class="info-item">

            <h3>Phone Number</h3>

            @if($settings?->phone)
                <a href="tel:{{ $settings->phone }}">
                    {{ $settings->phone }}
                </a>
            @else
                <p>Phone number not available</p>
            @endif

        </div>


        <div class="info-item">

            <h3>Office Address</h3>

            <p>
                {{ $settings?->address ?? 'Address not available' }}
            </p>

        </div>

    </div>


    <!-- CONTACT FORM -->

    <div class="contact-form">

        <h2>Send Us a Message</h2>

        <p class="subtitle">
            Fill out the form below and our team will get back to you.
        </p>


        <!-- SUCCESS MESSAGE -->

        @if(session('success'))

            <div class="alert-success">
                {{ session('success') }}
            </div>

        @endif


        <!-- VALIDATION ERRORS -->

        @if($errors->any())

            <div class="alert-error">
                Please correct the errors below and try again.
            </div>

        @endif


        <form action="{{ route('contact.store') }}" method="POST">

            @csrf


            <div class="form-row">

                <div class="form-group">

                    <label>
                        Full Name <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter your full name"
                        value="{{ old('name') }}"
                        maxlength="255"
                        required
                    >

                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror

                </div>


                <div class="form-group">

                    <label>
                        Email Address <span class="required">*</span>
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email address"
                        value="{{ old('email') }}"
                        maxlength="255"
                        required
                    >

                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror

                </div>

            </div>


            <div class="form-row">

                <div class="form-group">

                    <label>Phone Number</label>

                    <input
                        type="text"
                        name="phone"
                        placeholder="Enter your phone number"
                        value="{{ old('phone') }}"
                        maxlength="30"
                    >

                    @error('phone')
                        <span class="field-error">{{ $message }}</span>
                    @enderror

                </div>


                <div class="form-group">

                    <label>
                        Subject <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="subject"
                        placeholder="Enter message subject"
                        value="{{ old('subject') }}"
                        maxlength="255"
                        required
                    >

                    @error('subject')
                        <span class="field-error">{{ $message }}</span>
                    @enderror

                </div>

            </div>


            <div class="form-group">

                <label>
                    Your Message <span class="required">*</span>
                </label>

                <textarea
                    name="message"
                    placeholder="Write your message here..."
                    maxlength="5000"
                    required
                >{{ old('message') }}</textarea>

                @error('message')
                    <span class="field-error">{{ $message }}</span>
                @enderror

            </div>


            <button type="submit" class="submit-btn">
                SEND MESSAGE
            </button>

        </form>

    </div>

</div>


<!-- FOOTER -->

<footer>

    <p>
        © {{ date('Y') }}
        <span>{{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</span>.
        All Rights Reserved.
    </p>

    <p>
        Engineering Excellence | Innovation | Reliability
    </p>

    <p>
        <a href="{{ route('home') }}">Back to Home</a>
    </p>

</footer>

</body>
</html>
