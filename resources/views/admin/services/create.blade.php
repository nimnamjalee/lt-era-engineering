
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Feature | LT ERA ENGINEERING GROUP</title>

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
            max-width: 850px;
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

        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            border-top: 4px solid #c6a15b;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            color: #07182e;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d9e0e8;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
            color: #172b43;
        }

        input:focus, textarea:focus {
            border-color: #c6a15b;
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
            accent-color: #c6a15b;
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
            background: #c6a15b;
            color: #07182e;
            border: none;
            padding: 14px 25px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .cancel-button {
            background: #e8edf3;
            color: #07182e;
            padding: 14px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }

        .errors {
            background: #fdecec;
            color: #a12626;
            padding: 15px 20px;
            border-radius: 7px;
            margin-bottom: 20px;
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

            .save-button, .cancel-button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>LT ERA ENGINEERING GROUP</h2>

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
                </div>

            </div>

            <div class="form-group">
                <label for="description">Feature Description</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Enter feature description"
                    required>{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="sort_order">Display Order</label>

                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    min="0"
                    value="{{ old('sort_order', 6) }}">
            </div>

            <div class="checkbox-group">

                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    checked>

                <label for="is_active">Display this feature on the website</label>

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
