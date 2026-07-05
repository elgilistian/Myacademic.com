<?php

include "../auth/cek_login.php";
include "../config/database.php";

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM absensi WHERE id='$id'");

header("Location:absensi.php");