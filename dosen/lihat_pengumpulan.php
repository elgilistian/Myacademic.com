<?php

include "../auth/cek_login.php";
include "../config/database.php";

if ($_SESSION['role'] != "dosen") {
    header("Location: ../auth/login.php");
    exit;
}

$id = (int)$_GET['id'];

$tugas = mysqli_query($conn, "
    SELECT *
    FROM tugas
    WHERE id = '$id'
");

$info = mysqli_fetch_assoc($tugas);

$pageTitle = "Pengumpulan Tugas";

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

    /* Badge Custom */
    .badge-success-custom { background-color: var(--green-light); color: var(--green-main); font-weight: 600; padding: 6px 12px; border-radius: 8px; }
    .badge-danger-custom { background-color: #FEE2E2; color: #EF4444; font-weight: 600; padding: 6px 12px; border-radius: 8px; }

    .btn-green {
        background-color: var(--green-main);
        color: white;
        border: none;
        font-weight: 500;
        padding: 6px 14px;
        border-radius: 8px;
        transition: background 0.2s;
    }
    .btn-green:hover { background-color: var(--green-hover); color: white; }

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

    /* RESPONSIVE: Mengatur tata letak menjer ke bawah di HP */
    @media (max-width: 767.98px) {
        .desktop-table-view { display: none !important; }
        .mobile-list-view { display: block !important; }
        
        .submission-mobile-item {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 16px;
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
        
        <!-- Header Card -->
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
            <h5 class="fw-bold m-0 text-dark">
                <i class="bi bi-folder-check me-2" style="color: var(--green-main);"></i>Pengumpulan Tugas
            </h5>
            <p class="text-muted m-0 mt-1 fw-medium" style="font-size: 0.95rem;">
                Tugas: <span class="text-dark fw-semibold"><?= htmlspecialchars($info['judul']); ?></span>
            </p>
        </div>

        <div class="card-body p-4">

            <?php
            $data = mysqli_query($conn, "
                SELECT users.nama, pengumpulan_tugas.*
                FROM pengumpulan_tugas
                JOIN users ON users.id = pengumpulan_tugas.mahasiswa_id
                WHERE tugas_id = '$id'
                ORDER BY tanggal_upload ASC
            ");

            if (mysqli_num_rows($data) == 0) {
                echo '<div class="text-center text-muted py-5"><i class="bi bi-cloud-slash fs-1 d-block mb-2 opacity-50"></i>Belum ada mahasiswa yang mengumpulkan.</div>';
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
                                    <th width="60" class="text-center">No</th>
                                    <th>Mahasiswa</th>
                                    <th>Nama File</th>
                                    <th width="150" class="text-center">Status</th>
                                    <th width="180">Waktu Upload</th>
                                    <th width="160" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            $no = 1;
                            mysqli_data_seek($data, 0);
                            while ($row = mysqli_fetch_assoc($data)) {
                                $filePath = "../assets/uploads/tugas/" . urlencode($row['file']);
                            ?>
                                <tr>
                                    <td class="text-center fw-semibold text-muted"><?= $no++; ?></td>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($row['nama']); ?></td>
                                    <td class="text-secondary" style="font-size: 0.88rem; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <i class="bi bi-file-earmark-arrow-up me-1"></i><?= htmlspecialchars($row['file']); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($row['status'] == "Terkumpul") { ?>
                                            <span class="badge badge-success-custom">Terkumpul</span>
                                        <?php } else { ?>
                                            <span class="badge badge-danger-custom">Terlambat</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-muted" style="font-size: 0.88rem;">
                                        <i class="bi bi-clock me-1"></i><?= htmlspecialchars($row['tanggal_upload']); ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <!-- Tombol Pratinjau Desktop -->
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#previewModal" data-file="<?= $filePath; ?>" data-title="<?= htmlspecialchars($row['nama']); ?>">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <!-- Tombol Download Desktop -->
                                            <a href="<?= $filePath; ?>" class="btn btn-green btn-sm" download>
                                                <i class="bi bi-download"></i>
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
                   2. VIEW MOBILE (MENJER / BERDERET KE BAWAH)
                ======================================================== -->
                <div class="mobile-list-view mb-4">
                    <div class="row g-3">
                        <?php 
                        $no = 1;
                        mysqli_data_seek($data, 0);
                        while ($row = mysqli_fetch_assoc($data)) {
                            $filePath = "../assets/uploads/tugas/" . urlencode($row['file']);
                        ?>
                            <div class="col-12">
                                <div class="submission-mobile-item shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-light text-dark border fw-bold">#<?= $no++; ?></span>
                                        <?php if ($row['status'] == "Terkumpul") { ?>
                                            <span class="badge badge-success-custom">Terkumpul</span>
                                        <?php } else { ?>
                                            <span class="badge badge-danger-custom">Terlambat</span>
                                        <?php } ?>
                                    </div>
                                    
                                    <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($row['nama']); ?></h6>
                                    
                                    <div class="text-secondary small mb-2 text-truncate">
                                        <i class="bi bi-file-earmark-text me-1"></i><?= htmlspecialchars($row['file']); ?>
                                    </div>
                                    
                                    <div class="text-muted small mb-3">
                                        <i class="bi bi-clock me-1"></i> Upload: <?= htmlspecialchars($row['tanggal_upload']); ?>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <!-- Tombol Pratinjau Mobile -->
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#previewModal" data-file="<?= $filePath; ?>" data-title="<?= htmlspecialchars($row['nama']); ?>">
                                            <i class="bi bi-eye"></i> Pratinjau
                                        </button>
                                        <!-- Tombol Download Mobile -->
                                        <a href="<?= $filePath; ?>" class="btn btn-green btn-sm rounded-3 text-center fw-medium" download>
                                            <i class="bi bi-download me-1"></i> Download File
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

            <?php } ?>

            <!-- Tombol Kembali -->
            <div class="pt-2">
                <a href="tugas.php" class="btn btn-cancel btn-block-mobile">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

        </div>
    </div>
</div>

<!-- ========================================================
   MODAL DIALOG UNTUK PRATINJAU (PREVIEW) TUGAS 
======================================================== -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark" id="previewModalLabel">
                    <i class="bi bi-file-earmark-text me-2 text-primary"></i>Pratinjau Tugas: <span id="modalStudentName" class="text-secondary fw-semibold"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" style="height: 75vh; background-color: #f8f9fa;">
                <!-- Konten berkas dimuat di dalam iframe ini -->
                <iframe id="previewIframe" src="" width="100%" height="100%" style="border: none;"></iframe>
            </div>
        </div>
    </div>
</div>

<!-- Skrip Pengaturan Otomatis Source File Iframe Modal -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var previewModal = document.getElementById('previewModal');
        
        previewModal.addEventListener('show.bs.modal', function (event) {
            // Mengambil data atribut dari tombol yang memicu modal
            var button = event.relatedTarget;
            var fileUrl = button.getAttribute('data-file');
            var studentName = button.getAttribute('data-title');
            
            // Menyuntikkan nama mahasiswa ke judul modal dan path berkas ke iframe src
            var modalTitleName = previewModal.querySelector('#modalStudentName');
            var iframe = previewModal.querySelector('#previewIframe');
            
            modalTitleName.textContent = studentName;
            iframe.src = fileUrl;
        });

        // Mengosongkan kembali isi src iframe saat modal ditutup agar tidak memakan memori/resource browser
        previewModal.addEventListener('hidden.bs.modal', function () {
            var iframe = previewModal.querySelector('#previewIframe');
            iframe.src = '';
        });
    });
</script>

<?php

include "../includes/footer.php";

?>