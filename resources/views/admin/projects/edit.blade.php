
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Project | {{ $settings?->site_name ?? 'Website' }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f5f9;
            color: #17243a;
        }

        .header {
            background: #101e35;
            color: white;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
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
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #777;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .form-card h2 {
            color: #b18d42;
            font-size: 20px;
            margin-bottom: 22px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce1e8;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #c5a45d;
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        .help-text {
            font-size: 12px;
            color: #888;
            margin-top: 7px;
        }

        .image-input {
            background: #f8f9fc;
            padding: 18px;
            border: 1px dashed #c5a45d;
            border-radius: 7px;
        }

        .editor-note {
            background: #fff8e8;
            padding: 13px;
            border-left: 4px solid #c5a45d;
            margin-bottom: 18px;
            color: #70551e;
            font-size: 13px;
            line-height: 1.6;
        }

        /* CUSTOM EDITOR */

        .editor-wrapper {
            border: 1px solid #dce1e8;
            border-radius: 7px;
            overflow: hidden;
            background: white;
        }

        .editor-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 12px;
            background: #f3f5f9;
            border-bottom: 1px solid #dce1e8;
            align-items: center;
        }

        .editor-toolbar button,
        .editor-toolbar select {
            width: auto;
            min-height: 35px;
            padding: 6px 10px;
            border: 1px solid #dce1e8;
            border-radius: 5px;
            background: white;
            cursor: pointer;
            font-size: 13px;
        }

        .editor-toolbar button:hover,
        .editor-toolbar select:hover {
            background: #e9dfc7;
        }

        .editor-toolbar input[type="color"] {
            width: 38px;
            height: 35px;
            padding: 3px;
            cursor: pointer;
        }

        .editor-content {
            min-height: 400px;
            padding: 20px;
            outline: none;
            line-height: 1.7;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .editor-content:focus {
            outline: none;
        }

        .editor-content:empty::before {
            content: attr(data-placeholder);
            color: #999;
        }

        .editor-content img {
            max-width: 100%;
            height: auto;
        }

        .editor-content a {
            color: #1769aa;
            text-decoration: underline;
        }

        /* EXISTING IMAGES */

        .current-cover {
            margin-top: 12px;
        }

        .current-cover img {
            width: 240px;
            height: 155px;
            object-fit: cover;
            border-radius: 7px;
            border: 1px solid #ddd;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .gallery-item {
            background: #f8f9fc;
            border: 1px solid #e1e5ed;
            border-radius: 7px;
            padding: 8px;
        }

        .gallery-item img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 5px;
        }

        .gallery-item p {
            font-size: 12px;
            color: #777;
            margin-top: 7px;
        }

        .checkbox-group {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-item input {
            width: auto;
        }

        .checkbox-item label {
            margin: 0;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-bottom: 40px;
        }

        .btn {
            padding: 13px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-save {
            background: #c5a45d;
            color: #101e35;
        }

        .btn-cancel {
            background: #e8ebf0;
            color: #333;
        }

        .errors {
            background: #ffe3e3;
            color: #a40000;
            padding: 15px 20px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .errors ul {
            padding-left: 20px;
            margin-top: 8px;
        }

        .field-error {
            color: #c62828;
            font-size: 12px;
            margin-top: 6px;
        }

        @media(max-width: 700px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .form-card {
                padding: 20px;
            }

            .header {
                padding: 18px;
            }

            .header-brand h2 {
                font-size: 16px;
            }

            .editor-toolbar {
                gap: 5px;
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

    <a href="{{ route('admin.projects.index') }}">
        ← Back to Projects
    </a>

</header>


<div class="container">

    <div class="page-title">
        <h1>Edit Project</h1>
        <p>Update your engineering project information.</p>
    </div>


    @if($errors->any())
        <div class="errors">
            <strong>Please correct the following errors:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form
        action="{{ route('admin.projects.update', $project->id) }}"
        method="POST"
        enctype="multipart/form-data"
        id="projectForm"
    >

        @csrf
        @method('PUT')


        <!-- BASIC INFORMATION -->

        <div class="form-card">

            <h2>01. Basic Project Information</h2>

            <div class="form-grid">

                <div class="form-group full-width">

                    <label>Project Title *</label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $project->title) }}"
                        placeholder="Enter project title"
                        required
                    >

                    @error('title')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>Engineering Category *</label>

                    <select name="category" required>

                        <option value="">Select Category</option>

                        @foreach([
                            'Civil Engineering',
                            'Mechanical Engineering',
                            'Electrical Engineering',
                            'Technology'
                        ] as $category)

                            <option
                                value="{{ $category }}"
                                {{ old('category', $project->category) == $category ? 'selected' : '' }}
                            >
                                {{ $category }}
                            </option>

                        @endforeach

                    </select>

                    @error('category')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>Project Location</label>

                    <input
                        type="text"
                        name="location"
                        value="{{ old('location', $project->location) }}"
                        placeholder="Enter project location"
                    >

                    @error('location')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>Client / Company Name</label>

                    <input
                        type="text"
                        name="client_name"
                        value="{{ old('client_name', $project->client_name) }}"
                        placeholder="Enter client name"
                    >

                    @error('client_name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>Project Status *</label>

                    <select name="status" required>

                        <option value="ongoing"
                            {{ old('status', $project->status) == 'ongoing' ? 'selected' : '' }}>
                            Ongoing
                        </option>

                        <option value="completed"
                            {{ old('status', $project->status) == 'completed' ? 'selected' : '' }}>
                            Completed
                        </option>

                    </select>

                    @error('status')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>Start Date</label>

                    <input
                        type="date"
                        name="start_date"
                        value="{{ old('start_date', $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '') }}"
                    >

                    @error('start_date')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>Completion Date</label>

                    <input
                        type="date"
                        name="completion_date"
                        value="{{ old('completion_date', $project->completion_date ? \Carbon\Carbon::parse($project->completion_date)->format('Y-m-d') : '') }}"
                    >

                    @error('completion_date')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


            </div>

        </div>


        <!-- PROJECT DESCRIPTION -->

        <div class="form-card">

            <h2>02. Full Project Description</h2>

            <div class="editor-note">
                Edit the complete project description here. Use headings,
                colours, font sizes, links, lists and text formatting.
            </div>

            <div class="form-group">

                <label>Project Description</label>

                <div class="editor-wrapper">

                    <div class="editor-toolbar">

                        <button type="button" onclick="formatText('bold')">
                            <b>B</b>
                        </button>

                        <button type="button" onclick="formatText('italic')">
                            <i>I</i>
                        </button>

                        <button type="button" onclick="formatText('underline')">
                            <u>U</u>
                        </button>

                        <select onchange="formatBlock(this.value); this.selectedIndex=0;">
                            <option value="">Heading</option>
                            <option value="h1">Heading 1</option>
                            <option value="h2">Heading 2</option>
                            <option value="h3">Heading 3</option>
                            <option value="p">Paragraph</option>
                        </select>

                        <select onchange="changeFontSize(this.value); this.selectedIndex=0;">
                            <option value="">Font Size</option>
                            <option value="2">Small</option>
                            <option value="3">Normal</option>
                            <option value="4">Large</option>
                            <option value="5">Extra Large</option>
                        </select>

                        <input
                            type="color"
                            title="Text Colour"
                            onchange="formatText('foreColor', this.value)"
                        >

                        <input
                            type="color"
                            title="Highlight Colour"
                            onchange="formatText('hiliteColor', this.value)"
                        >

                        <button type="button" onclick="formatText('justifyLeft')">
                            Left
                        </button>

                        <button type="button" onclick="formatText('justifyCenter')">
                            Center
                        </button>

                        <button type="button" onclick="formatText('justifyRight')">
                            Right
                        </button>

                        <button type="button" onclick="formatText('insertUnorderedList')">
                            • List
                        </button>

                        <button type="button" onclick="formatText('insertOrderedList')">
                            1. List
                        </button>

                        <button type="button" onclick="insertLink()">
                            Link
                        </button>

                        <button type="button" onclick="formatText('removeFormat')">
                            Clear Format
                        </button>

                    </div>


                    <div
                        id="project_editor"
                        class="editor-content"
                        contenteditable="true"
                        data-placeholder="Write your complete project description here..."
                    >{!! old('description', $project->description) !!}</div>

                </div>


                <textarea
                    id="project_description"
                    name="description"
                    hidden
                >{{ old('description', $project->description) }}</textarea>

                @error('description')
                    <div class="field-error">{{ $message }}</div>
                @enderror

                <p class="help-text">
                    Select text and use the toolbar to format your description.
                </p>

            </div>

        </div>


        <!-- PROJECT IMAGES -->

        <div class="form-card">

            <h2>03. Project Images</h2>

            <div class="form-group">

                <label>Current Cover Image</label>

                @if($project->cover_image)

                    <div class="current-cover">

                        <img
                            src="{{ asset('storage/' . $project->cover_image) }}"
                            alt="Current Project Cover"
                        >

                    </div>

                @else

                    <p class="help-text">No cover image uploaded.</p>

                @endif

            </div>


            <div class="form-group">

                <label>Upload New Cover Image</label>

                <input
                    type="file"
                    name="cover_image"
                    class="image-input"
                    accept="image/jpeg,image/png,image/webp"
                >

                <p class="help-text">
                    Leave empty to keep the current cover image.
                    Maximum file size: 5MB.
                </p>

                @error('cover_image')
                    <div class="field-error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label>Existing Gallery Images</label>

                @if($project->images->count() > 0)

                    <div class="gallery-grid">

                        @foreach($project->images as $image)

                            <div class="gallery-item">

                                <img
                                    src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="Project Gallery Image"
                                >

                                <p>Gallery Image {{ $loop->iteration }}</p>

                            </div>

                        @endforeach

                    </div>

                @else

                    <p class="help-text">
                        No gallery images uploaded.
                    </p>

                @endif

            </div>


            <div class="form-group">

                <label>Add New Gallery Images</label>

                <input
                    type="file"
                    name="gallery_images[]"
                    class="image-input"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                >

                <p class="help-text">
                    You can select multiple images.
                    Existing gallery images will be kept.
                </p>

                @error('gallery_images')
                    <div class="field-error">{{ $message }}</div>
                @enderror

                @error('gallery_images.*')
                    <div class="field-error">{{ $message }}</div>
                @enderror

            </div>

        </div>


        <!-- ADDITIONAL PROJECT DETAILS -->

        <div class="form-card">

            <h2>04. Additional Project Details</h2>

            <div class="form-grid">

                <div class="form-group full-width">

                    <label>Project Objectives</label>

                    <textarea
                        name="objectives"
                        placeholder="Explain the main objectives..."
                    >{{ old('objectives', $project->objectives) }}</textarea>

                    @error('objectives')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group full-width">

                    <label>Scope of Work</label>

                    <textarea
                        name="scope_of_work"
                        placeholder="Describe the scope of work..."
                    >{{ old('scope_of_work', $project->scope_of_work) }}</textarea>

                    @error('scope_of_work')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group full-width">

                    <label>Engineering Solutions</label>

                    <textarea
                        name="engineering_solutions"
                        placeholder="Explain the engineering solutions..."
                    >{{ old('engineering_solutions', $project->engineering_solutions) }}</textarea>

                    @error('engineering_solutions')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group full-width">

                    <label>Challenges & Solutions</label>

                    <textarea
                        name="challenges"
                        placeholder="Describe challenges and how they were solved..."
                    >{{ old('challenges', $project->challenges) }}</textarea>

                    @error('challenges')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group full-width">

                    <label>Project Outcomes</label>

                    <textarea
                        name="outcomes"
                        placeholder="Describe the final results and outcomes..."
                    >{{ old('outcomes', $project->outcomes) }}</textarea>

                    @error('outcomes')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>


                <div class="form-group full-width">

                    <label>Technologies / Materials Used</label>

                    <textarea
                        name="technologies"
                        placeholder="Enter technologies, equipment or materials used..."
                    >{{ old('technologies', $project->technologies) }}</textarea>

                    @error('technologies')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                </div>

            </div>

        </div>


        <!-- PUBLISH SETTINGS -->

        <div class="form-card">

            <h2>05. Website Display Settings</h2>

            <div class="checkbox-group">

                <div class="checkbox-item">

                    <input
                        type="checkbox"
                        name="is_published"
                        id="is_published"
                        value="1"
                        {{ old('is_published', $project->is_published) ? 'checked' : '' }}
                    >

                    <label for="is_published">
                        Publish Project
                    </label>

                </div>

            </div>

            <p class="help-text">
                If unchecked, the project will be saved as a draft.
            </p>

        </div>


        <!-- BUTTONS -->

        <div class="buttons">

            <a
                href="{{ route('admin.projects.index') }}"
                class="btn btn-cancel"
            >
                Cancel
            </a>

            <button type="submit" class="btn btn-save">
                Update Project
            </button>

        </div>

    </form>

</div>


<!-- CUSTOM EDITOR JAVASCRIPT -->

<script>

    const editor = document.getElementById('project_editor');

    const descriptionInput = document.getElementById('project_description');


    function formatText(command, value = null) {

        editor.focus();

        document.execCommand(command, false, value);

    }


    function formatBlock(tag) {

        if (!tag) return;

        editor.focus();

        document.execCommand('formatBlock', false, tag);

    }


    function changeFontSize(size) {

        if (!size) return;

        editor.focus();

        document.execCommand('fontSize', false, size);

    }


    function insertLink() {

        editor.focus();

        const url = prompt('Enter website URL:');

        if (url) {

            document.execCommand('createLink', false, url);

        }

    }


    // Save editor HTML before submitting the form

    document.getElementById('projectForm').addEventListener('submit', function () {

        descriptionInput.value = editor.innerHTML;

    });

</script>

</body>
</html>
