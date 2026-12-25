
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Feature | Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F3F5F8;
            color: #10243C;
            padding: 35px 20px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .form-card {
            background: #fff;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.07);
        }

        h1 {
            color: #07182E;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #718096;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            margin-top: 20px;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #d8dee8;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #C6A15B;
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
        }

        .save {
            background: #C6A15B;
            color: #07182E;
        }

        .back {
            background: #07182E;
            color: #fff;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 6px;
        }

        @media(max-width: 600px) {
            .form-card {
                padding: 22px;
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
