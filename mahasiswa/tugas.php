<?php
include "../auth/cek_login.php";
include "../config/database.php";

if($_SESSION['role']!="mahasiswa"){
    header("Location:../auth/login.php");
    exit;
}

$pageTitle="Tugas";

include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/navbar.php";

$idMahasiswa=$_SESSION['id'];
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

    /* Desain komponen badge dan tombol */
    .badge-success-custom { background-color: var(--green-light); color: var(--green-main); font-weight: 600; padding: 6px 12px; border-radius: 8px; }
    .badge-danger-custom { background-color: #FEE2E2; color: #EF4444; font-weight: 600; padding: 6px 12px; border-radius: 8px; }
    
    .btn-green {
        background-color: var(--green-main);
        color: white;
        border: none;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: 8px;
        width: 100%;
        display: inline-block;
        text-align: center;
        text-decoration: none;
    }
    .btn-green:hover { background-color: var(--green-hover); color: white; }

    /* KONDISI RESPONSIVE HP (MENGUBAH TATA LETAK MENJADUR KE BAWAH) */
    @media (max-width: 767.98px) {
        .desktop-table-view {
            display: none !important; /* Sembunyikan tabel kaku di HP */
        }
        .mobile-card-view {
            display: block !important; /* Nyalakan susunan vertikal kebawah di HP */
        }
        .task-mobile-item {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 16px;
            background: #fff;
        }
    }
</style>

<div class="container-fluid pt-4">
    <div class="card custom-card border-0 shadow-sm">
        
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex align-items-center gap-2">
            <i class="bi bi-journal-bookmark-fill fs-5" style="color: var(--green-main);"></i>
            <h5 class="fw-bold m-0 text-dark">Daftar Tugas</h5>
        </div>

        <div class="card-body px-4 pb-4">
            
            <?php
            $data = mysqli_query($conn, "SELECT * FROM tugas ORDER BY deadline ASC");
            
            if(mysqli_num_rows($data) == 0){
                echo '<div class="text-center text-muted py-5"><i class="bi bi-folder-x fs-1 d-block mb-2"></i>Belum ada tugas saat ini.</div>';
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
                                    <th width="60" class="text-center">No</th>
                                    <th>Judul Tugas</th>
                                    <th width="200">Deadline</th>
                                    <th width="150" class="text-center">Status</th>
                                    <th width="120" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            $no = 1;
                            mysqli_data_seek($data, 0); // Reset pointer data PHP
                            while($row = mysqli_fetch_assoc($data)){
                                $idTugas = $row['id'];
                                $cek = mysqli_query($conn, "SELECT * FROM pengumpulan_tugas WHERE tugas_id='$idTugas' AND mahasiswa_id='$idMahasiswa'");
                                $sudahUpload = mysqli_num_rows($cek) > 0;
                            ?>
                                <tr>
                                    <td class="text-center fw-semibold text-muted"><?= $no++; ?></td>
                                    <td><span class="fw-semibold text-dark"><?= htmlspecialchars($row['judul']); ?></span></td>
                                    <td class="text-danger fw-medium"><i class="bi bi-calendar-event me-1"></i><?= $row['deadline']; ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $sudahUpload ? 'badge-success-custom' : 'badge-danger-custom'; ?>">
                                            <?= $sudahUpload ? 'Sudah Upload' : 'Belum Upload'; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if(!$sudahUpload){ ?>
                                            <a href="upload_tugas.php?id=<?= $idTugas;?>" class="btn btn-green btn-sm py-1 px-3">Upload</a>
                                        <?php } else { echo "-"; } ?>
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
                    <div class="row g-3"> <!-- g-3 memberikan jarak antar kolom ke bawah -->
                        <?php 
                        $no = 1;
                        mysqli_data_seek($data, 0); // Reset pointer data PHP
                        while($row = mysqli_fetch_assoc($data)){
                            $idTugas = $row['id'];
                            $cek = mysqli_query($conn, "SELECT * FROM pengumpulan_tugas WHERE tugas_id='$idTugas' AND mahasiswa_id='$idMahasiswa'");
                            $sudahUpload = mysqli_num_rows($cek) > 0;
                        ?>
                            <!-- col-12 memaksa komponen memakan 1 baris penuh layar hp lalu menjer ke bawah -->
                            <div class="col-12">
                                <div class="task-mobile-item shadow-sm">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="text-muted small fw-bold">TUGAS #<?= $no++; ?></span>
                                        <span class="badge <?= $sudahUpload ? 'badge-success-custom' : 'badge-danger-custom'; ?>">
                                            <?= $sudahUpload ? 'Sudah Upload' : 'Belum Upload'; ?>
                                        </span>
                                    </div>
                                    
                                    <h6 class="fw-bold text-dark mb-2"><?= htmlspecialchars($row['judul']); ?></h6>
                                    
                                    <div class="text-danger small fw-medium mb-3">
                                        <i class="bi bi-calendar-event me-1"></i> Deadline: <?= $row['deadline']; ?>
                                    </div>

                                    <?php if(!$sudahUpload){ ?>
                                        <a href="upload_tugas.php?id=<?= $idTugas;?>" class="btn btn-green btn-sm">
                                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload Tugas
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

            <?php } ?>

        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>