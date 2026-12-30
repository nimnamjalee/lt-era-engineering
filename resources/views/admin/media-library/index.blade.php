
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Media Library | {{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</title>

    @include('partials.website-colors')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --media-background: var(--site-background-color, #F3F5F8);
            --media-header: var(--site-header-color, #07182E);
            --media-primary: var(--site-primary-button-color, #C6A15B);
            --media-secondary: var(--site-secondary-button-color, #07182E);
            --media-text: var(--site-text-color, #10243C);
            --media-hover: var(--site-hover-color, #D8B875);
            --media-card: #FFFFFF;
            --media-border: #E2E8F0;
            --media-muted: #718096;
        }

        body {
            background: var(--media-background);
            color: var(--media-text);
        }

        .header {
            background: var(--media-header);
            color: white;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .brand h2 {
            color: var(--media-primary);
            font-size: 19px;
        }

        .brand p {
            font-size: 12px;
            margin-top: 5px;
        }

        .header a {
            color: white;
            text-decoration: none;
        }

        .header a:hover {
            color: var(--media-hover);
        }

        .container {
            max-width: 1250px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .top-bar h1 {
            color: var(--media-header);
            font-size: 27px;
        }

        .top-bar p {
            color: var(--media-muted);
            margin-top: 7px;
            font-size: 14px;
        }

        .back-btn {
            background: var(--media-secondary);
            color: white;
            padding: 11px 17px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: var(--media-card);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            border-left: 4px solid var(--media-primary);
        }

        .stat-card h3 {
            color: var(--media-muted);
            font-size: 13px;
            margin-bottom: 10px;
        }

        .stat-card strong {
            color: var(--media-header);
            font-size: 25px;
        }

        .toolbar {
            background: var(--media-card);
            padding: 18px;
            border-radius: 10px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .toolbar input,
        .toolbar select {
            padding: 12px;
            border: 1px solid var(--media-border);
            border-radius: 6px;
            background: white;
            color: var(--media-text);
            outline: none;
        }

        .toolbar input {
            flex: 1;
            min-width: 200px;
        }

        .toolbar input:focus,
        .toolbar select:focus {
            border-color: var(--media-primary);
        }

        .filter-btn {
            background: var(--media-primary);
            color: var(--media-secondary);
            border: none;
            border-radius: 6px;
            padding: 12px 20px;
            font-weight: bold;
            cursor: pointer;
        }

        .message {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #d9f5e5;
            color: #167344;
        }

        .error {
            background: #ffe3e3;
            color: #b42318;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .image-card {
            background: var(--media-card);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
            border: 1px solid var(--media-border);
            min-width: 0;
        }

        .image-preview {
            width: 100%;
            height: 190px;
            background: #E9EDF2;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-info {
            padding: 15px;
        }

        .image-name {
            font-size: 13px;
            font-weight: bold;
            color: var(--media-header);
            overflow-wrap: anywhere;
            margin-bottom: 8px;
        }

        .image-path {
            font-size: 11px;
            color: var(--media-muted);
            overflow-wrap: anywhere;
            margin-bottom: 10px;
        }

        .image-size {
            font-size: 12px;
            color: var(--media-muted);
            margin-bottom: 12px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .used {
            background: #d9f5e5;
            color: #167344;
        }

        .unused {
            background: #fff2d5;
            color: #946200;
        }

        .image-actions {
            display: flex;
            gap: 8px;
        }

        .view-btn,
        .delete-btn {
            flex: 1;
            text-align: center;
            padding: 9px 5px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .view-btn {
            background: var(--media-secondary);
            color: white;
        }

        .delete-btn {
            background: #ffe3e3;
            color: #b42318;
        }

        .delete-btn:disabled {
            background: #E2E8F0;
            color: #94A3B8;
            cursor: not-allowed;
        }

        .empty {
            grid-column: 1 / -1;
            background: var(--media-card);
            padding: 60px 20px;
            border-radius: 10px;
            text-align: center;
            color: var(--media-muted);
        }

        .pagination {
            margin-top: 30px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination nav div {
            margin: 5px;
        }

        .pagination nav span,
        .pagination nav a {
            display: inline-block;
            padding: 9px 13px;
            border-radius: 5px;
            background: white;
            color: var(--media-header);
            text-decoration: none;
            border: 1px solid var(--media-border);
        }

        .pagination nav span[aria-current="page"] {
            background: var(--media-primary);
        }

        @media(max-width: 950px) {
            .gallery {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media(max-width: 650px) {
            .gallery {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .header {
                padding: 17px;
                flex-wrap: wrap;
            }

            .image-preview {
                height: 145px;
            }
        }

        @media(max-width: 400px) {
            .gallery {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="header">

    <div class="brand">

        @if($settings?->logo)
            <img
                src="{{ asset('storage/' . $settings->logo) }}"
                alt="Website Logo"
            >
        @endif

        <div>
            <h2>{{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</h2>

            <p>{{ $settings?->tagline ?? 'BUILDING THE FUTURE' }}</p>
        </div>

    </div>

    <a href="{{ route('admin.dashboard') }}">
        ← Dashboard
    </a>

</header>

<div class="container">

    <div class="top-bar">

        <div>
            <h1>Media Library</h1>
            <p>Manage all website images in one place.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            Back to Dashboard
        </a>

    </div>

    @if(session('success'))
        <div class="message success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="message error">
            {{ session('error') }}
        </div>
    @endif

    <div class="stats">

        <div class="stat-card">
            <h3>Images Found</h3>
            <strong>{{ $totalImages }}</strong>
        </div>

        <div class="stat-card">
            <h3>Current Page</h3>
            <strong>{{ $images->count() }}</strong>
        </div>

        <div class="stat-card">
            <h3>Total Pages</h3>
            <strong>{{ $images->lastPage() }}</strong>
        </div>

    </div>

    <form method="GET" action="{{ route('admin.media-library') }}" class="toolbar">

        <input
            type="text"
            name="search"
            placeholder="Search image name or folder..."
            value="{{ request('search') }}"
        >

        <select name="usage">
            <option value="">All Images</option>
            <option value="used" {{ request('usage') === 'used' ? 'selected' : '' }}>
                Currently Used
            </option>
            <option value="unused" {{ request('usage') === 'unused' ? 'selected' : '' }}>
                Unused Images
            </option>
        </select>

        <button type="submit" class="filter-btn">
            Search / Filter
        </button>

    </form>

    <div class="gallery">

        @forelse($images as $image)

            <div class="image-card">

                <div class="image-preview">
                    <img
                        src="{{ $image['url'] }}"
                        alt="{{ $image['name'] }}"
                        loading="lazy"
                    >
                </div>

                <div class="image-info">

                    <div class="image-name">
                        {{ $image['name'] }}
                    </div>

                    <div class="image-path">
                        {{ $image['path'] }}
                    </div>

                    <div class="image-size">
                        File size: {{ $image['formatted_size'] }}
                    </div>

                    @if($image['is_used'])
                        <span class="status used">
                            Currently Used
                        </span>
                    @else
                        <span class="status unused">
                            Unused
                        </span>
                    @endif

                    <div class="image-actions">

                        <a
                            href="{{ $image['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="view-btn"
                        >
                            View
                        </a>

                        @if(!$image['is_used'])

                            <form
                                action="{{ route('admin.media-library.destroy', ['media' => base64_encode($image['path'])]) }}"
                                method="POST"
                                style="flex:1;"
                                onsubmit="return confirm('Are you sure you want to permanently delete this image?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn" style="width:100%;">
                                    Delete
                                </button>
                            </form>

                        @else

                            <button
                                type="button"
                                class="delete-btn"
                                disabled
                                title="This image is currently used by the website."
                            >
                                In Use
                            </button>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="empty">
                <h2>No Images Found</h2>
                <p style="margin-top:10px;">
                    There are no images matching your search.
                </p>
            </div>

        @endforelse

    </div>

    <div class="pagination">
        {{ $images->links() }}
    </div>

</div>

</body>
</html>
