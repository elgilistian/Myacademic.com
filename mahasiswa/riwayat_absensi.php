<?php

include "../auth/cek_login.php";
include "../config/database.php";

if($_SESSION['role']!="mahasiswa"){
    header("Location: ../auth/login.php");
    exit;
}

$pageTitle = "Riwayat";

include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/navbar.php";

$idMahasiswa = $_SESSION['id'];

?>

<!-- Google Fonts & Bootstrap Icons -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    :root {
        --green-main: #16A34A;
        --green-hover: #15803D;
        --green-light: #DCFCE7;
        --border-color: #E5E7EB;
        --text-dark: #1F2937;
    }

    body, .card {
        font-family: 'Poppins', sans-serif;
    }

    /* Penyelarasan Layout Global dengan Sidebar & Konten */
    .content {
        margin-left: 260px !important;
        width: calc(100% - 260px) !important;
        padding: 30px !important;
        transition: all 0.3s ease;
    }

    /* Kustomisasi Card Utama */
    .custom-card {
        border: 1px solid var(--border-color);
        border-radius: 16px;
        background-color: #ffffff;
    }

    /* Dual View System */
    .desktop-table-view {
        display: block;
    }
    .mobile-card-view {
        display: none;
    }

    /* Wrapper Tabel Responsif Kustom */
    .table-responsive-custom {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    .main-table {
        margin-bottom: 0 !important;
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
        border-bottom: 1.5px solid var(--border-color);
    }

    .main-table td {
        padding: 16px;
        vertical-align: middle;
        color: var(--text-dark);
        font-size: 0.9rem;
        border-bottom: 1px solid var(--border-color);
    }

    .hover-row:hover {
        background-color: #F9FAFB;
    }

    /* Styling Elemen List khusus HP */
    .history-mobile-item {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 16px;
        background: #fff;
    }

    /* SAKLAR OTOMATIS: Berubah total saat di layar HP (< 992px) */
    @media (max-width: 991.98px) {
        .content {
            margin-left: 0 !important;
            width: 100% !important;
            padding: 95px 16px 30px 16px !important;
        }
        .desktop-table-view {
            display: none !important; /* Sembunyikan tabel di HP */
        }
        .mobile-card-view {
            display: block !important; /* Tampilkan susunan vertikal di HP */
        }
    }
</style>

<!-- Pembungkus Utama Konten Fleksibel -->
<div class="container-fluid px-0">
    <div class="card custom-card border-0 shadow-sm">
        
        <!-- Header Card -->
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex align-items-center gap-2">
            <i class="bi bi-clock-history fs-5" style="color: var(--green-main);"></i>
            <h5 class="fw-bold m-0 text-dark">Riwayat Absensi</h5>
        </div>

        <!-- Body Card -->
        <div class="card-body px-4 pb-4">

            <?php
            $data = mysqli_query($conn, "
                SELECT
                    a.judul,
                    a.tanggal,
                    k.waktu
                FROM kehadiran k
                JOIN absensi a ON a.id = k.absensi_id
                WHERE mahasiswa_id = '$idMahasiswa'
                ORDER BY k.waktu DESC
            ");

            if(mysqli_num_rows($data) == 0){
                echo '<div class="text-center text-muted py-5">
                        <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                        Belum ada riwayat absensi.
                      </div>';
            } else {
            ?>

                <!-- ========================================================
                   1. VIEW DESKTOP (TAMPILAN TABEL HORIZONTAL)
                ======================================================== -->
                <div class="desktop-table-view">
                    <div class="table-responsive table-responsive-custom">
                        <table class="table main-table align-middle">
                            <thead>
                                <tr>
                                    <th width="80" class="text-center">No</th>
                                    <th>Judul Sesi</th>
                                    <th width="200">Tanggal Sesi</th>
                                    <th width="220">Waktu Absen</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $no = 1;
                            mysqli_data_seek($data, 0); // Reset pointer data ke awal
                            while($row = mysqli_fetch_assoc($data)){
                            ?>
                                <tr class="hover-row">
                                    <td class="text-center fw-semibold text-muted"><?= $no++; ?></td>
                                    <td>
                                        <span class="fw-semibold d-block text-dark"><?= htmlspecialchars($row['judul']); ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.88rem;">
                                            <i class="bi bi-calendar3"></i>
                                            <span><?= $row['tanggal']; ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2 text-success fw-medium" style="font-size: 0.88rem;">
                                            <i class="bi bi-check-circle-fill"></i>
                                            <span><?= $row['waktu']; ?> WIB</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========================================================
                   2. VIEW MOBILE (MENJER / BERDERET VERTIKAL KE BAWAH)
                ======================================================== -->
                <div class="mobile-card-view">
                    <div class="row g-3">
                        <?php
                        $no = 1;
                        mysqli_data_seek($data, 0); // Reset pointer data ke awal untuk loop mobile
                        while($row = mysqli_fetch_assoc($data)){
                        ?>
                            <div class="col-12">
                                <div class="history-mobile-item shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-light text-dark border fw-bold">#<?= $no++; ?></span>
                                        <span class="badge bg-success text-white px-2 py-1" style="font-size: 0.75rem; font-weight: 500;">
                                            <i class="bi bi-check-lg me-1"></i>Hadir
                                        </span>
                                    </div>
                                    
                                    <h6 class="fw-bold text-dark mb-3"><?= htmlspecialchars($row['judul']); ?></h6>
                                    
                                    <hr class="my-2 opacity-25">
                                    
                                    <div class="d-flex justify-content-between align-items-center text-muted small pt-1">
                                        <div>
                                            <i class="bi bi-calendar3 me-1"></i> <?= $row['tanggal']; ?>
                                        </div>
                                        <div class="text-success fw-medium">
                                            <i class="bi bi-alarm me-1"></i> <?= $row['waktu']; ?> WIB
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

            <?php } ?>

        </div>
    </div>
</div>

<?php
include "../includes/footer.php";
?>