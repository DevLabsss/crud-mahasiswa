<?php
// ============================================
// api.php - RESTful Backend API (CRUD Engine)
// ============================================
session_start();
header('Content-Type: application/json; charset=utf-8');

// Proteksi: hanya izinkan akses jika sudah login
if (!isset($_SESSION['login'])) {
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Silakan login terlebih dahulu.']);
    exit;
}

include 'koneksi.php';

$action = $_GET['action'] ?? '';

// ============================================================
//  ██████  MAHASISWA CRUD
// ============================================================

// READ: Daftar semua mahasiswa
if ($action === 'mahasiswa_list') {
    $q = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
    $data = [];
    while ($row = mysqli_fetch_assoc($q)) $data[] = $row;
    echo json_encode($data);
    exit;
}

// READ SINGLE: Satu mahasiswa untuk form edit
if ($action === 'mahasiswa_get') {
    $id = intval($_GET['id']);
    $q  = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id = $id");
    echo json_encode(mysqli_fetch_assoc($q));
    exit;
}

// CREATE & UPDATE: Simpan mahasiswa
if ($action === 'mahasiswa_save') {
    $id      = trim($_POST['id'] ?? '');
    $nim     = mysqli_real_escape_string($conn, trim($_POST['nim']));
    $nama    = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $jurusan = mysqli_real_escape_string($conn, trim($_POST['jurusan']));
    $email   = mysqli_real_escape_string($conn, trim($_POST['email']));

    if (empty($id)) {
        $sql = "INSERT INTO mahasiswa (nim, nama, jurusan, email) VALUES ('$nim','$nama','$jurusan','$email')";
    } else {
        $sql = "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan', email='$email' WHERE id=" . intval($id);
    }

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Data mahasiswa berhasil disimpan.']);
    } else {
        // Tangkap error duplikat NIM
        $errMsg = mysqli_error($conn);
        $msg = (strpos($errMsg, 'Duplicate') !== false) ? 'NIM sudah terdaftar. Gunakan NIM yang berbeda.' : $errMsg;
        echo json_encode(['status' => 'error', 'message' => $msg]);
    }
    exit;
}

// DELETE: Hapus mahasiswa
if ($action === 'mahasiswa_delete') {
    $id  = intval($_POST['id']);
    $sql = "DELETE FROM mahasiswa WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Data mahasiswa berhasil dihapus.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

// ============================================================
//  ██████  DOSEN CRUD
// ============================================================

// READ: Daftar semua dosen
if ($action === 'dosen_list') {
    $q = mysqli_query($conn, "SELECT * FROM dosen ORDER BY id DESC");
    $data = [];
    while ($row = mysqli_fetch_assoc($q)) $data[] = $row;
    echo json_encode($data);
    exit;
}

// READ SINGLE: Satu dosen untuk form edit
if ($action === 'dosen_get') {
    $id = intval($_GET['id']);
    $q  = mysqli_query($conn, "SELECT * FROM dosen WHERE id = $id");
    echo json_encode(mysqli_fetch_assoc($q));
    exit;
}

// CREATE & UPDATE: Simpan dosen
if ($action === 'dosen_save') {
    $id     = trim($_POST['id'] ?? '');
    $nama   = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat']));

    if (empty($id)) {
        $sql = "INSERT INTO dosen (nama, alamat) VALUES ('$nama','$alamat')";
    } else {
        $sql = "UPDATE dosen SET nama='$nama', alamat='$alamat' WHERE id=" . intval($id);
    }

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Data dosen berhasil disimpan.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

// DELETE: Hapus dosen
if ($action === 'dosen_delete') {
    $id  = intval($_POST['id']);
    $sql = "DELETE FROM dosen WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Data dosen berhasil dihapus.']);
    } else {
        $errMsg = mysqli_error($conn);
        $msg = (strpos($errMsg, 'foreign key') !== false || strpos($errMsg, 'a foreign') !== false)
            ? 'Dosen ini masih memiliki jadwal. Hapus jadwal terkait terlebih dahulu.'
            : $errMsg;
        echo json_encode(['status' => 'error', 'message' => $msg]);
    }
    exit;
}

// ============================================================
//  ██████  MATA KULIAH CRUD
// ============================================================

// READ: Daftar semua mata kuliah
if ($action === 'matkul_list') {
    $q = mysqli_query($conn, "SELECT * FROM matkul ORDER BY id DESC");
    $data = [];
    while ($row = mysqli_fetch_assoc($q)) $data[] = $row;
    echo json_encode($data);
    exit;
}

// READ SINGLE: Satu matkul untuk form edit
if ($action === 'matkul_get') {
    $id = intval($_GET['id']);
    $q  = mysqli_query($conn, "SELECT * FROM matkul WHERE id = $id");
    echo json_encode(mysqli_fetch_assoc($q));
    exit;
}

// CREATE & UPDATE: Simpan matkul
if ($action === 'matkul_save') {
    $id     = trim($_POST['id'] ?? '');
    $matkul = mysqli_real_escape_string($conn, trim($_POST['matkul']));
    $sks    = intval($_POST['sks']);

    if (empty($id)) {
        $sql = "INSERT INTO matkul (matkul, sks) VALUES ('$matkul', $sks)";
    } else {
        $sql = "UPDATE matkul SET matkul='$matkul', sks=$sks WHERE id=" . intval($id);
    }

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Data mata kuliah berhasil disimpan.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

// DELETE: Hapus matkul
if ($action === 'matkul_delete') {
    $id  = intval($_POST['id']);
    $sql = "DELETE FROM matkul WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Data mata kuliah berhasil dihapus.']);
    } else {
        $errMsg = mysqli_error($conn);
        $msg = (strpos($errMsg, 'foreign key') !== false || strpos($errMsg, 'a foreign') !== false)
            ? 'Mata kuliah ini masih memiliki jadwal. Hapus jadwal terkait terlebih dahulu.'
            : $errMsg;
        echo json_encode(['status' => 'error', 'message' => $msg]);
    }
    exit;
}

// ============================================================
//  ██████  JADWAL CRUD
// ============================================================

// READ: Daftar semua jadwal (JOIN dengan dosen dan matkul)
if ($action === 'jadwal_list') {
    $sql = "SELECT j.id, j.waktu, j.ruang, d.nama AS nama_dosen, m.matkul AS nama_matkul, m.sks,
                   j.id_dosen, j.id_matkul
            FROM jadwal j
            JOIN dosen d ON j.id_dosen = d.id
            JOIN matkul m ON j.id_matkul = m.id
            ORDER BY j.id DESC";
    $q    = mysqli_query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($q)) $data[] = $row;
    echo json_encode($data);
    exit;
}

// READ SINGLE: Satu jadwal untuk form edit
if ($action === 'jadwal_get') {
    $id = intval($_GET['id']);
    $q  = mysqli_query($conn, "SELECT * FROM jadwal WHERE id = $id");
    echo json_encode(mysqli_fetch_assoc($q));
    exit;
}

// CREATE & UPDATE: Simpan jadwal
if ($action === 'jadwal_save') {
    $id        = trim($_POST['id'] ?? '');
    $id_dosen  = intval($_POST['id_dosen']);
    $id_matkul = intval($_POST['id_matkul']);
    $waktu     = mysqli_real_escape_string($conn, trim($_POST['waktu']));
    $ruang     = mysqli_real_escape_string($conn, trim($_POST['ruang']));

    if (empty($id)) {
        $sql = "INSERT INTO jadwal (id_dosen, id_matkul, waktu, ruang) VALUES ($id_dosen, $id_matkul, '$waktu', '$ruang')";
    } else {
        $sql = "UPDATE jadwal SET id_dosen=$id_dosen, id_matkul=$id_matkul, waktu='$waktu', ruang='$ruang' WHERE id=" . intval($id);
    }

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Data jadwal berhasil disimpan.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

// DELETE: Hapus jadwal
if ($action === 'jadwal_delete') {
    $id  = intval($_POST['id']);
    $sql = "DELETE FROM jadwal WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Data jadwal berhasil dihapus.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

// ============================================================
//  ██████  STATISTIK DASHBOARD
// ============================================================
if ($action === 'stats') {
    $mhs    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM mahasiswa"))[0];
    $dsn    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM dosen"))[0];
    $mk     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM matkul"))[0];
    $jdw    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM jadwal"))[0];
    echo json_encode([
        'mahasiswa' => $mhs,
        'dosen'     => $dsn,
        'matkul'    => $mk,
        'jadwal'    => $jdw,
    ]);
    exit;
}

// ============================================================
//  ██████  DROPDOWN OPTIONS (untuk form jadwal)
// ============================================================
if ($action === 'dropdown_dosen') {
    $q = mysqli_query($conn, "SELECT id, nama FROM dosen ORDER BY nama ASC");
    $data = [];
    while ($row = mysqli_fetch_assoc($q)) $data[] = $row;
    echo json_encode($data);
    exit;
}

if ($action === 'dropdown_matkul') {
    $q = mysqli_query($conn, "SELECT id, matkul, sks FROM matkul ORDER BY matkul ASC");
    $data = [];
    while ($row = mysqli_fetch_assoc($q)) $data[] = $row;
    echo json_encode($data);
    exit;
}

// Jika action tidak dikenali
echo json_encode(['status' => 'error', 'message' => 'Action tidak dikenali: ' . $action]);
?>
