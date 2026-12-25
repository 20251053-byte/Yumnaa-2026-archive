
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Top 5 People</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 40px;
            background: #FFF4EB;
            color: #3D1534;
            font-family: 'Poppins', sans-serif;
        }

        .container { max-width: 1100px; margin: auto; }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 35px;
        }

        h1 { font-size: 30px; margin: 0 0 8px; }
        p { color: #796b75; margin: 0; }

        a { text-decoration: none; }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 12px;
            background: #3D1534;
            color: white;
            font-weight: 600;
            font-size: 13px;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-light { background: #F6E0B6; color: #3D1534; }

        .message {
            background: #e5f3e7;
            color: #285c35;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .friend {
            display: flex;
            align-items: center;
            gap: 22px;
            background: white;
            padding: 20px;
            border-radius: 18px;
            margin-bottom: 16px;
            box-shadow: 0 5px 20px #3D153408;
        }

        .photo {
            width: 100px;
            height: 110px;
            object-fit: cover;
            border-radius: 12px;
            background: #F6E0B6;
            flex-shrink: 0;
        }

        .rank {
            font-size: 24px;
            font-weight: 800;
            color: #A6BCC9;
            min-width: 35px;
        }

        .info { flex: 1; min-width: 0; }
        .info h3 { margin: 0 0 5px; font-size: 17px; }
        .info p { font-size: 12px; line-height: 1.7; }

        .status {
            display: inline-block;
            margin-top: 8px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .active { color: #38834b; }
        .inactive { color: #b45c5c; }

        .actions { display: flex; gap: 8px; flex-wrap: wrap; }

        .empty {
            text-align: center;
            background: white;
            padding: 55px 20px;
            border-radius: 18px;
        }

        @media (max-width: 650px) {
            body { padding: 22px 15px; }
            .friend { gap: 12px; padding: 14px; flex-wrap: wrap; }
            .photo { width: 75px; height: 90px; }
            .rank { min-width: 25px; font-size: 19px; }
            .info { flex-basis: calc(100% - 120px); }
            .actions { width: 100%; padding-left: 37px; }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="topbar">
        <div>
            <h1>Top 5 People</h1>
            <p>Manage the people who made your year special.</p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light">← Dashboard</a>
            <a href="{{ route('admin.friends.create') }}" class="btn">+ ADD PERSON</a>
        </div>
    </div>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if($friends->count())
        @foreach($friends as $friend)
            <div class="friend">

                <div class="rank">#{{ $friend->rank }}</div>

                @if($friend->image_path)
                    <img class="photo"
                         src="{{ asset('storage/' . $friend->image_path) }}"
                         alt="{{ $friend->name }}">
                @else
                    <div class="photo"></div>
                @endif

                <div class="info">
                    <h3>{{ $friend->name }}</h3>
                    <p>{{ $friend->description ?: 'No description yet.' }}</p>

                    @if($friend->is_active)
                        <span class="status active">● ACTIVE</span>
                    @else
                        <span class="status inactive">● HIDDEN</span>
                    @endif
                </div>

                <div class="actions">
                    <a href="{{ route('admin.friends.edit', $friend) }}"
                       class="btn btn-light">EDIT</a>

                    <form action="{{ route('admin.friends.destroy', $friend) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus orang ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn">DELETE</button>
                    </form>
                </div>

            </div>
        @endforeach
    @else
        <div class="empty">
            <h2>Belum ada Top 5 People 🥹</h2>
            <p>Yuk, tambahkan orang-orang spesialmu!</p>
        </div>
    @endif

</div>
</body>
</html>
