<?php

include "../auth/cek_login.php";
include "../config/database.php";

if($_SESSION['role']!="mahasiswa"){
    header("Location: ../auth/login.php");
    exit;
}

$idMahasiswa = $_SESSION['id'];
$pageTitle = "Dashboard";

/* ==========================================================================
   1. AMBIL DATA STATISTIK
   ========================================================================== */

// Total semua tugas yang ada di sistem
$qTugas = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tugas");
$totalTugas = mysqli_fetch_assoc($qTugas)['total'];

// Total tugas yang sudah dikumpulkan oleh mahasiswa ini
$qKumpul = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM pengumpulan_tugas 
    WHERE mahasiswa_id = '$idMahasiswa'
");
$sudahKumpul = mysqli_fetch_assoc($qKumpul)['total'];

// Hitung sisa tugas yang belum dikerjakan
$belumKumpul = $totalTugas - $sudahKumpul;
if($belumKumpul < 0) {
    $belumKumpul = 0;
}

// Menghitung persentase progres penyelesaian tugas
$persenSelesai = ($totalTugas > 0) ? round(($sudahKumpul / $totalTugas) * 100) : 0;

// Menghitung jumlah total absensi/kehadiran mahasiswa ini
$qAbsensi = mysqli_query($conn, "
    SELECT COUNT(*) AS total_hadir 
    FROM kehadiran 
    WHERE mahasiswa_id = '$idMahasiswa'
");
$totalHadir = mysqli_fetch_assoc($qAbsensi)['total_hadir'];

/* ==========================================================================
   2. INCLUDE LAYOUT UTAMA
   ========================================================================== */
include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/navbar.php";
?>

<!-- Google Fonts & Bootstrap Icons -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    :root {
        --green-main: #16A34A;
        --green-light: #DCFCE7;
        --border-color: #F3F4F6;
        --text-dark: #1F2937;
        --text-muted: #6B7280;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #F9FAFB;
    }

    /* Menstabilkan class .content global bawaan sidebar/navbar template Anda */
    .content {
        margin-left: 260px !important;
        width: calc(100% - 260px) !important;
        padding: 30px !important;
        transition: all 0.3s ease;
    }

    /* Card Styling Modern */
    .card-custom {
        border: 1px solid var(--border-color);
        border-radius: 20px;
        background-color: #ffffff;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 20px rgba(0, 0, 0, 0.04) !important;
    }

    /* Kotak Icon */
    .icon-box {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
    }

    /* Progress Bar */
    .progress-custom {
        height: 10px;
        border-radius: 50px;
        background-color: #E5E7EB;
        overflow: hidden;
    }
    .bg-gradient-success {
        background: linear-gradient(135deg, #22C55E, #16A34A);
    }

    /* Tabel Premium */
    .table-responsive-custom {
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    .main-table thead {
        background-color: #F9FAFB;
    }

    .main-table th {
        font-weight: 600;
        color: var(--text-muted);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 18px 20px;
        border-bottom: 1px solid var(--border-color);
    }

    .main-table td {
        padding: 18px 20px;
        vertical-align: middle;
        color: var(--text-dark);
        font-size: 0.9rem;
        border-bottom: 1px solid var(--border-color);
    }

    .hover-row {
        transition: background-color 0.2s;
    }
    .hover-row:hover {
        background-color: #F9FAFB;
    }

    /* Badge Custom */
    .badge-custom {
        padding: 6px 14px;
        font-size: 0.78rem;
        font-weight: 600;
        border-radius: 50px;
    }

    /* Responsive untuk device Mobile/Tablet */
    @media (max-width: 991.98px) {
        .content {
            margin-left: 0 !important;
            width: 100% !important;
            padding: 95px 16px 30px 16px !important;
        }
    }
</style>

<div class="container-fluid px-0">

    <!-- 1. BARIS PROGRES TUGAS -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold text-dark m-0">Progres Tugas Semester Ini</h5>
                        <p class="text-muted small m-0">Ayo selesaikan semua tugas sebelum batas waktu berakhir!</p>
                    </div>
                    <span class="fs-4 fw-bold text-success"><?= $persenSelesai; ?>%</span>
                </div>
                <div class="progress progress-custom">
                    <div class="progress-bar bg-gradient-success" role="progressbar" style="width: <?= $persenSelesai; ?>%" aria-valuenow="<?= $persenSelesai; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. GRID KARTU RINGKASAN STATISTIK -->
    <div class="row">

        <!-- Total Kehadiran -->
        <div class="col-12 col-sm-6 col-xl-3 mb-4">
            <div class="card card-custom stat-card h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase tracking-wider">Total Kehadiran</span>
                        <div class="icon-box" style="background-color: var(--green-light); color: var(--green-main);">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                    </div>
                    <div>
                        <h2 class="fw-bold m-0 text-dark"><?= $totalHadir; ?> <span class="fs-6 fw-normal text-muted">Pertemuan</span></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Tugas -->
        <div class="col-12 col-sm-6 col-xl-3 mb-4">
            <div class="card card-custom stat-card h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase tracking-wider">Total Tugas</span>
                        <div class="icon-box" style="background-color: #EFF6FF; color: #2563EB;">
                            <i class="bi bi-book-half"></i>
                        </div>
                    </div>
                    <div>
                        <h2 class="fw-bold m-0 text-dark"><?= $totalTugas; ?> <span class="fs-6 fw-normal text-muted">Judul</span></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sudah Dikumpulkan -->
        <div class="col-12 col-sm-6 col-xl-3 mb-4">
            <div class="card card-custom stat-card h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase tracking-wider">Sudah Selesai</span>
                        <div class="icon-box" style="background-color: var(--green-light); color: var(--green-main);">
                            <i class="bi bi-file"></i>
                        </div>
                    </div>
                    <div>
                        <h2 class="fw-bold m-0 text-dark"><?= $sudahKumpul; ?> <span class="fs-6 fw-normal text-muted">Tugas</span></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Belum Dikumpulkan -->
        <div class="col-12 col-sm-6 col-xl-3 mb-4">
            <div class="card card-custom stat-card h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase tracking-wider">Belum Dikumpul</span>
                        <div class="icon-box" style="background-color: #FEE2E2; color: #DC2626;">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                        </div>
                    </div>
                    <div>
                        <h2 class="fw-bold m-0 text-danger"><?= $belumKumpul; ?> <span class="fs-6 fw-normal text-muted">Tugas lagi</span></h2>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- 3. KARTU TABEL TUGAS TERBARU & STATUS -->
    <div class="card card-custom mt-2">
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex align-items-center gap-2">
            <i class="bi bi-list-task fs-5" style="color: var(--green-main);"></i>
            <h5 class="fw-bold m-0 text-dark">Daftar Tugas Terbaru</h5>
        </div>
        
        <div class="card-body px-4 pb-4">
            <div class="table-responsive table-responsive-custom">
                <table class="table main-table m-0 align-middle">
                    <thead>
                        <tr>
                            <th width="70" class="text-center">No</th>
                            <th>Judul Tugas</th>
                            <th width="280">Batas Pengumpulan</th>
                            <th width="180" class="text-center">Status Anda</th>
                            <th width="120" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    
                    // Mengambil maksimal 5 tugas diurutkan dari deadline terdekat
                    $data = mysqli_query($conn,"
                        SELECT t.*, pt.id AS sudah_kumpul
                        FROM tugas t
                        LEFT JOIN pengumpulan_tugas pt ON t.id = pt.tugas_id AND pt.mahasiswa_id = '$idMahasiswa'
                        ORDER BY t.deadline ASC
                        LIMIT 5
                    ");

                    if(mysqli_num_rows($data) == 0){
                    ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                Hore! Belum ada tugas baru untuk saat ini.
                            </td>
                        </tr>
                    <?php
                    } else {
                        while($row = mysqli_fetch_assoc($data)){
                            // Format Tanggal agar rapi
                            $deadline_timestamp = strtotime($row['deadline']);
                            $format_deadline = date('d M Y, H:i', $deadline_timestamp);
                            
                            // Hitung sisa waktu untuk mendeteksi kondisi urgent (< 24 jam)
                            $sisa_waktu = $deadline_timestamp - time();
                            $is_urgent = ($sisa_waktu > 0 && $sisa_waktu < 86400 && !$row['sudah_kumpul']);
                    ?>
                        <tr class="hover-row">
                            <td class="text-center fw-semibold text-muted"><?= $no++; ?></td>
                            <td>
                                <span class="fw-semibold d-block text-dark"><?= htmlspecialchars($row['judul']); ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 fw-medium <?= $is_urgent ? 'text-danger' : 'text-secondary'; ?>" style="font-size: 0.88rem;">
                                    <i class="bi <?= $is_urgent ? 'bi-exclamation-triangle-fill animate-pulse' : 'bi-calendar-event'; ?>"></i>
                                    <span><?= $format_deadline; ?> WIB</span>
                                    <?php if($is_urgent): ?>
                                        <span class="badge bg-danger rounded-pill px-2 py-1" style="font-size: 0.65rem;">Segera!</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if($row['sudah_kumpul']): ?>
                                    <span class="badge-custom bg-success-subtle text-success">
                                        <i class="bi bi-check-circle-fill me-1"></i> Selesai
                                    </span>
                                <?php else: ?>
                                    <span class="badge-custom bg-danger-subtle text-danger">
                                        <i class="bi bi-clock-history me-1"></i> Belum Kirim
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="upload_tugas.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-light rounded-pill px-3 border" style="font-size: 0.82rem; font-weight: 500;">
                                    Buka
                                </a>
                            </td>
                        </tr>
                    <?php
                        }
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php
include "../includes/footer.php";
?>