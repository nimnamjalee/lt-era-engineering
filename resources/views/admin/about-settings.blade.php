
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us Settings | LT ERA</title>

    @include('partials.website-colors')

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        :root {
            --about-background: var(--site-background-color, #F3F5F8);
            --about-header: var(--site-header-color, #07182E);
            --about-primary: var(--site-primary-button-color, #C6A15B);
            --about-secondary: var(--site-secondary-button-color, #07182E);
            --about-text: var(--site-text-color, #10243C);
            --about-hover: var(--site-hover-color, #D8B875);
        }

        body {
            background: var(--about-background);
            color: var(--about-text);
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            background: var(--about-header);
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-bottom: 3px solid var(--about-primary);
        }

        .header h1 {
            color: var(--about-primary);
            margin-bottom: 8px;
        }

        .header p {
            color: #DCE3ED;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
            color: var(--about-header);
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 13px;
            border: 1px solid #D5DCE5;
            border-radius: 7px;
            font-size: 14px;
            background: white;
            color: var(--about-text);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: var(--about-primary);
            box-shadow: 0 0 0 3px rgba(198,161,91,0.12);
        }

        .help-text {
            font-size: 12px;
            color: #777;
            margin-top: 6px;
        }

        .image-preview {
            margin-top: 15px;
        }

        .image-preview img {
            width: 220px;
            max-width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #DDD;
        }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            background: var(--about-primary);
            color: var(--about-secondary);
            border: none;
            border-radius: 7px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            transition: .3s;
        }

        .btn:hover {
            background: var(--about-hover);
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--about-header);
            text-decoration: none;
            font-weight: bold;
        }

        .back-btn:hover {
            color: var(--about-primary);
        }

        .success {
            background: #D1FAE5;
            color: #065F46;
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .error {
            color: #DC2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .required {
            color: #DC2626;
        }

        .error-summary {
            background: #FEE2E2;
            color: #991B1B;
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back-btn">
        ← Back to Dashboard
    </a>

    <div class="header">
        <h1>About Us Management</h1>
        <p>Manage your company's introduction, vision, mission and core values.</p>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-summary">
            <strong>Please check the following errors.</strong>

            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">

        <form action="{{ route('admin.about.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <!-- About Heading -->
            <div class="form-group">
                <label>About Us Heading <span class="required">*</span></label>

                <input type="text"
                       name="about_heading"
                       value="{{ old('about_heading', $settings?->about_heading ?? '') }}"
                       placeholder="Engineering a Better Tomorrow"
                       required>

                @error('about_heading')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Company Introduction -->
            <div class="form-group">
                <label>Company Introduction</label>

                <textarea name="company_introduction"
                          placeholder="Write your company introduction here...">{{ old('company_introduction', $settings?->company_introduction ?? '') }}</textarea>

                @error('company_introduction')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Vision -->
            <div class="form-group">
                <label>Our Vision</label>

                <textarea name="vision"
                          placeholder="Write your company vision here...">{{ old('vision', $settings?->vision ?? '') }}</textarea>

                @error('vision')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Mission -->
            <div class="form-group">
                <label>Our Mission</label>

                <textarea name="mission"
                          placeholder="Write your company mission here...">{{ old('mission', $settings?->mission ?? '') }}</textarea>

                @error('mission')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Core Values -->
            <div class="form-group">
                <label>Our Core Values</label>

                <textarea name="core_values"
                          placeholder="Write your company's core values here...">{{ old('core_values', $settings?->core_values ?? '') }}</textarea>

                @error('core_values')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- About Us Image -->
            <div class="form-group">
                <label>About Us Image</label>

                <input type="file"
                       name="about_image"
                       accept="image/png,image/jpeg,image/webp">

                <p class="help-text">
                    Allowed formats: JPG, JPEG, PNG, WEBP. Maximum size: 5MB.
                </p>

                @error('about_image')
                    <div class="error">{{ $message }}</div>
                @enderror

                @if($settings?->about_image)
                    <div class="image-preview">
                        <p style="margin-bottom:8px;font-weight:bold;">
                            Current About Us Image
                        </p>

                        <img src="{{ asset('storage/' . $settings->about_image) }}"
                             alt="About Us Image">
                    </div>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit" class="btn">
                Save About Us Details
            </button>

        </form>

    </div>

</div>

</body>
</html>
