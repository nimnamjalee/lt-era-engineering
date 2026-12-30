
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
            max-width: 1250px;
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

        .color-section-title {
            color: #07182E;
            font-size: 16px;
            font-weight: bold;
            margin: 28px 0 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid #E1E5EB;
        }

        .color-field {
            margin-bottom: 22px;
        }

        .color-field label,
        .hero-field label {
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

        .hex-input:focus,
        .hero-file:focus {
            border-color: #C6A15B;
            box-shadow: 0 0 0 3px rgba(198,161,91,0.12);
        }

        .hero-field {
            margin-bottom: 24px;
        }

        .hero-file {
            width: 100%;
            padding: 13px;
            border: 1px solid #D9DEE7;
            border-radius: 7px;
            background: #F9FAFC;
        }

        .hero-help {
            display: block;
            color: #778397;
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.6;
        }

        .hero-current-image,
        .hero-current-video {
            width: 100%;
            max-height: 240px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 15px;
            border: 1px solid #E1E5EB;
            background: #07182E;
        }

        .blur-control {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .blur-control input[type="range"] {
            flex: 1;
            accent-color: #C6A15B;
            cursor: pointer;
        }

        .blur-value {
            min-width: 55px;
            text-align: center;
            background: #07182E;
            color: white;
            padding: 9px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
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
            margin-top: 15px;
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

        /* WHY CHOOSE US CARD PREVIEW */

        .why-preview {
            margin-top: 30px;
            padding: 22px;
            background: #07182E;
            border-radius: 10px;
        }

        .why-preview h3 {
            color: white;
            text-align: center;
            margin-bottom: 20px;
            font-size: 19px;
        }

        .why-preview-card {
            background: #182B46;
            border: 1px solid #C6A15B;
            border-radius: 12px;
            padding: 25px 20px;
            position: relative;
            min-height: 190px;
            transition: 0.3s;
        }

        .why-preview-card:hover {
            background: #203653;
        }

        .why-preview-icon {
            width: 48px;
            height: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(198,161,91,0.12);
            border-radius: 9px;
            font-size: 25px;
            margin-bottom: 18px;
        }

        .why-preview-number {
            position: absolute;
            top: 27px;
            right: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .why-preview-card h4 {
            font-size: 17px;
            margin-bottom: 10px;
        }

        .why-preview-card p {
            font-size: 13px;
            line-height: 1.7;
            margin: 0;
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
            <p>Customize the colors and hero background of your LT ERA Engineering Group website.</p>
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

        <!-- SETTINGS FORM -->

        <div class="card">

            <h2>Customize Website Appearance</h2>

            <p class="card-description">
                Change website colors, upload a Hero background photo or video
                and adjust its blur effect.
            </p>

            <form
                action="{{ route('admin.settings.update') }}"
                method="POST"
                enctype="multipart/form-data"
            >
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
                            'default' => '#07182E'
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

                        'why_card_background_color' => [
                            'label' => 'Card Background Color',
                            'default' => '#182B46'
                        ],

                        'why_card_title_color' => [
                            'label' => 'Card Title Color',
                            'default' => '#FFFFFF'
                        ],

                        'why_card_description_color' => [
                            'label' => 'Card Description Color',
                            'default' => '#C5CCD6'
                        ],

                        'why_card_icon_color' => [
                            'label' => 'Card Icon Color',
                            'default' => '#D6B66A'
                        ],

                        'why_card_number_color' => [
                            'label' => 'Card Number Color',
                            'default' => '#C6A15B'
                        ],

                        'why_card_border_color' => [
                            'label' => 'Card Border Color',
                            'default' => '#C6A15B'
                        ],

                        'why_card_hover_background_color' => [
                            'label' => 'Card Hover Background Color',
                            'default' => '#203653'
                        ],

                    ];
                @endphp

                <!-- HERO BACKGROUND SETTINGS -->

                <h3 class="color-section-title">
                    Hero Section Background Settings
                </h3>

                <!-- SELECT HERO BACKGROUND TYPE -->

                <div class="hero-field">

                    <label for="hero_background_type">
                        Choose Home Page Hero Background
                    </label>

                    <select
                        id="hero_background_type"
                        name="hero_background_type"
                        class="hero-file"
                        required
                    >
                        <option
                            value="image"
                            {{ old('hero_background_type', $settings?->hero_background_type ?? 'image') === 'image' ? 'selected' : '' }}
                        >
                            Display Photo
                        </option>

                        <option
                            value="video"
                            {{ old('hero_background_type', $settings?->hero_background_type ?? 'image') === 'video' ? 'selected' : '' }}
                        >
                            Display Video
                        </option>
                    </select>

                    <small class="hero-help">
                        Select whether the Home page should display the uploaded
                        photo or video. Only the selected background type will
                        appear on the Home page.
                    </small>

                </div>

                <!-- HERO IMAGE -->

                <div class="hero-field">

                    <label for="hero_background_image">
                        Hero Background Photo
                    </label>

                    <input
                        type="file"
                        id="hero_background_image"
                        name="hero_background_image"
                        class="hero-file"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="hero-help">
                        Upload JPG, JPEG, PNG or WEBP image.
                        Maximum file size: 5 MB.
                    </small>

                    @if($settings?->hero_background_image)

                        <p style="margin-top: 15px; font-size: 13px; font-weight: bold;">
                            Current Hero Background Image:
                        </p>

                        <img
                            src="{{ asset('storage/' . $settings->hero_background_image) }}"
                            alt="Current Hero Background"
                            class="hero-current-image"
                        >

                    @else

                        <p class="hero-help">
                            No Hero background photo uploaded yet.
                        </p>

                    @endif

                    <img
                        id="newImagePreview"
                        class="hero-current-image"
                        style="display:none;"
                        alt="New image preview"
                    >

                </div>

                <!-- HERO VIDEO -->

                <div class="hero-field">

                    <label for="hero_background_video">
                        Hero Background Video
                    </label>

                    <input
                        type="file"
                        id="hero_background_video"
                        name="hero_background_video"
                        class="hero-file"
                        accept=".mp4,.webm,video/mp4,video/webm"
                    >

                    <small class="hero-help">
                        Upload MP4 or WEBM video.
                        Maximum file size: 50 MB.
                        Recommended: Short landscape video.
                    </small>

                    @if($settings?->hero_background_video)

                        <p style="margin-top: 15px; font-size: 13px; font-weight: bold;">
                            Current Hero Background Video:
                        </p>

                        <video
                            class="hero-current-video"
                            controls
                            muted
                            playsinline
                        >
                            <source
                                src="{{ asset('storage/' . $settings->hero_background_video) }}"
                            >
                            Your browser does not support video playback.
                        </video>

                    @else

                        <p class="hero-help">
                            No Hero background video uploaded yet.
                        </p>

                    @endif

                    <video
                        id="newVideoPreview"
                        class="hero-current-video"
                        controls
                        muted
                        playsinline
                        style="display:none;"
                    ></video>

                    <small class="hero-help">
                        Both photo and video can be uploaded and saved.
                        The Home page will display only the type selected above.
                    </small>

                </div>

                <!-- HERO BLUR -->

                <div class="hero-field">

                    <label for="hero_background_blur">
                        Hero Background Blur
                    </label>

                    <div class="blur-control">

                        <input
                            type="range"
                            id="hero_background_blur"
                            name="hero_background_blur"
                            min="0"
                            max="20"
                            step="1"
                            value="{{ old('hero_background_blur', $settings?->hero_background_blur ?? 0) }}"
                        >

                        <span class="blur-value" id="heroBlurValue">
                            {{ old('hero_background_blur', $settings?->hero_background_blur ?? 0) }}px
                        </span>

                    </div>

                    <small class="hero-help">
                        0px = No blur. 20px = Maximum blur.
                        Blur will be applied to whichever background type
                        is selected for the Home page.
                    </small>

                </div>

                <!-- MAIN WEBSITE COLORS -->

                <h3 class="color-section-title">
                    Main Website Colors
                </h3>

                @foreach($colors as $name => $color)

                    @if(str_starts_with($name, 'why_card_'))
                        @continue
                    @endif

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

                <!-- WHY CHOOSE US COLORS -->

                <h3 class="color-section-title">
                    Why Choose Us Card Colors
                </h3>

                @foreach($colors as $name => $color)

                    @if(!str_starts_with($name, 'why_card_'))
                        @continue
                    @endif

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
                    Save All Website Settings
                </button>

            </form>

        </div>

        <!-- LIVE PREVIEW -->

        <div class="card">

            <h2>Live Website Preview</h2>

            <p class="card-description">
                Preview the main website colors and Why Choose Us card colors.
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

            <!-- WHY CHOOSE US PREVIEW -->

            <div class="why-preview">

                <h3>Why Choose Us Card Preview</h3>

                <div class="why-preview-card" id="why_preview_card">

                    <div class="why-preview-icon" id="why_preview_icon">
                        ⭐
                    </div>

                    <span class="why-preview-number" id="why_preview_number">
                        01
                    </span>

                    <h4 id="why_preview_title">
                        Quality-Focused Solutions
                    </h4>

                    <p id="why_preview_description">
                        We maintain high standards of quality and attention
                        to detail in every engineering project.
                    </p>

                </div>

            </div>

            <p class="preview-note">
                This is a sample preview. Save your settings to apply
                the selected colors and Hero settings to the website.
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
        'button_hover_color',

        'why_card_background_color',
        'why_card_title_color',
        'why_card_description_color',
        'why_card_icon_color',
        'why_card_number_color',
        'why_card_border_color',
        'why_card_hover_background_color'
    ];

    function isValidHex(value) {
        return /^#[0-9A-Fa-f]{6}$/.test(value);
    }

    function getColor(id, fallback) {
        const input = document.getElementById(id);

        if (!input) return fallback;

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
        const footer = getColor('footer_color', '#07182E');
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

        // Why Choose Us card colors

        const cardBackground = getColor('why_card_background_color', '#182B46');
        const cardTitle = getColor('why_card_title_color', '#FFFFFF');
        const cardDescription = getColor('why_card_description_color', '#C5CCD6');
        const cardIcon = getColor('why_card_icon_color', '#D6B66A');
        const cardNumber = getColor('why_card_number_color', '#C6A15B');
        const cardBorder = getColor('why_card_border_color', '#C6A15B');
        const cardHover = getColor('why_card_hover_background_color', '#203653');

        const previewCard = document.getElementById('why_preview_card');

        previewCard.style.backgroundColor = cardBackground;
        previewCard.style.borderColor = cardBorder;

        document.getElementById('why_preview_title')
            .style.color = cardTitle;

        document.getElementById('why_preview_description')
            .style.color = cardDescription;

        document.getElementById('why_preview_icon')
            .style.color = cardIcon;

        document.getElementById('why_preview_icon')
            .style.border = '1px solid ' + cardBorder;

        document.getElementById('why_preview_number')
            .style.color = cardNumber;

        previewCard.onmouseenter = function () {
            this.style.backgroundColor = cardHover;
        };

        previewCard.onmouseleave = function () {
            this.style.backgroundColor = cardBackground;
        };
    }

    // Hero blur slider live value

    const blurSlider = document.getElementById('hero_background_blur');
    const blurValue = document.getElementById('heroBlurValue');

    blurSlider.addEventListener('input', function () {
        blurValue.textContent = this.value + 'px';
    });

    // New image preview

    const imageInput = document.getElementById('hero_background_image');
    const imagePreview = document.getElementById('newImagePreview');

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            imagePreview.style.display = 'none';
            imagePreview.removeAttribute('src');
            return;
        }

        imagePreview.src = URL.createObjectURL(file);
        imagePreview.style.display = 'block';
    });

    // New video preview

    const videoInput = document.getElementById('hero_background_video');
    const videoPreview = document.getElementById('newVideoPreview');

    videoInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            videoPreview.pause();
            videoPreview.style.display = 'none';
            videoPreview.removeAttribute('src');
            videoPreview.load();
            return;
        }

        const oldUrl = videoPreview.dataset.objectUrl;

        if (oldUrl) {
            URL.revokeObjectURL(oldUrl);
        }

        const videoUrl = URL.createObjectURL(file);

        videoPreview.dataset.objectUrl = videoUrl;
        videoPreview.src = videoUrl;
        videoPreview.style.display = 'block';
        videoPreview.load();
    });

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
