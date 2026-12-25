
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $siteName = $settings?->site_name ?: 'LT ERA ENGINEERING GROUP';
        $siteTagline = $settings?->tagline ?: 'ENGINEERING GROUP';
        $logoInitials = strtoupper(substr($siteName, 0, 2));
    @endphp

    <title>Admin Login | {{ $siteName }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #061426, #102b49);
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            padding: 45px 38px;
            border-radius: 14px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.35);
        }

        .brand {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo {
            width: 65px;
            height: 65px;
            border: 2px solid #c6a15b;
            color: #c6a15b;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 27px;
            font-weight: bold;
            overflow: hidden;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 4px;
        }

        .brand h1 {
            font-size: 23px;
            color: #07182e;
            letter-spacing: 2px;
            overflow-wrap: anywhere;
        }

        .brand p {
            font-size: 11px;
            color: #b18b45;
            letter-spacing: 3px;
            margin-top: 5px;
            overflow-wrap: anywhere;
        }

        .login-heading {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-heading h2 {
            color: #07182e;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .login-heading p {
            color: #777;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #172b43;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #c6a15b;
            box-shadow: 0 0 0 2px rgba(198,161,91,0.15);
        }

        .login-button {
            width: 100%;
            padding: 15px;
            background: #c6a15b;
            color: #07182e;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #b18b45;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 7px;
            margin-bottom: 15px;
        }

        .footer {
            text-align: center;
            margin-top: 28px;
            color: #888;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 35px 24px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="brand">

            <div class="logo">
                @if($settings?->logo)
                    <img
                        src="{{ asset('storage/' . $settings->logo) }}"
                        alt="{{ $siteName }} Logo">
                @else
                    {{ $logoInitials }}
                @endif
            </div>

            <h1>{{ $siteName }}</h1>

            <p>{{ $siteTagline }}</p>

        </div>

        <div class="login-heading">
            <h2>Admin Portal</h2>
            <p>Sign in to manage your website</p>
        </div>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                SIGN IN
            </button>
        </form>

        <div class="footer">
            Authorized Administrators Only
            <br><br>
            &copy; {{ date('Y') }} {{ $siteName }}
        </div>

    </div>

</body>
</html>
