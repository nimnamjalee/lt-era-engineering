
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Projects | {{ $settings?->site_name ?? 'Website' }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            color: #17243a;
        }

        .header {
            background: #101e35;
            color: white;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .header-logo {
            width: 55px;
            height: 55px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }

        .header-brand h2 {
            color: #d6b66a;
            font-size: 20px;
            overflow-wrap: anywhere;
        }

        .header-brand p {
            color: white;
            font-size: 12px;
            margin-top: 5px;
        }

        .header a {
            color: white;
            text-decoration: none;
            white-space: nowrap;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .top-bar h1 {
            font-size: 26px;
        }

        .add-btn {
            background: #c5a45d;
            color: #101e35;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .search {
            width: 100%;
            max-width: 350px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .table-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #101e35;
            color: #d6b66a;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .ongoing {
            background: #fff2d5;
            color: #946200;
        }

        .completed {
            background: #d9f5e5;
            color: #167344;
        }

        .published {
            color: #167344;
            font-weight: bold;
        }

        .draft {
            color: #888;
            font-weight: bold;
        }

        .action a, .action button {
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            margin-right: 5px;
        }

        .edit {
            background: #e5edf9;
            color: #244c83;
        }

        .delete {
            background: #ffe3e3;
            color: #b42318;
        }

        .success {
            background: #d9f5e5;
            color: #167344;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        @media(max-width: 600px) {
            .header {
                padding: 18px;
                flex-wrap: wrap;
                gap: 15px;
            }

            .header-brand h2 {
                font-size: 16px;
            }

            .container {
                margin-top: 20px;
            }
        }
    </style>
</head>

<body>

<header class="header">

    <div class="header-brand">

        @if($settings?->logo)
            <img
                src="{{ asset('storage/' . $settings->logo) }}"
                alt="{{ $settings?->site_name ?? 'Website Logo' }}"
                class="header-logo"
            >
        @endif

        <div>
            <h2>{{ $settings?->site_name ?? 'Website' }}</h2>

            @if($settings?->tagline)
                <p>{{ $settings->tagline }}</p>
            @endif
        </div>

    </div>

    <a href="{{ route('admin.dashboard') }}">
        ← Dashboard
    </a>

</header>

<div class="container">

    <div class="top-bar">
        <h1>Projects Management</h1>

        <a href="{{ route('admin.projects.create') }}" class="add-btn">
            + Add New Project
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <input
        type="text"
        id="searchInput"
        class="search"
        placeholder="Search projects..."
    >

    <div class="table-box">

        <table id="projectsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Project Name</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Visibility</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $project->title }}</td>

                        <td>{{ $project->category }}</td>

                        <td>{{ $project->location ?? 'N/A' }}</td>

                        <td>
                            <span class="status {{ $project->status }}">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>

                        <td>
                            @if($project->is_published)
                                <span class="published">Published</span>
                            @else
                                <span class="draft">Draft</span>
                            @endif
                        </td>

                        <td class="action">
                            <a
                                href="{{ route('admin.projects.edit', $project->id) }}"
                                class="edit"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.projects.destroy', $project->id) }}"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Are you sure you want to delete this project?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            No projects added yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function () {

        let searchValue = this.value.toLowerCase();

        document.querySelectorAll('#projectsTable tbody tr').forEach(row => {

            row.style.display = row.innerText.toLowerCase().includes(searchValue)
                ? ''
                : 'none';

        });

    });
</script>

</body>
</html>
