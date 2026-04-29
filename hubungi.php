<?php include 'config.php';

// Proses pengiriman pesan (menyimpan ke database)
$message_sent = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subjek = mysqli_real_escape_string($conn, $_POST['subjek']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    // Buat tabel messages jika belum ada
    $create_table = "CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        subjek VARCHAR(200) NOT NULL,
        pesan TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $create_table);
    
    $query = "INSERT INTO messages (nama, email, subjek, pesan) VALUES ('$nama', '$email', '$subjek', '$pesan')";
    if (mysqli_query($conn, $query)) {
        $message_sent = true;
        echo "<script>alert('✅ Pesan Anda telah terkirim! Kami akan segera merespon.'); window.location='hubungi.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal mengirim pesan. Silakan coba lagi.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Hubungi Kami - Saung Tiga</title>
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
        .hubungi-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 30px 20px;
            margin: 30px 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            animation: fadeInUp 0.6s ease;
        }
        @media (min-width: 768px) {
            .hubungi-container {
                padding: 40px;
                margin: 50px auto;
            }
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
        .hubungi-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .hubungi-header h1 {
            color: #2c3e50;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }
        @media (min-width: 576px) {
            .hubungi-header h1 {
                font-size: 2.5rem;
            }
        }
        .hubungi-header .subtitle {
            color: #7f8c8d;
            border-bottom: 3px solid #f39c12;
            display: inline-block;
            padding-bottom: 8px;
        }
        .contact-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: 0.3s;
            height: 100%;
        }
        @media (min-width: 576px) {
            .contact-card {
                padding: 25px;
            }
        }
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .contact-card i {
            font-size: 2rem;
            color: #2e7d32;
            margin-bottom: 15px;
        }
        @media (min-width: 576px) {
            .contact-card i {
                font-size: 2.5rem;
            }
        }
        .contact-card h5 {
            color: #2c3e50;
            font-weight: bold;
            font-size: 1.1rem;
        }
        .contact-card .contact-value {
            font-size: 0.9rem;
            color: #34495e;
        }
        @media (min-width: 576px) {
            .contact-card .contact-value {
                font-size: 1.1rem;
            }
        }
        .form-container {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        @media (min-width: 576px) {
            .form-container {
                padding: 30px;
            }
        }
        .form-container h4 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.3rem;
        }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 10px 12px;
            border: 1px solid #ddd;
            transition: all 0.3s;
            font-size: 16px;
        }
        @media (min-width: 576px) {
            .form-control, .form-select {
                padding: 12px 15px;
            }
        }
        .form-control:focus, .form-select:focus {
            border-color: #2e7d32;
            box-shadow: 0 0 0 0.2rem rgba(46, 125, 50, 0.25);
        }
        .btn-send {
            background: linear-gradient(135deg, #2e7d32, #1a472a);
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: bold;
            transition: 0.3s;
            font-size: 0.9rem;
        }
        @media (min-width: 576px) {
            .btn-send {
                padding: 12px 30px;
                font-size: 1rem;
            }
        }
        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.4);
        }
        .social-icon {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            background: #2e7d32;
            color: white;
            border-radius: 50%;
            margin: 0 5px;
            transition: 0.3s;
        }
        @media (min-width: 576px) {
            .social-icon {
                width: 45px;
                height: 45px;
                line-height: 45px;
            }
        }
        .social-icon:hover {
            background: #1a472a;
            transform: scale(1.1);
            color: white;
        }
        footer {
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 50px;
            font-size: 0.75rem;
        }
        @media (min-width: 576px) {
            footer {
                padding: 20px;
                font-size: 0.9rem;
            }
        }
        .info-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
        }
        .info-card h5 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        .table-sm td, .table-sm th {
            padding: 8px;
            font-size: 0.85rem;
        }
        .input-group-text {
            font-size: 0.9rem;
        }
        @media (max-width: 576px) {
            .input-group {
                flex-wrap: nowrap;
            }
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
                <li class="nav-item"><a class="nav-link" href="lokasi.php"></i>Lokasi</a></li>
                <li class="nav-item"><a class="nav-link active" href="hubungi.php"></i>Hubungi Kami</a></li>
                <li class="nav-item"><a class="nav-link btn btn-warning text-dark ms-2 px-3" href="login_staff.php"></i>Staff Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="hubungi-container">
        <div class="hubungi-header">
            <h1><i class="fas fa-headset text-success me-2"></i>Hubungi Kami</h1>
            <div class="subtitle">Kami siap membantu Anda 24/7</div>
        </div>

        <!-- Contact Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-4 col-6">
                <div class="contact-card">
                    <i class="fas fa-phone-alt"></i>
                    <h5>Telepon</h5>
                    <div class="contact-value">(021) 1234 5678</div>
                    <small class="text-muted">Jam Operasional</small>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="contact-card">
                    <i class="fab fa-whatsapp"></i>
                    <h5>WhatsApp</h5>
                    <div class="contact-value">+62 812-3456-7890</div>
                    <small class="text-muted">Reservasi & Informasi</small>
                </div>
            </div>
            <div class="col-md-4 col-12 mt-3 mt-md-0">
                <div class="contact-card">
                    <i class="fas fa-envelope"></i>
                    <h5>Email</h5>
                    <div class="contact-value">info@saungtiga.com</div>
                    <small class="text-muted">cs@saungtiga.com</small>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Form Pesan -->
            <div class="col-md-7">
                <div class="form-container">
                    <h4><i class="fas fa-paper-plane me-2 text-success"></i>Kirim Pesan</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-user text-success"></i></span>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-envelope text-success"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subjek</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-tag text-success"></i></span>
                                <input type="text" name="subjek" class="form-control" placeholder="Reservasi / Pertanyaan / Saran" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pesan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-comment text-success"></i></span>
                                <textarea name="pesan" class="form-control" rows="4" placeholder="Tulis pesan Anda di sini..." required></textarea>
                            </div>
                        </div>
                        <button type="submit" name="send_message" class="btn btn-send text-white w-100">
                            <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Info & Social Media -->
            <div class="col-md-5">
                <div class="form-container">
                    <h4><i class="fas fa-share-alt me-2 text-success"></i>Ikuti Kami</h4>
                    <p class="text-muted small">Dapatkan update promo dan menu terbaru</p>
                    
                    <div class="text-center mb-4">
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-tiktok"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                    </div>

                    <hr>

                    <h5><i class="fas fa-clock text-success me-2"></i>Jam Operasional</h5>
                    <table class="table table-sm">
                        <tr>
                            <td>Senin - Kamis</td>
                            <td class="text-end">10:00 - 22:00</td>
                        </tr>
                        <tr>
                            <td>Jumat - Minggu</td>
                            <td class="text-end">09:00 - 23:00</td>
                        </tr>
                        <tr>
                            <td>Hari Libur Nasional</td>
                            <td class="text-end">09:00 - 23:00</td>
                        </tr>
                    </table>

                    <hr>

                    <h5><i class="fas fa-star text-warning me-2"></i>Layanan Kami</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check-circle text-success me-2"></i> Reservasi Online 24 Jam</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Delivery Order (GoFood/GrabFood)</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Catering untuk Acara</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Private Event & Gathering</li>
                    </ul>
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