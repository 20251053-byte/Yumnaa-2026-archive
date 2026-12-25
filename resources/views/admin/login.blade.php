
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Yumnaa's Birthday Archive</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at 15% 20%, #f6e0b6, transparent 35%),
                radial-gradient(circle at 90% 85%, #a6bcc9, transparent 35%),
                #fff4eb;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
            color: #3d1534;
        }

        .login-box {
            width: 100%;
            max-width: 430px;
            padding: 48px 38px;
            background: rgba(255,255,255,.55);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 24px;
            box-shadow: 0 20px 70px rgba(61,21,52,.08);
        }

        .eyebrow {
            color: #3e4b8e;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 4px;
            text-align: center;
        }

        h1 {
            font-size: 30px;
            font-weight: 800;
            text-align: center;
            margin-top: 15px;
        }

        .subtitle {
            text-align: center;
            color: #867681;
            font-size: 12px;
            margin-top: 8px;
            margin-bottom: 35px;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e5d8dc;
            border-radius: 12px;
            background: rgba(255,255,255,.75);
            font-family: inherit;
            font-size: 12px;
            outline: none;
            margin-bottom: 22px;
        }

        input:focus {
            border-color: #3e4b8e;
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: #3d1534;
            color: white;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            cursor: pointer;
            transition: .3s;
        }

        button:hover {
            background: #3e4b8e;
            transform: translateY(-2px);
        }

        .error {
            color: #b42318;
            font-size: 11px;
            margin-top: -12px;
            margin-bottom: 15px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #9a8791;
            font-size: 9px;
            letter-spacing: 2px;
        }
    </style>
</head>

<body>

    <main class="login-box">

        <p class="eyebrow">PRIVATE ACCESS · 2026</p>

        <h1>Welcome back.</h1>

        <p class="subtitle">
            Your little archive is waiting for you.
        </p>

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <label for="email">EMAIL ADDRESS</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password">PASSWORD</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit">ENTER MY ARCHIVE →</button>
        </form>

        <p class="footer">
            YUMNAA'S 19TH BIRTHDAY ARCHIVE
        </p>

    </main>

</body>
</html>
