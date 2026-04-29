<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokasi - Saung Tiga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar, footer {
            background-color: rgba(34, 40, 49, 0.95);
            backdrop-filter: blur(5px);
        }
        .lokasi-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 40px;
            margin: 50px auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            animation: fadeInUp 0.6s ease;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .lokasi-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .lokasi-header h1 {
            color: #2c3e50;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .lokasi-header .subtitle {
            color: #7f8c8d;
            border-bottom: 3px solid #f39c12;
            display: inline-block;
            padding-bottom: 8px;
        }
        .info-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            transition: 0.3s;
            height: 100%;
        }
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .info-card i {
            font-size: 2rem;
            color: #2e7d32;
            margin-bottom: 15px;
        }
        .info-card h5 {
            color: #2c3e50;
            font-weight: bold;
        }
        .map-container {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        .map-container iframe {
            width: 100%;
            height: 400px;
            border: 0;
        }
        .direction-btn {
            background: linear-gradient(135deg, #2e7d32, #1a472a);
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }
        .direction-btn:hover {
            transform: scale(1.02);
            color: white;
            background: linear-gradient(135deg, #1a472a, #2e7d32);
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
        <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-utensils me-2"></i>Saung Tiga</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php"></i>Home</a></li>
                <li class="nav-item"><a class="nav-link" href="reservasi.php"></i>Reservasi</a></li>
                <li class="nav-item"><a class="nav-link" href="cek_status.php"></i>Cek Status</a></li>
                <li class="nav-item"><a class="nav-link" href="story.php"></i>Story</a></li>
                <li class="nav-item"><a class="nav-link active" href="lokasi.php"></i>Lokasi</a></li>
                <li class="nav-item"><a class="nav-link" href="hubungi.php"></i>Hubungi Kami</a></li>
                <li class="nav-item"><a class="nav-link btn btn-warning text-dark ms-2 px-3" href="login_staff.php"></i>Staff Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="lokasi-container">
        <div class="lokasi-header">
            <h1><i class="fas fa-map-marker-alt text-danger me-2"></i>Lokasi Kami</h1>
            <div class="subtitle">Temukan dan kunjungi Saung Tiga</div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card text-center">
                    <i class="fas fa-map-pin"></i>
                    <h5>Alamat</h5>
                    <p class="mb-0">Jl. Raya Saung Tiga No. 123<br>
                    Kelapa Gading, Jakarta Utara<br>
                    Kode Pos: 14240</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card text-center">
                    <i class="fas fa-clock"></i>
                    <h5>Jam Operasional</h5>
                    <p class="mb-0">
                        Senin - Kamis: 10:00 - 22:00<br>
                        Jumat - Minggu: 09:00 - 23:00<br>
                        <small class="text-muted">Setiap hari buka</small>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card text-center">
                    <i class="fas fa-parking"></i>
                    <h5>Fasilitas</h5>
                    <p class="mb-0">
                        ✓ Parkir Luas<br>
                        ✓ Area Outdoor<br>
                        ✓ Free WiFi<br>
                        ✓ Mushola
                    </p>
                </div>
            </div>
        </div>

        <!-- Google Maps -->
        <div class="map-container mt-4">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260160251!2d106.86597211476965!3d-6.19446616245296!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f4f5a1c8b9b7%3A0x8f7b7f5c5f5f5f5f!2sJakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <!-- Tombol Petunjuk Arah -->
        <div class="text-center mt-4">
            <a href="https://maps.google.com/?q=Saung+Tiga+Restaurant" target="_blank" class="direction-btn">
                <i class="fas fa-directions me-2"></i> Buka Petunjuk Arah di Google Maps
            </a>
        </div>

        <!-- Tips Transportasi -->
        <div class="row mt-5">
            <div class="col-md-6">
                <div class="info-card">
                    <i class="fas fa-car"></i>
                    <h5>Kendaraan Pribadi</h5>
                    <p class="small mb-0">
                        Dari tol Jakarta - Cikampek, ambil pintu keluar Kelapa Gading. 
                        Ikuti jalan utama sekitar 2 km, Saung Tiga berada di sebelah kanan jalan.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-card">
                    <i class="fas fa-bus"></i>
                    <h5>Transportasi Umum</h5>
                    <p class="small mb-0">
                        Naik TransJakarta koridor 10 (PGC - Tanjung Priok), turun di halte Kelapa Gading.
                        Lanjut jalan kaki 5 menit atau naik ojek online.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<footer>
    <i class="fas fa-copyright me-1"></i> 2025 Saung Tiga - Tempat makan & reservasi terbaik se-Jaksel
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>