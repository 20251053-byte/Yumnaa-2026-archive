
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yumnaa's 19th Birthday Archive</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fff4eb;
            color: #3d1534;
            min-height: 100vh;
            overflow: hidden;
        }

        .cover {
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
            overflow: hidden;
            background:
                radial-gradient(circle at 15% 20%, #f6e0b6 0, transparent 32%),
                radial-gradient(circle at 85% 75%, #a6bcc9 0, transparent 35%),
                #fff4eb;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(2px);
            pointer-events: none;
        }

        .orb-one {
            width: 300px;
            height: 300px;
            background: #e7b8c6;
            opacity: .45;
            top: -130px;
            right: -80px;
        }

        .orb-two {
            width: 250px;
            height: 250px;
            background: #3e4b8e;
            opacity: .18;
            bottom: -100px;
            left: -70px;
        }

        .content {
            width: min(100%, 1000px);
            text-align: center;
            position: relative;
            z-index: 2;
            animation: appear 1s ease both;
        }

        .eyebrow {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 5px;
            margin-bottom: 28px;
            color: #3e4b8e;
        }

        .number {
            font-size: clamp(100px, 23vw, 230px);
            font-weight: 900;
            line-height: .85;
            letter-spacing: -15px;
            background: linear-gradient(135deg, #3d1534, #3e4b8e, #a66c82);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .headline {
            font-size: clamp(18px, 3vw, 30px);
            font-weight: 700;
            letter-spacing: 3px;
            margin-top: 25px;
        }

        .description {
            font-size: 12px;
            color: #786773;
            font-weight: 400;
            margin-top: 14px;
            letter-spacing: 1px;
        }

        .open-button {
            margin-top: 45px;
            padding: 16px 32px;
            border: none;
            border-radius: 50px;
            background: #3d1534;
            color: #fff4eb;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            cursor: pointer;
            transition: .3s ease;
        }

        .open-button:hover {
            background: #3e4b8e;
            transform: translateY(-4px);
            box-shadow: 0 12px 30px #3d153433;
        }

        .footer {
            position: absolute;
            bottom: 28px;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 9px;
            letter-spacing: 3px;
            color: #927e89;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 600px) {
            .eyebrow {
                font-size: 9px;
                letter-spacing: 3px;
            }

            .number {
                letter-spacing: -8px;
            }

            .headline {
                letter-spacing: 1px;
            }
        }
    </style>
</head>

<body>
    <main class="cover">
        <div class="orb orb-one"></div>
        <div class="orb orb-two"></div>

        <section class="content">
            <p class="eyebrow">A PERSONAL COLLECTION · 2026</p>

            <h1 class="number">19.</h1>

            <h2 class="headline">YUMNAA'S BIRTHDAY ARCHIVE</h2>

            <p class="description">
                A year worth remembering, a story worth keeping.
            </p>

            <button class="open-button" onclick="openArchive()">
                OPEN MY ARCHIVE →
            </button>
        </section>

        <footer class="footer">
            DECEMBER 25, 2026 · MADE WITH LOVE
        </footer>
    </main>

    <script>
        function openArchive() {
            window.location.href = "{{ route('birthday.archive') }}";
        }
    </script>
</body>
</html>
