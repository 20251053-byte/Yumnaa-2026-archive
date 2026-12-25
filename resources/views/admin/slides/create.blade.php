
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Slide | Yumnaa's Birthday Archive</title>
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

        input:focus, textarea:focus, select:focus {
            outline: 2px solid #A6BCC9;
            border-color: #3E4B8E;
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
        <h1>Add New Slide ✦</h1>
        <p class="subtitle">
            Add a new memory to your birthday archive.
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

        <form action="{{ route('admin.slides.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <label for="title">Slide Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                placeholder="Example: My 19th Chapter"
                required
            >

            <label for="category">Choose Slide Category</label>
            <select id="category" name="category" required>
                <option value="">-- Select a category --</option>
                <option value="memories" {{ old('category') == 'memories' ? 'selected' : '' }}>
                    A Little Look Back — Memories
                </option>
                <option value="people" {{ old('category') == 'people' ? 'selected' : '' }}>
                    The People — Friends & People
                </option>
                <option value="letters" {{ old('category') == 'letters' ? 'selected' : '' }}>
                    Letters & Little Things
                </option>
                <option value="chapter" {{ old('category') == 'chapter' ? 'selected' : '' }}>
                    Chapter 19 — Closing
                </option>
            </select>
            <p class="hint">
                Choose which part of your birthday archive this slide belongs to.
            </p>

            <label for="caption">Caption / Description</label>
            <textarea
                id="caption"
                name="caption"
                placeholder="Write something about this memory..."
            >{{ old('caption') }}</textarea>

            <label for="image">Upload Photo</label>
            <input
                type="file"
                id="image"
                name="image"
                accept="image/*"
            >
            <p class="hint">Maximum image size: 5 MB.</p>

            <label for="sort_order">Slide Order</label>
            <input
                type="number"
                id="sort_order"
                name="sort_order"
                value="{{ old('sort_order', 1) }}"
                min="0"
                required
            >
            <p class="hint">Smaller numbers appear earlier within the archive.</p>

            <div class="checkbox">
                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    {{ old('is_active', '1') ? 'checked' : '' }}
                >
                <label for="is_active">Show this slide in the archive</label>
            </div>

            <button type="submit">SAVE MY SLIDE →</button>

        </form>
    </div>

</div>

</body>
</html>
