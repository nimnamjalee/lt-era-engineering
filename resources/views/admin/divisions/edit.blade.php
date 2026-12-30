

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Engineering Division | LT ERA</title>

    @include('partials.website-colors')

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        :root {
            --division-background: var(--site-background-color, #F3F5F8);
            --division-header: var(--site-header-color, #07182E);
            --division-footer: var(--site-footer-color, #04101F);
            --division-primary: var(--site-primary-button-color, #C6A15B);
            --division-secondary: var(--site-secondary-button-color, #07182E);
            --division-text: var(--site-text-color, #10243C);
            --division-hover: var(--site-hover-color, #D8B875);

            --division-muted: #718096;
            --division-card: #FFFFFF;
            --division-border: #CCD3DF;
        }

        body {
            background: var(--division-background);
            padding: 30px;
            color: var(--division-text);
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: var(--division-card);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border: 1px solid var(--division-border);
        }

        h1 {
            color: var(--division-header);
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--division-muted);
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 18px 0 8px;
            color: var(--division-header);
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--division-border);
            border-radius: 6px;
            font-size: 15px;
            color: var(--division-text);
            background: #FFFFFF;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--division-primary);
            box-shadow: 0 0 0 2px rgba(198,161,91,0.12);
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        input[type="file"] {
            background: var(--division-background);
            cursor: pointer;
        }

        .current-image {
            margin-top: 12px;
        }

        .current-image img {
            width: 100%;
            max-width: 350px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--division-border);
            display: block;
        }

        .image-info {
            color: var(--division-muted);
            font-size: 13px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .check {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
        }

        .check input {
            width: auto;
            accent-color: var(--division-primary);
        }

        .check label {
            margin: 0;
            color: var(--division-text);
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button, .back {
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s ease;
        }

        button {
            background: var(--division-primary);
            color: var(--division-secondary);
        }

        button:hover {
            background: var(--division-hover);
        }

        .back {
            background: var(--division-secondary);
            color: #FFFFFF;
        }

        .back:hover {
            background: var(--division-header);
        }

        .error {
            color: #C0392B;
            font-size: 13px;
            margin-top: 5px;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 20px;
            }

            .buttons {
                flex-direction: column;
            }

            button, .back {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Engineering Division</h1>

    <p class="subtitle">
        Update the category name and its details.
    </p>

    <form
        action="{{ route('admin.divisions.update', $division) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        <!-- Division Name -->
        <label>Division Name *</label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $division->name) }}"
            required
        >

        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Description -->
        <label>Division Description</label>

        <textarea
            name="description"
            placeholder="Enter division details..."
        >{{ old('description', $division->description) }}</textarea>

        @error('description')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Icon -->
        <label>Icon (Emoji or Symbol)</label>

        <input
            type="text"
            name="icon"
            value="{{ old('icon', $division->icon) }}"
            placeholder="Example: 🏗️"
        >

        @error('icon')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Current Cover Image -->
        <label>Current Cover Image</label>

        @if($division->cover_image)

            <div class="current-image">
                <img
                    src="{{ asset('storage/' . $division->cover_image) }}"
                    alt="{{ $division->name }} Cover Image"
                >
            </div>

        @else

            <p class="image-info">
                No cover image has been uploaded yet.
            </p>

        @endif

        <!-- Upload New Image -->
        <label>Upload New Cover Image</label>

        <input
            type="file"
            name="cover_image"
            accept="image/jpeg,image/png,image/jpg,image/webp"
        >

        <p class="image-info">
            Select a new image only if you want to replace the current image.
            Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 5MB.
        </p>

        @error('cover_image')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Display Order -->
        <label>Display Order</label>

        <input
            type="number"
            name="sort_order"
            value="{{ old('sort_order', $division->sort_order) }}"
            min="0"
        >

        @error('sort_order')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Active Status -->
        <div class="check">

            <input
                type="checkbox"
                name="is_active"
                value="1"
                {{ old('is_active', $division->is_active) ? 'checked' : '' }}
            >

            <label>
                Active – Show on public website
            </label>

        </div>

        <!-- Buttons -->
        <div class="buttons">

            <button type="submit">
                Update Division
            </button>

            <a href="{{ route('admin.divisions.index') }}" class="back">
                Cancel
            </a>

        </div>

    </form>

</div>

</body>
</html>
