
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $settings = $settings ?? \App\Models\WebsiteSetting::first();
        $siteName = $settings?->site_name ?: 'LT ERA ENGINEERING GROUP';
    @endphp

    <title>Add New Blog | {{ $siteName }}</title>

    @include('partials.website-colors')

    <style>
        :root {
            --blog-background: var(--site-background-color, #F3F5F8);
            --blog-header: var(--site-header-color, #07182E);
            --blog-footer: var(--site-footer-color, #04101F);
            --blog-primary: var(--site-primary-button-color, #C6A15B);
            --blog-secondary: var(--site-secondary-button-color, #07182E);
            --blog-text: var(--site-text-color, #10243C);
            --blog-hover: var(--site-hover-color, #D8B875);

            --blog-card: #FFFFFF;
            --blog-border: #DCE2EA;
            --blog-muted: #758198;
            --blog-error: #DC2626;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: var(--blog-background);
            color: var(--blog-text);
            padding: 35px 15px;
            min-height: 100vh;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: var(--blog-card);
            padding: 35px;
            border-radius: 12px;
            border: 1px solid var(--blog-border);
            box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        }

        h2 {
            color: var(--blog-header);
            margin-bottom: 10px;
            font-size: 25px;
        }

        .subtitle {
            color: var(--blog-muted);
            margin-bottom: 30px;
            line-height: 1.6;
        }

        label {
            display: block;
            margin: 20px 0 8px;
            color: var(--blog-header);
            font-weight: bold;
            font-size: 14px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid var(--blog-border);
            border-radius: 6px;
            font-size: 14px;
            color: var(--blog-text);
            background: #FFFFFF;
            outline: none;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--blog-primary);
            box-shadow: 0 0 0 3px rgba(198,161,91,0.15);
        }

        textarea {
            min-height: 250px;
            resize: vertical;
            line-height: 1.6;
        }

        input[type="file"] {
            background: var(--blog-background);
            cursor: pointer;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 22px 0;
        }

        .checkbox input {
            width: auto;
            accent-color: var(--blog-primary);
            cursor: pointer;
        }

        .checkbox label {
            margin: 0;
            cursor: pointer;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        button,
        .back-btn {
            padding: 13px 25px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        button {
            background: var(--blog-primary);
            color: var(--blog-secondary);
        }

        button:hover {
            background: var(--blog-hover);
        }

        .back-btn {
            background: var(--blog-secondary);
            color: #FFFFFF;
        }

        .back-btn:hover {
            background: var(--blog-header);
        }

        .error {
            color: var(--blog-error);
            font-size: 13px;
            margin-top: 6px;
        }

        .error-summary {
            background: #FEE2E2;
            padding: 15px;
            border-radius: 6px;
            color: #991B1B;
            border: 1px solid #FECACA;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .container {
                padding: 22px;
            }

            h2 {
                font-size: 21px;
            }

            .buttons {
                flex-direction: column;
            }

            button,
            .back-btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Add New Blog Article</h2>

    <p class="subtitle">
        Create a new article for {{ $siteName }}.
    </p>

    @if($errors->any())
        <div class="error-summary">
            Please check the form fields below.
        </div>
    @endif

    <form action="{{ route('admin.blogs.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label for="title">Blog Title *</label>

        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title') }}"
            placeholder="Enter blog title"
            required
        >

        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror


        <label for="category">Category</label>

        <input
            type="text"
            id="category"
            name="category"
            value="{{ old('category') }}"
            placeholder="e.g. Civil Engineering"
        >

        @error('category')
            <p class="error">{{ $message }}</p>
        @enderror


        <label for="image">Cover Image</label>

        <input
            type="file"
            id="image"
            name="image"
            accept="image/*"
        >

        @error('image')
            <p class="error">{{ $message }}</p>
        @enderror


        <label for="content">Blog Content *</label>

        <textarea
            id="content"
            name="content"
            placeholder="Write your blog article here..."
            required
        >{{ old('content') }}</textarea>

        @error('content')
            <p class="error">{{ $message }}</p>
        @enderror


        <div class="checkbox">

            <input
                type="checkbox"
                name="is_published"
                value="1"
                id="is_published"
                {{ old('is_published') ? 'checked' : '' }}
            >

            <label for="is_published">
                Publish this blog
            </label>

        </div>


        <div class="buttons">

            <button type="submit">
                Save Blog
            </button>

            <a href="{{ route('admin.blogs.index') }}"
               class="back-btn">
                Back
            </a>

        </div>

    </form>

</div>

</body>
</html>
