<?php
include "../auth/cek_login.php";
include "../config/database.php";

if($_SESSION['role'] != "dosen"){
    header("Location: ../auth/login.php");
    exit;
}

$id = (int)$_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM tugas WHERE id='$id'");
$tugas = mysqli_fetch_assoc($data);

if(!$tugas){
    header("Location: tugas.php");
    exit;
}

if(isset($_POST['update'])){
    $judul = mysqli_real_escape_string($conn,$_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn,$_POST['deskripsi']);
    $deadline = $_POST['deadline'];

    mysqli_query($conn,"
        UPDATE tugas
        SET
        judul='$judul',
        deskripsi='$deskripsi',
        deadline='$deadline'
        WHERE id='$id'
    ");

    header("Location: tugas.php");
    exit;
}

$pageTitle="Edit Tugas";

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
        max-width: 700px; /* Lebar maksimal agar ideal di desktop */
        margin: 0 auto; /* Posisi tengah */
    }

    .form-label-custom {
        font-weight: 600;
        color: #4B5563;
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control-custom {
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.95rem;
        color: var(--text-dark);
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-control-custom:focus {
        border-color: var(--green-main);
        box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1);
        outline: none;
    }

    .btn-green {
        background-color: var(--green-main);
        color: white;
        border: none;
        font-weight: 500;
        padding: 10px 24px;
        border-radius: 10px;
        transition: background 0.2s;
    }
    .btn-green:hover { background-color: var(--green-hover); color: white; }

    .btn-cancel {
        background-color: #F3F4F6;
        color: #4B5563;
        border: 1px solid var(--border-color);
        font-weight: 500;
        padding: 10px 24px;
        border-radius: 10px;
        transition: background 0.2s;
    }
    .btn-cancel:hover { background-color: #E5E7EB; color: #1F2937; }

    /* RESPONSIVE: Mengubah susunan tombol menjer ke bawah khusus di HP */
    @media (max-width: 575.98px) {
        .btn-group-mobile {
            flex-direction: column-reverse !important; /* Tombol kembali berada paling bawah */
            gap: 10px !important;
        }
        .btn-group-mobile .btn {
            width: 100% !important; /* Tombol memanjang penuh di layar HP */
        }
    }
</style>

<div class="container-fluid pt-4">
    <div class="card custom-card border-0 shadow-sm">
        
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
            <h5 class="fw-bold m-0 text-dark">
                <i class="bi bi-pencil-square me-2" style="color: var(--green-main);"></i>Edit Tugas
            </h5>
        </div>

        <div class="card-body p-4">
            <form method="POST">
                
                <div class="mb-4">
                    <label class="form-label form-label-custom">Judul Tugas</label>
                    <input 
                        type="text" 
                        name="judul" 
                        class="form-control form-control-custom" 
                        value="<?= htmlspecialchars($tugas['judul']); ?>"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label form-label-custom">Deskripsi Tugas</label>
                    <textarea 
                        name="deskripsi" 
                        class="form-control form-control-custom" 
                        rows="5" 
                        required><?= htmlspecialchars($tugas['deskripsi']); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label form-label-custom">Deadline (Batas Waktu)</label>
                    <input 
                        type="datetime-local" 
                        name="deadline" 
                        class="form-control form-control-custom" 
                        value="<?= date('Y-m-d\TH:i', strtotime($tugas['deadline'])); ?>"
                        required>
                </div>

                <!-- Pembungkus tombol responsif menjer ke bawah di HP -->
                <div class="d-flex justify-content-end gap-2 btn-group-mobile mt-4">
                    <a href="tugas.php" class="btn btn-cancel text-center">
                        <i class="bi bi-x-lg me-1"></i> Kembali
                    </a>
                    <button class="btn btn-green" name="update">
                        <i class="bi bi-check-lg me-1"></i> Update Tugas
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

<?php include "../includes/footer.php"; ?>