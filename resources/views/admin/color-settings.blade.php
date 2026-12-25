
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Website Color Settings | LT ERA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F3F5F8;
            color: #10243C;
            padding: 30px;
        }

        .container {
            max-width: 1150px;
            margin: auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            font-size: 27px;
            color: #07182E;
        }

        .page-header p {
            color: #68778A;
            margin-top: 7px;
        }

        .back-btn {
            text-decoration: none;
            background: #07182E;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            font-size: 14px;
        }

        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            align-items: start;
        }

        .card {
            background: white;
            padding: 27px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        }

        .card h2 {
            color: #07182E;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .card-description {
            color: #778397;
            font-size: 13px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .color-field {
            margin-bottom: 22px;
        }

        .color-field label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 9px;
            color: #24364B;
        }

        .color-input-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .color-picker {
            width: 52px;
            height: 43px;
            border: 1px solid #D9DEE7;
            border-radius: 7px;
            padding: 3px;
            cursor: pointer;
            background: white;
        }

        .hex-input {
            width: 100%;
            height: 43px;
            padding: 0 13px;
            border: 1px solid #D9DEE7;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            color: #07182E;
            text-transform: uppercase;
        }

        .hex-input:focus {
            border-color: #C6A15B;
            box-shadow: 0 0 0 3px rgba(198,161,91,0.12);
        }

        .save-btn {
            width: 100%;
            border: none;
            background: #C6A15B;
            color: #07182E;
            padding: 14px;
            border-radius: 7px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
            transition: 0.3s;
        }

        .save-btn:hover {
            background: #D8B875;
        }

        .success-message {
            background: #E8F7ED;
            color: #18713A;
            border: 1px solid #BCE5C8;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error-message {
            background: #FDECEC;
            color: #B42318;
            border: 1px solid #F5C2C0;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .preview-box {
            border: 1px solid #E1E5EB;
            border-radius: 10px;
            overflow: hidden;
        }

        .preview-header {
            background: #07182E;
            color: white;
            padding: 20px;
            font-size: 17px;
            font-weight: bold;
        }

        .preview-body {
            background: #F3F5F8;
            padding: 28px 20px;
            min-height: 270px;
        }

        .preview-body h3 {
            font-size: 23px;
            margin-bottom: 12px;
        }

        .preview-body p {
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .preview-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .preview-button {
            border: none;
            padding: 12px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .preview-footer {
            background: #04101F;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 13px;
        }

        .preview-note {
            margin-top: 18px;
            font-size: 12px;
            color: #778397;
            line-height: 1.6;
        }

        @media (max-width: 850px) {
            body {
                padding: 15px;
            }

            .content {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="page-header">
        <div>
            <h1>Website Color Settings</h1>
            <p>Customize the colors of your LT ERA Engineering Group website.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            ← Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            <strong>Please check the following errors:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="content">

        <div class="card">

            <h2>Customize Website Colors</h2>

            <p class="card-description">
                Select a color using the color picker or enter a HEX color code.
                Changes can be previewed before saving.
            </p>

            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf

                @php
                    $colors = [
                        'background_color' => [
                            'label' => 'Website Background Color',
                            'default' => '#F3F5F8'
                        ],
                        'header_color' => [
                            'label' => 'Header / Navigation Color',
                            'default' => '#07182E'
                        ],
                        'footer_color' => [
                            'label' => 'Footer Background Color',
                            'default' => '#04101F'
                        ],
                        'primary_button_color' => [
                            'label' => 'Primary Button Color',
                            'default' => '#C6A15B'
                        ],
                        'secondary_button_color' => [
                            'label' => 'Secondary Button Color',
                            'default' => '#07182E'
                        ],
                        'text_color' => [
                            'label' => 'Main Text Color',
                            'default' => '#10243C'
                        ],
                        'button_hover_color' => [
                            'label' => 'Button Hover Color',
                            'default' => '#D8B875'
                        ],
                    ];
                @endphp

                @foreach($colors as $name => $color)

                    @php
                        $value = old($name, $settings?->{$name} ?: $color['default']);

                        if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $value)) {
                            $value = $color['default'];
                        }
                    @endphp

                    <div class="color-field">

                        <label for="{{ $name }}">
                            {{ $color['label'] }}
                        </label>

                        <div class="color-input-group">

                            <input
                                type="color"
                                id="{{ $name }}_picker"
                                class="color-picker"
                                value="{{ $value }}"
                                oninput="updateText('{{ $name }}', this.value)"
                            >

                            <input
                                type="text"
                                id="{{ $name }}"
                                name="{{ $name }}"
                                class="hex-input"
                                value="{{ $value }}"
                                maxlength="7"
                                pattern="^#[0-9A-Fa-f]{6}$"
                                required
                                oninput="updatePicker('{{ $name }}_picker', this.value)"
                            >

                        </div>

                    </div>

                @endforeach

                <button type="submit" class="save-btn">
                    Save Website Colors
                </button>

            </form>

        </div>

        <div class="card">

            <h2>Live Website Preview</h2>

            <p class="card-description">
                Preview how your selected colors will look on the website.
            </p>

            <div class="preview-box">

                <div class="preview-header" id="preview_header">
                    LT ERA ENGINEERING GROUP
                </div>

                <div class="preview-body" id="preview_body">

                    <h3 id="preview_heading">
                        Engineering Excellence
                    </h3>

                    <p id="preview_text">
                        We provide professional Civil, Mechanical,
                        Electrical and Technology engineering solutions
                        with quality and reliability.
                    </p>

                    <div class="preview-buttons">

                        <button
                            type="button"
                            class="preview-button"
                            id="preview_primary"
                        >
                            Explore Projects
                        </button>

                        <button
                            type="button"
                            class="preview-button"
                            id="preview_secondary"
                        >
                            Contact Us
                        </button>

                    </div>

                </div>

                <div class="preview-footer" id="preview_footer">
                    © LT ERA ENGINEERING GROUP. All Rights Reserved.
                </div>

            </div>

            <p class="preview-note">
                Note: This is a sample preview. Save your settings to apply
                the colors to the website. All public pages must load the
                saved color variables for these settings to appear everywhere.
            </p>

        </div>

    </div>

</div>

<script>
    const colorFields = [
        'background_color',
        'header_color',
        'footer_color',
        'primary_button_color',
        'secondary_button_color',
        'text_color',
        'button_hover_color'
    ];

    function isValidHex(value) {
        return /^#[0-9A-Fa-f]{6}$/.test(value);
    }

    function getColor(id, fallback) {
        const input = document.getElementById(id);
        const value = input.value.trim();

        return isValidHex(value) ? value : fallback;
    }

    function updateText(name, value) {
        document.getElementById(name).value = value.toUpperCase();
        updatePreview();
    }

    function updatePicker(pickerId, value) {
        const picker = document.getElementById(pickerId);

        if (isValidHex(value)) {
            picker.value = value;
        }

        updatePreview();
    }

    function updatePreview() {

        const background = getColor('background_color', '#F3F5F8');
        const header = getColor('header_color', '#07182E');
        const footer = getColor('footer_color', '#04101F');
        const primary = getColor('primary_button_color', '#C6A15B');
        const secondary = getColor('secondary_button_color', '#07182E');
        const text = getColor('text_color', '#10243C');
        const hover = getColor('button_hover_color', '#D8B875');

        document.getElementById('preview_header')
            .style.backgroundColor = header;

        document.getElementById('preview_body')
            .style.backgroundColor = background;

        document.getElementById('preview_heading')
            .style.color = text;

        document.getElementById('preview_text')
            .style.color = text;

        const primaryButton = document.getElementById('preview_primary');

        primaryButton.style.backgroundColor = primary;
        primaryButton.style.color = secondary;

        const secondaryButton = document.getElementById('preview_secondary');

        secondaryButton.style.backgroundColor = secondary;
        secondaryButton.style.color = '#FFFFFF';

        document.getElementById('preview_footer')
            .style.backgroundColor = footer;

        primaryButton.onmouseenter = function () {
            this.style.backgroundColor = hover;
        };

        primaryButton.onmouseleave = function () {
            this.style.backgroundColor = primary;
        };

        secondaryButton.onmouseenter = function () {
            this.style.backgroundColor = hover;
        };

        secondaryButton.onmouseleave = function () {
            this.style.backgroundColor = secondary;
        };
    }

    document.addEventListener('DOMContentLoaded', function () {

        colorFields.forEach(function(name) {

            const input = document.getElementById(name);

            if (input) {
                input.addEventListener('input', updatePreview);
            }

        });

        updatePreview();
    });
</script>

</body>
</html>
