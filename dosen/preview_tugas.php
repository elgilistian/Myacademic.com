<?php
include "../auth/cek_login.php";

if (!isset($_GET['file'])) {
    die("File tidak ditemukan.");
}

$file = basename($_GET['file']);
$path = "../uploads/tugas/" . $file;

if (!file_exists($path)) {
    die("File tidak ditemukan.");
}

$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

switch ($ext) {

    case "pdf":
        header("Content-Type: application/pdf");
        header("Content-Disposition: inline; filename=\"$file\"");
        readfile($path);
        break;

    case "jpg":
    case "jpeg":
        header("Content-Type: image/jpeg");
        readfile($path);
        break;

    case "png":
        header("Content-Type: image/png");
        readfile($path);
        break;

    case "gif":
        header("Content-Type: image/gif");
        readfile($path);
        break;

    case "webp":
        header("Content-Type: image/webp");
        readfile($path);
        break;

    default:
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Pratinjau File</title>

    <style>

    body{
        font-family:Arial;
        background:#f5f5f5;
        padding:40px;
        text-align:center;
    }

    .box{
        max-width:600px;
        margin:auto;
        background:#fff;
        padding:30px;
        border-radius:10px;
        box-shadow:0 3px 10px rgba(0,0,0,.1);
    }

    .btn{
        display:inline-block;
        margin-top:20px;
        background:#16A34A;
        color:white;
        text-decoration:none;
        padding:10px 20px;
        border-radius:8px;
    }

    </style>

</head>

<body>

<div class="box">

<h2>Pratinjau tidak tersedia</h2>

<p>
File dengan format
<b>.<?= htmlspecialchars($ext); ?></b>
tidak dapat ditampilkan langsung di browser.
</p>

<a class="btn"
href="<?= $path ?>"
download>
Download File
</a>

</div>

</body>
</html>

<?php
}
?>