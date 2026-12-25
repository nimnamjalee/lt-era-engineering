
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Blog | LT ERA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f5f9;
            padding: 35px 15px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        }

        h2 {
            color: #101e35;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin: 20px 0 8px;
            color: #101e35;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            min-height: 250px;
            resize: vertical;
        }

        input[type="file"] {
            background: #f8f9fb;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 22px 0;
        }

        .checkbox input {
            width: auto;
        }

        .checkbox label {
            margin: 0;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button, .back-btn {
            padding: 13px 25px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button {
            background: #c5a45d;
            color: #101e35;
        }

        .back-btn {
            background: #101e35;
            color: white;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        @media(max-width: 600px) {
            .container {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Add New Blog Article</h2>

    <p class="subtitle">
        Create a new article for LT ERA Engineering Group.
    </p>

    @if($errors->any())
        <div style="background:#fee2e2;padding:15px;border-radius:6px;color:#991b1b;">
            Please check the form fields below.
        </div>
    @endif

    <form action="{{ route('admin.blogs.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Blog Title *</label>
        <input type="text" name="title"
               value="{{ old('title') }}"
               placeholder="Enter blog title" required>

        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror


        <label>Category</label>
        <input type="text" name="category"
               value="{{ old('category') }}"
               placeholder="e.g. Civil Engineering">


        <label>Cover Image</label>
        <input type="file" name="image" accept="image/*">

        @error('image')
            <p class="error">{{ $message }}</p>
        @enderror


        <label>Blog Content *</label>
        <textarea name="content"
                  placeholder="Write your blog article here..."
                  required>{{ old('content') }}</textarea>

        @error('content')
            <p class="error">{{ $message }}</p>
        @enderror


        <div class="checkbox">
            <input type="checkbox" name="is_published"
                   value="1" id="is_published"
                   {{ old('is_published') ? 'checked' : '' }}>

            <label for="is_published">Publish this blog</label>
        </div>


        <div class="buttons">

            <button type="submit">Save Blog</button>

            <a href="{{ route('admin.blogs.index') }}"
               class="back-btn">Back</a>

        </div>

    </form>

</div>

</body>
</html>
