<?php include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jumlah = mysqli_real_escape_string($conn, $_POST['jumlah']);
    $waktu = mysqli_real_escape_string($conn, $_POST['waktu']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    
    // Validasi waktu tidak boleh kurang dari sekarang
    $waktu_sekarang = date('Y-m-d H:i:s');
    if ($waktu < $waktu_sekarang) {
        echo "<script>
            alert('❌ Waktu reservasi tidak boleh kurang dari tanggal dan jam saat ini! Silakan pilih waktu yang akan datang.');
            window.history.back();
        </script>";
        exit();
    }

    $query = "INSERT INTO reservasi (nama_customer, jumlah_orang, waktu, kontak, catatan) 
              VALUES ('$nama', '$jumlah', '$waktu', '$kontak', '$catatan')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('✅ Reservasi berhasil! Silakan cek status reservasi nanti.');
            window.location='cek_status.php';
        </script>";
    } else {
        echo "<script>alert('❌ Gagal melakukan reservasi. Silakan coba lagi.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Reservasi - Saung Tiga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .navbar, footer {
            background-color: rgba(34, 40, 49, 0.95);
            backdrop-filter: blur(5px);
        }

        .navbar-brand {
            font-size: 1.2rem;
        }

        @media (min-width: 576px) {
            .navbar-brand {
                font-size: 1.5rem;
            }
        }

        .nav-link {
            transition: 0.3s;
            font-size: 0.9rem;
        }

        @media (min-width: 576px) {
            .nav-link {
                font-size: 1rem;
            }
        }

        .nav-link:hover {
            transform: translateY(-2px);
        }

        .form-container {
            max-width: 650px;
            margin: 30px 15px;
            background: rgba(255, 255, 255, 0.98);
            padding: 25px;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.6s ease;
        }

        @media (min-width: 768px) {
            .form-container {
                margin: 50px auto;
                padding: 40px;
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

        .form-container h2 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: bold;
            font-size: 1.5rem;
        }

        @media (min-width: 576px) {
            .form-container h2 {
                font-size: 2rem;
            }
        }

        .form-container .subtitle {
            color: #7f8c8d;
            margin-bottom: 30px;
            text-align: center;
            border-bottom: 2px solid #f39c12;
            display: inline-block;
            width: auto;
            margin-left: auto;
            margin-right: auto;
            padding-bottom: 8px;
            font-size: 0.9rem;
        }

        @media (min-width: 576px) {
            .form-container .subtitle {
                font-size: 1rem;
            }
        }

        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid #ddd;
            padding: 10px 12px;
            transition: all 0.3s;
            font-size: 16px;
        }

        @media (min-width: 576px) {
            .form-control, .form-select {
                padding: 12px 15px;
            }
        }

        .form-control:focus, .form-select:focus {
            border-color: #f39c12;
            box-shadow: 0 0 0 0.2rem rgba(243, 156, 18, 0.25);
        }

        textarea.form-control {
            resize: vertical;
        }

        .btn-reservasi {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            border: none;
            padding: 12px;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 12px;
            transition: all 0.3s;
        }

        @media (min-width: 576px) {
            .btn-reservasi {
                padding: 14px;
                font-size: 1.1rem;
            }
        }

        .btn-reservasi:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(46, 204, 113, 0.4);
            background: linear-gradient(135deg, #2ecc71, #27ae60);
        }

        .info-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 12px;
            margin-top: 20px;
            text-align: center;
        }

        @media (min-width: 576px) {
            .info-card {
                padding: 15px;
            }
        }

        .info-card i {
            font-size: 1.5rem;
            color: #f39c12;
            margin-bottom: 10px;
        }

        @media (min-width: 576px) {
            .info-card i {
                font-size: 2rem;
            }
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

        .required-field::after {
            content: " *";
            color: #e74c3c;
            font-weight: bold;
        }

        /* Input group responsive */
        .input-group {
            flex-wrap: nowrap;
        }

        @media (max-width: 576px) {
            .input-group-text {
                padding: 8px 10px;
            }
        }

        /* Alert responsive */
        .alert-custom {
            font-size: 0.85rem;
        }

        /* Tombol staff login di HP */
        .btn-warning {
            font-size: 0.8rem;
            padding: 6px 12px;
        }

        @media (min-width: 576px) {
            .btn-warning {
                font-size: 1rem;
                padding: 8px 16px;
            }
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
                <li class="nav-item"><a class="nav-link active" href="reservasi.php"></i>Reservasi</a></li>
                <li class="nav-item"><a class="nav-link" href="cek_status.php"></i>Cek Status</a></li>
                <li class="nav-item"><a class="nav-link" href="story.php"></i>Story</a></li>
                <li class="nav-item"><a class="nav-link" href="lokasi.php"></i>Lokasi</a></li>
                <li class="nav-item"><a class="nav-link" href="hubungi.php"></i>Hubungi Kami</a></li>
                <li class="nav-item"><a class="nav-link btn btn-warning text-dark ms-2 px-3" href="login_staff.php"></i>Staff Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container px-0">
    <div class="row justify-content-center mx-0">
        <div class="col-12 col-md-8 px-0">
            <div class="form-container">
                <h2 class="text-center">📋 Reservasi Meja</h2>
                <div class="text-center">
                    <span class="subtitle">Isi form berikut untuk memesan tempat</span>
                </div>
                
                <form method="POST" id="reservasiForm">
                    <div class="mb-3">
                        <label class="form-label required-field">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-user text-success"></i></span>
                            <input type="text" name="nama" class="form-control border-start-0" placeholder="Contoh: Ahmad Fauzi" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required-field">Jumlah Orang</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-users text-success"></i></span>
                            <input type="number" name="jumlah" class="form-control border-start-0" placeholder="Minimal 1 orang" min="1" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required-field">Waktu Reservasi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-clock text-success"></i></span>
                            <input type="datetime-local" name="waktu" class="form-control border-start-0" id="waktuReservasi" required>
                        </div>
                        <small class="text-muted" id="waktuWarning"></small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required-field">No. Telp / WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fab fa-whatsapp text-success"></i></span>
                            <input type="tel" name="kontak" class="form-control border-start-0" placeholder="Contoh: 081234567890" required>
                        </div>
                        <small class="text-muted">Masukkan nomor aktif untuk konfirmasi dan cek status</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Catatan (Opsional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-pen text-success"></i></span>
                            <textarea name="catatan" class="form-control border-start-0" rows="3" placeholder="Contoh: Butuh kursi bayi, duduk dekat jendela, dll"></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-reservasi w-100 text-white">
                        <i class="fas fa-paper-plane me-2"></i>Kirim Reservasi
                    </button>
                </form>
                
                <div class="info-card">
                    <i class="fas fa-info-circle"></i>
                    <p class="mb-0 mt-2 small">
                        Setelah reservasi berhasil, silakan <strong><a href="cek_status.php" class="text-success">cek status</a></strong> 
                        menggunakan nomor telepon Anda. Staff akan memproses dan menentukan nomor meja.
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
<script>
    // Set min datetime untuk input waktu reservasi
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    
    const minDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;
    const waktuInput = document.getElementById('waktuReservasi');
    waktuInput.setAttribute('min', minDateTime);
    
    // Validasi client-side sebelum submit
    const form = document.getElementById('reservasiForm');
    const waktuWarning = document.getElementById('waktuWarning');
    
    form.addEventListener('submit', function(e) {
        const selectedWaktu = waktuInput.value;
        
        if (!selectedWaktu) {
            e.preventDefault();
            waktuWarning.innerHTML = '<i class="fas fa-exclamation-triangle text-danger me-1"></i> Waktu reservasi harus diisi!';
            waktuWarning.style.color = '#e74c3c';
            return false;
        }
        
        if (selectedWaktu < minDateTime) {
            e.preventDefault();
            waktuWarning.innerHTML = '<i class="fas fa-exclamation-triangle text-danger me-1"></i> Waktu reservasi tidak boleh kurang dari sekarang! Silakan pilih waktu yang akan datang.';
            waktuWarning.style.color = '#e74c3c';
            return false;
        } else {
            waktuWarning.innerHTML = '<i class="fas fa-check-circle text-success me-1"></i> Waktu valid';
            waktuWarning.style.color = '#27ae60';
        }
    });
    
    // Validasi realtime saat memilih waktu
    waktuInput.addEventListener('change', function() {
        if (this.value < minDateTime) {
            waktuWarning.innerHTML = '<i class="fas fa-exclamation-triangle text-danger me-1"></i> Waktu reservasi tidak boleh kurang dari sekarang! Silakan pilih waktu yang akan datang.';
            waktuWarning.style.color = '#e74c3c';
        } else {
            waktuWarning.innerHTML = '<i class="fas fa-check-circle text-success me-1"></i> Waktu valid';
            waktuWarning.style.color = '#27ae60';
        }
    });
</script>
</body>
</html>