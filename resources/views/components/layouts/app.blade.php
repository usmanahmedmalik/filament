<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ setting('site_title', 'Nonprofit') }}</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: "Inter", sans-serif;
            background: #ccc;
            color: #000;
        }

        .hero {
            height: 90vh;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            position: relative;
        }

        .parallax {
            height: 55vh;                    /* FIX: No more big empty block */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
        }

        /* Light overlay so image is always visible */
        .parallax::before,
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.15);
        }

        .section {
            background: #bfbfbf;
            padding: 40px 0;
        }

        .section-content {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .divider {
            height: 1px;
            background: #999;
            margin: 20px 0;
        }

        .fade-in {
            opacity: 0;
            transform: translateY(10px);
            animation: fadeIn 0.7s ease-out forwards;
            position: relative;
            z-index: 2;
        }

        @keyframes fadeIn {
            to { opacity: 1; transform: translateY(0); }
        }

        .p1 { background-image: url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1600'); }
        .p2 { background-image: url('https://images.unsplash.com/photo-1499084732479-de2c02d45fc4?w=1600'); }
        .p3 { background-image: url('https://images.unsplash.com/photo-1482192596544-9eb780fc7f66?w=1600'); }
    </style>
</head>

<body>
{{ $slot }}
</body>
</html>
