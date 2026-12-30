
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Account Settings | {{ $settings?->site_name ?? 'LT ERA Engineering Group' }}</title>

    @php
        $settings = $settings ?? \App\Models\WebsiteSetting::first();
    @endphp

    @include('partials.website-colors')

    <style>
        :root {
            --account-background: var(--site-background-color, #F3F5F8);
            --account-header: var(--site-header-color, #07182E);
            --account-footer: var(--site-footer-color, #04101F);
            --account-primary: var(--site-primary-button-color, #C6A15B);
            --account-secondary: var(--site-secondary-button-color, #07182E);
            --account-text: var(--site-text-color, #10243C);
            --account-hover: var(--site-hover-color, #D8B875);

            --account-card: #FFFFFF;
            --account-muted: #777777;
            --account-border: #DCE1E8;
            --account-success-bg: #E3F7E9;
            --account-success-text: #176B35;
            --account-error-bg: #FFE3E3;
            --account-error-text: #A40000;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: var(--account-background);
            color: var(--account-text);
            min-height: 100vh;
        }

        .header {
            background: var(--account-header);
            color: white;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .header h2 {
            color: var(--account-primary);
            font-size: 20px;
        }

        .header a {
            color: white;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .header a:hover {
            color: var(--account-hover);
        }

        .container {
            max-width: 750px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: var(--account-card);
            padding: 30px;
            border-radius: 12px;
            border: 1px solid var(--account-border);
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        h1 {
            color: var(--account-header);
            margin-bottom: 10px;
        }

        .description {
            color: var(--account-muted);
            margin-bottom: 25px;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            color: var(--account-text);
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid var(--account-border);
            border-radius: 6px;
            font-size: 14px;
            color: var(--account-text);
            background: #FFFFFF;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--account-primary);
            box-shadow: 0 0 0 3px rgba(198, 161, 91, 0.15);
        }

        .section-title {
            color: var(--account-primary);
            margin: 28px 0 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--account-border);
            font-size: 17px;
        }

        .btn {
            background: var(--account-primary);
            color: var(--account-secondary);
            border: none;
            padding: 13px 25px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: var(--account-hover);
            transform: translateY(-2px);
        }

        .success {
            background: var(--account-success-bg);
            color: var(--account-success-text);
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .errors {
            background: var(--account-error-bg);
            color: var(--account-error-text);
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .errors ul {
            padding-left: 20px;
            margin-top: 8px;
        }

        .errors li {
            margin-bottom: 5px;
        }

        .help {
            color: var(--account-muted);
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.5;
        }

        @media(max-width: 600px) {
            .header {
                padding: 18px 20px;
                flex-direction: column;
                align-items: flex-start;
            }

            .header h2 {
                font-size: 17px;
            }

            .container {
                margin: 25px auto;
                padding: 0 15px;
            }

            .card {
                padding: 22px 18px;
            }

            h1 {
                font-size: 25px;
            }

            .btn {
                width: 100%;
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

<div class="container">

    <div class="card">

        <h1>Account Settings</h1>

        <p class="description">
            Update your admin username, email and password.
        </p>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="errors">
                <strong>Please correct these errors:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.account.update') }}">

            @csrf
            @method('PUT')

            <h3 class="section-title">Personal Login Details</h3>

            <div class="form-group">
                <label for="name">Admin Username *</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', auth()->user()->name) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', auth()->user()->email) }}"
                    required
                >
            </div>

            <h3 class="section-title">Change Password</h3>

            <div class="form-group">
                <label for="current_password">Current Password *</label>

                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">New Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    placeholder="Enter new password"
                >

                <p class="help">
                    Leave blank if you do not want to change your password.
                    Minimum 8 characters.
                </p>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm New Password</label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    placeholder="Re-enter new password"
                >
            </div>

            <button type="submit" class="btn">
                Save Account Changes
            </button>

        </form>

    </div>

</div>

</body>
</html>
