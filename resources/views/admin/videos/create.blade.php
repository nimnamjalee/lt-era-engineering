
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Upload Video | LT ERA ENGINEERING GROUP</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            color: #333;
        }

        .header {
            background: #101e35;
            color: white;
            padding: 22px 5%;
        }

        .header h2 {
            color: #d6b66a;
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
            color: #101e35;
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
            color: #101e35;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #d9dee7;
            border-radius: 5px;
            font-size: 14px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input[type="file"] {
            background: #f8f9fc;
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
        }

        .checkbox label {
            margin: 0;
        }

        .error {
            color: #d63031;
            font-size: 13px;
            margin-top: 6px;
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
        }

        .btn-primary {
            background: #c5a45d;
            color: #101e35;
        }

        .btn-secondary {
            background: #101e35;
            color: white;
        }

        @media(max-width: 600px) {
            .form-card {
                padding: 22px;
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
                <div class="error" style="margin-bottom:20px;">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.videos.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label>Video Title *</label>
                    <input type="text" name="title"
                           value="{{ old('title') }}"
                           placeholder="Enter video title" required>
                    @error('title') <p class="error">{{ $message }}</p> @enderror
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
                    <input type="file" name="video"
                           accept="video/mp4,video/quicktime,video/webm" required>
                    <p class="hint">Supported: MP4, MOV, WEBM. Maximum: 30 MB.</p>
                    @error('video') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label>Video Thumbnail (Optional)</label>
                    <input type="file" name="thumbnail"
                           accept="image/jpeg,image/png,image/webp">
                    <p class="hint">JPG, PNG or WEBP. Maximum: 5 MB.</p>
                    @error('thumbnail') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group checkbox">
                    <input type="checkbox" name="is_published" value="1"
                           id="publish" {{ old('is_published') ? 'checked' : '' }}>
                    <label for="publish">Publish this video on website</label>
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
