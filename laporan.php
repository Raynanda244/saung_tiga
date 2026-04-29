<?php 
// Include config yang sudah handle session dengan baik
include 'config.php';

// Cek apakah staff sudah login
if (!isset($_SESSION['staff'])) {
    header('Location: login_staff.php');
    exit();
}

// Ambil data reservasi dengan filter tanggal (opsional)
$filter_tanggal = isset($_GET['filter_tanggal']) ? $_GET['filter_tanggal'] : '';
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';

$query = "SELECT * FROM reservasi WHERE 1=1";
if (!empty($filter_tanggal)) {
    $query .= " AND DATE(waktu) = '$filter_tanggal'";
}
if (!empty($filter_status)) {
    $query .= " AND status = '$filter_status'";
}
$query .= " ORDER BY waktu DESC";

$reservasi = mysqli_query($conn, $query);

// Hitung total dan statistik
$total_reservasi = mysqli_num_rows($reservasi);

// Hitung statistik per status untuk chart
$stat_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reservasi WHERE status='pending'"))['total'];
$stat_proses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reservasi WHERE status='proses'"))['total'];
$stat_selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reservasi WHERE status='selesai'"))['total'];
$stat_sudah_berkunjung = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reservasi WHERE status='sudah_berkunjung'"))['total'];

// Hitung total meja terpakai hari ini (hanya pending/proses)
$today = date('Y-m-d');
$meja_terpakai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT nomor_meja) as total FROM reservasi WHERE DATE(waktu)='$today' AND nomor_meja IS NOT NULL AND status IN ('pending', 'proses')"))['total'];

// Export ke Excel
if (isset($_GET['export_excel'])) {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=laporan_reservasi_saung_tiga_" . date('Y-m-d') . ".xls");
    
    echo "<table border='1'>";
    echo "<tr>
            <th>No</th>
            <th>ID</th>
            <th>Nama Customer</th>
            <th>Jumlah Orang</th>
            <th>Tanggal & Waktu</th>
            <th>No. Telepon</th>
            <th>Catatan</th>
            <th>Status</th>
            <th>Nomor Meja</th>
            <th>Tgl Booking</th>
          </tr>";
    
    // Reset query untuk export
    $export_query = "SELECT * FROM reservasi WHERE 1=1";
    if (!empty($filter_tanggal)) {
        $export_query .= " AND DATE(waktu) = '$filter_tanggal'";
    }
    if (!empty($filter_status)) {
        $export_query .= " AND status = '$filter_status'";
    }
    $export_query .= " ORDER BY waktu DESC";
    $export_reservasi = mysqli_query($conn, $export_query);
    
    $no = 1;
    while($r = mysqli_fetch_assoc($export_reservasi)) {
        $status_text = '';
        switch($r['status']) {
            case 'pending': $status_text = 'Pending'; break;
            case 'proses': $status_text = 'Proses'; break;
            case 'selesai': $status_text = 'Selesai'; break;
            case 'sudah_berkunjung': $status_text = 'Sudah Berkunjung'; break;
            default: $status_text = $r['status'];
        }
        echo "<tr>
                <td>{$no}</td>
                <td>{$r['id']}</td>
                <td>{$r['nama_customer']}</td>
                <td>{$r['jumlah_orang']}</td>
                <td>{$r['waktu']}</td>
                <td>{$r['kontak']}</td>
                <td>{$r['catatan']}</td>
                <td>{$status_text}</td>
                <td>{$r['nomor_meja']}</td>
                <td>{$r['created_at']}</td>
              </tr>";
        $no++;
    }
    echo "</table>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Reservasi - Saung Tiga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .laporan-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin: 30px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .laporan-header {
            border-bottom: 2px solid #2e7d32;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .filter-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-card i {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
        }

        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        .status-pending { background: #ffc107; color: #000; }
        .status-proses { background: #17a2b8; color: #fff; }
        .status-selesai { background: #28a745; color: #fff; }
        .status-sudah_berkunjung { background: #6c757d; color: #fff; }

        @media print {
            .no-print {
                display: none;
            }
            .laporan-container {
                margin: 0;
                padding: 15px;
                box-shadow: none;
            }
            body {
                background: white;
            }
            .stat-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }

        footer {
            background: #1a472a;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
        }

        .btn-action {
            border-radius: 10px;
            padding: 8px 20px;
            margin: 0 5px;
        }

        .chart-container {
            max-width: 300px;
            margin: 0 auto;
        }
        
        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table th {
            background: #2e7d32;
            color: white;
            font-weight: 500;
        }
        
        .badge-meja {
            background: #2c3e50;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark no-print">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard_staff.php">
            <i class="fas fa-utensils me-2"></i>Saung Tiga - Laporan Reservasi
        </a>
        <div>
            <span class="text-white me-3">
                <i class="fas fa-user-shield me-1"></i> <?= htmlspecialchars($_SESSION['staff']); ?>
            </span>
            <a href="dashboard_staff.php" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="laporan-container">
        <div class="laporan-header d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h2><i class="fas fa-chart-line me-2 text-success"></i> Laporan Reservasi</h2>
                <p class="text-muted">Saung Tiga - Sistem Manajemen Reservasi</p>
            </div>
            <div class="no-print">
                <button onclick="window.print()" class="btn btn-success btn-action">
                    <i class="fas fa-print me-2"></i> Cetak
                </button>
                <a href="?<?= $_SERVER['QUERY_STRING']; ?>&export_excel=1" class="btn btn-info btn-action text-white">
                    <i class="fas fa-file-excel me-2"></i> Export Excel
                </a>
            </div>
        </div>

        <!-- Statistik Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <i class="fas fa-calendar-alt text-primary"></i>
                    <div class="stat-number text-primary"><?= date('d/m/Y'); ?></div>
                    <small>Tanggal Laporan</small>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <i class="fas fa-users text-success"></i>
                    <div class="stat-number text-success"><?= $total_reservasi; ?></div>
                    <small>Total Reservasi</small>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <i class="fas fa-chair text-warning"></i>
                    <div class="stat-number text-warning"><?= $meja_terpakai; ?>/10</div>
                    <small>Meja Terpakai Hari Ini</small>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <i class="fas fa-clock text-info"></i>
                    <div class="stat-number text-info"><?= date('H:i:s'); ?></div>
                    <small>Waktu Cetak</small>
                </div>
            </div>
        </div>

        <!-- Grafik Statistik Status -->
        <div class="row mb-4 no-print">
            <div class="col-md-6">
                <div class="filter-box">
                    <h5><i class="fas fa-chart-pie me-2"></i> Statistik Status Reservasi</h5>
                    <div class="chart-container">
                        <canvas id="statusChart"></canvas>
                    </div>
                    <div class="row mt-3 text-center">
                        <div class="col-3">
                            <span class="badge bg-warning text-dark">Pending</span>
                            <h6><?= $stat_pending; ?></h6>
                        </div>
                        <div class="col-3">
                            <span class="badge bg-info">Proses</span>
                            <h6><?= $stat_proses; ?></h6>
                        </div>
                        <div class="col-3">
                            <span class="badge bg-success">Selesai</span>
                            <h6><?= $stat_selesai; ?></h6>
                        </div>
                        <div class="col-3">
                            <span class="badge bg-secondary">Berkunjung</span>
                            <h6><?= $stat_sudah_berkunjung; ?></h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="filter-box">
                    <h5><i class="fas fa-info-circle me-2"></i> Informasi Laporan</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check-circle text-success me-2"></i> Laporan ini mencakup semua data reservasi</li>
                        <li><i class="fas fa-clock text-info me-2"></i> Data diurutkan berdasarkan waktu reservasi terbaru</li>
                        <li><i class="fas fa-print text-primary me-2"></i> Gunakan tombol Cetak untuk print atau simpan PDF</li>
                        <li><i class="fas fa-file-excel text-success me-2"></i> Export ke Excel untuk analisis lebih lanjut</li>
                        <li><i class="fas fa-chart-line text-warning me-2"></i> Status "Sudah Berkunjung" hanya muncul 1x per reservasi</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Filter Form (tidak tercetak) -->
        <div class="filter-box no-print">
            <h5><i class="fas fa-filter me-2"></i> Filter Laporan</h5>
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label"><i class="fas fa-calendar me-1"></i> Filter Tanggal</label>
                    <input type="date" name="filter_tanggal" class="form-control" value="<?= $filter_tanggal; ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label"><i class="fas fa-tag me-1"></i> Filter Status</label>
                    <select name="filter_status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="pending" <?= $filter_status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="proses" <?= $filter_status == 'proses' ? 'selected' : ''; ?>>Proses</option>
                        <option value="selesai" <?= $filter_status == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                        <option value="sudah_berkunjung" <?= $filter_status == 'sudah_berkunjung' ? 'selected' : ''; ?>>Sudah Berkunjung</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Tampilkan
                    </button>
                    <a href="laporan.php" class="btn btn-secondary w-100 ms-2">
                        <i class="fas fa-refresh me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Tabel Laporan -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Nama Customer</th>
                        <th>Jml</th>
                        <th>Tanggal & Waktu</th>
                        <th>No. Telepon</th>
                        <th>Catatan</th>
                        <th>Status</th>
                        <th>Nomor Meja</th>
                        <th>Tgl Booking</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($total_reservasi > 0):
                        $no = 1;
                        // Reset pointer result
                        mysqli_data_seek($reservasi, 0);
                        while ($r = mysqli_fetch_assoc($reservasi)): 
                            // Tentukan class badge untuk status
                            $status_class = '';
                            $status_text = '';
                            $status_icon = '';
                            switch($r['status']) {
                                case 'pending':
                                    $status_class = 'status-pending';
                                    $status_text = 'Pending';
                                    $status_icon = '⏳';
                                    break;
                                case 'proses':
                                    $status_class = 'status-proses';
                                    $status_text = 'Proses';
                                    $status_icon = '🔄';
                                    break;
                                case 'selesai':
                                    $status_class = 'status-selesai';
                                    $status_text = 'Selesai';
                                    $status_icon = '✅';
                                    break;
                                case 'sudah_berkunjung':
                                    $status_class = 'status-sudah_berkunjung';
                                    $status_text = 'Sudah Berkunjung';
                                    $status_icon = '🏠';
                                    break;
                                default:
                                    $status_class = 'status-pending';
                                    $status_text = $r['status'];
                                    $status_icon = '❓';
                            }
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><?= $r['id']; ?></td>
                            <td><strong><?= htmlspecialchars($r['nama_customer']); ?></strong></td>
                            <td class="text-center"><?= $r['jumlah_orang']; ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($r['waktu'])); ?></td>
                            <td><?= htmlspecialchars($r['kontak']); ?></td>
                            <td style="max-width: 180px; word-wrap: break-word;"><?= htmlspecialchars($r['catatan'] ?: '-'); ?></td>
                            <td class="text-center">
                                <span class="badge-status <?= $status_class; ?>">
                                    <?= $status_icon; ?> <?= $status_text; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?= $r['nomor_meja'] ? '<span class="badge-meja"><i class="fas fa-chair me-1"></i>Meja ' . $r['nomor_meja'] . '</span>' : '<span class="text-muted">-</span>'; ?>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($r['created_at'])); ?></td>
                        </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <h5>Tidak ada data reservasi</h5>
                                <p class="text-muted">Belum ada reservasi yang tersedia dengan filter yang dipilih</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="2">Total</th>
                        <th colspan="8"><?= $total_reservasi; ?> Reservasi</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Tanda Tangan untuk laporan cetak -->
        <div class="row mt-5 no-print">
            <div class="col-md-6">
                <div class="border-top pt-3" style="width: 220px;">
                    <small class="text-muted">Mengetahui,</small><br>
                    <strong>Pimpinan Saung Tiga</strong><br>
                    <small class="text-muted">(_____________________)</small>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <div class="border-top pt-3" style="width: 220px; margin-left: auto;">
                    <small class="text-muted">Petugas,</small><br>
                    <strong><?= htmlspecialchars($_SESSION['staff']); ?></strong><br>
                    <small class="text-muted">(_____________________)</small>
                </div>
            </div>
        </div>
        
        <!-- Footer Laporan -->
        <div class="text-center mt-4 pt-3 border-top">
            <small class="text-muted">
                <i class="fas fa-copyright me-1"></i> 2025 Saung Tiga - Laporan generated on <?= date('d F Y H:i:s'); ?>
            </small>
        </div>
    </div>
</div>

<footer class="no-print">
    <i class="fas fa-copyright me-1"></i> 2025 Saung Tiga - Laporan Reservasi
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Chart.js untuk statistik
    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pending (<?= $stat_pending; ?>)', 'Proses (<?= $stat_proses; ?>)', 'Selesai (<?= $stat_selesai; ?>)', 'Sudah Berkunjung (<?= $stat_sudah_berkunjung; ?>)'],
            datasets: [{
                data: [<?= $stat_pending; ?>, <?= $stat_proses; ?>, <?= $stat_selesai; ?>, <?= $stat_sudah_berkunjung; ?>],
                backgroundColor: ['#ffc107', '#17a2b8', '#28a745', '#6c757d'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 10 } }
                }
            }
        }
    });
</script>
</body>
</html>