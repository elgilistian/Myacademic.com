<style>
    /* NEXT LEVEL ENTERPRISE SIDEBAR STYLING */
    .sidebar {
        padding: 15px 0;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    /* Brand Logo / Title */
    .sidebar h3 {
        font-size: 1.4rem;
        font-weight: 800;
        letter-spacing: 1px;
        background: linear-gradient(135deg, #ffffff 0%, #e2e8f0 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 1.5rem;
    }

    /* Separator / Garis Pembatas Mewah */
    .sidebar hr {
        border: 0;
        height: 1px;
        background: linear-gradient(to right, rgba(255,255,255,0), rgba(255,255,255,0.25), rgba(255,255,255,05), rgba(255,255,255,0.25), rgba(255,255,255,0));
        opacity: 1 !important;
        margin: 20px 0 !important;
    }

    /* Base Styling untuk Link Navigasi */
    .sidebar a {
        display: flex;
        align-items: center;
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        padding: 12px 18px;
        margin: 6px 16px;
        border-radius: 12px; /* Super rounded modern style */
        font-weight: 500;
        font-size: 0.925rem;
        position: relative;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        overflow: hidden;
    }

    /* Efek Glassmorphic & Glow saat Hover */
    .sidebar a:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.12);
        box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.2), 0 4px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-1px); /* Efek melayang tipis */
    }

    /* Indikator Garis Vertikal Menyala di Samping Kiri Saat Hover/Aktif */
    .sidebar a::before {
        content: '';
        position: absolute;
        left: 0;
        top: 25%;
        height: 50%;
        width: 4px;
        background-color: #ffffff;
        border-radius: 0 4px 4px 0;
        transform: scaleX(0);
        transition: transform 0.2s ease;
    }
    
    .sidebar a:hover::before {
        transform: scaleX(1);
    }

    /* Icon Animation */
    .sidebar a i {
        margin-right: 14px;
        font-size: 1.25rem;
        display: inline-block;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        color: rgba(255, 255, 255, 0.8);
    }

    /* Ikon sedikit memantul saat menu di-hover */
    .sidebar a:hover i {
        transform: scale(1.15) rotate(3deg);
        color: #ffffff;
    }

    /* Spacing untuk teks menu */
    .sidebar a span {
        letter-spacing: 0.3px;
    }

    /* Premium Logout Button Customization */
    .logout-item {
        color: #ffa3a3 !important;
        background: rgba(220, 53, 69, 0.05);
        border: 1px solid rgba(220, 53, 69, 0.1);
    }

    .logout-item i {
        color: #ffa3a3 !important;
    }

    .logout-item:hover {
        background: #dc3545 !important;
        color: #ffffff !important;
        border-color: #dc3545;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
    }

    .logout-item:hover i {
        color: #ffffff !important;
        transform: translateX(3px) !important; /* Efek ikon logout terdorong keluar */
    }
</style>

<div class="sidebar" style="background-color: #056d2bff;">
    <h3 class="text-center text-white mt-4">MyAcademic</h3>
    <hr>

    <?php if ($_SESSION['role'] == "dosen") { ?>
        <!-- Menu untuk Dosen -->
        <a href="../dosen/dashboard.php">
            <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
        </a>
        <a href="../dosen/absensi.php">
            <i class="bi bi-calendar-check"></i> <span>Absensi</span>
        </a>
        <a href="../dosen/tugas.php">
            <i class="bi bi-journal-bookmark"></i> <span>Tugas</span>
        </a>
    <?php } else { ?>
        <!-- Menu untuk Mahasiswa -->
        <a href="../mahasiswa/dashboard.php">
            <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
        </a>
        <a href="../mahasiswa/absensi.php">
            <i class="bi bi-calendar-check"></i> <span>Absensi</span>
        </a>
        <a href="../mahasiswa/riwayat_absensi.php">
            <i class="bi bi-clock-history"></i> <span>Riwayat Absensi</span>
        </a>
        <a href="../mahasiswa/tugas.php">
            <i class="bi bi-journal-bookmark"></i> <span>Tugas</span>
        </a>
        <a href="../mahasiswa/dosen.php">
            <i class="bi bi-chat"></i> <span>Chat Dosen</span>
        </a>
    <?php } ?>

    <hr>

    <!-- Menu Logout -->
    <a href="../auth/logout.php" class="logout-item">
        <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
    </a>
</div>