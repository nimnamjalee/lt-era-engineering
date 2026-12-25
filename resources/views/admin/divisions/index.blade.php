
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Engineering Divisions | LT ERA</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f5f9;
            color: #17243b;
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
            color: #102747;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #718096;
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
        }

        .add {
            background: #c69b45;
            color: white;
        }

        .edit {
            background: #102747;
            color: white;
        }

        .delete {
            background: #c0392b;
            color: white;
        }

        .back {
            background: #e2e8f0;
            color: #17243b;
        }

        .message {
            padding: 14px;
            margin-bottom: 15px;
            border-radius: 6px;
            background: #d1fae5;
            color: #065f46;
        }

        .error {
            padding: 14px;
            margin-bottom: 15px;
            border-radius: 6px;
            background: #fee2e2;
            color: #991b1b;
        }

        .table-wrapper {
            background: white;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            vertical-align: middle;
        }

        th {
            background: #102747;
            color: white;
            font-size: 13px;
        }

        td {
            font-size: 14px;
        }

        /* DIVISION IMAGE */
        .division-image {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 7px;
            border: 1px solid #e2e8f0;
            display: block;
            transition: transform 0.3s ease;
        }

        .division-image:hover {
            transform: scale(1.08);
        }

        .no-image {
            width: 100px;
            height: 70px;
            background: #102747;
            color: #c69b45;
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
            background: #d1fae5;
            color: #065f46;
        }

        .inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .division-name {
            color: #102747;
            font-weight: bold;
        }

        .description {
            max-width: 250px;
            color: #718096;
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

    <!-- PAGE HEADER -->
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


    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="message">
            {{ session('success') }}
        </div>
    @endif


    <!-- ERROR MESSAGE -->
    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif


    <!-- VALIDATION ERRORS -->
    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif


    <!-- DIVISIONS TABLE -->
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

                        <!-- COVER IMAGE -->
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


                        <!-- ICON -->
                        <td class="icon">
                            {{ $division->icon ?? '⚙️' }}
                        </td>


                        <!-- NAME -->
                        <td>
                            <span class="division-name">
                                {{ $division->name }}
                            </span>
                        </td>


                        <!-- DESCRIPTION -->
                        <td class="description">
                            {{ \Illuminate\Support\Str::limit($division->description ?? 'No description added.', 70) }}
                        </td>


                        <!-- ORDER -->
                        <td>
                            {{ $division->sort_order }}
                        </td>


                        <!-- STATUS -->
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


                        <!-- ACTIONS -->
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
