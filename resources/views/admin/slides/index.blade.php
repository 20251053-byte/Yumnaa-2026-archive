
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Slides | Birthday Archive</title>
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
            max-width: 1100px;
            margin: auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        h1 {
            margin: 0;
            font-size: 28px;
        }

        .subtitle {
            color: #887987;
            font-size: 13px;
            margin-top: 5px;
        }

        .add {
            padding: 13px 20px;
            background: #3E4B8E;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .message {
            padding: 14px;
            background: #E4F3E8;
            color: #23613B;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .slide {
            display: grid;
            grid-template-columns: 150px 1fr auto;
            gap: 22px;
            align-items: center;
            background: white;
            padding: 18px;
            border-radius: 18px;
            margin-bottom: 16px;
            box-shadow: 0 8px 25px rgba(61, 21, 52, .05);
        }

        .photo {
            width: 150px;
            height: 130px;
            border-radius: 12px;
            object-fit: cover;
            background: #F6E0B6;
        }

        .placeholder {
            width: 150px;
            height: 130px;
            border-radius: 12px;
            background: #F6E0B6;
            display: grid;
            place-items: center;
            color: #3D1534;
            font-size: 12px;
        }

        .category {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #EAF0F4;
            color: #3E4B8E;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        h2 {
            margin: 0 0 6px;
            font-size: 17px;
        }

        .caption {
            font-size: 12px;
            color: #887987;
            margin: 0 0 8px;
        }

        .meta {
            font-size: 11px;
            color: #887987;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .edit, .delete {
            border: none;
            border-radius: 8px;
            padding: 9px 13px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .edit {
            background: #EAF0F4;
            color: #3E4B8E;
        }

        .delete {
            background: #FCE8E6;
            color: #B42318;
        }

        .delete-form {
            margin: 0;
        }

        .empty {
            background: white;
            border-radius: 18px;
            padding: 45px 20px;
            text-align: center;
            color: #887987;
        }

        @media (max-width: 700px) {
            .slide {
                grid-template-columns: 100px 1fr;
                gap: 14px;
            }

            .photo, .placeholder {
                width: 100px;
                height: 110px;
            }

            .actions {
                grid-column: 1 / -1;
                justify-content: flex-end;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="top">
        <div>
            <h1>My Birthday Slides ✦</h1>
            <p class="subtitle">Manage every little memory in your archive.</p>
        </div>

        <a href="{{ route('admin.slides.create') }}" class="add">
            + ADD NEW SLIDE
        </a>
    </div>

    @if (session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @php
        $categories = [
            'memories' => 'A Little Look Back',
            'people' => 'The People',
            'letters' => 'Letters & Little Things',
            'chapter' => 'Chapter 19',
        ];
    @endphp

    @forelse ($slides as $slide)

        <div class="slide">

            @if ($slide->image_path)
                <img
                    src="{{ asset('storage/' . $slide->image_path) }}"
                    class="photo"
                    alt="{{ $slide->title }}"
                >
            @else
                <div class="placeholder">NO PHOTO</div>
            @endif

            <div>
                <span class="category">
                    {{ $categories[$slide->category] ?? 'Uncategorized' }}
                </span>

                <h2>{{ $slide->title }}</h2>

                <p class="caption">
                    {{ $slide->caption ?: 'No caption added.' }}
                </p>

                <div class="meta">
                    Order: {{ $slide->sort_order }}
                    &nbsp; • &nbsp;
                    {{ $slide->is_active ? 'Active' : 'Hidden' }}
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('admin.slides.edit', $slide) }}" class="edit">
                    EDIT
                </a>

                <form
                    action="{{ route('admin.slides.destroy', $slide) }}"
                    method="POST"
                    class="delete-form"
                    onsubmit="return confirm('Are you sure you want to delete this slide?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete">
                        DELETE
                    </button>
                </form>
            </div>

        </div>

    @empty

        <div class="empty">
            <h2>No slides yet ✦</h2>
            <p>Start adding your favorite memories.</p>
        </div>

    @endforelse

</div>

</body>
</html>
