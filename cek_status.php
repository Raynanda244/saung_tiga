<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Reservasi - Saung Tiga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        .cek-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            margin-top: 50px;
            margin-bottom: 50px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .status-badge {
            font-size: 1.2rem;
            padding: 10px 20px;
            border-radius: 50px;
            display: inline-block;
        }

        .status-pending {
            background: #ffc107;
            color: #000;
        }

        .status-proses {
            background: #17a2b8;
            color: #fff;
        }

        .status-selesai {
            background: #28a745;
            color: #fff;
        }

        .status-sudah_berkunjung {
            background: #6c757d;
            color: #fff;
        }

        .meja-card {
            background: #2c3e50;
            color: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            margin-top: 20px;
        }

        .meja-number {
            font-size: 48px;
            font-weight: bold;
            color: #f1c40f;
        }

        .thankyou-card {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            margin-top: 20px;
        }

        footer {
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        .info-icon {
            margin-right: 8px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-utensils me-2"></i>Saung Tiga
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="reservasi.php"></i>Reservasi</a></li>
                    <li class="nav-item"><a class="nav-link active" href="cek_status.php"></i>Cek Status</a></li>
                    <li class="nav-item"><a class="nav-link" href="story.php"></i>Story</a></li>
                    <li class="nav-item"><a class="nav-link" href="lokasi.php"></i>Lokasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="hubungi.php"></i>Hubungi Kami</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-warning text-dark ms-2 px-3" href="login_staff.php"></i>Staff Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="cek-container">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-search text-success me-2"></i>Cek Status Reservasi
                    </h2>
                    <p class="text-center text-muted">Masukkan nomor telepon yang Anda gunakan saat reservasi</p>

                    <form method="GET" action="" class="mb-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fab fa-whatsapp text-success"></i></span>
                            <input type="text" name="kontak" class="form-control form-control-lg" placeholder="Contoh: 081234567890" value="<?= isset($_GET['kontak']) ? htmlspecialchars($_GET['kontak']) : '' ?>" required>
                            <button class="btn btn-success btn-lg" type="submit">
                                <i class="fas fa-search me-1"></i>Cek Status
                            </button>
                        </div>
                    </form>

                    <?php
                    if (isset($_GET['kontak']) && !empty($_GET['kontak'])) {
                        $kontak = mysqli_real_escape_string($conn, $_GET['kontak']);

                        // Cari reservasi berdasarkan nomor telepon
                        $query = "SELECT * FROM reservasi WHERE kontak = '$kontak' ORDER BY created_at DESC LIMIT 1";
                        $result = mysqli_query($conn, $query);

                        if (mysqli_num_rows($result) > 0) {
                            $data = mysqli_fetch_assoc($result);
                            $status = $data['status'];
                            $nomor_meja = $data['nomor_meja'];
                            $waktu = date('d F Y H:i', strtotime($data['waktu']));
                            $nama = $data['nama_customer'];
                            $jumlah = $data['jumlah_orang'];
                            
                            // Tentukan pesan berdasarkan status
                            $status_text = '';
                            $status_icon = '';
                            $status_class = '';
                            
                            switch($status) {
                                case 'pending':
                                    $status_text = '⏳ Menunggu Konfirmasi';
                                    $status_icon = 'fa-clock';
                                    $status_class = 'status-pending';
                                    break;
                                case 'proses':
                                    $status_text = '🔄 Sedang Diproses';
                                    $status_icon = 'fa-spinner fa-pulse';
                                    $status_class = 'status-proses';
                                    break;
                                case 'selesai':
                                    $status_text = '✅ Selesai - Silakan Datang!';
                                    $status_icon = 'fa-check-circle';
                                    $status_class = 'status-selesai';
                                    break;
                                case 'sudah_berkunjung':
                                    $status_text = '🏠 Sudah Berkunjung';
                                    $status_icon = 'fa-home';
                                    $status_class = 'status-sudah_berkunjung';
                                    break;
                                default:
                                    $status_text = $status;
                                    $status_icon = 'fa-question-circle';
                                    $status_class = 'status-pending';
                            }
                    ?>

                            <div class="alert alert-success">
                                <h4 class="mb-3">
                                    <i class="fas fa-check-circle me-2"></i>Reservasi Ditemukan!
                                </h4>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="30%"><strong><i class="fas fa-user me-2"></i>Nama</strong></td>
                                        <td>: <?= htmlspecialchars($nama); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong><i class="fas fa-users me-2"></i>Jumlah Orang</strong></td>
                                        <td>: <?= $jumlah; ?> orang</td>
                                    </tr>
                                    <tr>
                                        <td><strong><i class="fas fa-calendar me-2"></i>Waktu Reservasi</strong></td>
                                        <td>: <?= $waktu; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong><i class="fas fa-tag me-2"></i>Status</strong></td>
                                        <td>: 
                                            <span class="status-badge <?= $status_class; ?>">
                                                <i class="fas <?= $status_icon; ?> me-1"></i>
                                                <?= $status_text; ?>
                                            </span>
                                        </td>
                                    </tr>
                                </table>

                                <?php if ($status == 'sudah_berkunjung'): ?>
                                    <div class="thankyou-card">
                                        <i class="fas fa-smile-wink fa-3x mb-3"></i>
                                        <h4>Terima Kasih Telah Berkunjung!</h4>
                                        <p class="mb-0">Kami senang Anda menikmati pengalaman di Saung Tiga.<br>
                                        Sampai jumpa kembali!</p>
                                    </div>
                                <?php elseif ($nomor_meja != null && $nomor_meja != '' && $status != 'sudah_berkunjung'): ?>
                                    <div class="meja-card">
                                        <i class="fas fa-chair fa-2x mb-2"></i>
                                        <p class="mb-2">🎉 Nomor Meja Anda</p>
                                        <div class="meja-number">Meja <?= $nomor_meja; ?></div>
                                        <p class="mb-0 mt-2">Silakan duduk di meja yang telah ditentukan</p>
                                    </div>
                                <?php elseif ($status == 'pending' || $status == 'proses'): ?>
                                    <div class="alert alert-warning mt-3">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>ℹ️ Informasi:</strong> Nomor meja akan segera ditentukan oleh staff. Silakan cek kembali nanti.
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($status == 'selesai' && $nomor_meja != null): ?>
                                    <div class="alert alert-info mt-3">
                                        <i class="fas fa-bell me-2"></i>
                                        <strong>Pemberitahuan:</strong> Meja <?= $nomor_meja; ?> sudah siap untuk Anda. Silakan datang ke restoran.
                                    </div>
                                <?php endif; ?>
                            </div>

                    <?php
                        } else {
                            echo '<div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    ❌ Reservasi dengan nomor telepon <strong>' . htmlspecialchars($kontak) . '</strong> tidak ditemukan. 
                                    Pastikan nomor telepon yang Anda masukkan benar.
                                  </div>';
                        }
                    }
                    ?>

                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="fas fa-question-circle me-1"></i>
                            Belum reservasi? <a href="reservasi.php" class="text-success fw-bold">Reservasi sekarang</a>
                        </small>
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