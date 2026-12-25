```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Website Branding | LT ERA</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f3f5f8;
            color: #10243c;
        }

        .header {
            background: #07182e;
            color: white;
            padding: 22px 35px;
            border-bottom: 3px solid #c6a15b;
        }

        .header h2 {
            margin: 0;
            color: #c6a15b;
        }

        .header p {
            margin-bottom: 0;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .panel {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        h3 {
            margin-top: 0;
            margin-bottom: 25px;
            color: #07182e;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dce5;
            border-radius: 5px;
            font-size: 14px;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #c6a15b;
            box-shadow: 0 0 0 2px rgba(198,161,91,.15);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        button {
            margin-top: 25px;
            background: #c6a15b;
            color: #07182e;
            border: none;
            padding: 13px 25px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }

        button:hover {
            background: #d8b875;
        }

        .success {
            padding: 12px;
            background: #e5f7eb;
            color: #176b35;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .error-box {
            padding: 12px;
            background: #fdecea;
            color: #c0392b;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 5px;
        }

        .logo-preview {
            max-width: 180px;
            max-height: 100px;
            object-fit: contain;
            display: block;
            margin-top: 12px;
            padding: 8px;
            border: 1px solid #e5e9ef;
            border-radius: 5px;
        }

        .back {
            color: #a47d36;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }

        .section-description {
            color: #718096;
            font-size: 13px;
            margin-top: -15px;
            margin-bottom: 20px;
        }

        /* ABOUT US SETTINGS BUTTON */

        .about-settings-box {
            margin-top: 25px;
            padding: 22px;
            background: #f8f9fb;
            border: 1px solid #e2e7ee;
            border-left: 4px solid #c6a15b;
            border-radius: 8px;
        }

        .about-settings-box h4 {
            color: #07182e;
            font-size: 17px;
            margin: 0 0 8px;
        }

        .about-settings-box p {
            color: #718096;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .about-settings-btn {
            display: inline-block;
            padding: 12px 20px;
            background: #07182e;
            color: #c6a15b;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            transition: .3s;
        }

        .about-settings-btn:hover {
            background: #c6a15b;
            color: #07182e;
        }

        @media (max-width: 600px) {
            .header {
                padding: 20px;
            }

            .container {
                margin: 20px auto;
                padding: 0 12px;
            }

            .panel {
                padding: 20px;
            }

            .about-settings-btn {
                display: block;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>LT ERA ENGINEERING GROUP</h2>
    <p>Website Administration</p>
</header>

<div class="container">

    <a class="back" href="{{ route('admin.dashboard') }}">
        ← Back to Dashboard
    </a>

    <div class="panel">

        <h3>Website Branding</h3>

        <p class="section-description">
            Manage your website name, logo and company information.
        </p>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error-box">
                <strong>Please correct the following errors:</strong>

                @foreach($errors->all() as $error)
                    <p class="error">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.branding.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <!-- Website Name -->

            <label>Website Name</label>

            <input
                type="text"
                name="site_name"
                value="{{ old('site_name', $settings->site_name) }}"
                required
            >

            <!-- Tagline -->

            <label>Tagline</label>

            <input
                type="text"
                name="tagline"
                value="{{ old('tagline', $settings->tagline) }}"
            >

            <!-- Website Logo -->

            <label>Website Logo</label>

            <input
                type="file"
                name="logo"
                accept="image/jpeg,image/png,image/webp"
            >

            @if($settings->logo)
                <img
                    class="logo-preview"
                    src="{{ asset('storage/' . $settings->logo) }}"
                    alt="Website Logo"
                >
            @endif

            <!-- Company Email -->

            <label>Company Email</label>

            <input
                type="email"
                name="email"
                value="{{ old('email', $settings->email) }}"
            >

            <!-- Phone Number -->

            <label>Phone Number</label>

            <input
                type="text"
                name="phone"
                value="{{ old('phone', $settings->phone) }}"
            >

            <!-- Company Address -->

            <label>Company Address</label>

            <input
                type="text"
                name="address"
                value="{{ old('address', $settings->address) }}"
            >

            <button type="submit">
                Save Website Branding
            </button>

        </form>

        <!-- ABOUT US SETTINGS -->

        <div class="about-settings-box">

            <h4>About Us Settings</h4>

            <p>
                Manage your company's introduction, vision, mission,
                core values and About Us image.
            </p>

            <a href="{{ route('admin.about') }}"
               class="about-settings-btn">
                Manage About Us Settings →
            </a>

        </div>

    </div>

</div>

</body>
</html>
```