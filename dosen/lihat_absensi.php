<?php

include "../auth/cek_login.php";
include "../config/database.php";

if($_SESSION['role'] != "dosen"){
    header("Location: ../auth/login.php");
    exit;
}

$pageTitle = "Detail Absensi";

include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/navbar.php";

$id = $_GET['id'];

$absensi = mysqli_query($conn,"SELECT * FROM absensi WHERE id='$id'");
$dataAbsensi = mysqli_fetch_assoc($absensi);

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

    .custom-card {
        border: 1px solid var(--border-color);
        border-radius: 16px;
        background-color: #ffffff;
    }

    /* Informasi Meta Detail */
    .detail-label {
        font-weight: 600;
        color: #6B7280;
        font-size: 0.85rem;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    
    .detail-value {
        color: var(--text-dark);
        font-weight: 500;
        font-size: 1rem;
    }

    /* Dual View System */
    .desktop-table-view { display: block; }
    .mobile-list-view { display: none; }

    .table-responsive-custom {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    .main-table thead { background-color: #F9FAFB; }
    .main-table th {
        font-weight: 600;
        color: #6B7280;
        font-size: 0.8rem;
        text-transform: uppercase;
        padding: 16px;
    }
    .main-table td { padding: 16px; vertical-align: middle; color: var(--text-dark); }

    .badge-success-custom { background-color: var(--green-light); color: var(--green-main); font-weight: 600; padding: 6px 12px; border-radius: 8px; }
    .badge-secondary-custom { background-color: #F3F4F6; color: #4B5563; font-weight: 600; padding: 6px 12px; border-radius: 8px; }

    .btn-cancel {
        background-color: #F3F4F6;
        color: #4B5563;
        border: 1px solid var(--border-color);
        font-weight: 500;
        padding: 8px 20px;
        border-radius: 10px;
        transition: background 0.2s;
    }
    .btn-cancel:hover { background-color: #E5E7EB; color: #1F2937; }

    /* RESPONSIVE: Mengubah susunan baris data menjer ke bawah di HP */
    @media (max-width: 767.98px) {
        .desktop-table-view { display: none !important; }
        .mobile-list-view { display: block !important; }
        
        .mahasiswa-mobile-item {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 14px;
            background: #fff;
        }
        .btn-block-mobile {
            width: 100% !important;
            text-align: center;
        }
    }
</style>

<div class="container-fluid pt-4">
    <div class="card custom-card border-0 shadow-sm">
        
        <!-- Header Atas -->
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
            <h5 class="fw-bold m-0 text-dark">
                <i class="bi bi-info-circle-fill me-2" style="color: var(--green-main);"></i>Detail Absensi
            </h5>
        </div>

        <div class="card-body p-4">
            
            <!-- Struktur Ringkasan Atas (Grid Responsif) -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-5">
                    <div class="detail-label">Judul Absensi</div>
                    <div class="detail-value"><?= htmlspecialchars($dataAbsensi['judul']); ?></div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="detail-label">Tanggal</div>
                    <div class="detail-value"><i class="bi bi-calendar-event me-1 text-secondary"></i> <?= $dataAbsensi['tanggal']; ?></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="detail-label">Status</div>
                    <div class="pt-1">
                        <?php if($dataAbsensi['status']=="aktif"){ ?>
                            <span class='badge badge-success-custom'><i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Aktif</span>
                        <?php } else { ?>
                            <span class='badge badge-secondary-custom'><i class="bi bi-dash-circle-fill me-1" style="font-size: 10px;"></i> Tutup</span>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <hr class="my-4" style="border-color: var(--border-color);">

            <h6 class="fw-bold text-dark mb-3">
                <i class="bi bi-people-fill me-2 text-secondary"></i>Mahasiswa yang Hadir
            </h6>

            <?php
            $no = 1;
            $query = mysqli_query($conn,"
                SELECT users.nama, users.username, kehadiran.waktu
                FROM kehadiran
                JOIN users ON users.id = kehadiran.mahasiswa_id
                WHERE kehadiran.absensi_id='$id'
                ORDER BY kehadiran.waktu ASC
            ");

            if(mysqli_num_rows($query) == 0){
                echo '<div class="text-center text-muted py-5"><i class="bi bi-person-x fs-1 d-block mb-2 opacity-50"></i>Belum ada mahasiswa yang melakukan absensi.</div>';
            } else {
            ?>

                <!-- ========================================================
                   1. VIEW DESKTOP (TABEL HORIZONTAL)
                ======================================================== -->
                <div class="desktop-table-view mb-4">
                    <div class="table-responsive table-responsive-custom">
                        <table class="table main-table align-middle m-0">
                            <thead>
                                <tr>
                                    <th width="80" class="text-center">No</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Username / NIM</th>
                                    <th width="220">Waktu Absensi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            mysqli_data_seek($query, 0);
                            while($row = mysqli_fetch_assoc($query)){ 
                            ?>
                                <tr>
                                    <td class="text-center fw-semibold text-muted"><?= $no++; ?></td>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($row['nama']); ?></td>
                                    <td class="text-secondary"><?= htmlspecialchars($row['username']); ?></td>
                                    <td class="text-muted"><i class="bi bi-clock me-1"></i> <?= $row['waktu']; ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========================================================
                   2. VIEW MOBILE (MENJER / BERDERET KE BAWAH)
                ======================================================== -->
                <div class="mobile-list-view mb-4">
                    <div class="row g-3">
                        <?php 
                        $no = 1;
                        mysqli_data_seek($query, 0);
                        while($row = mysqli_fetch_assoc($query)){ 
                        ?>
                            <div class="col-12">
                                <div class="mahasiswa-mobile-item shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-light text-dark border fw-bold">#<?= $no++; ?></span>
                                        <span class="small text-muted"><i class="bi bi-clock me-1"></i> <?= $row['waktu']; ?></span>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($row['nama']); ?></h6>
                                    <div class="small text-secondary">Username: <?= htmlspecialchars($row['username']); ?></div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

            <?php } ?>

            <!-- Tombol Kembali -->
            <div class="pt-2">
                <a href="absensi.php" class="btn btn-cancel btn-block-mobile">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

        </div>
    </div>
</div>

<?php

include "../includes/footer.php";

?>