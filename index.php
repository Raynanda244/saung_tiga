<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saung Tiga - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar,
        footer {
            background-color: rgba(34, 40, 49, 0.9);
        }

        .hero {
            background: rgba(0, 0, 0, 0.6);
            padding: 80px 20px;
            text-align: center;
            color: white;
            border-radius: 20px;
            margin-top: 50px;
        }

        .card-custom {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            transition: 0.3s;
        }

        .card-custom:hover {
            transform: scale(1.02);
        }

        footer {
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Saung Tiga</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="reservasi.php">Reservasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="cek_status.php">Cek Status</a></li>
                    <li class="nav-item"><a class="nav-link" href="story.php">Story</a></li>
                    <li class="nav-item"><a class="nav-link" href="lokasi.php">Lokasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="hubungi.php">Hubungi Kami</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-warning text-dark ms-2" href="login_staff.php">Staff Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="hero">
            <h1>Selamat Datang di Saung Tiga</h1>
            <p class="lead">Rasakan kelezatan kuliner khas Sunda di tengah alam yang asri</p>
            <a href="reservasi.php" class="btn btn-success btn-lg">Reservasi Sekarang</a>
        </div>

        <div class="row mt-5">
            <div class="col-md-4">
                <div class="card card-custom p-3">
                    <h4>🍲 Makanan Lezat</h4>
                    <p>Menu tradisional与现代 sentuhan chef handal.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom p-3">
                    <h4>🌿 Suasanan Asri</h4>
                    <p>Dikelilingi sawah dan pepohonan rindang.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom p-3">
                    <h4>🎵 Live Music</h4>
                    <p>Setiap Jumat dan Sabtu malam.</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        &copy; 2025 Saung Tiga - Tempat makan & reservasi terbaik se-Jaksel
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>