
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Why Choose Us | LT ERA ENGINEERING GROUP</title>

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
            color: #07182e;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .add-button {
            background: #c6a15b;
            color: #07182e;
            padding: 13px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .alert {
            padding: 15px 18px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #e7f7ed;
            color: #176b38;
            border-left: 4px solid #28a745;
        }

        .error {
            background: #fdecec;
            color: #a12626;
            border-left: 4px solid #dc3545;
        }

        .section-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            border-top: 4px solid #c6a15b;
        }

        .section-card h2 {
            color: #07182e;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .section-card > p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: #07182e;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d9e0e8;
            border-radius: 6px;
            font-size: 14px;
        }

        .form-group textarea {
            min-height: 85px;
            resize: vertical;
        }

        .heading-button {
            background: #07182e;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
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
            background: #07182e;
            color: #c6a15b;
            padding: 15px 12px;
            text-align: left;
            font-size: 12px;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #e8edf2;
            font-size: 13px;
            vertical-align: middle;
        }

        .icon-box {
            width: 42px;
            height: 42px;
            background: #f2f4f7;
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
            background: #e7f7ed;
            color: #176b38;
        }

        .inactive {
            background: #fdecec;
            color: #a12626;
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
        }

        .edit-button {
            background: #e8efff;
            color: #214d9c;
        }

        .toggle-button {
            background: #fff4df;
            color: #8a601c;
        }

        .delete-button {
            background: #fdecec;
            color: #a12626;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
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
    <h2>LT ERA ENGINEERING GROUP</h2>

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
