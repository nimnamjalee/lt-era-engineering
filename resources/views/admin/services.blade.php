
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Services | LT ERA ENGINEERING GROUP</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f5f8;
            color: #172b43;
        }

        .header {
            background: #07182e;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h2 {
            color: #c6a15b;
            font-size: 21px;
        }

        .header a {
            background: #c6a15b;
            color: #07182e;
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
        }

        .container {
            max-width: 1050px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            color: #07182e;
            font-size: 27px;
            margin-bottom: 9px;
        }

        .page-heading p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .alert {
            padding: 15px 18px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #e7f7ed;
            color: #176b38;
            border-left: 4px solid #28a745;
        }

        .error {
            background: #fdecec;
            color: #a12626;
            border-left: 4px solid #dc3545;
        }

        .section-card {
            background: white;
            border-radius: 10px;
            padding: 28px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            border-top: 4px solid #c6a15b;
        }

        .section-card h2 {
            color: #07182e;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .section-description {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            color: #07182e;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d9e0e8;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
            color: #172b43;
            background: #fff;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #c6a15b;
            box-shadow: 0 0 0 3px rgba(198,161,91,0.12);
        }

        .form-group textarea {
            min-height: 110px;
            resize: vertical;
            line-height: 1.6;
        }

        .feature-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .feature-number {
            width: 42px;
            height: 42px;
            border-radius: 7px;
            background: #07182e;
            color: #c6a15b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 15px;
        }

        .feature-heading h2 {
            margin: 0;
            font-size: 18px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 20px;
        }

        .save-area {
            background: white;
            padding: 22px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .save-area p {
            color: #64748b;
            font-size: 13px;
        }

        .save-button {
            background: #c6a15b;
            color: #07182e;
            border: none;
            padding: 14px 28px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .save-button:hover {
            background: #07182e;
            color: white;
        }

        .footer {
            text-align: center;
            color: #8491a2;
            font-size: 12px;
            padding: 30px 15px;
        }

        @media(max-width: 600px) {
            .header {
                padding: 20px;
            }

            .container {
                margin-top: 25px;
            }

            .section-card {
                padding: 20px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .save-area {
                align-items: stretch;
                flex-direction: column;
            }

            .save-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>LT ERA ENGINEERING GROUP</h2>

    <a href="{{ route('admin.dashboard') }}">
        ← Back to Dashboard
    </a>
</header>


<main class="container">

    <div class="page-heading">
        <h1>Manage Why Choose Us Section</h1>

        <p>
            Edit the main heading, description and five feature cards
            displayed on your website's home page.
        </p>
    </div>


    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif


    @if($errors->any())
        <div class="alert error">
            <strong>Please correct the following errors:</strong>

            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form method="POST" action="{{ route('admin.services.update') }}">

        @csrf

        <!-- MAIN SECTION DETAILS -->

        <section class="section-card">

            <h2>Main Section Details</h2>

            <p class="section-description">
                Update the main heading and description of the
                Why Choose Us section.
            </p>

            <div class="form-group">
                <label for="why_us_heading">Main Heading</label>

                <input
                    type="text"
                    id="why_us_heading"
                    name="why_us_heading"
                    value="{{ old('why_us_heading', $settings->why_us_heading) }}"
                    required>
            </div>

            <div class="form-group">
                <label for="why_us_description">Section Description</label>

                <textarea
                    id="why_us_description"
                    name="why_us_description"
                    required>{{ old('why_us_description', $settings->why_us_description) }}</textarea>
            </div>

        </section>


        <!-- FEATURE CARDS -->

        @for($i = 1; $i <= 5; $i++)

            <section class="section-card">

                <div class="feature-heading">

                    <div class="feature-number">
                        {{ sprintf('%02d', $i) }}
                    </div>

                    <h2>Feature {{ sprintf('%02d', $i) }}</h2>

                </div>


                <div class="feature-grid">

                    <div class="form-group">

                        <label for="feature_{{ $i }}_icon">
                            Feature Icon
                        </label>

                        <input
                            type="text"
                            id="feature_{{ $i }}_icon"
                            name="feature_{{ $i }}_icon"
                            value="{{ old('feature_'.$i.'_icon', $settings->{'feature_'.$i.'_icon'}) }}"
                            placeholder="Example: ⭐">
                    </div>


                    <div class="form-group">

                        <label for="feature_{{ $i }}_title">
                            Feature Title
                        </label>

                        <input
                            type="text"
                            id="feature_{{ $i }}_title"
                            name="feature_{{ $i }}_title"
                            value="{{ old('feature_'.$i.'_title', $settings->{'feature_'.$i.'_title'}) }}"
                            required>
                    </div>

                </div>


                <div class="form-group">

                    <label for="feature_{{ $i }}_description">
                        Feature Description
                    </label>

                    <textarea
                        id="feature_{{ $i }}_description"
                        name="feature_{{ $i }}_description"
                        required>{{ old('feature_'.$i.'_description', $settings->{'feature_'.$i.'_description'}) }}</textarea>

                </div>

            </section>

        @endfor


        <!-- SAVE BUTTON -->

        <div class="save-area">

            <p>
                Make sure all five features are updated before saving.
            </p>

            <button type="submit" class="save-button">
                Save Changes
            </button>

        </div>

    </form>

</main>


<footer class="footer">
    © {{ date('Y') }} LT ERA ENGINEERING GROUP.
    All Rights Reserved.
</footer>

</body>
</html>
