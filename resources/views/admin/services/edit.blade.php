
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Feature | Admin</title>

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
            --feature-primary: var(--site-primary-button-color, #C6A15B);
            --feature-secondary: var(--site-secondary-button-color, #07182E);
            --feature-text: var(--site-text-color, #10243C);
            --feature-hover: var(--site-hover-color, #D8B875);
            --feature-card: #FFFFFF;
            --feature-muted: #718096;
            --feature-border: #D8DEE8;
        }

        body {
            background: var(--feature-background);
            color: var(--feature-text);
            padding: 35px 20px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .form-card {
            background: var(--feature-card);
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.07);
            border-top: 4px solid var(--feature-primary);
        }

        h1 {
            color: var(--feature-header);
            margin-bottom: 10px;
        }

        .subtitle {
            color: var(--feature-muted);
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            margin-top: 20px;
            color: var(--feature-header);
        }

        input,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid var(--feature-border);
            border-radius: 7px;
            font-size: 15px;
            outline: none;
            color: var(--feature-text);
            background: #FFFFFF;
        }

        input:focus,
        textarea:focus {
            border-color: var(--feature-primary);
            box-shadow: 0 0 0 3px rgba(198,161,91,.12);
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 22px;
        }

        .checkbox-row input {
            width: auto;
            accent-color: var(--feature-primary);
        }

        .checkbox-row label {
            margin: 0;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 22px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: .3s;
        }

        .save {
            background: var(--feature-primary);
            color: var(--feature-secondary);
        }

        .save:hover {
            background: var(--feature-hover);
        }

        .back {
            background: var(--feature-secondary);
            color: #FFFFFF;
            border: 1px solid var(--feature-primary);
        }

        .back:hover {
            background: var(--feature-primary);
            color: var(--feature-secondary);
        }

        .error {
            color: #C0392B;
            font-size: 13px;
            margin-top: 6px;
        }

        @media(max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .form-card {
                padding: 22px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="form-card">

        <h1>Edit Why Choose Us Feature</h1>

        <p class="subtitle">
            Update the feature details displayed on your website.
        </p>

        <form action="{{ route('admin.services.features.update', $feature->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <label for="icon">Feature Icon</label>

            <input
                type="text"
                id="icon"
                name="icon"
                value="{{ old('icon', $feature->icon) }}"
                placeholder="Example: ⚙️">

            @error('icon')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="title">Feature Title *</label>

            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $feature->title) }}"
                placeholder="Enter feature title"
                required>

            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="description">Description *</label>

            <textarea
                id="description"
                name="description"
                placeholder="Enter feature description"
                required>{{ old('description', $feature->description) }}</textarea>

            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="sort_order">Display Order</label>

            <input
                type="number"
                id="sort_order"
                name="sort_order"
                value="{{ old('sort_order', $feature->sort_order) }}"
                min="0">

            @error('sort_order')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="checkbox-row">

                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $feature->is_active) ? 'checked' : '' }}>

                <label for="is_active">
                    Active (Display on website)
                </label>

            </div>

            <div class="buttons">

                <button type="submit" class="btn save">
                    Update Feature
                </button>

                <a href="{{ route('admin.services') }}" class="btn back">
                    Back to Features
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
