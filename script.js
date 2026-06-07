// ============================================================
// script.js - Frontend Controller (Fetch API / AJAX)
// SIAKAD Universitas - CRUD Mahasiswa, Dosen, Matkul, Jadwal
// ============================================================

// ============================================================
// INISIALISASI
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
    loadStats();
    loadMahasiswa(); // Preload data mahasiswa saat halaman dibuka
});

// Bootstrap Modal instances
const modalMahasiswa = new bootstrap.Modal(document.getElementById('modalMahasiswa'));
const modalDosen     = new bootstrap.Modal(document.getElementById('modalDosen'));
const modalMatkul    = new bootstrap.Modal(document.getElementById('modalMatkul'));
const modalJadwal    = new bootstrap.Modal(document.getElementById('modalJadwal'));

// ============================================================
// HELPER: Toast Notifikasi
// ============================================================
function tampilkanToast(pesan, tipe = 'success') {
    const toastEl  = document.getElementById('toastNotif');
    const toastMsg = document.getElementById('toastMessage');
    toastEl.className = `toast align-items-center text-white border-0 bg-${tipe === 'success' ? 'success' : 'danger'}`;
    toastMsg.textContent = (tipe === 'success' ? '✓ ' : '✗ ') + pesan;
    const toastInstance = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3500 });
    toastInstance.show();
}

// ============================================================
// HELPER: Tampilkan loading spinner di tbody
// ============================================================
function tampilkanLoading(tbodyId, colspan) {
    document.getElementById(tbodyId).innerHTML =
        `<tr><td colspan="${colspan}" class="text-center py-4 text-muted">
            <div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat data...
        </td></tr>`;
}

// ============================================================
// HELPER: Tampilkan pesan kosong
// ============================================================
function tampilkanKosong(tbodyId, colspan, pesan) {
    document.getElementById(tbodyId).innerHTML =
        `<tr><td colspan="${colspan}" class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-2 d-block mb-2"></i>${pesan}
        </td></tr>`;
}

// ============================================================
// STATISTIK DASHBOARD
// ============================================================
function loadStats() {
    fetch('api.php?action=stats')
        .then(r => r.json())
        .then(data => {
            document.getElementById('stat-mahasiswa').textContent = data.mahasiswa;
            document.getElementById('stat-dosen').textContent     = data.dosen;
            document.getElementById('stat-matkul').textContent    = data.matkul;
            document.getElementById('stat-jadwal').textContent    = data.jadwal;
        })
        .catch(() => {});
}

// ============================================================
// ==================== MAHASISWA ==========================
// ============================================================

function loadMahasiswa() {
    tampilkanLoading('tbody-mahasiswa', 6);
    fetch('api.php?action=mahasiswa_list')
        .then(r => r.json())
        .then(data => {
            if (data.length === 0) {
                tampilkanKosong('tbody-mahasiswa', 6, 'Belum ada data mahasiswa. Klik "Tambah" untuk menambahkan.');
                return;
            }
            let html = '';
            data.forEach((m, i) => {
                html += `
                <tr>
                    <td class="ps-4">${i + 1}</td>
                    <td><span class="badge bg-secondary fw-normal">${escHtml(m.nim)}</span></td>
                    <td><strong>${escHtml(m.nama)}</strong></td>
                    <td>${escHtml(m.jurusan)}</td>
                    <td><a href="mailto:${escHtml(m.email)}" class="text-decoration-none">${escHtml(m.email)}</a></td>
                    <td class="text-center">
                        <button class="btn btn-edit btn-sm me-1 px-3" onclick="editMahasiswa(${m.id})">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <button class="btn btn-hapus btn-sm px-3" onclick="hapusMahasiswa(${m.id}, '${escHtml(m.nama)}')">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </td>
                </tr>`;
            });
            document.getElementById('tbody-mahasiswa').innerHTML = html;
        })
        .catch(() => tampilkanKosong('tbody-mahasiswa', 6, 'Gagal memuat data.'));
}

function bukaModalMahasiswa() {
    document.getElementById('titleModalMahasiswa').textContent = 'Tambah Data Mahasiswa';
    document.getElementById('formMahasiswa').reset();
    document.getElementById('mhs_id').value = '';
    modalMahasiswa.show();
}

function editMahasiswa(id) {
    document.getElementById('titleModalMahasiswa').textContent = 'Edit Data Mahasiswa';
    fetch(`api.php?action=mahasiswa_get&id=${id}`)
        .then(r => r.json())
        .then(d => {
            document.getElementById('mhs_id').value      = d.id;
            document.getElementById('mhs_nim').value     = d.nim;
            document.getElementById('mhs_nama').value    = d.nama;
            document.getElementById('mhs_jurusan').value = d.jurusan;
            document.getElementById('mhs_email').value   = d.email;
            modalMahasiswa.show();
        })
        .catch(() => tampilkanToast('Gagal memuat data mahasiswa.', 'error'));
}

function simpanMahasiswa(event) {
    event.preventDefault();
    const formData = new FormData(document.getElementById('formMahasiswa'));
    fetch('api.php?action=mahasiswa_save', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                tampilkanToast(res.message);
                modalMahasiswa.hide();
                loadMahasiswa();
                loadStats();
            } else {
                tampilkanToast(res.message, 'error');
            }
        })
        .catch(() => tampilkanToast('Terjadi kesalahan jaringan.', 'error'));
}

function hapusMahasiswa(id, nama) {
    if (!confirm(`Hapus mahasiswa "${nama}"?\n\nData yang dihapus tidak dapat dipulihkan.`)) return;
    const fd = new FormData();
    fd.append('id', id);
    fetch('api.php?action=mahasiswa_delete', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                tampilkanToast(res.message);
                loadMahasiswa();
                loadStats();
            } else {
                tampilkanToast(res.message, 'error');
            }
        })
        .catch(() => tampilkanToast('Terjadi kesalahan jaringan.', 'error'));
}

// ============================================================
// ==================== DOSEN ==============================
// ============================================================

function loadDosen() {
    tampilkanLoading('tbody-dosen', 4);
    fetch('api.php?action=dosen_list')
        .then(r => r.json())
        .then(data => {
            if (data.length === 0) {
                tampilkanKosong('tbody-dosen', 4, 'Belum ada data dosen. Klik "Tambah" untuk menambahkan.');
                return;
            }
            let html = '';
            data.forEach((d, i) => {
                html += `
                <tr>
                    <td class="ps-4">${i + 1}</td>
                    <td><strong>${escHtml(d.nama)}</strong></td>
                    <td class="text-muted" style="max-width:300px">${escHtml(d.alamat)}</td>
                    <td class="text-center">
                        <button class="btn btn-edit btn-sm me-1 px-3" onclick="editDosen(${d.id})">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <button class="btn btn-hapus btn-sm px-3" onclick="hapusDosen(${d.id}, '${escHtml(d.nama)}')">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </td>
                </tr>`;
            });
            document.getElementById('tbody-dosen').innerHTML = html;
        })
        .catch(() => tampilkanKosong('tbody-dosen', 4, 'Gagal memuat data.'));
}

function bukaModalDosen() {
    document.getElementById('titleModalDosen').textContent = 'Tambah Data Dosen';
    document.getElementById('formDosen').reset();
    document.getElementById('dsn_id').value = '';
    modalDosen.show();
}

function editDosen(id) {
    document.getElementById('titleModalDosen').textContent = 'Edit Data Dosen';
    fetch(`api.php?action=dosen_get&id=${id}`)
        .then(r => r.json())
        .then(d => {
            document.getElementById('dsn_id').value     = d.id;
            document.getElementById('dsn_nama').value   = d.nama;
            document.getElementById('dsn_alamat').value = d.alamat;
            modalDosen.show();
        })
        .catch(() => tampilkanToast('Gagal memuat data dosen.', 'error'));
}

function simpanDosen(event) {
    event.preventDefault();
    const formData = new FormData(document.getElementById('formDosen'));
    fetch('api.php?action=dosen_save', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                tampilkanToast(res.message);
                modalDosen.hide();
                loadDosen();
                loadStats();
            } else {
                tampilkanToast(res.message, 'error');
            }
        })
        .catch(() => tampilkanToast('Terjadi kesalahan jaringan.', 'error'));
}

function hapusDosen(id, nama) {
    if (!confirm(`Hapus dosen "${nama}"?\n\nPerhatian: Data jadwal terkait dosen ini juga akan terhapus.`)) return;
    const fd = new FormData();
    fd.append('id', id);
    fetch('api.php?action=dosen_delete', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                tampilkanToast(res.message);
                loadDosen();
                loadStats();
            } else {
                tampilkanToast(res.message, 'error');
            }
        })
        .catch(() => tampilkanToast('Terjadi kesalahan jaringan.', 'error'));
}

// ============================================================
// ==================== MATA KULIAH ========================
// ============================================================

function loadMatkul() {
    tampilkanLoading('tbody-matkul', 4);
    fetch('api.php?action=matkul_list')
        .then(r => r.json())
        .then(data => {
            if (data.length === 0) {
                tampilkanKosong('tbody-matkul', 4, 'Belum ada data mata kuliah. Klik "Tambah" untuk menambahkan.');
                return;
            }
            let html = '';
            data.forEach((m, i) => {
                html += `
                <tr>
                    <td class="ps-4">${i + 1}</td>
                    <td><strong>${escHtml(m.matkul)}</strong></td>
                    <td>
                        <span class="badge badge-sks text-white px-3 py-2 rounded-pill">${m.sks} SKS</span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-edit btn-sm me-1 px-3" onclick="editMatkul(${m.id})">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <button class="btn btn-hapus btn-sm px-3" onclick="hapusMatkul(${m.id}, '${escHtml(m.matkul)}')">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </td>
                </tr>`;
            });
            document.getElementById('tbody-matkul').innerHTML = html;
        })
        .catch(() => tampilkanKosong('tbody-matkul', 4, 'Gagal memuat data.'));
}

function bukaModalMatkul() {
    document.getElementById('titleModalMatkul').textContent = 'Tambah Data Mata Kuliah';
    document.getElementById('formMatkul').reset();
    document.getElementById('mk_id').value = '';
    modalMatkul.show();
}

function editMatkul(id) {
    document.getElementById('titleModalMatkul').textContent = 'Edit Data Mata Kuliah';
    fetch(`api.php?action=matkul_get&id=${id}`)
        .then(r => r.json())
        .then(d => {
            document.getElementById('mk_id').value     = d.id;
            document.getElementById('mk_matkul').value = d.matkul;
            document.getElementById('mk_sks').value    = d.sks;
            modalMatkul.show();
        })
        .catch(() => tampilkanToast('Gagal memuat data mata kuliah.', 'error'));
}

function simpanMatkul(event) {
    event.preventDefault();
    const formData = new FormData(document.getElementById('formMatkul'));
    fetch('api.php?action=matkul_save', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                tampilkanToast(res.message);
                modalMatkul.hide();
                loadMatkul();
                loadStats();
            } else {
                tampilkanToast(res.message, 'error');
            }
        })
        .catch(() => tampilkanToast('Terjadi kesalahan jaringan.', 'error'));
}

function hapusMatkul(id, nama) {
    if (!confirm(`Hapus mata kuliah "${nama}"?\n\nPerhatian: Data jadwal terkait mata kuliah ini juga akan terhapus.`)) return;
    const fd = new FormData();
    fd.append('id', id);
    fetch('api.php?action=matkul_delete', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                tampilkanToast(res.message);
                loadMatkul();
                loadStats();
            } else {
                tampilkanToast(res.message, 'error');
            }
        })
        .catch(() => tampilkanToast('Terjadi kesalahan jaringan.', 'error'));
}

// ============================================================
// ==================== JADWAL =============================
// ============================================================

function loadJadwal() {
    tampilkanLoading('tbody-jadwal', 6);
    fetch('api.php?action=jadwal_list')
        .then(r => r.json())
        .then(data => {
            if (data.length === 0) {
                tampilkanKosong('tbody-jadwal', 6, 'Belum ada jadwal. Klik "Tambah" untuk menambahkan jadwal baru.');
                return;
            }
            let html = '';
            data.forEach((j, i) => {
                html += `
                <tr>
                    <td class="ps-4">${i + 1}</td>
                    <td>
                        <strong>${escHtml(j.nama_matkul)}</strong>
                        <br><small class="text-muted">${j.sks} SKS</small>
                    </td>
                    <td>${escHtml(j.nama_dosen)}</td>
                    <td><i class="bi bi-clock me-1 text-muted"></i>${escHtml(j.waktu)}</td>
                    <td><span class="badge bg-light text-dark border"><i class="bi bi-door-open me-1"></i>${escHtml(j.ruang)}</span></td>
                    <td class="text-center">
                        <button class="btn btn-edit btn-sm me-1 px-3" onclick="editJadwal(${j.id})">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <button class="btn btn-hapus btn-sm px-3" onclick="hapusJadwal(${j.id}, '${escHtml(j.nama_matkul)}')">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </td>
                </tr>`;
            });
            document.getElementById('tbody-jadwal').innerHTML = html;
        })
        .catch(() => tampilkanKosong('tbody-jadwal', 6, 'Gagal memuat data.'));
}

function bukaModalJadwal() {
    document.getElementById('titleModalJadwal').textContent = 'Tambah Data Jadwal';
    document.getElementById('formJadwal').reset();
    document.getElementById('jdw_id').value = '';
    // Isi dropdown dosen & matkul
    isiDropdownDosen();
    isiDropdownMatkul();
    modalJadwal.show();
}

function editJadwal(id) {
    document.getElementById('titleModalJadwal').textContent = 'Edit Data Jadwal';
    // Isi dropdown dulu, lalu set value
    Promise.all([
        isiDropdownDosen(),
        isiDropdownMatkul()
    ]).then(() => {
        fetch(`api.php?action=jadwal_get&id=${id}`)
            .then(r => r.json())
            .then(d => {
                document.getElementById('jdw_id').value        = d.id;
                document.getElementById('jdw_id_dosen').value  = d.id_dosen;
                document.getElementById('jdw_id_matkul').value = d.id_matkul;
                document.getElementById('jdw_waktu').value     = d.waktu;
                document.getElementById('jdw_ruang').value     = d.ruang;
                modalJadwal.show();
            })
            .catch(() => tampilkanToast('Gagal memuat data jadwal.', 'error'));
    });
}

function simpanJadwal(event) {
    event.preventDefault();
    const formData = new FormData(document.getElementById('formJadwal'));
    fetch('api.php?action=jadwal_save', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                tampilkanToast(res.message);
                modalJadwal.hide();
                loadJadwal();
                loadStats();
            } else {
                tampilkanToast(res.message, 'error');
            }
        })
        .catch(() => tampilkanToast('Terjadi kesalahan jaringan.', 'error'));
}

function hapusJadwal(id, nama) {
    if (!confirm(`Hapus jadwal "${nama}"?\n\nData yang dihapus tidak dapat dipulihkan.`)) return;
    const fd = new FormData();
    fd.append('id', id);
    fetch('api.php?action=jadwal_delete', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                tampilkanToast(res.message);
                loadJadwal();
                loadStats();
            } else {
                tampilkanToast(res.message, 'error');
            }
        })
        .catch(() => tampilkanToast('Terjadi kesalahan jaringan.', 'error'));
}

// ============================================================
// HELPER: Isi Dropdown Dosen & Matkul di Form Jadwal
// ============================================================
function isiDropdownDosen() {
    return fetch('api.php?action=dropdown_dosen')
        .then(r => r.json())
        .then(data => {
            const sel = document.getElementById('jdw_id_dosen');
            sel.innerHTML = '<option value="">-- Pilih Dosen --</option>';
            data.forEach(d => {
                sel.innerHTML += `<option value="${d.id}">${escHtml(d.nama)}</option>`;
            });
        });
}

function isiDropdownMatkul() {
    return fetch('api.php?action=dropdown_matkul')
        .then(r => r.json())
        .then(data => {
            const sel = document.getElementById('jdw_id_matkul');
            sel.innerHTML = '<option value="">-- Pilih Mata Kuliah --</option>';
            data.forEach(m => {
                sel.innerHTML += `<option value="${m.id}">${escHtml(m.matkul)} (${m.sks} SKS)</option>`;
            });
        });
}

// ============================================================
// HELPER: Escape HTML untuk mencegah XSS
// ============================================================
function escHtml(str) {
    if (str == null) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}
