<?php

include "../auth/cek_login.php";
include "../config/database.php";

if($_SESSION['role']!="dosen"){
    header("Location: ../auth/login.php");
    exit;
}

$id=(int)$_GET['id'];

mysqli_query($conn,"DELETE FROM tugas WHERE id='$id'");

header("Location:tugas.php");
exit;