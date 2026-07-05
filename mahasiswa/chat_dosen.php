<?php
include "../auth/cek_login.php";

if($_SESSION['role'] != "mahasiswa"){
    header("Location: ../auth/login.php");
    exit;
}

$pageTitle = "Chat Dosen";

include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/navbar.php";

// ========================================================
// REKAPAN DATA DOSEN (Ubah, Tambah, atau Hapus di Sini)
// ========================================================
$daftarDosen = [
    ['nama' => 'Dr. Akmar Efendi,S.Kom., M.Kom.', 'no_hp' => '081234567890'],
    ['nama' => 'Dr. Ir. Des Suryani, M. Sc.', 'no_hp' => '085298765432'],
    ['nama' => 'Prof. Dr. Arbi Haza Nasution, M.IT', 'no_hp' => '087811223344'],
    ['nama' => 'Rizky Wandri, S.Kom., M.Kom.', 'no_hp' => '087811223334'],
    ['nama' => 'Dwi Fiqri Qurniawan,S.T., M.Sc', 'no_hp' => '081399887766'],
    ['nama' => 'Diana Lestari, S.T., M.T.', 'no_hp' => '082155443322']
];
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

    body, .card, .modal {
        font-family: 'Poppins', sans-serif;
    }

    /* Penyelarasan Layout Global */
    .content {
        margin-left: 260px !important;
        width: calc(100% - 260px) !important;
        padding: 30px !important;
        transition: all 0.3s ease;
    }

    .custom-card {
        border: 1px solid var(--border-color);
        border-radius: 16px;
        background-color: #ffffff;
    }

    .etika-item {
        display: flex;
        gap: 12px;
        margin-bottom: 16px;
    }

    .etika-icon {
        background-color: var(--green-light);
        color: var(--green-main);
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-weight: 600;
        font-size: 0.9rem;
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
    }

    .form-control-custom:focus {
        border-color: var(--green-main);
        box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1);
        outline: none;
    }

    .btn-whatsapp {
        background-color: #25D366;
        color: white;
        border: none;
        font-weight: 600;
        padding: 12px 24px;
        border-radius: 10px;
        transition: background 0.2s;
    }
    .btn-whatsapp:hover {
        background-color: #20BA5A;
        color: white;
    }

    .preview-box {
        background-color: #F9FAFB;
        border: 1px dashed var(--border-color);
        border-radius: 10px;
        padding: 16px;
        font-family: monospace;
        white-space: pre-wrap;
        font-size: 0.9rem;
        color: #374151;
    }

    /* Kustomisasi Modal/Popup */
    .custom-modal .modal-content {
        border-radius: 16px;
        border: none;
    }
    .custom-modal .modal-header {
        border-bottom: 1px solid var(--border-color);
    }
    
    .dosen-list-item {
        border-bottom: 1px solid var(--border-color);
        padding: 12px 0;
    }
    .dosen-list-item:last-child {
        border-bottom: none;
    }

    @media (max-width: 991.98px) {
        .content {
            margin-left: 0 !important;
            width: 100% !important;
            padding: 95px 16px 30px 16px !important;
        }
    }
</style>

<div class="container-fluid px-0">
    <div class="row g-4">
        
        <!-- KOLOM KIRI: ETIKA CHAT DOSEN -->
        <div class="col-12 col-lg-5">
            <div class="card custom-card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold m-0 text-dark">
                        <i class="bi bi-journal-text me-2" style="color: var(--green-main);"></i>Etika Chat Dosen
                    </h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <p class="text-muted small mb-4">Sebelum menghubungi dosen, pastikan Anda memperhatikan poin-poin kesopanan berikut demi kelancaran komunikasi:</p>
                    
                    <div class="etika-item">
                        <div class="etika-icon">1</div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Perhatikan Waktu</h6>
                            <p class="text-muted small m-0">Kirim pesan pada jam kerja (Senin - Jumat, pukul 08.00 - 16.00). Hindari menghubungi saat ibadah atau istirahat malam.</p>
                        </div>
                    </div>

                    <div class="etika-item">
                        <div class="etika-icon">2</div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Ucapkan Salam & Maaf</h6>
                            <p class="text-muted small m-0">Awali dengan salam kesopanan, lalu gunakan kata maaf untuk menunjukkan kerendahan hati karena mengganggu waktu beliau.</p>
                        </div>
                    </div>

                    <div class="etika-item">
                        <div class="etika-icon">3</div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Identitas Jelas</h6>
                            <p class="text-muted small m-0">Dosen tidak menyimpan nomor semua mahasiswa. Selalu sebutkan Nama Lengkap, NIM, Jurusan, dan Kelas Anda.</p>
                        </div>
                    </div>

                    <div class="etika-item">
                        <div class="etika-icon">4</div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">To The Point</h6>
                            <p class="text-muted small m-0">Sampaikan keperluan Anda secara singkat, padat, dan jelas. Hindari penggunaan singkatan yang tidak baku (jgn, dmn, yg, dll).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: GENERATOR TEMPLATE CHAT WHATSAPP -->
        <div class="col-12 col-lg-7">
            <div class="card custom-card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold m-0 text-dark">
                        <i class="bi bi-whatsapp me-2" style="color: #25D366;"></i>Kirim Pesan WhatsApp
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form id="chatForm">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label form-label-custom m-0">Nomor WA Dosen</label>
                                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3" style="font-size: 0.8rem; font-weight: 500;" data-bs-toggle="modal" data-bs-target="#modalDosen">
                                        <i class="bi bi-search me-1"></i> Lihat Nomor Dosen
                                    </button>
                                </div>
                                <input type="text" id="noDosen" class="form-control form-control-custom" placeholder="Contoh: 08123456789" required>
                                <div class="form-text small">Lihat daftar no Dosen yang disedikan</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label form-label-custom">Nama Mahasiswa</label>
                                <input type="text" id="namaMhs" class="form-control form-control-custom" placeholder="Nama Lengkap Anda" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label form-label-custom">NIM</label>
                                <input type="text" id="nimMhs" class="form-control form-control-custom" placeholder="Nomor Induk Mahasiswa" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-custom">Mata Kuliah / Kelas</label>
                            <input type="text" id="matkul" class="form-control form-control-custom" placeholder="Contoh: Pemrograman Web (A)" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label form-label-custom">Tujuan / Keperluan Chat</label>
                            <textarea id="keperluan" class="form-control form-control-custom" rows="3" placeholder="Contoh: Ingin mengonfirmasi mengenai tugas proyek akhir yang belum terbuka di portal." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label form-label-custom">Pratinjau Pesan (Preview)</label>
                            <div class="preview-box" id="previewChat">Isi formulir di atas untuk melihat draft pesan...</div>
                        </div>

                        <div class="d-grid">
                            <button type="button" onclick="kirimKeWhatsApp()" class="btn btn-whatsapp py-3">
                                <i class="bi bi-send-fill me-2"></i> Buka WhatsApp & Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ========================================================
   MODAL POPUP: DAFTAR NOMOR TELEPON DOSEN (FIXED DISMISS BUTTON)
======================================================== -->
<div class="modal fade custom-modal" id="modalDosen" tabindex="-1" aria-labelledby="modalDosenLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold text-dark" id="modalDosenLabel">
                    <i class="bi bi-person-lines-fill me-2 text-success"></i>Daftar Kontak Dosen
                </h6>
                <!-- PERBAIKAN: Menggunakan data-bs-dismiss agar tombol silang berfungsi -->
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Input Pencarian Instan -->
                <div class="input-group mb-3">
                    <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchDosen" class="form-control border-start-0" placeholder="Cari nama dosen..." onkeyup="filterDosen()">
                </div>

                <!-- Wadah List Kontak Dosen -->
                <div id="containerDosenList">
                    <?php
                    foreach($daftarDosen as $dsn){
                        echo '
                        <div class="dosen-list-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold d-block text-dark nama-dosen">'.$dsn['nama'].'</span>
                                <span class="text-muted small"><i class="bi bi-telephone me-1"></i>'.$dsn['no_hp'].'</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-light text-success border fw-medium rounded-3" onclick="pilihNomor(\''.$dsn['no_hp'].'\')">Pilih</button>
                        </div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT: Generator Live Preview & Logika Link Redirect -->
<script>
    const fields = ['namaMhs', 'nimMhs', 'matkul', 'keperluan'];
    
    function buatPesan() {
        const nama = document.getElementById('namaMhs').value || '[Nama Anda]';
        const nim = document.getElementById('nimMhs').value || '[NIM Anda]';
        const matkul = document.getElementById('matkul').value || '[Mata Kuliah]';
        const keperluan = document.getElementById('keperluan').value || '[Keperluan Anda]';

        return `Selamat pagi/siang Bapak/Ibu,

Mohon maaf mengganggu waktu Bapak/Ibu. 

Nama saya ${nama}, NIM ${nim}, dari mata kuliah ${matkul}. 

Maksud saya menghubungi Bapak/Ibu yaitu untuk ${keperluan}.

Terima kasih banyak atas perhatian dan waktu Bapak/Ibu.`;
    }

    function updatePreview() {
        document.getElementById('previewChat').innerText = buatPesan();
    }

    fields.forEach(id => {
        document.getElementById(id).addEventListener('input', updatePreview);
    });

    // Fungsi klik tombol "Pilih" langsung masuk ke form utama
    function pilihNomor(nomor) {
        document.getElementById('noDosen').value = nomor;
        
        // Tutup modal secara otomatis setelah memilih nomor
        const modalEl = document.getElementById('modalDosen');
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        if(modalInstance) {
            modalInstance.hide();
        }
    }

    // Fungsi fitur search/filter live di dalam modal kontak dosen
    function filterDosen() {
        const input = document.getElementById('searchDosen').value.toLowerCase();
        const items = document.querySelectorAll('.dosen-list-item');
        
        items.forEach(item => {
            const nama = item.querySelector('.nama-dosen').innerText.toLowerCase();
            if(nama.includes(input)) {
                item.style.setProperty('display', 'flex', 'important');
            } else {
                item.style.setProperty('display', 'none', 'important');
            }
        });
    }

    function kirimKeWhatsApp() {
        let noDosen = document.getElementById('noDosen').value.trim();
        
        if(!noDosen || document.getElementById('namaMhs').value == "") {
            alert("Harap isi semua kolom formulir terlebih dahulu!");
            return;
        }

        if (noDosen.startsWith('0')) {
            noDosen = '62' + noDosen.slice(1);
        } else if (noDosen.startsWith('+')) {
            noDosen = noDosen.replace('+', '');
        }

        const teksPesan = encodeURIComponent(buatPesan());
        const urlWhatsApp = `https://api.whatsapp.com/send?phone=${noDosen}&text=${teksPesan}`;
        
        window.open(urlWhatsApp, '_blank');
    }
</script>

<?php include "../includes/footer.php"; ?>