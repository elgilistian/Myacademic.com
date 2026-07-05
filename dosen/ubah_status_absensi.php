<?php

include "../auth/cek_login.php";
include "../config/database.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM absensi WHERE id='$id'");

$row=mysqli_fetch_assoc($data);

$status=$row['status']=="aktif" ? "tutup" : "aktif";

mysqli_query($conn,"UPDATE absensi

SET status='$status'

WHERE id='$id'");

header("Location:absensi.php");