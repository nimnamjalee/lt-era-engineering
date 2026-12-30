
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $settings = $settings ?? \App\Models\WebsiteSetting::first();
        $siteName = $settings?->site_name ?: 'LT ERA ENGINEERING GROUP';
    @endphp

    <title>Manage Blogs | {{ $siteName }}</title>

    @include('partials.website-colors')

    <style>
        :root {
            --blogs-background: var(--site-background-color, #F3F5F8);
            --blogs-header: var(--site-header-color, #07182E);
            --blogs-footer: var(--site-footer-color, #04101F);
            --blogs-primary: var(--site-primary-button-color, #C6A15B);
            --blogs-secondary: var(--site-secondary-button-color, #07182E);
            --blogs-text: var(--site-text-color, #10243C);
            --blogs-hover: var(--site-hover-color, #D8B875);

            --blogs-card: #FFFFFF;
            --blogs-muted: #64748B;
            --blogs-border: #E5E7EB;
            --blogs-table-header: #F8FAFC;

            --blogs-success-bg: #D1FAE5;
            --blogs-success-text: #065F46;
            --blogs-draft-bg: #FEF3C7;
            --blogs-draft-text: #92400E;
            --blogs-danger: #DC2626;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: var(--blogs-background);
            color: var(--blogs-text);
            padding: 35px;
            min-height: 100vh;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        h1 {
            color: var(--blogs-header);
            font-size: 27px;
        }

        .topbar p {
            color: var(--blogs-muted);
            margin-top: 8px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            margin: 3px;
        }

        .btn-primary {
            background: var(--blogs-primary);
            color: var(--blogs-secondary);
        }

        .btn-primary:hover {
            background: var(--blogs-hover);
        }

        .btn-secondary {
            background: var(--blogs-secondary);
            color: #FFFFFF;
        }

        .btn-secondary:hover {
            background: var(--blogs-header);
        }

        .success {
            background: var(--blogs-success-bg);
            color: var(--blogs-success-text);
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            background: var(--blogs-card);
            border: 1px solid var(--blogs-border);
            border-radius: 10px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th,
        td {
            padding: 16px 12px;
            text-align: left;
            border-bottom: 1px solid var(--blogs-border);
            font-size: 13px;
            color: var(--blogs-text);
        }

        th {
            color: var(--blogs-header);
            background: var(--blogs-table-header);
        }

        .blog-image {
            width: 85px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .published {
            background: var(--blogs-success-bg);
            color: var(--blogs-success-text);
        }

        .draft {
            background: var(--blogs-draft-bg);
            color: var(--blogs-draft-text);
        }

        .edit-btn {
            display: inline-block;
            background: var(--blogs-secondary);
            color: #FFFFFF;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            transition: 0.3s;
        }

        .edit-btn:hover {
            background: var(--blogs-header);
        }

        .delete-btn {
            background: var(--blogs-danger);
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin-top: 7px;
        }

        .delete-btn:hover {
            background: #B91C1C;
        }

        .empty {
            text-align: center;
            padding: 50px 20px;
            color: var(--blogs-muted);
        }

        .empty h2 {
            color: var(--blogs-header);
        }

        .actions {
            min-width: 90px;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            h1 {
                font-size: 22px;
            }

            .topbar > div:last-child {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .btn {
                font-size: 12px;
                padding: 11px 14px;
            }

            .table-wrapper {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="topbar">

        <div>
            <h1>Blog Management</h1>
            <p>Manage your company articles and updates.</p>
        </div>

        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                Dashboard
            </a>

            <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
                + Add New Blog
            </a>
        </div>

    </div>


    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif


    <div class="table-wrapper">

        @if($blogs->count() > 0)

            <table>

                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Published Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($blogs as $blog)

                        <tr>

                            <td>
                                @if($blog->image)
                                    <img
                                        src="{{ asset('storage/' . $blog->image) }}"
                                        class="blog-image"
                                        alt="{{ $blog->title }}">
                                @else
                                    No Image
                                @endif
                            </td>

                            <td>
                                {{ $blog->title }}
                            </td>

                            <td>
                                {{ $blog->category ?? 'General' }}
                            </td>

                            <td>
                                @if($blog->is_published)
                                    <span class="status published">
                                        Published
                                    </span>
                                @else
                                    <span class="status draft">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($blog->published_at)
                                    {{ $blog->published_at->format('d M Y') }}
                                @else
                                    Not Published
                                @endif
                            </td>

                            <td class="actions">

                                <a href="{{ route('admin.blogs.edit', $blog) }}"
                                   class="edit-btn">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.blogs.destroy', $blog) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this blog?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        @else

            <div class="empty">
                <h2>No Blogs Available</h2>
                <p style="margin-top:10px;">
                    Click Add New Blog to create your first article.
                </p>
            </div>

        @endif

    </div>

</div>

</body>
</html>
