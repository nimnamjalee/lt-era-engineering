
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Why Choose Us | LT ERA ENGINEERING GROUP</title>

    @include('partials.website-colors')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --admin-background: var(--site-background-color, #F3F5F8);
            --admin-header: var(--site-header-color, #07182E);
            --admin-footer: var(--site-footer-color, #04101F);
            --admin-primary: var(--site-primary-button-color, #C6A15B);
            --admin-secondary: var(--site-secondary-button-color, #07182E);
            --admin-text: var(--site-text-color, #10243C);
            --admin-hover: var(--site-hover-color, #D8B875);

            --admin-muted: #64748B;
            --admin-card: #FFFFFF;
            --admin-border: #D9E0E8;
        }

        body {
            background: var(--admin-background);
            color: var(--admin-text);
        }

        .header {
            background: var(--admin-header);
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-bottom: 3px solid var(--admin-primary);
        }

        .header h2 {
            color: var(--admin-primary);
            font-size: 21px;
        }

        .header a {
            background: var(--admin-primary);
            color: var(--admin-secondary);
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
            transition: .3s;
        }

        .header a:hover {
            background: var(--admin-hover);
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            color: var(--admin-header);
            font-size: 27px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--admin-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .add-button {
            background: var(--admin-primary);
            color: var(--admin-secondary);
            padding: 13px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: .3s;
        }

        .add-button:hover {
            background: var(--admin-hover);
        }

        .alert {
            padding: 15px 18px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #E7F7ED;
            color: #176B38;
            border-left: 4px solid #28A745;
        }

        .error {
            background: #FDECEC;
            color: #A12626;
            border-left: 4px solid #DC3545;
        }

        .section-card {
            background: var(--admin-card);
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            border-top: 4px solid var(--admin-primary);
        }

        .section-card h2 {
            color: var(--admin-header);
            font-size: 19px;
            margin-bottom: 8px;
        }

        .section-card > p {
            color: var(--admin-muted);
            font-size: 13px;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: var(--admin-header);
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--admin-border);
            border-radius: 6px;
            font-size: 14px;
            color: var(--admin-text);
            background: #FFFFFF;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 3px rgba(198,161,91,.12);
        }

        .form-group textarea {
            min-height: 85px;
            resize: vertical;
        }

        .heading-button {
            background: var(--admin-primary);
            color: var(--admin-secondary);
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: .3s;
        }

        .heading-button:hover {
            background: var(--admin-hover);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: var(--admin-header);
            color: var(--admin-primary);
            padding: 15px 12px;
            text-align: left;
            font-size: 12px;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #E8EDF2;
            font-size: 13px;
            vertical-align: middle;
            color: var(--admin-text);
        }

        .icon-box {
            width: 42px;
            height: 42px;
            background: var(--admin-background);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            font-size: 22px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .active {
            background: #E7F7ED;
            color: #176B38;
        }

        .inactive {
            background: #FDECEC;
            color: #A12626;
        }

        .actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .edit-button,
        .delete-button,
        .toggle-button {
            border: none;
            padding: 8px 11px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: .3s;
        }

        .edit-button {
            background: #E8EFFF;
            color: #214D9C;
        }

        .edit-button:hover {
            background: #D5E2FF;
        }

        .toggle-button {
            background: #FFF4DF;
            color: #8A601C;
        }

        .toggle-button:hover {
            background: #FFE8BB;
        }

        .delete-button {
            background: #FDECEC;
            color: #A12626;
        }

        .delete-button:hover {
            background: #FBD5D5;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: var(--admin-muted);
        }

        .footer {
            text-align: center;
            color: #8491A2;
            font-size: 12px;
            padding: 30px 15px;
            background: var(--admin-footer);
        }

        @media(max-width: 600px) {
            .header {
                padding: 20px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .section-card {
                padding: 18px;
            }

            .add-button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>{{ $settings?->site_name ?? 'LT ERA ENGINEERING GROUP' }}</h2>

    <a href="{{ route('admin.dashboard') }}">
        ← Back to Dashboard
    </a>
</header>

<main class="container">

    <div class="page-heading">
        <div>
            <h1>Manage Why Choose Us</h1>
            <p>Manage your home page heading and feature cards.</p>
        </div>

        <a href="{{ route('admin.services.features.create') }}" class="add-button">
            + Add New Feature
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- MAIN HEADING SETTINGS -->

    <section class="section-card">

        <h2>Main Section Details</h2>

        <p>Update the heading and description shown above the feature cards.</p>

        <form method="POST" action="{{ route('admin.services.heading.update') }}">
            @csrf

            <div class="form-group">
                <label>Main Heading</label>

                <input
                    type="text"
                    name="why_us_heading"
                    value="{{ old('why_us_heading', $settings?->why_us_heading ?? 'Why Choose Our Engineering Group?') }}"
                    required>
            </div>

            <div class="form-group">
                <label>Section Description</label>

                <textarea
                    name="why_us_description"
                    required>{{ old('why_us_description', $settings?->why_us_description ?? "We are committed to delivering reliable, practical and quality engineering solutions that meet our clients' needs.") }}</textarea>
            </div>

            <button type="submit" class="heading-button">
                Save Heading & Description
            </button>
        </form>

    </section>

    <!-- FEATURE LIST -->

    <section class="section-card">

        <h2>Feature Cards</h2>

        <p>
            All your Why Choose Us features are listed below.
            You can add, edit, activate, deactivate or delete them.
        </p>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Icon</th>
                        <th>Feature Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($features as $feature)

                        <tr>

                            <td>{{ sprintf('%02d', $feature->sort_order) }}</td>

                            <td>
                                <div class="icon-box">
                                    {{ $feature->icon }}
                                </div>
                            </td>

                            <td>
                                <strong>{{ $feature->title }}</strong>
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($feature->description, 85) }}
                            </td>

                            <td>
                                @if($feature->is_active)
                                    <span class="status active">Active</span>
                                @else
                                    <span class="status inactive">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">

                                    <a
                                        href="{{ route('admin.services.features.edit', $feature->id) }}"
                                        class="edit-button">
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.services.features.update', $feature->id) }}">

                                        @csrf
                                        @method('PUT')

                                        <input type="hidden" name="icon" value="{{ $feature->icon }}">
                                        <input type="hidden" name="title" value="{{ $feature->title }}">
                                        <input type="hidden" name="description" value="{{ $feature->description }}">
                                        <input type="hidden" name="sort_order" value="{{ $feature->sort_order }}">
                                        <input type="hidden" name="is_active" value="{{ $feature->is_active ? 0 : 1 }}">

                                        <button type="submit" class="toggle-button">
                                            {{ $feature->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>

                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.services.features.destroy', $feature->id) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this feature?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-button">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                No features found. Click Add New Feature to create one.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</main>

<footer class="footer">
    © {{ date('Y') }} LT ERA ENGINEERING GROUP. All Rights Reserved.
</footer>

</body>
</html>
