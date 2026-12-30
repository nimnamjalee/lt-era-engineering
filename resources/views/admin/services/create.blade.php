
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add New Feature | LT ERA ENGINEERING GROUP</title>

    @include('partials.website-colors')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --feature-background: var(--site-background-color, #F3F5F8);
            --feature-header: var(--site-header-color, #07182E);
            --feature-footer: var(--site-footer-color, #04101F);
            --feature-primary: var(--site-primary-button-color, #C6A15B);
            --feature-secondary: var(--site-secondary-button-color, #07182E);
            --feature-text: var(--site-text-color, #10243C);
            --feature-hover: var(--site-hover-color, #D8B875);
            --feature-muted: #64748B;
            --feature-card: #FFFFFF;
            --feature-border: #D9E0E8;
        }

        body {
            background: var(--feature-background);
            color: var(--feature-text);
        }

        .header {
            background: var(--feature-header);
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-bottom: 3px solid var(--feature-primary);
        }

        .header h2 {
            color: var(--feature-primary);
            font-size: 21px;
        }

        .header a {
            background: var(--feature-primary);
            color: var(--feature-secondary);
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
            transition: .3s;
        }

        .header a:hover {
            background: var(--feature-hover);
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            color: var(--feature-header);
            font-size: 27px;
            margin-bottom: 9px;
        }

        .page-heading p {
            color: var(--feature-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .card {
            background: var(--feature-card);
            border-radius: 10px;
            padding: 30px;
            border-top: 4px solid var(--feature-primary);
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            color: var(--feature-header);
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--feature-border);
            border-radius: 6px;
            outline: none;
            font-size: 14px;
            color: var(--feature-text);
            background: #FFFFFF;
        }

        input:focus,
        textarea:focus {
            border-color: var(--feature-primary);
            box-shadow: 0 0 0 3px rgba(198,161,91,0.12);
        }

        textarea {
            min-height: 130px;
            resize: vertical;
            line-height: 1.6;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
        }

        .checkbox-group input {
            width: 17px;
            height: 17px;
            accent-color: var(--feature-primary);
        }

        .checkbox-group label {
            margin: 0;
            font-weight: normal;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .save-button {
            background: var(--feature-primary);
            color: var(--feature-secondary);
            border: none;
            padding: 14px 25px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }

        .save-button:hover {
            background: var(--feature-hover);
        }

        .cancel-button {
            background: var(--feature-secondary);
            color: #FFFFFF;
            padding: 14px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            border: 1px solid var(--feature-primary);
            transition: .3s;
        }

        .cancel-button:hover {
            background: var(--feature-primary);
            color: var(--feature-secondary);
        }

        .errors {
            background: #FDECEC;
            color: #A12626;
            padding: 15px 20px;
            border-radius: 7px;
            margin-bottom: 20px;
            border-left: 4px solid #DC3545;
        }

        .footer {
            text-align: center;
            color: #8491A2;
            font-size: 12px;
            padding: 30px 15px;
            background: var(--feature-footer);
        }

        @media(max-width: 600px) {
            .header {
                padding: 20px;
            }

            .card {
                padding: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .buttons {
                flex-direction: column;
            }

            .save-button,
            .cancel-button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>{{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</h2>

    <a href="{{ route('admin.services') }}">
        ← Back to Services
    </a>
</header>

<main class="container">

    <div class="page-heading">
        <h1>Add New Feature</h1>
        <p>Add a new feature to your website's Why Choose Us section.</p>
    </div>

    @if($errors->any())
        <div class="errors">
            <strong>Please correct these errors:</strong>

            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="card">

        <form method="POST" action="{{ route('admin.services.features.store') }}">
            @csrf

            <div class="form-row">

                <div class="form-group">
                    <label for="icon">Feature Icon</label>

                    <input
                        type="text"
                        id="icon"
                        name="icon"
                        value="{{ old('icon') }}"
                        placeholder="Example: ✦">

                    @error('icon')
                        <p class="errors">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="title">Feature Title</label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Enter feature title"
                        required>

                    @error('title')
                        <p class="errors">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="form-group">
                <label for="description">Feature Description</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Enter feature description"
                    required>{{ old('description') }}</textarea>

                @error('description')
                    <p class="errors">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="sort_order">Display Order</label>

                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    min="0"
                    value="{{ old('sort_order', 6) }}">

                @error('sort_order')
                    <p class="errors">{{ $message }}</p>
                @enderror
            </div>

            <div class="checkbox-group">

                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    {{ old('is_active', true) ? 'checked' : '' }}>

                <label for="is_active">
                    Display this feature on the website
                </label>

            </div>

            <div class="buttons">

                <a href="{{ route('admin.services') }}" class="cancel-button">
                    Cancel
                </a>

                <button type="submit" class="save-button">
                    Save Feature
                </button>

            </div>

        </form>

    </section>

</main>

<footer class="footer">
    © {{ date('Y') }} LT ERA ENGINEERING GROUP. All Rights Reserved.
</footer>

</body>
</html>
