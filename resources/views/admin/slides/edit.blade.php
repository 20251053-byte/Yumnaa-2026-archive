
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Slide | Yumnaa's Birthday Archive</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 40px 20px;
            font-family: 'Poppins', sans-serif;
            background: #FFF4EB;
            color: #3D1534;
        }

        .container {
            max-width: 720px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 24px;
            color: #3E4B8E;
            text-decoration: none;
            font-weight: 600;
        }

        .panel {
            background: white;
            padding: 36px;
            border-radius: 22px;
            box-shadow: 0 12px 35px rgba(61, 21, 52, .07);
        }

        h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        .subtitle {
            color: #887987;
            margin-bottom: 30px;
            font-size: 14px;
        }

        label {
            display: block;
            margin: 20px 0 8px;
            font-size: 13px;
            font-weight: 600;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #E8DCE4;
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
            background: #FFFCFA;
            color: #3D1534;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .current-photo {
            width: 180px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 12px;
            display: block;
            margin-bottom: 12px;
        }

        .hint {
            color: #887987;
            font-size: 12px;
            margin-top: 6px;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 22px;
        }

        .checkbox input {
            width: auto;
        }

        .checkbox label {
            margin: 0;
        }

        .error {
            color: #B42318;
            font-size: 12px;
            margin-top: 5px;
        }

        button {
            width: 100%;
            margin-top: 28px;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: #3E4B8E;
            color: white;
            font-family: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover {
            background: #3D1534;
        }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ route('admin.slides.index') }}" class="back">
        ← Back to My Slides
    </a>

    <div class="panel">
        <h1>Edit Slide ✦</h1>
        <p class="subtitle">
            Update your birthday archive memory.
        </p>

        @if ($errors->any())
            <div class="error">
                <strong>Please check your input:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.slides.update', $slide) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <label for="title">Slide Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $slide->title) }}"
                required
            >

            <label for="category">Choose Slide Category</label>
            <select id="category" name="category" required>
                <option value="memories" {{ old('category', $slide->category) == 'memories' ? 'selected' : '' }}>
                    A Little Look Back — Memories
                </option>
                <option value="people" {{ old('category', $slide->category) == 'people' ? 'selected' : '' }}>
                    The People — Friends & People
                </option>
                <option value="letters" {{ old('category', $slide->category) == 'letters' ? 'selected' : '' }}>
                    Letters & Little Things
                </option>
                <option value="chapter" {{ old('category', $slide->category) == 'chapter' ? 'selected' : '' }}>
                    Chapter 19 — Closing
                </option>
            </select>

            <label for="caption">Caption / Description</label>
            <textarea id="caption" name="caption">{{ old('caption', $slide->caption) }}</textarea>

            <label>Current Photo</label>

            @if ($slide->image_path)
                <img
                    src="{{ asset('storage/' . $slide->image_path) }}"
                    class="current-photo"
                    alt="Current slide photo"
                >
            @else
                <p class="hint">No photo uploaded yet.</p>
            @endif

            <label for="image">Replace Photo (Optional)</label>
            <input
                type="file"
                id="image"
                name="image"
                accept="image/*"
            >
            <p class="hint">Leave empty if you want to keep the current photo.</p>

            <label for="sort_order">Slide Order</label>
            <input
                type="number"
                id="sort_order"
                name="sort_order"
                value="{{ old('sort_order', $slide->sort_order) }}"
                min="0"
                required
            >

            <div class="checkbox">
                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $slide->is_active) ? 'checked' : '' }}
                >
                <label for="is_active">Show this slide in the archive</label>
            </div>

            <button type="submit">UPDATE MY SLIDE →</button>

        </form>
    </div>

</div>

</body>
</html>
