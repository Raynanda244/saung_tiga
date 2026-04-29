<?php include 'config.php';
if (!isset($_SESSION['staff'])) header('Location: login_staff.php');

// Update status & meja
if (isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $meja = $_POST['nomor_meja'] ?: NULL;
    mysqli_query($conn, "UPDATE reservasi SET status='$status', nomor_meja='$meja' WHERE id=$id");
    header('Location: dashboard_staff.php');
}

// Hapus reservasi
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM reservasi WHERE id=$id");
    header('Location: dashboard_staff.php');
}

// Hapus pesan dari messages
if (isset($_GET['hapus_pesan'])) {
    $id = $_GET['hapus_pesan'];
    mysqli_query($conn, "DELETE FROM messages WHERE id=$id");
    header('Location: dashboard_staff.php');
}

// Filter pencarian reservasi (nama, kontak, ATAU meja)
$search = '';
$search_type = 'semua'; // 'nama', 'meja', 'kontak'
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    
    // Cek apakah pencarian adalah angka (kemungkinan mencari meja)
    if (is_numeric($search) && $search >= 1 && $search <= 20) {
        // Pencarian berdasarkan nomor meja
        $reservasi = mysqli_query($conn, "SELECT * FROM reservasi WHERE nomor_meja = '$search' ORDER BY waktu DESC");
        $search_type = 'meja';
    } else {
        // Pencarian berdasarkan nama atau kontak
        $reservasi = mysqli_query($conn, "SELECT * FROM reservasi WHERE nama_customer LIKE '%$search%' OR kontak LIKE '%$search%' ORDER BY created_at DESC");
        $search_type = 'nama';
    }
} else {
    $reservasi = mysqli_query($conn, "SELECT * FROM reservasi ORDER BY created_at DESC");
}

// Ambil semua pesan dari tabel messages
$messages = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC");
$total_messages = mysqli_num_rows($messages);

// Hitung statistik reservasi
$total_reservasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reservasi"))['total'];
$pending_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reservasi WHERE status='pending'"))['total'];
$proses_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reservasi WHERE status='proses'"))['total'];
$selesai_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reservasi WHERE status='selesai' OR status='sudah_berkunjung'"))['total'];
$penuh_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reservasi WHERE status='penuh'"))['total'];

// Statistik pemakaian meja (untuk 20 meja)
$meja_stats = [];
for ($m = 1; $m <= 20; $m++) {
    $count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reservasi WHERE nomor_meja = $m AND status NOT IN ('selesai', 'sudah_berkunjung', 'penuh')"))['total'];
    $meja_stats[$m] = $count;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Dashboard Staff - Saung Tiga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, #1a472a, #2e7d32);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.2rem;
            font-weight: bold;
        }

        @media (min-width: 576px) {
            .navbar-brand {
                font-size: 1.5rem;
            }
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
            margin-bottom: 15px;
        }

        @media (min-width: 768px) {
            .stat-card {
                padding: 20px;
                margin-bottom: 0;
            }
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card i {
            font-size: 1.5rem;
            margin-bottom: 8px;
        }

        @media (min-width: 576px) {
            .stat-card i {
                font-size: 2rem;
                margin-bottom: 10px;
            }
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
        }

        @media (min-width: 576px) {
            .stat-number {
                font-size: 2rem;
            }
        }

        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
            white-space: nowrap;
        }

        @media (min-width: 576px) {
            .badge-status {
                font-size: 0.8rem;
            }
        }

        .status-pending { background: #ffc107; color: #000; }
        .status-proses { background: #17a2b8; color: #fff; }
        .status-selesai { background: #28a745; color: #fff; }
        .status-sudah_berkunjung { background: #6c757d; color: #fff; }
        .status-penuh { background: #e74c3c; color: #fff; }

        .table-container {
            background: white;
            border-radius: 20px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        @media (min-width: 768px) {
            .table-container {
                padding: 20px;
            }
        }

        .messages-container {
            background: white;
            border-radius: 20px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        @media (min-width: 768px) {
            .messages-container {
                padding: 20px;
            }
        }

        .message-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 5px solid #2e7d32;
            transition: 0.3s;
        }

        .message-card:hover {
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #dee2e6;
        }

        .message-sender {
            font-weight: bold;
            color: #2e7d32;
        }

        .message-date {
            font-size: 0.75rem;
            color: #6c757d;
        }

        .message-subject {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .message-content {
            color: #495057;
            margin-bottom: 10px;
            word-wrap: break-word;
        }

        .message-email {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .btn-logout {
            background: #dc3545;
            color: white;
            border-radius: 10px;
            padding: 6px 15px;
            font-size: 0.85rem;
        }

        @media (min-width: 576px) {
            .btn-logout {
                padding: 8px 20px;
                font-size: 1rem;
            }
        }

        .btn-logout:hover {
            background: #c82333;
            color: white;
        }

        .search-box {
            max-width: 100%;
            margin-top: 10px;
        }

        @media (min-width: 576px) {
            .search-box {
                max-width: 350px;
                margin-top: 0;
            }
        }

        .search-info {
            background: #e8f5e9;
            border-radius: 10px;
            padding: 8px 15px;
            margin-bottom: 15px;
        }

        .meja-stats {
            display: inline-block;
            background: #f0f2f5;
            border-radius: 20px;
            padding: 2px 10px;
            margin: 2px;
            font-size: 0.75rem;
        }

        .meja-terisi {
            background: #ff5722;
            color: white;
        }

        footer {
            background: #1a472a;
            color: white;
            text-align: center;
            padding: 12px;
            margin-top: 40px;
            font-size: 0.75rem;
        }

        @media (min-width: 576px) {
            footer {
                padding: 15px;
                font-size: 0.9rem;
            }
        }

        .table-responsive {
            border-radius: 15px;
        }

        .table th, .table td {
            padding: 8px;
            font-size: 0.8rem;
            vertical-align: middle;
        }

        @media (min-width: 576px) {
            .table th, .table td {
                padding: 12px;
                font-size: 0.9rem;
            }
        }

        .form-select-sm {
            font-size: 0.7rem;
            padding: 4px 8px;
        }

        @media (min-width: 576px) {
            .form-select-sm {
                font-size: 0.8rem;
                padding: 6px 12px;
            }
        }

        .btn-sm {
            padding: 4px 8px;
            font-size: 0.7rem;
        }

        @media (min-width: 576px) {
            .btn-sm {
                padding: 5px 10px;
                font-size: 0.75rem;
            }
        }

        .badge-message {
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.7rem;
            margin-left: 5px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard_staff.php">
                <i class="fas fa-utensils me-2"></i>Saung Tiga - Panel Staff
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-2 me-sm-3 small">
                    <i class="fas fa-user-shield me-1"></i> <?= htmlspecialchars($_SESSION['staff']); ?>
                </span>
                <a href="logout.php" class="btn-logout btn">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-3 mt-md-4">
        <!-- Statistik Cards -->
        <div class="row mb-4">
            <div class="col-6 col-md-2">
                <div class="stat-card">
                    <i class="fas fa-calendar-alt text-primary"></i>
                    <div class="stat-number text-primary"><?= $total_reservasi; ?></div>
                    <div class="small">Total Reservasi</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="stat-card">
                    <i class="fas fa-clock text-warning"></i>
                    <div class="stat-number text-warning"><?= $pending_count; ?></div>
                    <div class="small">Menunggu</div>
                </div>
            </div>
            <div class="col-6 col-md-2 mt-3 mt-md-0">
                <div class="stat-card">
                    <i class="fas fa-spinner text-info"></i>
                    <div class="stat-number text-info"><?= $proses_count; ?></div>
                    <div class="small">Diproses</div>
                </div>
            </div>
            <div class="col-6 col-md-2 mt-3 mt-md-0">
                <div class="stat-card">
                    <i class="fas fa-check-circle text-success"></i>
                    <div class="stat-number text-success"><?= $selesai_count; ?></div>
                    <div class="small">Selesai</div>
                </div>
            </div>
            <div class="col-6 col-md-2 mt-3 mt-md-0">
                <div class="stat-card">
                    <i class="fas fa-exclamation-triangle text-danger"></i>
                    <div class="stat-number text-danger"><?= $penuh_count; ?></div>
                    <div class="small">Penuh</div>
                </div>
            </div>
            <div class="col-6 col-md-2 mt-3 mt-md-0">
                <div class="stat-card">
                    <i class="fas fa-envelope text-primary"></i>
                    <div class="stat-number text-primary"><?= $total_messages; ?></div>
                    <div class="small">Pesan Masuk</div>
                </div>
            </div>
        </div>

        <!-- Daftar Reservasi -->
        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                <h4 class="mb-2 mb-sm-0"><i class="fas fa-list me-2"></i>📋 Daftar Reservasi</h4>
                <form method="GET" class="search-box">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama, kontak, atau nomor meja (1-20)..." value="<?= htmlspecialchars($search); ?>">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <?php if ($search): ?>
                            <a href="dashboard_staff.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Informasi hasil pencarian -->
            <?php if ($search && $search_type == 'meja'): ?>
                <div class="search-info">
                    <i class="fas fa-chair me-2 text-success"></i>
                    <strong>Menampilkan reservasi untuk Meja <?= htmlspecialchars($search); ?></strong>
                    <br><small class="text-muted">Menampilkan semua reservasi yang menggunakan meja ini (termasuk yang sudah selesai)</small>
                </div>
            <?php elseif ($search && $search_type == 'nama'): ?>
                <div class="search-info">
                    <i class="fas fa-user me-2 text-success"></i>
                    <strong>Hasil pencarian untuk: "<?= htmlspecialchars($search); ?>"</strong>
                    <br><small class="text-muted">Menampilkan reservasi berdasarkan nama atau kontak</small>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Jml</th>
                            <th>Tanggal & Waktu</th>
                            <th>Kontak</th>
                            <th>Catatan</th>
                            <th>Status</th>
                            <th>Meja</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($reservasi) > 0): ?>
                            <?php 
                            mysqli_data_seek($reservasi, 0);
                            while ($row = mysqli_fetch_assoc($reservasi)): 
                            ?>
                                <tr>
                                    <form method="POST">
                                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                        <td><?= $row['id']; ?></td>
                                        <td><strong><?= htmlspecialchars($row['nama_customer']); ?></strong></td>
                                        <td><?= $row['jumlah_orang']; ?> org</td>
                                        <td style="white-space: nowrap;">
                                            <?= date('d/m/Y', strtotime($row['waktu'])); ?><br>
                                            <small><?= date('H:i', strtotime($row['waktu'])); ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($row['kontak']); ?></td>
                                        <td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <?= htmlspecialchars($row['catatan'] ?: '-'); ?>
                                        </td>
                                        <td>
                                            <select name="status" class="form-select form-select-sm" style="min-width: 130px;">
                                                <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : ''; ?>>⏳ Pending</option>
                                                <option value="proses" <?= $row['status'] == 'proses' ? 'selected' : ''; ?>>🔄 Proses</option>
                                                <option value="selesai" <?= $row['status'] == 'selesai' ? 'selected' : ''; ?>>✅ Selesai</option>
                                                <option value="sudah_berkunjung" <?= $row['status'] == 'sudah_berkunjung' ? 'selected' : ''; ?>>🏠 Sudah Berkunjung</option>
                                                <option value="penuh" <?= $row['status'] == 'penuh' ? 'selected' : ''; ?>>⚠️ Penuh / Ditolak</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="nomor_meja" class="form-select form-select-sm" style="min-width: 90px;">
                                                <option value="">- Pilih -</option>
                                                <?php for ($m = 1; $m <= 20; $m++): ?>
                                                    <option value="<?= $m; ?>" <?= $row['nomor_meja'] == $m ? 'selected' : ''; ?>>Meja <?= $m; ?></option>
                                                <?php endfor; ?>
                                            </select>
                                        </td>
                                        <td class="text-nowrap">
                                            <button type="submit" name="update_status" class="btn btn-sm btn-primary">
                                                <i class="fas fa-save"></i>
                                            </button>
                                            <a href="?hapus=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus reservasi ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </form>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-2 d-block"></i>
                                    <?php if ($search): ?>
                                        Tidak ada reservasi yang ditemukan untuk "<?= htmlspecialchars($search); ?>"
                                    <?php else: ?>
                                        Belum ada data reservasi
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Daftar Pesan dari Messages -->
        <div class="messages-container">
            <h4 class="mb-3">
                <i class="fas fa-envelope me-2 text-success"></i>📨 Pesan dari Customer 
                <?php if ($total_messages > 0): ?>
                    <span class="badge-message"><?= $total_messages; ?> baru</span>
                <?php endif; ?>
            </h4>
            
            <?php if ($total_messages > 0): ?>
                <?php while ($msg = mysqli_fetch_assoc($messages)): ?>
                    <div class="message-card">
                        <div class="message-header">
                            <div>
                                <span class="message-sender">
                                    <i class="fas fa-user me-1"></i> <?= htmlspecialchars($msg['nama']); ?>
                                </span>
                                <span class="message-email ms-2">
                                    <i class="fas fa-envelope me-1"></i> <?= htmlspecialchars($msg['email']); ?>
                                </span>
                            </div>
                            <div class="message-date">
                                <i class="fas fa-calendar me-1"></i> <?= date('d/m/Y H:i', strtotime($msg['created_at'])); ?>
                            </div>
                        </div>
                        <div class="message-subject">
                            <i class="fas fa-tag me-1"></i> <?= htmlspecialchars($msg['subjek']); ?>
                        </div>
                        <div class="message-content">
                            <?= nl2br(htmlspecialchars($msg['pesan'])); ?>
                        </div>
                        <div class="text-end mt-2">
                            <a href="?hapus_pesan=<?= $msg['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus pesan ini?')">
                                <i class="fas fa-trash me-1"></i> Hapus
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>Belum ada pesan dari customer</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-3 text-end">
            <a href="laporan.php" class="btn btn-info">
                <i class="fas fa-print me-1"></i> Cetak Laporan
            </a>
        </div>
    </div>

    <footer>
        <i class="fas fa-copyright me-1"></i> 2025 Saung Tiga - Sistem Manajemen Reservasi
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>