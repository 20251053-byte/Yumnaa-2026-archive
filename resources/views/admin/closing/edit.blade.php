
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Closing Slide</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
            max-width: 760px;
            margin: auto;
        }

        .back {
            color: #3E4B8E;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        h1 {
            font-size: 32px;
            margin: 25px 0 8px;
        }

        .subtitle {
            color: #777;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .panel {
            background: white;
            padding: 30px;
            border-radius: 22px;
            box-shadow: 0 12px 35px rgba(61,21,52,.07);
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin: 20px 0 8px;
        }

        input, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #e7dce5;
            border-radius: 12px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            border-color: #3E4B8E;
        }

        .preview {
            width: 100%;
            max-height: 280px;
            object-fit: cover;
            border-radius: 14px;
            margin-top: 12px;
        }

        .success {
            background: #e5f4e9;
            color: #28643a;
            padding: 13px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .error {
            color: #b42318;
            font-size: 12px;
            margin-top: 5px;
        }

        button {
            margin-top: 28px;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: #3D1534;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover { background: #3E4B8E; }

        @media(max-width: 600px) {
            .panel { padding: 22px; }
            h1 { font-size: 26px; }
        }
    </style>
</head>
<body>
<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back">
        ← BACK TO DASHBOARD
    </a>

    <h1>Closing Slide ✦</h1>
    <p class="subtitle">Make the final page of your birthday archive yours.</p>

    <div class="panel">

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.closing.update') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Closing Title</label>
            <input type="text" name="title"
                   value="{{ old('title', $closing->title) }}" required>

            <label>Thank You Message</label>
            <textarea name="message">{{ old('message', $closing->message) }}</textarea>

            <label>Signature</label>
            <input type="text" name="signature"
                   value="{{ old('signature', $closing->signature) }}" required>

            <label>Footer Text</label>
            <input type="text" name="footer"
                   value="{{ old('footer', $closing->footer) }}">

            <label>Closing Photo (Optional)</label>
            <input type="file" name="image" accept="image/*">

            @if($closing->image_path)
                <p style="font-size:12px; margin-top:18px;">Current photo:</p>
                <img class="preview"
                     src="{{ asset('storage/' . $closing->image_path) }}"
                     alt="Closing photo">
            @endif

            <button type="submit">SAVE CLOSING SLIDE →</button>
        </form>
    </div>
</div>
</body>
</html>
