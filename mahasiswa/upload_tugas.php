<?php

include "../auth/cek_login.php";
include "../config/database.php";

if($_SESSION['role']!="mahasiswa"){
    header("Location: ../auth/login.php");
    exit;
}

$idTugas = (int)$_GET['id'];
$idMahasiswa = $_SESSION['id'];

/* Cek apakah sudah upload */

$cek = mysqli_query($conn,"
SELECT *
FROM pengumpulan_tugas
WHERE tugas_id='$idTugas'
AND mahasiswa_id='$idMahasiswa'
");

if(mysqli_num_rows($cek)>0){

    header("Location:tugas.php");
    exit;

}

/* Ambil data tugas */

$qTugas = mysqli_query($conn,"
SELECT *
FROM tugas
WHERE id='$idTugas'
");

$tugas = mysqli_fetch_assoc($qTugas);

if(!$tugas){
    header("Location:tugas.php");
    exit;
}

if(isset($_POST['upload'])){

    $namaFile = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];
    $size = $_FILES['file']['size'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    $allowed = ['pdf','doc','docx','zip','rar'];

    if(!in_array($ext,$allowed)){

        echo "<script>
        alert('Format file tidak didukung!');
        history.back();
        </script>";
        exit;

    }

    if($size > 10000000){

        echo "<script>
        alert('Ukuran file maksimal 10 MB');
        history.back();
        </script>";
        exit;

    }

    $namaBaru = time()."_".$idMahasiswa.".".$ext;

    move_uploaded_file(
        $tmp,
        "../assets/uploads/tugas/".$namaBaru
    );

    $status = "Terkumpul";

    if(strtotime(date("Y-m-d H:i:s")) > strtotime($tugas['deadline'])){
        $status="Terlambat";
    }

    mysqli_query($conn,"
    INSERT INTO pengumpulan_tugas
    (tugas_id,mahasiswa_id,file,status)
    VALUES
    ('$idTugas','$idMahasiswa','$namaBaru','$status')
    ");

    header("Location:tugas.php");
    exit;

}

$pageTitle="Upload Tugas";

include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/navbar.php";

?>

<div class="card shadow">

<div class="card-header">

Upload Tugas

</div>

<div class="card-body">

<table class="table">

<tr>

<th width="150">Judul</th>

<td><?= htmlspecialchars($tugas['judul']); ?></td>

</tr>

<tr>

<th>Deadline</th>

<td><?= $tugas['deadline']; ?></td>

</tr>

</table>

<hr>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Pilih File</label>

<input
type="file"
name="file"
class="form-control"
required>

</div>

<button
class="btn btn-primary"
name="upload">

Upload

</button>

<a href="tugas.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

<?php

include "../includes/footer.php";

?>