
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Birthday Archive</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #FFF4EB;
            color: #3D1534;
            min-height: 100vh;
            padding: 45px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 65px;
            gap: 15px;
        }

        .logo {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .logout {
            background: #3D1534;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 30px;
            font-family: inherit;
            cursor: pointer;
        }

        .welcome {
            margin-bottom: 40px;
        }

        .welcome small {
            color: #3E4B8E;
            font-weight: 600;
            letter-spacing: 2px;
        }

        h1 {
            font-size: clamp(35px, 5vw, 55px);
            margin: 12px 0;
        }

        .welcome p {
            color: #777;
            font-size: 14px;
        }

        .panel {
            background: white;
            padding: 35px;
            border-radius: 22px;
            max-width: 750px;
        }

        .panel h2 {
            margin-bottom: 12px;
            font-size: 22px;
        }

        .panel p {
            color: #777;
            line-height: 1.8;
            font-size: 13px;
        }

        .manage {
            display: inline-block;
            margin-top: 25px;
            margin-right: 8px;
            background: #3D1534;
            color: white;
            padding: 14px 24px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }

        .manage:hover {
            background: #3E4B8E;
            transform: translateY(-2px);
        }

        .manage.secondary {
            background: #F6E0B6;
            color: #3D1534;
        }

        .manage.secondary:hover {
            background: #A6BCC9;
        }

        @media(max-width: 600px) {
            body {
                padding: 22px;
            }

            .header {
                margin-bottom: 45px;
            }

            .panel {
                padding: 25px;
            }

            .manage {
                margin-right: 0;
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="logo">YUMNAA'S BIRTHDAY ARCHIVE</div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button class="logout" type="submit">LOG OUT</button>
        </form>
    </header>

    <main>
        <section class="welcome">
            <small>ADMINISTRATION SPACE</small>

            <h1>Welcome back!</h1>

            <p>
                Let's make this birthday archive unforgettable.
            </p>
        </section>

        <section class="panel">
            <h2>Your archive starts here.</h2>

            <p>
                Manage your photos, stories, and birthday memories
                from this private dashboard. Everything you want
                to remember starts here.
            </p>

            <a href="{{ route('admin.slides.index') }}" class="manage">
                MANAGE MY SLIDES →
            </a>

            <a href="{{ route('admin.friends.index') }}" class="manage secondary">
                MANAGE TOP 5 PEOPLE →
            </a>

            <a href="{{ route('admin.closing.edit') }}" class="manage">
                EDIT CLOSING SLIDE →
            </a>
        </section>
    </main>

</body>
</html>
