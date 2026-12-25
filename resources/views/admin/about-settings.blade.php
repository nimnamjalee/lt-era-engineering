
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us Settings | LT ERA</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f5f8;
            color: #10243c;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            background: #07182e;
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #c6a15b;
            margin-bottom: 8px;
        }

        .header p {
            color: #dce3ed;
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
            color: #07182e;
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 13px;
            border: 1px solid #d5dce5;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #c6a15b;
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
            border: 1px solid #ddd;
        }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            background: #c6a15b;
            color: #07182e;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn:hover {
            background: #d8b875;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: #07182e;
            text-decoration: none;
            font-weight: bold;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .required {
            color: #dc2626;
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
        <div class="success" style="background:#fee2e2;color:#991b1b;">
            Please check the following errors.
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
                       value="{{ old('about_heading', $settings->about_heading) }}"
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
                          placeholder="Write your company introduction here...">{{ old('company_introduction', $settings->company_introduction) }}</textarea>

                @error('company_introduction')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>


            <!-- Vision -->
            <div class="form-group">
                <label>Our Vision</label>

                <textarea name="vision"
                          placeholder="Write your company vision here...">{{ old('vision', $settings->vision) }}</textarea>

                @error('vision')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>


            <!-- Mission -->
            <div class="form-group">
                <label>Our Mission</label>

                <textarea name="mission"
                          placeholder="Write your company mission here...">{{ old('mission', $settings->mission) }}</textarea>

                @error('mission')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>


            <!-- Core Values -->
            <div class="form-group">
                <label>Our Core Values</label>

                <textarea name="core_values"
                          placeholder="Write your company's core values here...">{{ old('core_values', $settings->core_values) }}</textarea>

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

                @if($settings->about_image)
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
