<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Story - Saung Tiga</title>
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
        .story-container {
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
        .story-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .story-header h1 {
            color: #2c3e50;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .story-header .subtitle {
            color: #7f8c8d;
            border-bottom: 3px solid #f39c12;
            display: inline-block;
            padding-bottom: 8px;
        }
        .story-image {
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .story-image img {
            width: 100%;
            transition: transform 0.3s;
        }
        .story-image img:hover {
            transform: scale(1.02);
        }
        .story-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #34495e;
            text-align: justify;
        }
        .milestone {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-top: 30px;
        }
        .milestone h4 {
            color: #2e7d32;
            margin-bottom: 20px;
        }
        .milestone-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 12px;
            transition: 0.3s;
        }
        .milestone-item:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .milestone-year {
            background: #2e7d32;
            color: white;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            font-weight: bold;
            margin-right: 20px;
        }
        .milestone-text h5 {
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .milestone-text p {
            color: #7f8c8d;
            margin: 0;
        }
        .value-card {
            background: linear-gradient(135deg, #2e7d32, #1a472a);
            color: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: 0.3s;
            height: 100%;
        }
        .value-card:hover {
            transform: translateY(-10px);
        }
        .value-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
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
                <li class="nav-item"><a class="nav-link active" href="story.php"></i>Story</a></li>
                <li class="nav-item"><a class="nav-link" href="lokasi.php"></i>Lokasi</a></li>
                <li class="nav-item"><a class="nav-link" href="hubungi.php"></i>Hubungi Kami</a></li>
                <li class="nav-item"><a class="nav-link btn btn-warning text-dark ms-2 px-3" href="login_staff.php"></i>Staff Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="story-container">
        <div class="story-header">
            <h1><i class="fas fa-leaf text-success me-2"></i>Cerita Saung Tiga</h1>
            <div class="subtitle">Perjalanan Kuliner Khas Sunda Sejak 2015</div>
        </div>

        <div class="story-image">
            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4" alt="Saung Tiga Restaurant">
        </div>

        <div class="story-content">
            <p><strong>Saung Tiga</strong> berdiri pada tahun 2015 dengan visi menghadirkan pengalaman kuliner Sunda yang autentik di tengah hiruk pikuk kota. Nama "Saung Tiga" sendiri memiliki makna filosofis yang mendalam.</p>
            
            <p><strong>"Saung"</strong> berarti rumah panggung sederhana yang menjadi tempat berkumpul keluarga, sementara <strong>"Tiga"</strong> melambangkan tiga nilai utama kami: <strong>Keaslian, Kebersamaan, dan Keramahan</strong>. Ketiga nilai ini menjadi fondasi setiap hidangan dan pelayanan yang kami berikan.</p>
            
            <p>Berawal dari sebuah warung kecil sederhana dengan hanya 3 meja, Saung Tiga kini telah berkembang menjadi restoman terkenal yang selalu dipenuhi pecinta kuliner. Namun kami tetap mempertahankan cita rasa otentik dan suasana homey yang menjadi ciri khas kami.</p>
            
            <p>Setiap hidangan di Saung Tiga dimasak dengan resep turun-temurun dari keluarga pemilik. Kami hanya menggunakan bahan-bahan segar dari petani lokal, memastikan setiap suapan membawa Anda merasakan kehangatan masakan rumahan khas Sunda.</p>
        </div>

        <!-- Milestone / Perjalanan -->
        <div class="milestone">
            <h4 class="text-center"><i class="fas fa-chart-line me-2"></i>Perjalanan Saung Tiga</h4>
            <div class="milestone-item">
                <div class="milestone-year">2015</div>
                <div class="milestone-text">
                    <h5>🏠 Awal Berdiri</h5>
                    <p>Warung sederhana dengan 3 meja di pinggir jalan, menu awal hanya nasi liwet dan ayam bakar</p>
                </div>
            </div>
            <div class="milestone-item">
                <div class="milestone-year">2017</div>
                <div class="milestone-text">
                    <h5>📈 Mulai Dikenal</h5>
                    <p>Mulai viral di media sosial, antrian panjang setiap akhir pekan</p>
                </div>
            </div>
            <div class="milestone-item">
                <div class="milestone-year">2019</div>
                <div class="milestone-text">
                    <h5>🏢 Ekspansi Pertama</h5>
                    <p>Renovasi besar-besaran, kapasitas meningkat menjadi 10 meja dengan area outdoor</p>
                </div>
            </div>
            <div class="milestone-item">
                <div class="milestone-year">2022</div>
                <div class="milestone-text">
                    <h5>🌿 Go Digital</h5>
                    <p>Meluncurkan sistem reservasi online untuk kenyamanan pelanggan</p>
                </div>
            </div>
            <div class="milestone-item">
                <div class="milestone-year">2025</div>
                <div class="milestone-text">
                    <h5>⭐ Restoran Terbaik</h5>
                    <p>Meraih penghargaan sebagai restoran Sunda terbaik se-Jabodetabek</p>
                </div>
            </div>
        </div>

        <!-- Nilai Perusahaan -->
        <h4 class="text-center mt-5 mb-4"><i class="fas fa-heart text-success me-2"></i>Nilai Kami</h4>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="value-card">
                    <i class="fas fa-seedling"></i>
                    <h5>Keaslian</h5>
                    <p>Resep tradisional asli Sunda dari generasi ke generasi</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card">
                    <i class="fas fa-users"></i>
                    <h5>Kebersamaan</h5>
                    <p>Menciptakan momen berharga bersama keluarga dan teman</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card">
                    <i class="fas fa-smile"></i>
                    <h5>Keramahan</h5>
                    <p>Pelayanan ramah seperti keluarga sendiri</p>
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