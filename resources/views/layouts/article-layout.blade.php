<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: #e0f7fa;
            font-family: 'Roboto', sans-serif;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #00c6ff, #4facfe);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .navbar .nav-link {
            color: #fff !important;
            margin-left: 15px;
            transition: 0.3s;
        }
        .navbar .nav-link:hover {
            color: #ffe600 !important;
            transform: scale(1.1);
        }

        /* Article container */
        .article-detail {
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .article-content {
            background: #fff;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            transition: transform 0.3s;
        }
        .article-content:hover {
            transform: translateY(-5px);
        }

        /* Article image */
        .article-content img {
            width: 100%;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        /* Button */
        .btn-back {
            background: #00c6ff;
            border: none;
            color: #fff;
            padding: 10px 25px;
            border-radius: 50px;
            transition: 0.3s;
        }
        .btn-back:hover {
            background: #4facfe;
            transform: scale(1.05);
        }

        /* Footer */
        footer {
            background: linear-gradient(90deg, #4facfe, #00c6ff);
            color: #fff;
            padding: 40px 0;
            text-align: center;
            margin-top: 80px;
        }
        footer a {
            color: #fff;
            text-decoration: none;
        }
        footer a:hover {
            color: #ffe600;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">🌴 Wisata Nusantara</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<!-- Content -->
<div class="container article-detail">
    @yield('content')
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <p>📧 Email: <a href="mailto:wisatanusantara@gmail.com">wisatanusantara@gmail.com</a></p>
        <p>📞 WhatsApp: <a href="https://wa.me/6281234567890" target="_blank">0812-3456-7890</a></p>
        <p class="mb-0">© {{ date('Y') }} Wisata Nusantara • Explore Indonesia</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
