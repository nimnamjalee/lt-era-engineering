
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Videos | LT ERA</title>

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
            --video-footer: var(--site-footer-color, #04101F);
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            border-bottom: 3px solid var(--video-primary);
        }

        .header h2 {
            color: var(--video-primary);
        }

        .container {
            width: 90%;
            max-width: 1250px;
            margin: 40px auto;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .page-heading h1 {
            color: var(--video-header);
        }

        .page-heading p {
            color: var(--video-text);
            margin-top: 6px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 13px;
            transition: .3s;
        }

        .btn-gold {
            background: var(--video-primary);
            color: var(--video-secondary);
        }

        .btn-gold:hover {
            background: var(--video-hover);
        }

        .btn-dark {
            background: var(--video-secondary);
            color: white;
            border: 1px solid var(--video-primary);
        }

        .btn-dark:hover {
            background: var(--video-primary);
            color: var(--video-secondary);
        }

        .btn-delete {
            background: #DC3545;
            color: white;
        }

        .btn-delete:hover {
            background: #B02A37;
        }

        .success-message {
            background: #D4EDDA;
            color: #155724;
            padding: 14px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .video-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .video-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0,0,0,.07);
            border: 1px solid rgba(0,0,0,.05);
        }

        .video-preview {
            width: 100%;
            aspect-ratio: 16 / 9;
            background: var(--video-header);
        }

        .video-preview video {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .video-details {
            padding: 20px;
        }

        .video-details h3 {
            color: var(--video-header);
            margin-bottom: 10px;
            font-size: 18px;
        }

        .video-details p {
            color: #777;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .category {
            color: var(--video-primary);
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            margin: 8px 0 15px;
        }

        .published {
            background: #D4EDDA;
            color: #155724;
        }

        .draft {
            background: #FFF3CD;
            color: #856404;
        }

        .video-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .empty-state {
            background: white;
            text-align: center;
            padding: 60px 20px;
            border-radius: 10px;
            color: #777;
        }

        .empty-state h2 {
            color: var(--video-header);
            margin-bottom: 12px;
        }

        @media(max-width: 950px) {
            .video-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .video-grid {
                grid-template-columns: 1fr;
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
    <div>
        <h2>{{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</h2>
        <p>Admin Video Management</p>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-dark">
        Dashboard
    </a>
</header>

<div class="container">

    <div class="page-heading">
        <div>
            <h1>Manage Videos</h1>
            <p>View and manage your uploaded project videos.</p>
        </div>

        <a href="{{ route('admin.videos.create') }}" class="btn btn-gold">
            + Upload New Video
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if($videos->isNotEmpty())

        <div class="video-grid">

            @foreach($videos as $video)

                <div class="video-card">

                    <div class="video-preview">

                        <video controls preload="metadata"
                            @if($video->thumbnail)
                                poster="{{ asset('storage/' . $video->thumbnail) }}"
                            @endif>

                            <source
                                src="{{ asset('storage/' . $video->video_path) }}"
                                type="video/mp4">

                            Your browser does not support video playback.

                        </video>

                    </div>

                    <div class="video-details">

                        <span class="category">
                            {{ $video->category ?? 'General' }}
                        </span>

                        <h3>{{ $video->title }}</h3>

                        <p>
                            {{ \Illuminate\Support\Str::limit($video->description, 100) }}
                        </p>

                        @if($video->is_published)
                            <span class="status published">Published</span>
                        @else
                            <span class="status draft">Draft</span>
                        @endif

                        <div class="video-actions">

                            <form action="{{ route('admin.videos.destroy', $video) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this video?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-delete">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty-state">
            <h2>No Videos Uploaded Yet</h2>
            <p>Upload your first engineering project video.</p>

            <br>

            <a href="{{ route('admin.videos.create') }}" class="btn btn-gold">
                Upload First Video
            </a>
        </div>

    @endif

</div>

</body>
</html>
