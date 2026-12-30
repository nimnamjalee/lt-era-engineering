
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Upload Video | LT ERA ENGINEERING GROUP</title>

    @include('partials.website-colors')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --video-background: var(--site-background-color, #F3F5F8);
            --video-header: var(--site-header-color, #07182E);
            --video-primary: var(--site-primary-button-color, #C6A15B);
            --video-secondary: var(--site-secondary-button-color, #07182E);
            --video-text: var(--site-text-color, #10243C);
            --video-hover: var(--site-hover-color, #D8B875);
        }

        body {
            background: var(--video-background);
            color: var(--video-text);
        }

        .header {
            background: var(--video-header);
            color: white;
            padding: 22px 5%;
            border-bottom: 3px solid var(--video-primary);
        }

        .header h2 {
            color: var(--video-primary);
        }

        .container {
            width: 90%;
            max-width: 850px;
            margin: 40px auto;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,.07);
        }

        .form-card h1 {
            color: var(--video-header);
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
            color: var(--video-header);
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #D9DEE7;
            border-radius: 5px;
            font-size: 14px;
            color: var(--video-text);
            background: white;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--video-primary);
            box-shadow: 0 0 0 3px rgba(198,161,91,.12);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input[type="file"] {
            background: #F8F9FC;
        }

        .hint {
            color: #888;
            font-size: 12px;
            margin-top: 7px;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkbox input {
            width: auto;
            accent-color: var(--video-primary);
        }

        .checkbox label {
            margin: 0;
        }

        .error {
            color: #D63031;
            font-size: 13px;
            margin-top: 6px;
        }

        .error-summary {
            background: #FDECEC;
            border: 1px solid #F5C2C0;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 13px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: .3s;
        }

        .btn-primary {
            background: var(--video-primary);
            color: var(--video-secondary);
        }

        .btn-primary:hover {
            background: var(--video-hover);
        }

        .btn-secondary {
            background: var(--video-secondary);
            color: white;
            border: 1px solid var(--video-primary);
        }

        .btn-secondary:hover {
            background: var(--video-primary);
            color: var(--video-secondary);
        }

        @media(max-width: 600px) {
            .form-card {
                padding: 22px;
            }

            .container {
                width: 92%;
                margin: 25px auto;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <h2>{{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</h2>
        <p>Video Management</p>
    </header>

    <div class="container">

        <div class="form-card">

            <h1>Upload New Video</h1>
            <p class="subtitle">Add an engineering project video to your website.</p>

            @if($errors->any())
                <div class="error-summary">
                    <strong>Please correct the following errors:</strong>

                    @foreach($errors->all() as $error)
                        <p class="error">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.videos.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label>Video Title *</label>

                    <input type="text"
                           name="title"
                           value="{{ old('title') }}"
                           placeholder="Enter video title"
                           required>

                    @error('title')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Video Category</label>

                    <select name="category">
                        <option value="">Select Category</option>

                        @foreach(['Civil Engineering', 'Mechanical Engineering', 'Electrical Engineering', 'Technology'] as $category)
                            <option value="{{ $category }}"
                                {{ old('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Video Description</label>

                    <textarea name="description"
                              placeholder="Write a short description...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Upload Video File *</label>

                    <input type="file"
                           name="video"
                           accept="video/mp4,video/quicktime,video/webm"
                           required>

                    <p class="hint">
                        Supported: MP4, MOV, WEBM. Maximum: 30 MB.
                    </p>

                    @error('video')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Video Thumbnail (Optional)</label>

                    <input type="file"
                           name="thumbnail"
                           accept="image/jpeg,image/png,image/webp">

                    <p class="hint">
                        JPG, PNG or WEBP. Maximum: 5 MB.
                    </p>

                    @error('thumbnail')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group checkbox">
                    <input type="checkbox"
                           name="is_published"
                           value="1"
                           id="publish"
                           {{ old('is_published') ? 'checked' : '' }}>

                    <label for="publish">
                        Publish this video on website
                    </label>
                </div>

                <div class="buttons">
                    <button type="submit" class="btn btn-primary">
                        Upload Video
                    </button>

                    <a href="{{ route('admin.videos.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>

    </div>

</body>
</html>
