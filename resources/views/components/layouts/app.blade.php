<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ setting('site_title', 'Nonprofit') }}</title>

    <style>
        body {
            margin: 0;
            font-family: "Inter", sans-serif;
            color: #222;
        }

        /* PARALLAX HERO */
        .hero {
            height: 90vh;
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* <— parallax */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 20px;
            color: white;
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 1.4rem;
            opacity: 0.9;
        }

        .section {
            padding: 80px 20px;
            max-width: 900px;
            margin: auto;
        }

        .button {
            background: #005AE2;
            color: white;
            padding: 14px 26px;
            text-decoration: none;
            display: inline-block;
            border-radius: 6px;
            margin-top: 25px;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>

{{ $slot }}

</body>
</html>
