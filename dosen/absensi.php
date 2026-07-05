<?php
include "../auth/cek_login.php";
include "../config/database.php";

if($_SESSION['role']!="dosen"){
    header("Location:../auth/login.php");
    exit;
}

$pageTitle="Kelola Absensi";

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

    /* TAMPILAN DESKTOP: Tabel Tradisional */
    .desktop-table-view {
        display: block;
    }

    /* TAMPILAN HP: Sembunyikan Card List secara default */
    .mobile-card-view {
        display: none;
    }

    .table-responsive-custom {
        border-radius: 12px;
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
        padding: 16px;
    }

    .main-table td {
        padding: 16px;
        vertical-align: middle;
        color: var(--text-dark);
    }

    /* Desain komponen badge dan tombol utama */
    .badge-success-custom { background-color: var(--green-light); color: var(--green-main); font-weight: 600; padding: 6px 12px; border-radius: 8px; }
    .badge-secondary-custom { background-color: #F3F4F6; color: #4B5563; font-weight: 600; padding: 6px 12px; border-radius: 8px; }
    
    .btn-green {
        background-color: var(--green-main);
        color: white;
        border: none;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: 8px;
        transition: background 0.2s;
    }
    .btn-green:hover { background-color: var(--green-hover); color: white; }

    /* Desain tombol aksi agar lebih membulat (modern) */
    .btn-action { border-radius: 6px; font-weight: 500; padding: 5px 12px; }

    /* KONDISI RESPONSIVE HP (MENGUBAH TATA LETAK MENJADUR KE BAWAH) */
    @media (max-width: 767.98px) {
        .desktop-table-view {
            display: none !important; /* Sembunyikan tabel kaku di HP */
        }
        .mobile-card-view {
            display: block !important; /* Nyalakan susunan vertikal kebawah di HP */
        }
        .data-mobile-item {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 16px;
            background: #fff;
        }
    }
</style>

<div class="container-fluid pt-4">
    <div class="card custom-card border-0 shadow-sm">
        
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-card-checklist fs-5" style="color: var(--green-main);"></i>
                <h5 class="fw-bold m-0 text-dark">Data Absensi</h5>
            </div>
            <a href="tambah_absensi.php" class="btn btn-green shadow-sm text-center">
                <i class="bi bi-plus-lg me-1"></i> Buat Absensi
            </a>
        </div>

        <div class="card-body px-4 pb-4">
            
            <?php
            $data = mysqli_query($conn,"SELECT * FROM absensi ORDER BY id DESC");
            
            if(mysqli_num_rows($data) == 0){
                echo '<div class="text-center text-muted py-5"><i class="bi bi-folder-x fs-1 d-block mb-2"></i>Belum ada absensi saat ini.</div>';
            } else {
            ?>

                <!-- ========================================================
                   1. TAMPILAN LAPTOP / DESKTOP (BERBENTUK TABEL HORIZONTAL)
                ======================================================== -->
                <div class="desktop-table-view">
                    <div class="table-responsive table-responsive-custom">
                        <table class="table main-table align-middle m-0">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th>Judul Absensi</th>
                                    <th width="200">Tanggal</th>
                                    <th width="150" class="text-center">Status</th>
                                    <th width="280" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            $no = 1;
                            mysqli_data_seek($data, 0); // Memutar ulang data untuk view tabel
                            while($row = mysqli_fetch_assoc($data)){
                            ?>
                                <tr>
                                    <td class="text-center fw-semibold text-muted"><?= $no++;?></td>
                                    <td><span class="fw-semibold text-dark"><?= htmlspecialchars($row['judul']);?></span></td>
                                    <td class="text-muted fw-medium"><i class="bi bi-calendar-event me-1 text-secondary"></i><?= $row['tanggal'];?></td>
                                    <td class="text-center">
                                        <?php if($row['status'] == "aktif"){ ?>
                                            <span class='badge badge-success-custom'><i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Aktif</span>
                                        <?php } else { ?>
                                            <span class='badge badge-secondary-custom'><i class="bi bi-dash-circle-fill me-1" style="font-size: 10px;"></i> Tutup</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="lihat_absensi.php?id=<?= $row['id'];?>" class="btn btn-info btn-sm btn-action text-white">
                                                <i class="bi bi-eye"></i> Lihat
                                            </a>
                                            <a href="ubah_status_absensi.php?id=<?= $row['id'];?>" class="btn btn-warning btn-sm btn-action text-dark">
                                                <i class="bi bi-arrow-repeat"></i> Status
                                            </a>
                                            <a href="hapus_absensi.php?id=<?= $row['id'];?>" onclick="return confirm('Apakah Anda yakin ingin menghapus absensi ini?')" class="btn btn-danger btn-sm btn-action">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ========================================================
                   2. TAMPILAN HP / MOBILE (OTOMATIS MENJAJAR BERDERET KE BAWAH)
                ======================================================== -->
                <div class="mobile-card-view">
                    <div class="row g-3">
                        <?php 
                        $no = 1;
                        mysqli_data_seek($data, 0); // Memutar ulang data untuk view HP
                        while($row = mysqli_fetch_assoc($data)){
                        ?>
                            <!-- col-12 membuat card memakan lebar penuh di HP -->
                            <div class="col-12">
                                <div class="data-mobile-item shadow-sm">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="text-muted small fw-bold">ABSENSI #<?= $no++; ?></span>
                                        <?php if($row['status'] == "aktif"){ ?>
                                            <span class='badge badge-success-custom'>Aktif</span>
                                        <?php } else { ?>
                                            <span class='badge badge-secondary-custom'>Tutup</span>
                                        <?php } ?>
                                    </div>
                                    
                                    <h6 class="fw-bold text-dark mb-2"><?= htmlspecialchars($row['judul']);?></h6>
                                    
                                    <div class="text-muted small fw-medium mb-3">
                                        <i class="bi bi-calendar-event me-1"></i> <?= $row['tanggal'];?>
                                    </div>

                                    <!-- Tombol aksi berderet rapi di HP -->
                                    <div class="d-grid gap-2">
                                        <a href="lihat_absensi.php?id=<?= $row['id'];?>" class="btn btn-info btn-sm text-white rounded-3 fw-medium">
                                            <i class="bi bi-eye me-1"></i> Lihat Detail
                                        </a>
                                        <div class="d-flex gap-2">
                                            <a href="ubah_status_absensi.php?id=<?= $row['id'];?>" class="btn btn-warning btn-sm w-50 rounded-3 fw-medium text-dark">
                                                <i class="bi bi-arrow-repeat me-1"></i> Ubah Status
                                            </a>
                                            <a href="hapus_absensi.php?id=<?= $row['id'];?>" onclick="return confirm('Apakah Anda yakin ingin menghapus absensi ini?')" class="btn btn-danger btn-sm w-50 rounded-3 fw-medium">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </a>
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