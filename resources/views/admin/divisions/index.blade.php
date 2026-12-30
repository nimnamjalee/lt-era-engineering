

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Engineering Divisions | LT ERA</title>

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
            --division-border: #E2E8F0;
        }

        body {
            background: var(--division-background);
            color: var(--division-text);
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            color: var(--division-header);
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--division-muted);
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .add {
            background: var(--division-primary);
            color: var(--division-secondary);
        }

        .add:hover {
            background: var(--division-hover);
        }

        .edit {
            background: var(--division-secondary);
            color: #FFFFFF;
        }

        .edit:hover {
            background: var(--division-header);
        }

        .delete {
            background: #C0392B;
            color: #FFFFFF;
        }

        .delete:hover {
            background: #962D22;
        }

        .back {
            background: var(--division-secondary);
            color: #FFFFFF;
        }

        .back:hover {
            background: var(--division-header);
        }

        .message {
            padding: 14px;
            margin-bottom: 15px;
            border-radius: 6px;
            background: #D1FAE5;
            color: #065F46;
        }

        .error {
            padding: 14px;
            margin-bottom: 15px;
            border-radius: 6px;
            background: #FEE2E2;
            color: #991B1B;
        }

        .table-wrapper {
            background: var(--division-card);
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
            border: 1px solid var(--division-border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid var(--division-border);
            vertical-align: middle;
        }

        th {
            background: var(--division-header);
            color: #FFFFFF;
            font-size: 13px;
        }

        td {
            font-size: 14px;
            color: var(--division-text);
        }

        .division-image {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 7px;
            border: 1px solid var(--division-border);
            display: block;
            transition: transform 0.3s ease;
        }

        .division-image:hover {
            transform: scale(1.08);
        }

        .no-image {
            width: 100px;
            height: 70px;
            background: var(--division-header);
            color: var(--division-primary);
            border-radius: 7px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
        }

        .icon {
            font-size: 25px;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .active {
            background: #D1FAE5;
            color: #065F46;
        }

        .inactive {
            background: #FEE2E2;
            color: #991B1B;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .division-name {
            color: var(--division-header);
            font-weight: bold;
        }

        .description {
            max-width: 250px;
            color: var(--division-muted);
            line-height: 1.5;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .top {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top">

        <div>
            <h1>Engineering Divisions</h1>
            <p class="subtitle">
                Manage your engineering categories, images and descriptions.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn back">
                Dashboard
            </a>

            <a href="{{ route('admin.divisions.create') }}" class="btn add">
                + Add Division
            </a>
        </div>

    </div>

    @if(session('success'))
        <div class="message">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Image</th>
                    <th>Icon</th>
                    <th>Division Name</th>
                    <th>Description</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($divisions as $division)

                    <tr>

                        <td>
                            @if($division->cover_image)

                                <a href="{{ asset('storage/' . $division->cover_image) }}"
                                   target="_blank">

                                    <img
                                        src="{{ asset('storage/' . $division->cover_image) }}"
                                        alt="{{ $division->name }}"
                                        class="division-image">

                                </a>

                            @else

                                <div class="no-image">
                                    🏗️
                                </div>

                            @endif
                        </td>

                        <td class="icon">
                            {{ $division->icon ?? '⚙️' }}
                        </td>

                        <td>
                            <span class="division-name">
                                {{ $division->name }}
                            </span>
                        </td>

                        <td class="description">
                            {{ \Illuminate\Support\Str::limit($division->description ?? 'No description added.', 70) }}
                        </td>

                        <td>
                            {{ $division->sort_order }}
                        </td>

                        <td>
                            @if($division->is_active)

                                <span class="status active">
                                    Active
                                </span>

                            @else

                                <span class="status inactive">
                                    Inactive
                                </span>

                            @endif
                        </td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('admin.divisions.edit', $division) }}"
                                   class="btn edit">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.divisions.destroy', $division) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this division?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn delete">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" style="text-align:center; padding:35px;">
                            No engineering divisions found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
