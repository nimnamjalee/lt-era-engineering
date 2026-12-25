
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Blogs | LT ERA ENGINEERING GROUP</title>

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
            padding: 35px;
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
            color: #07182e;
            font-size: 27px;
        }

        .topbar p {
            color: #64748b;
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
        }

        .btn-primary {
            background: #c6a15b;
            color: #07182e;
        }

        .btn-secondary {
            background: #07182e;
            color: white;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            background: white;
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

        th, td {
            padding: 16px 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
        }

        th {
            color: #64748b;
            background: #f8fafc;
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
            background: #d1fae5;
            color: #065f46;
        }

        .draft {
            background: #fef3c7;
            color: #92400e;
        }

        .edit-btn {
            background: #07182e;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin-top: 7px;
        }

        .empty {
            text-align: center;
            padding: 50px 20px;
            color: #64748b;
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
