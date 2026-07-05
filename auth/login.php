<?php
session_start();
include "../config/database.php";

if(isset($_SESSION['login'])){
    if($_SESSION['role']=="dosen"){
        header("Location: ../dosen/dashboard.php");
    }else{
        header("Location: ../mahasiswa/dashboard.php");
    }
    exit;
}

$error = "";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,"SELECT * FROM users
        WHERE username='$username'
        AND password='$password'");

    if(mysqli_num_rows($query)>0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['login']=true;
        $_SESSION['id']=$data['id'];
        $_SESSION['nama']=$data['nama'];
        $_SESSION['role']=$data['role'];

        if($data['role']=="dosen"){
            header("Location: ../dosen/dashboard.php");
        }else{
            header("Location: ../mahasiswa/dashboard.php");
        }
        exit;

    }else{
        $error="Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | MyAcademic</title>
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Google Fonts (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #16A34A;
            --green-dark: #15803D;
            --bg: #F5F7FA;
            --white: #fff;
            --text: #1F2937;
            --border: #E5E7EB;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }

        /* Container Utama */
        .login-container {
            width: 100%;
            max-width: 420px;
        }

        /* Box Formulir */
        .login-box {
            background-color: var(--white);
            padding: 2.5rem 2rem;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            text-align: center;
            width: 100%;
        }

        .logo {
            font-size: 2rem;
            font-weight: 700;
            color: var(--green);
            margin-bottom: 0.5rem;
        }

        .subtitle {
            font-size: 0.9rem;
            color: #6B7280;
            margin-bottom: 2rem;
        }

        /* Wrapper Input Custom */
        .input-group-custom {
            position: relative;
            margin-bottom: 1.25rem;
            width: 100%;
            display: block;
        }

        /* Ikon Sisi Kiri (User & Lock) */
        .input-group-custom > i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
            font-size: 1.2rem;
            z-index: 5;
            pointer-events: none;
        }

        /* Pengaturan Elemen Input */
        .input-group-custom input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.75rem; 
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 0.95rem;
            color: var(--text);
            background-color: var(--white);
            transition: all 0.2s ease;
            display: block;
        }

        /* Ruang di kanan agar teks input tidak tertabrak tombol mata */
        .input-group-custom input[type="password"],
        .input-group-custom input[type="text"] {
            padding-right: 3rem; 
        }

        .input-group-custom input:focus {
            outline: none;
            border-color: var(--green);
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1);
        }

        /* Tombol Toggle Mata */
        .toggle-password {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9CA3AF;
            cursor: pointer;
            padding: 0.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            z-index: 5;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: var(--green);
        }

        /* Tombol Submit */
        .login-btn {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--green);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
            margin-top: 0.5rem;
        }

        .login-btn:hover {
            background-color: var(--green-dark);
        }

        .login-btn:active {
            transform: scale(0.98);
        }

        /* Link Kembali & Footer */
        .back-link {
            display: inline-block;
            margin-top: 1.5rem;
            color: #6B7280;
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--green);
        }

        .copyright {
            margin-top: 2rem;
            font-size: 0.8rem;
            color: #9CA3AF;
            margin-bottom: 0;
        }

        /* Responsivitas Layar Handphone */
        @media (max-width: 480px) {
            .login-box {
                padding: 2rem 1.25rem;
                border-radius: 12px;
            }
            .logo {
                font-size: 1.75rem;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-box">
        
        <h1 class="logo">MyAcademic</h1>
        <p class="subtitle">Silakan login untuk melanjutkan</p>
        
        <!-- Pesan Error PHP -->
        <?php if($error != ""): ?>
            <div class="alert alert-danger d-flex align-items-center justify-content-center py-2 mb-4" style="font-size: 0.85rem; border-radius: 8px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <!-- Input Username -->
            <div class="input-group-custom">
                <i class="bi bi-person"></i>
                <input type="text" name="username" placeholder="Email" required>
            </div>
            
            <!-- Input Password -->
            <div class="input-group-custom">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <button type="button" class="toggle-password" onclick="togglePassword()">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            
            <!-- Tombol Masuk -->
            <button type="submit" name="login" class="login-btn">MASUK</button>
        </form>
        
        <!-- Link & Footer -->
        <a href="../index.php" class="back-link">← Kembali ke Beranda</a>
        <p class="copyright">© 2026 MyAcademic</p>
        
    </div>
</div>

<script>
function togglePassword(){
    const pass = document.getElementById("password");
    if(pass.type === "password"){
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}
</script>

</body>
</html>