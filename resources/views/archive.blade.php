
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Yumnaa's Birthday Archive — 19</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
            overflow: hidden;
        }

        .archive {
            width: 100%;
            height: 100vh;
            min-height: 600px;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 10% 10%, #F6E0B6, transparent 35%),
                radial-gradient(circle at 90% 90%, #A6BCC9, transparent 35%),
                #FFF4EB;
            touch-action: pan-y;
        }

        .topbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 24px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
        }

        .brand {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .counter {
            font-size: 12px;
            font-weight: 600;
        }

        .progress {
            position: absolute;
            top: 76px;
            left: 6%;
            width: 88%;
            height: 3px;
            background: rgba(61, 21, 52, .12);
            z-index: 10;
        }

        .progress-fill {
            height: 100%;
            width: 0%;
            background: #3E4B8E;
            transition: width .4s ease;
        }

        .slide {
            position: absolute;
            inset: 0;
            padding: 110px 8% 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7%;
            opacity: 0;
            visibility: hidden;
            transform: translateX(35px);
            transition: opacity .45s ease, transform .45s ease,
                        visibility .45s;
        }

        .slide.active {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
        }

        .photo-wrap {
            width: 48%;
            height: min(65vh, 570px);
            min-height: 300px;
            position: relative;
        }

        .photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 25px 60px rgba(61, 21, 52, .15);
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            display: grid;
            place-items: center;
            background: #F6E0B6;
            color: #3E4B8E;
            font-size: 13px;
            border-radius: 5px;
        }

        .content {
            width: 40%;
            max-width: 470px;
        }

        .category {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #3E4B8E;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .content h1 {
            font-size: clamp(30px, 4vw, 58px);
            line-height: 1.15;
            font-weight: 700;
            margin-bottom: 22px;
            overflow-wrap: anywhere;
        }

        .content p {
            font-size: 14px;
            line-height: 2;
            color: #776A76;
            white-space: pre-line;
        }

        .closing-slide {
            background:
                radial-gradient(circle at 15% 15%, rgba(246,224,182,.65), transparent 35%),
                radial-gradient(circle at 90% 85%, rgba(166,188,201,.55), transparent 35%);
        }

        .closing-content {
            width: 100%;
            max-width: 850px;
            text-align: center;
            padding: 25px;
        }

        .closing-content .category {
            margin-bottom: 28px;
        }

        .closing-content h1 {
            font-size: clamp(36px, 6vw, 76px);
            line-height: 1.12;
            margin-bottom: 25px;
            overflow-wrap: anywhere;
        }

        .closing-message {
            max-width: 620px;
            margin: 0 auto;
            color: #776A76;
            font-size: 14px;
            line-height: 2.1;
            white-space: pre-line;
        }

        .closing-signature {
            margin-top: 38px;
            font-size: clamp(27px, 4vw, 42px);
            font-weight: 700;
            color: #3E4B8E;
        }

        .closing-footer {
            margin-top: 45px;
            font-size: 10px;
            letter-spacing: 3px;
            color: #887987;
        }

        .closing-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 28px;
            box-shadow: 0 15px 40px rgba(61,21,52,.16);
        }

        .number {
            position: absolute;
            bottom: 32px;
            left: 6%;
            font-size: 11px;
            letter-spacing: 2px;
            color: #887987;
        }

        .controls {
            position: absolute;
            bottom: 25px;
            right: 6%;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 20;
        }

        .controls button {
            width: 48px;
            height: 48px;
            border: 1px solid rgba(61, 21, 52, .2);
            background: rgba(255, 255, 255, .55);
            border-radius: 50%;
            color: #3D1534;
            font-size: 20px;
            cursor: pointer;
            transition: .2s;
        }

        .controls button:hover {
            background: #3E4B8E;
            color: white;
        }

        .controls button:disabled {
            opacity: .3;
            cursor: not-allowed;
        }

        .back {
            color: #3D1534;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .empty {
            position: absolute;
            inset: 0;
            display: grid;
            place-content: center;
            text-align: center;
            padding: 30px;
        }

        .empty h1 {
            font-size: clamp(30px, 5vw, 55px);
            margin-bottom: 15px;
        }

        .empty p {
            color: #887987;
            font-size: 13px;
            line-height: 2;
        }

        @media (max-width: 700px) {
            .archive {
                min-height: 100vh;
                height: 100svh;
            }

            .topbar {
                padding: 22px 6%;
            }

            .brand {
                font-size: 9px;
            }

            .progress {
                top: 65px;
            }

            .slide {
                flex-direction: column;
                gap: 22px;
                padding: 95px 7% 95px;
                justify-content: center;
            }

            .photo-wrap {
                width: 100%;
                height: 43vh;
                min-height: 180px;
                max-height: 390px;
            }

            .content {
                width: 100%;
                max-width: none;
            }

            .category {
                margin-bottom: 8px;
                font-size: 9px;
            }

            .content h1 {
                font-size: clamp(25px, 7vw, 38px);
                margin-bottom: 10px;
            }

            .content p {
                font-size: 12px;
                line-height: 1.8;
            }

            .closing-content {
                padding: 15px;
            }

            .closing-content .category {
                margin-bottom: 18px;
            }

            .closing-content h1 {
                font-size: clamp(32px, 9vw, 48px);
                margin-bottom: 18px;
            }

            .closing-message {
                font-size: 12px;
                line-height: 1.9;
            }

            .closing-signature {
                margin-top: 25px;
            }

            .closing-footer {
                margin-top: 30px;
                font-size: 8px;
            }

            .closing-photo {
                width: 105px;
                height: 105px;
                margin-bottom: 18px;
            }

            .number {
                bottom: 28px;
                font-size: 9px;
            }

            .controls {
                bottom: 17px;
                right: 6%;
                gap: 8px;
            }

            .controls button {
                width: 40px;
                height: 40px;
            }
        }
    </style>
</head>

<body>

<div class="archive">

    <div class="topbar">
        <div class="brand">YUMNAA'S BIRTHDAY ARCHIVE</div>
        <div class="counter" id="counter">00 / 00</div>
    </div>

    <div class="progress">
        <div class="progress-fill" id="progressFill"></div>
    </div>

    @php
        $categoryNames = [
            'memories' => 'A Little Look Back',
            'people' => 'The People',
            'letters' => 'Letters & Little Things',
            'chapter' => 'Chapter 19',
        ];

        $totalItems = $slides->count()
            + $friends->count()
            + ($closing ? 1 : 0);
    @endphp

    @if ($totalItems === 0)

        <div class="empty">
            <h1>Your archive is waiting.</h1>
            <p>
                No memories have been added yet.<br>
                Come back when the archive is ready.
            </p>
        </div>

    @else

        @foreach ($slides as $index => $slide)

            <section class="slide {{ $index === 0 ? 'active' : '' }}">

                <div class="photo-wrap">

                    @if ($slide->image_path)
                        <img
                            src="{{ asset('storage/' . $slide->image_path) }}"
                            class="photo"
                            alt="{{ $slide->title }}"
                        >
                    @else
                        <div class="photo-placeholder">
                            A MEMORY TO REMEMBER ✦
                        </div>
                    @endif

                </div>

                <div class="content">

                    <span class="category">
                        {{ $categoryNames[$slide->category] ?? 'A Little Memory' }}
                    </span>

                    <h1>{{ $slide->title }}</h1>

                    <p>{{ $slide->caption }}</p>

                </div>

            </section>

        @endforeach

        @foreach ($friends as $friend)

            <section class="slide {{ $loop->first && $slides->count() === 0 ? 'active' : '' }}">

                <div class="photo-wrap">

                    @if ($friend->image_path)
                        <img
                            src="{{ asset('storage/' . $friend->image_path) }}"
                            class="photo"
                            alt="{{ $friend->name }}"
                        >
                    @else
                        <div class="photo-placeholder">
                            SOMEONE SPECIAL ✦
                        </div>
                    @endif

                </div>

                <div class="content">

                    <span class="category">
                        THE PEOPLE · RANK #{{ $friend->rank }}
                    </span>

                    <h1>{{ $friend->name }}</h1>

                    <p>{{ $friend->description }}</p>

                </div>

            </section>

        @endforeach

        @if ($closing)

            <section class="slide closing-slide {{ $slides->count() === 0 && $friends->count() === 0 ? 'active' : '' }}">

                <div class="closing-content">

                    <span class="category">
                        YUMNAA'S BIRTHDAY ARCHIVE · 2026
                    </span>

                    @if ($closing->image_path)
                        <div>
                            <img
                                src="{{ asset('storage/' . $closing->image_path) }}"
                                class="closing-photo"
                                alt="Closing photo"
                            >
                        </div>
                    @endif

                    <h1>{{ $closing->title }}</h1>

                    <div class="closing-message">
                        {{ $closing->message }}
                    </div>

                    <div class="closing-signature">
                        With love,<br>
                        {{ $closing->signature }} ♡
                    </div>

                    <div class="closing-footer">
                        {{ $closing->footer }}
                    </div>

                </div>

            </section>

        @endif

        <div class="number" id="slideNumber">
            01 — {{ str_pad($totalItems, 2, '0', STR_PAD_LEFT) }}
        </div>

        <div class="controls">

            <a href="{{ url('/birthday') }}" class="back">
                EXIT ARCHIVE
            </a>

            <button id="prevBtn" aria-label="Previous slide">←</button>
            <button id="nextBtn" aria-label="Next slide">→</button>

        </div>

    @endif

</div>

<script>
    const slides = document.querySelectorAll('.slide');
    const counter = document.getElementById('counter');
    const progressFill = document.getElementById('progressFill');
    const slideNumber = document.getElementById('slideNumber');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    let current = 0;
    const total = slides.length;

    function showSlide(index) {
        if (total === 0) return;

        current = Math.max(0, Math.min(index, total - 1));

        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === current);
        });

        counter.textContent =
            String(current + 1).padStart(2, '0') +
            ' / ' +
            String(total).padStart(2, '0');

        slideNumber.textContent =
            String(current + 1).padStart(2, '0') +
            ' — ' +
            String(total).padStart(2, '0');

        progressFill.style.width =
            ((current + 1) / total * 100) + '%';

        prevBtn.disabled = current === 0;
        nextBtn.disabled = current === total - 1;
    }

    if (total > 0) {

        prevBtn.addEventListener('click', () => {
            showSlide(current - 1);
        });

        nextBtn.addEventListener('click', () => {
            showSlide(current + 1);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowRight') {
                showSlide(current + 1);
            }

            if (event.key === 'ArrowLeft') {
                showSlide(current - 1);
            }
        });

        // MOBILE SWIPE NAVIGATION

        let touchStartX = 0;
        let touchStartY = 0;

        const archiveArea = document.querySelector('.archive');

        archiveArea.addEventListener('touchstart', (event) => {
            touchStartX = event.changedTouches[0].screenX;
            touchStartY = event.changedTouches[0].screenY;
        }, { passive: true });

        archiveArea.addEventListener('touchend', (event) => {
            const touchEndX = event.changedTouches[0].screenX;
            const touchEndY = event.changedTouches[0].screenY;

            const diffX = touchEndX - touchStartX;
            const diffY = touchEndY - touchStartY;

            if (Math.abs(diffX) > 50 && Math.abs(diffX) > Math.abs(diffY)) {

                if (diffX < 0) {
                    showSlide(current + 1);
                } else {
                    showSlide(current - 1);
                }

            }
        }, { passive: true });

        showSlide(0);
    }
</script>

</body>
</html>
