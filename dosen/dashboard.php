<?php

include "../auth/cek_login.php";
include "../config/database.php";

if($_SESSION['role']!="dosen"){
    header("Location:../auth/login.php");
    exit;
}

// Query Statistik
$totalMahasiswa=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE role='mahasiswa'"));
$totalAbsensi=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM absensi WHERE status='aktif'"));
$totalTugas=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tugas"));
$totalPengumpulan=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pengumpulan_tugas"));

// Query Baru: Mengambil semua data mahasiswa untuk ditampilkan di tabel bawah
$qDaftarMahasiswa = mysqli_query($conn, "SELECT * FROM users WHERE role='mahasiswa' ORDER BY nama ASC");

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
        --border-color: #E5E7EB;
        --text-dark: #1F2937;
        --blue-main: #2563EB;
        --blue-light: #EFF6FF;
    }

    body, .card {
        font-family: 'Poppins', sans-serif;
    }

    /* Penstabil kontainer utama dashboard */
    .content-wrapper {
        padding: 25px;
        transition: all 0.3s ease;
    }

    /* Welcome Banner Styling */
    .welcome-banner {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 20px;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 50%;
    }

    /* Kustomisasi Card Statistik */
    .stat-card {
        border: 1px solid var(--border-color);
        border-radius: 20px;
        background-color: #ffffff;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06) !important;
    }

    .icon-box {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
    }

    /* Kustomisasi Tabel Modern */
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
        color: #6B7280;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px;
    }

    .main-table td {
        padding: 16px;
        vertical-align: middle;
        color: var(--text-dark);
        font-size: 0.9rem;
    }

    .avatar-placeholder {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #F3F4F6;
        color: #9CA3AF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }
</style>

<!-- Pembungkus Konten Utama -->
<div class="content-wrapper">
    <div class="container-fluid px-0">
        
        <!-- Welcome Banner Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card welcome-banner border-0 shadow-sm text-white p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-8">
                            <span class="badge bg-success mb-2 px-3 py-2 rounded-pill text-uppercase tracking-wider fw-semibold" style="font-size: 0.75rem; background-color: var(--green-main) !important;">Dosen Panel</span>
                            <h2 class="fw-bold mb-1">Selamat Datang Kembali, <?= isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'Dosen'; ?>!</h2>
                            <p class="text-white-50 m-0 fs-6">Berikut adalah ringkasan aktivitas akademik, tugas, dan kehadiran mahasiswa hari ini.</p>
                        </div>
                        <div class="col-md-4 d-none d-md-flex justify-content-end pe-4">
                            <div class="text-end text-white-50">
                                <div class="small fw-semibold text-uppercase text-white tracking-wider"><i class="bi bi-calendar3 me-2"></i>Tanggal Hari Ini</div>
                                <div class="fs-5 fw-bold text-white mt-1"><?= date("d M Y"); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid Ringkasan Statistik -->
        <div class="row g-4 mb-4">

            <!-- Total Mahasiswa -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="text-muted small fw-bold text-uppercase tracking-wider">Total Mahasiswa</span>
                            <div class="icon-box bg-primary-subtle text-primary" style="background-color: var(--blue-light); color: var(--blue-main) !important;">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-1 text-dark"><?= $totalMahasiswa;?></h2>
                            <span class="text-muted small"><i class="bi bi-arrow-up-right text-success me-1"></i>Mahasiswa terdaftar</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Absensi Aktif -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="text-muted small fw-bold text-uppercase tracking-wider">Absensi Aktif</span>
                            <div class="icon-box" style="background-color: var(--green-light); color: var(--green-main);">
                                <i class="bi bi-calendar2-check-fill"></i>
                            </div>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-1 text-dark"><?= $totalAbsensi;?></h2>
                            <span class="text-muted small"><i class="bi bi-clock-history text-primary me-1"></i>Sesi absensi dibuka</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Tugas -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="text-muted small fw-bold text-uppercase tracking-wider">Total Tugas</span>
                            <div class="icon-box bg-warning-subtle text-warning" style="background-color: #FEF3C7; color: #D97706 !important;">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </div>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-1 text-dark"><?= $totalTugas;?></h2>
                            <span class="text-muted small"><i class="bi bi-folder2-open text-warning me-1"></i>Tugas telah dibuat</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengumpulan -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="text-muted small fw-bold text-uppercase tracking-wider">Pengumpulan</span>
                            <div class="icon-box bg-info-subtle text-info" style="background-color: #E0F2FE; color: #0369A1 !important;">
                                <i class="bi bi-cloud-arrow-up-fill"></i>
                            </div>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-1 text-dark"><?= $totalPengumpulan;?></h2>
                            <span class="text-muted small"><i class="bi bi-check-all text-info me-1"></i>Berkas dikirim siswa</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- SEKSI BARU: Card Tabel Data Semua Mahasiswa -->
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex align-items-center gap-2">
                <i class="bi bi-mortarboard-fill fs-5" style="color: var(--blue-main);"></i>
                <h5 class="fw-bold m-0 text-dark">Daftar Semua Mahasiswa</h5>
            </div>
            
            <div class="card-body px-4 pb-4">
                <div class="table-responsive table-responsive-custom">
                    <table class="table main-table m-0 align-middle">
                        <thead>
                            <tr>
                                <th width="80" class="text-center">No</th>
                                <th width="60">Profil</th>
                                <th>Username / NIM</th>
                                <th>Nama Lengkap</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        if(mysqli_num_rows($qDaftarMahasiswa) == 0){
                        ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-people opacity-50 fs-1 d-block mb-2"></i>
                                    Belum ada data mahasiswa terdaftar.
                                </td>
                            </tr>
                        <?php
                        } else {
                            while($mhs = mysqli_fetch_assoc($qDaftarMahasiswa)){
                        ?>
                            <tr>
                                <td class="text-center fw-semibold text-muted"><?= $no++; ?></td>
                                <td>
                                    <!-- Placeholder inisial nama jika belum ada sistem upload foto -->
                                    <div class="avatar-placeholder">
                                        <?= strtoupper(substr($mhs['nama'], 0, 1)); ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-mono text-secondary"><?= htmlspecialchars($mhs['username']); ?></span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark"><?= htmlspecialchars($mhs['nama']); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary px-3 py-1.5 rounded-pill text-capitalize fw-medium" style="background-color: var(--blue-light) !important; color: var(--blue-main) !important;">
                                        <?= htmlspecialchars($mhs['role']); ?>
                                    </span>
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
</div>

<?php

include "../includes/footer.php";

?>