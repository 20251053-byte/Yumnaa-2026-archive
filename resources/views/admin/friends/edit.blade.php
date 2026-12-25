
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Person</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 40px 20px;
            background: #FFF4EB;
            color: #3D1534;
            font-family: 'Poppins', sans-serif;
        }

        .container { max-width: 650px; margin: auto; }

        .back {
            color: #3D1534;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .form-card {
            margin-top: 25px;
            background: white;
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 8px 30px #3D153410;
        }

        h1 { margin: 0 0 8px; font-size: 27px; }
        .subtitle { color: #887985; font-size: 13px; margin-bottom: 30px; }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #e8dce4;
            border-radius: 11px;
            font-family: inherit;
            font-size: 13px;
            margin-bottom: 22px;
            outline: none;
            background: #fffdfb;
            color: #3D1534;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #3E4B8E;
        }

        textarea { min-height: 120px; resize: vertical; }

        input[type="file"] { background: #FFF4EB; }

        .current-photo {
            width: 130px;
            height: 145px;
            object-fit: cover;
            border-radius: 14px;
            display: block;
            margin-bottom: 20px;
            background: #F6E0B6;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
        }

        .checkbox input {
            width: auto;
            margin: 0;
        }

        .checkbox label { margin: 0; }

        .error {
            color: #b52d4b;
            font-size: 11px;
            margin-top: -17px;
            margin-bottom: 15px;
        }

        button {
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

        @media(max-width: 500px) {
            .form-card { padding: 23px; }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('admin.friends.index') }}" class="back">
        ← BACK TO TOP 5
    </a>

    <div class="form-card">
        <h1>Edit Person</h1>
        <p class="subtitle">Update their information in your archive.</p>

        <form action="{{ route('admin.friends.update', $friend) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <label>NAME</label>
            <input type="text" name="name"
                   value="{{ old('name', $friend->name) }}"
                   required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>DESCRIPTION</label>
            <textarea name="description">{{ old('description', $friend->description) }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>RANK</label>
            <select name="rank" required>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}"
                        {{ old('rank', $friend->rank) == $i ? 'selected' : '' }}>
                        #{{ $i }}
                    </option>
                @endfor
            </select>
            @error('rank')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>CURRENT PHOTO</label>

            @if($friend->image_path)
                <img class="current-photo"
                     src="{{ asset('storage/' . $friend->image_path) }}"
                     alt="{{ $friend->name }}">
            @else
                <p style="color:#887985; font-size:12px; margin-bottom:20px;">
                    No photo uploaded yet.
                </p>
            @endif

            <label>REPLACE PHOTO (OPTIONAL)</label>
            <input type="file" name="image" accept="image/*">
            <small style="display:block; margin-top:-17px; margin-bottom:22px; color:#887985;">
                Leave empty to keep the current photo. Maximum 5 MB.
            </small>
            @error('image')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="checkbox">
                <input type="checkbox" name="is_active" value="1"
                       id="active"
                       {{ old('is_active', $friend->is_active) ? 'checked' : '' }}>
                <label for="active">Show on public archive</label>
            </div>

            <button type="submit">SAVE CHANGES →</button>

        </form>
    </div>

</div>
</body>
</html>
