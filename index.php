<?php
// ============================================
// index.php - Halaman Utama Dashboard
// ============================================
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIAKAD Universitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0f3460;
            --secondary: #533483;
            --accent: #e94560;
        }
        body { background: #f0f2f5; }

        /* NAVBAR */
        .navbar { background: linear-gradient(135deg, var(--primary), var(--secondary)) !important; }
        .navbar-brand { font-weight: 700; font-size: 1.2rem; letter-spacing: 0.5px; }

        /* SIDEBAR & NAV TABS */
        .nav-pills .nav-link {
            color: #495057;
            border-radius: 10px;
            padding: 0.7rem 1rem;
            margin-bottom: 4px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .nav-pills .nav-link:hover { background: #e9ecef; }
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            box-shadow: 0 4px 12px rgba(15,52,96,0.3);
        }
        .nav-pills .nav-link i { width: 20px; }

        /* CARDS */
        .card { border: none; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); }
        .card-header { border-radius: 14px 14px 0 0 !important; background: white; border-bottom: 2px solid #f0f2f5; }

        /* TABLE */
        .table thead th { background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; border: none; font-size: 0.85rem; letter-spacing: 0.3px; }
        .table thead th:first-child { border-radius: 0; }
        .table tbody tr:hover { background: rgba(15,52,96,0.04); }
        .table td { vertical-align: middle; font-size: 0.9rem; }

        /* BADGES & BUTTONS */
        .badge-sks { background: linear-gradient(135deg, #0f3460, #533483); }
        .btn-edit { background: #ffc107; border: none; color: #000; }
        .btn-edit:hover { background: #e0a800; }
        .btn-hapus { background: var(--accent); border: none; color: white; }
        .btn-hapus:hover { background: #c73652; }
        .btn-tambah { background: linear-gradient(135deg, var(--primary), var(--secondary)); border: none; color: white; }
        .btn-tambah:hover { opacity: 0.9; transform: translateY(-1px); }

        /* STATS CARD */
        .stat-card { border-radius: 14px; overflow: hidden; }
        .stat-card .stat-icon { font-size: 2.5rem; opacity: 0.8; }

        /* MODAL */
        .modal-header { background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; }
        .modal-header .btn-close { filter: brightness(0) invert(1); }

        /* EMPTY STATE */
        .empty-state { padding: 3rem; text-align: center; color: #adb5bd; }
        .empty-state i { font-size: 3rem; display: block; margin-bottom: 1rem; }

        /* LOADING */
        .spinner-row td { text-align: center; padding: 2rem; }

        /* SIDEBAR */
        .sidebar { min-height: calc(100vh - 70px); }
        @media (max-width: 768px) { .sidebar { min-height: auto; } }

        /* TOAST */
        .toast-container { z-index: 9999; }
    </style>
</head>
<body>

<!-- ============================================================ -->
<!-- NAVBAR -->
<!-- ============================================================ -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="#">
            <i class="bi bi-mortarboard-fill me-2"></i>SIAKAD Universitas
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white d-none d-md-block">
                <i class="bi bi-person-circle me-1"></i>
                Halo, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
            </span>
            <a href="logout.php" class="btn btn-sm btn-outline-light"
               onclick="return confirm('Yakin ingin keluar?')">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
        </div>
    </div>
</nav>

<!-- ============================================================ -->
<!-- MAIN LAYOUT -->
<!-- ============================================================ -->
<div class="container-fluid px-4 py-4">
    <div class="row g-4">

        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 sidebar">
            <div class="card p-3">
                <p class="text-muted fw-semibold mb-2" style="font-size:0.75rem;letter-spacing:1px">MENU UTAMA</p>
                <div class="nav nav-pills flex-column" id="mainTab" role="tablist">
                    <button class="nav-link active" id="tab-dashboard-btn" data-bs-toggle="pill" data-bs-target="#tab-dashboard" type="button">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </button>
                    <button class="nav-link" id="tab-mahasiswa-btn" data-bs-toggle="pill" data-bs-target="#tab-mahasiswa" type="button" onclick="loadMahasiswa()">
                        <i class="bi bi-people me-2"></i>Mahasiswa
                    </button>
                    <button class="nav-link" id="tab-dosen-btn" data-bs-toggle="pill" data-bs-target="#tab-dosen" type="button" onclick="loadDosen()">
                        <i class="bi bi-person-badge me-2"></i>Dosen
                    </button>
                    <button class="nav-link" id="tab-matkul-btn" data-bs-toggle="pill" data-bs-target="#tab-matkul" type="button" onclick="loadMatkul()">
                        <i class="bi bi-journal-bookmark me-2"></i>Mata Kuliah
                    </button>
                    <button class="nav-link" id="tab-jadwal-btn" data-bs-toggle="pill" data-bs-target="#tab-jadwal" type="button" onclick="loadJadwal()">
                        <i class="bi bi-calendar-week me-2"></i>Jadwal
                    </button>
                </div>
            </div>
        </div>

        <!-- KONTEN UTAMA -->
        <div class="col-md-9 col-lg-10">
            <div class="tab-content">

                <!-- ====================== -->
                <!-- TAB: DASHBOARD         -->
                <!-- ====================== -->
                <div class="tab-pane fade show active" id="tab-dashboard">
                    <h4 class="fw-bold mb-4">Dashboard</h4>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6 col-xl-3">
                            <div class="card stat-card p-3" style="border-left: 4px solid #0f3460">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1" style="font-size:0.8rem">Total Mahasiswa</p>
                                        <h3 class="fw-bold mb-0" id="stat-mahasiswa">-</h3>
                                    </div>
                                    <i class="bi bi-people-fill stat-icon text-primary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card stat-card p-3" style="border-left: 4px solid #533483">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1" style="font-size:0.8rem">Total Dosen</p>
                                        <h3 class="fw-bold mb-0" id="stat-dosen">-</h3>
                                    </div>
                                    <i class="bi bi-person-badge-fill stat-icon" style="color:#533483"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card stat-card p-3" style="border-left: 4px solid #198754">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1" style="font-size:0.8rem">Total Mata Kuliah</p>
                                        <h3 class="fw-bold mb-0" id="stat-matkul">-</h3>
                                    </div>
                                    <i class="bi bi-journal-bookmark-fill stat-icon text-success"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card stat-card p-3" style="border-left: 4px solid #e94560">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted mb-1" style="font-size:0.8rem">Total Jadwal</p>
                                        <h3 class="fw-bold mb-0" id="stat-jadwal">-</h3>
                                    </div>
                                    <i class="bi bi-calendar-check-fill stat-icon" style="color:#e94560"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>Selamat Datang</h5>
                        <p class="text-muted mb-0">
                            Sistem Informasi Akademik (SIAKAD) memudahkan pengelolaan data akademik universitas.
                            Gunakan menu di kiri untuk mengelola data <strong>Mahasiswa</strong>, <strong>Dosen</strong>,
                            <strong>Mata Kuliah</strong>, dan <strong>Jadwal</strong>.
                        </p>
                    </div>
                </div>

                <!-- ====================== -->
                <!-- TAB: MAHASISWA          -->
                <!-- ====================== -->
                <div class="tab-pane fade" id="tab-mahasiswa">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1"><i class="bi bi-people me-2 text-primary"></i>Data Mahasiswa</h4>
                            <p class="text-muted mb-0">Kelola data mahasiswa terdaftar</p>
                        </div>
                        <button class="btn btn-tambah px-4" onclick="bukaModalMahasiswa()">
                            <i class="bi bi-plus-lg me-2"></i>Tambah
                        </button>
                    </div>
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4" width="50">No</th>
                                            <th>NIM</th>
                                            <th>Nama Lengkap</th>
                                            <th>Jurusan</th>
                                            <th>Email</th>
                                            <th class="text-center" width="130">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody-mahasiswa">
                                        <tr class="spinner-row"><td colspan="6"><div class="spinner-border spinner-border-sm text-primary"></div> Memuat data...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ====================== -->
                <!-- TAB: DOSEN             -->
                <!-- ====================== -->
                <div class="tab-pane fade" id="tab-dosen">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1"><i class="bi bi-person-badge me-2" style="color:#533483"></i>Data Dosen</h4>
                            <p class="text-muted mb-0">Kelola data dosen pengampu</p>
                        </div>
                        <button class="btn btn-tambah px-4" onclick="bukaModalDosen()">
                            <i class="bi bi-plus-lg me-2"></i>Tambah
                        </button>
                    </div>
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4" width="50">No</th>
                                            <th>Nama Dosen</th>
                                            <th>Alamat</th>
                                            <th class="text-center" width="130">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody-dosen">
                                        <tr class="spinner-row"><td colspan="4"><div class="spinner-border spinner-border-sm text-primary"></div> Memuat data...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ====================== -->
                <!-- TAB: MATA KULIAH       -->
                <!-- ====================== -->
                <div class="tab-pane fade" id="tab-matkul">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1"><i class="bi bi-journal-bookmark me-2 text-success"></i>Data Mata Kuliah</h4>
                            <p class="text-muted mb-0">Kelola data mata kuliah</p>
                        </div>
                        <button class="btn btn-tambah px-4" onclick="bukaModalMatkul()">
                            <i class="bi bi-plus-lg me-2"></i>Tambah
                        </button>
                    </div>
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4" width="50">No</th>
                                            <th>Nama Mata Kuliah</th>
                                            <th>SKS</th>
                                            <th class="text-center" width="130">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody-matkul">
                                        <tr class="spinner-row"><td colspan="4"><div class="spinner-border spinner-border-sm text-primary"></div> Memuat data...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ====================== -->
                <!-- TAB: JADWAL            -->
                <!-- ====================== -->
                <div class="tab-pane fade" id="tab-jadwal">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1"><i class="bi bi-calendar-week me-2" style="color:#e94560"></i>Data Jadwal</h4>
                            <p class="text-muted mb-0">Kelola jadwal perkuliahan</p>
                        </div>
                        <button class="btn btn-tambah px-4" onclick="bukaModalJadwal()">
                            <i class="bi bi-plus-lg me-2"></i>Tambah
                        </button>
                    </div>
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4" width="50">No</th>
                                            <th>Mata Kuliah</th>
                                            <th>Dosen Pengampu</th>
                                            <th>Waktu</th>
                                            <th>Ruang</th>
                                            <th class="text-center" width="130">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody-jadwal">
                                        <tr class="spinner-row"><td colspan="6"><div class="spinner-border spinner-border-sm text-primary"></div> Memuat data...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- /tab-content -->
        </div><!-- /col -->
    </div><!-- /row -->
</div><!-- /container -->


<!-- ============================================================ -->
<!-- MODAL: MAHASISWA                                            -->
<!-- ============================================================ -->
<div class="modal fade" id="modalMahasiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="titleModalMahasiswa">Form Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formMahasiswa" onsubmit="simpanMahasiswa(event)">
                <div class="modal-body">
                    <input type="hidden" id="mhs_id" name="id">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="mhs_nim" name="nim" placeholder="Contoh: 2024001234" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="mhs_nama" name="nama" placeholder="Masukkan nama lengkap" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jurusan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="mhs_jurusan" name="jurusan" placeholder="Contoh: Teknik Informatika" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="mhs_email" name="email" placeholder="Contoh: nama@email.com" required autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-tambah px-4">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: DOSEN                                                -->
<!-- ============================================================ -->
<div class="modal fade" id="modalDosen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="titleModalDosen">Form Dosen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formDosen" onsubmit="simpanDosen(event)">
                <div class="modal-body">
                    <input type="hidden" id="dsn_id" name="id">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Dosen <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="dsn_nama" name="nama" placeholder="Contoh: Dr. Budi Santoso, M.Kom" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="dsn_alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-tambah px-4">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: MATA KULIAH                                          -->
<!-- ============================================================ -->
<div class="modal fade" id="modalMatkul" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="titleModalMatkul">Form Mata Kuliah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formMatkul" onsubmit="simpanMatkul(event)">
                <div class="modal-body">
                    <input type="hidden" id="mk_id" name="id">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Mata Kuliah <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="mk_matkul" name="matkul" placeholder="Contoh: Pemrograman Web" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">SKS <span class="text-danger">*</span></label>
                        <select class="form-select" id="mk_sks" name="sks" required>
                            <option value="">-- Pilih SKS --</option>
                            <option value="1">1 SKS</option>
                            <option value="2">2 SKS</option>
                            <option value="3">3 SKS</option>
                            <option value="4">4 SKS</option>
                            <option value="6">6 SKS</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-tambah px-4">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: JADWAL                                               -->
<!-- ============================================================ -->
<div class="modal fade" id="modalJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="titleModalJadwal">Form Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formJadwal" onsubmit="simpanJadwal(event)">
                <div class="modal-body">
                    <input type="hidden" id="jdw_id" name="id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Dosen Pengampu <span class="text-danger">*</span></label>
                            <select class="form-select" id="jdw_id_dosen" name="id_dosen" required>
                                <option value="">-- Pilih Dosen --</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mata Kuliah <span class="text-danger">*</span></label>
                            <select class="form-select" id="jdw_id_matkul" name="id_matkul" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Waktu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="jdw_waktu" name="waktu" placeholder="Contoh: Senin, 08:00 - 10:30" required autocomplete="off">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Ruang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="jdw_ruang" name="ruang" placeholder="Contoh: Lab A" required autocomplete="off">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-tambah px-4">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- TOAST NOTIFIKASI                                            -->
<!-- ============================================================ -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="toastNotif" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
