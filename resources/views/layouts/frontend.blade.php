<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $seo->meta_title ?? 'Wisata Indonesia' }}</title>
    <meta name="description" content="{{ $seo->meta_description ?? '' }}">
    <meta name="keywords" content="{{ $seo->meta_keywords ?? '' }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f8ff;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #4facfe, #00c6ff);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .nav-link {
            color: #fff !important;
            margin-left: 15px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #ffe600 !important;
            transform: scale(1.1);
        }

        /* Hero */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
            color: #fff;
            padding: 120px 0;
            text-align: center;
            position: relative;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }

        .hero p {
            font-size: 1.2rem;
            text-shadow: 1px 1px 8px rgba(0,0,0,0.5);
        }

        /* Content wrapper */
        .content-wrapper {
            margin-top: -50px;
            background: #fff;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }

        /* Article cards */
        .card-article {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 15px;
        }

        .card-article:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        /* Footer */
        footer {
            background: linear-gradient(90deg, #00c6ff, #4facfe);
            color: #fff;
            padding: 40px 0;
        }

        footer a {
            color: #fff;
            text-decoration: none;
            transition: 0.3s;
        }

        footer a:hover {
            color: #ffe600;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            🌴 Wisata Nusantara
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('articles.index') }}">Articles</a></li>
                <li class="nav-item"><a class="nav-link fw-bold" href="{{ route('contact') }}">Contact</a></li>
                <li class="nav-item"><a class="nav-link fw-bold" href="/admin">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Jelajahi Keindahan Wisata Indonesia</h1>
        <p>Temukan destinasi terbaik, budaya, dan pengalaman tak terlupakan</p>
    </div>
</section>

<!-- Content -->
<div class="container">
    <div class="content-wrapper">
        @yield('content')
    </div>
</div>

<!-- Footer -->
<footer class="text-center">
    <div class="container">
        <div class="mb-3">
            <p>📧 Email: <a href="mailto:wisatanusantara@gmail.com">wisatanusantara@gmail.com</a></p>
            <p>📞 WhatsApp: <a href="https://wa.me/6281234567890" target="_blank">0812-3456-7890</a></p>
        </div>
        <p class="mb-0">© {{ date('Y') }} <strong>Wisata Nusantara</strong> • Explore Indonesia</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
