<?php

include "../auth/cek_login.php";
include "../config/database.php";

$idAbsensi = $_GET['id'];
$idMahasiswa = $_SESSION['id'];

$cek = mysqli_query($conn,"
SELECT *
FROM kehadiran
WHERE absensi_id='$idAbsensi'
AND mahasiswa_id='$idMahasiswa'
");

if(mysqli_num_rows($cek)==0){

    mysqli_query($conn,"
    INSERT INTO kehadiran
    (absensi_id, mahasiswa_id)
    VALUES
    ('$idAbsensi','$idMahasiswa')
    ");

}

header("Location: absensi.php");
exit;