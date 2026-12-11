<?php
require_once __DIR__ . '/../app/auth.php';

require_once __DIR__.'/../app/models/Akademik.php';

$pesan = '';
$edit = null;

// Proses tambah, edit, dan hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    try {
        if ($aksi === 'tambah') {
            $nim = trim($_POST['nim'] ?? '');
            $nama = trim($_POST['nama'] ?? '');
            $prodi = trim($_POST['prodi'] ?? '');
            $angkatan = (int)($_POST['angkatan'] ?? 0);

            if ($nim === '' || $nama === '' || $prodi === '' || $angkatan <= 0) {
                throw new Exception('Semua data mahasiswa wajib diisi.');
            }

            tambahMahasiswa($nim, $nama, $prodi, $angkatan);
            $pesan = 'Mahasiswa berhasil ditambahkan.';
        }

        elseif ($aksi === 'ubah') {
            $nim = trim($_POST['nim'] ?? '');
            $nama = trim($_POST['nama'] ?? '');
            $prodi = trim($_POST['prodi'] ?? '');
            $angkatan = (int)($_POST['angkatan'] ?? 0);

            if ($nim === '' || $nama === '' || $prodi === '' || $angkatan <= 0) {
                throw new Exception('Semua data mahasiswa wajib diisi.');
            }

            ubahMahasiswa($nim, $nama, $prodi, $angkatan);
            $pesan = 'Data mahasiswa berhasil diubah.';
        }

        elseif ($aksi === 'hapus') {
            $nim = trim($_POST['nim'] ?? '');
            hapusMahasiswa($nim);
            $pesan = 'Mahasiswa berhasil dihapus.';
        }
elseif ($aksi === 'tambah_dosen') {
    $nidn = trim($_POST['nidn'] ?? '');
    $namaDosen = trim($_POST['nama_dosen'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nidn === '' || $namaDosen === '') {
        throw new Exception('NIDN dan nama dosen wajib diisi.');
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Format email tidak valid.');
    }

    tambahDosen($nidn, $namaDosen, $email ?: null);
    $pesan = 'Dosen berhasil ditambahkan.';
}

elseif ($aksi === 'ubah_dosen') {
    $nidn = trim($_POST['nidn'] ?? '');
    $namaDosen = trim($_POST['nama_dosen'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nidn === '' || $namaDosen === '') {
        throw new Exception('NIDN dan nama dosen wajib diisi.');
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Format email tidak valid.');
    }

    ubahDosen($nidn, $namaDosen, $email ?: null);
    $pesan = 'Data dosen berhasil diubah.';
}

elseif ($aksi === 'hapus_dosen') {
    $nidn = trim($_POST['nidn'] ?? '');
    hapusDosen($nidn);
    $pesan = 'Dosen berhasil dihapus.';
}

elseif ($aksi === 'tambah_mk') {
    $kodeMk = trim($_POST['kode_mk'] ?? '');
    $namaMk = trim($_POST['nama_mk'] ?? '');
    $sks = (int)($_POST['sks'] ?? 0);
    $nidn = trim($_POST['nidn'] ?? '');

    if ($kodeMk === '' || $namaMk === '' || $nidn === '' || $sks <= 0) {
        throw new Exception('Semua data mata kuliah wajib diisi.');
    }

    tambahMatakuliah($kodeMk, $namaMk, $sks, $nidn);
    $pesan = 'Mata kuliah berhasil ditambahkan.';
}

elseif ($aksi === 'ubah_mk') {
    $kodeMk = trim($_POST['kode_mk'] ?? '');
    $namaMk = trim($_POST['nama_mk'] ?? '');
    $sks = (int)($_POST['sks'] ?? 0);
    $nidn = trim($_POST['nidn'] ?? '');

    if ($kodeMk === '' || $namaMk === '' || $nidn === '' || $sks <= 0) {
        throw new Exception('Semua data mata kuliah wajib diisi.');
    }

    ubahMatakuliah($kodeMk, $namaMk, $sks, $nidn);
    $pesan = 'Data mata kuliah berhasil diubah.';
}

elseif ($aksi === 'hapus_mk') {
    $kodeMk = trim($_POST['kode_mk'] ?? '');
    hapusMatakuliah($kodeMk);
    $pesan = 'Mata kuliah berhasil dihapus.';
}

    } catch (PDOException $ex) {
        if ($ex->getCode() === '23000') {
            $pesan = $pesan = 'Gagal: data duplikat, relasi masih digunakan, atau terjadi pelanggaran aturan database.';
        } else {
            $pesan = 'Terjadi kesalahan database.';
        }
    } catch (Exception $ex) {
        $pesan = $ex->getMessage();
    }
}

// Ambil data untuk diedit
if (isset($_GET['edit'])) {
    $edit = mahasiswaByNim($_GET['edit']);
}

// Ambil seluruh mahasiswa
$mahasiswa = semuaMahasiswa();

$dosen = semuaDosen();
$editDosen = null;

$matakuliah = semuaMatakuliah();
$editMk = null;

if (isset($_GET['edit_mk'])) {
    $editMk = matakuliahByKode($_GET['edit_mk']);
}

if (isset($_GET['edit_dosen'])) {
    $editDosen = dosenByNidn($_GET['edit_dosen']);
}

include __DIR__.'/../app/views/layout_top.php';
?>

<h3>Master Data</h3>

<?php if ($pesan !== ''): ?>
<div class="alert alert-info">
    <?= e($pesan) ?>
</div>
<?php endif; ?>

<!-- SOAL 2b -->
<h6 class="mt-3">Mata Kuliah &amp; Dosen Pengampu (2b)</h6>

<table class="table table-sm table-striped">
<tr>
    <th>Kode</th>
    <th>Mata Kuliah</th>
    <th>SKS</th>
    <th>Dosen</th>
</tr>

<?php foreach (mkDanDosen() as $r): ?>
<tr>
    <td><?= e($r['kode_mk']) ?></td>
    <td><?= e($r['nama_mk']) ?></td>
    <td><?= e($r['sks']) ?></td>
    <td><?= e($r['nama_dosen']) ?></td>
</tr>
<?php endforeach; ?>
</table>

<!-- SOAL 2d -->
<h6 class="mt-4">Beban Mengajar, minimal 2 MK (2d)</h6>

<table class="table table-sm">
<tr>
    <th>Dosen</th>
    <th>Jumlah MK</th>
</tr>

<?php foreach (bebanDosen() as $r): ?>
<tr>
    <td><?= e($r['nama_dosen']) ?></td>
    <td><?= e($r['jumlah_mk']) ?></td>
</tr>
<?php endforeach; ?>
</table>

<hr>

<!-- CRUD MAHASISWA -->
<h4 id="mahasiswa" class="mt-4">Data Mahasiswa</h4>

<h6 class="mt-3">
    <?= $edit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' ?>
</h6>

<form method="POST" class="row g-2 mb-4">

    <input type="hidden"
           name="aksi"
           value="<?= $edit ? 'ubah' : 'tambah' ?>">

    <div class="col-md-3">
        <label class="form-label">NIM</label>
        <input
            type="text"
            name="nim"
            maxlength="10"
            class="form-control"
            value="<?= e($edit['nim'] ?? '') ?>"
            <?= $edit ? 'readonly' : 'required' ?>>
    </div>

    <div class="col-md-3">
        <label class="form-label">Nama</label>
        <input
            type="text"
            name="nama"
            maxlength="50"
            class="form-control"
            value="<?= e($edit['nama'] ?? '') ?>"
            required>
    </div>

    <div class="col-md-3">
        <label class="form-label">Program Studi</label>
        <input
            type="text"
            name="prodi"
            maxlength="30"
            class="form-control"
            value="<?= e($edit['prodi'] ?? '') ?>"
            required>
    </div>

    <div class="col-md-2">
        <label class="form-label">Angkatan</label>
        <input
            type="number"
            name="angkatan"
            class="form-control"
            min="2000"
            max="2100"
            value="<?= e($edit['angkatan'] ?? '') ?>"
            required>
    </div>

    <div class="col-md-12">
        <button type="submit" class="btn btn-primary">
            <?= $edit ? 'Simpan Perubahan' : 'Tambah Mahasiswa' ?>
        </button>

        <?php if ($edit): ?>
            <a href="master.php#mahasiswa" class="btn btn-secondary">
                Batal
            </a>
        <?php endif; ?>
    </div>

</form>

<!-- TABEL MAHASISWA -->
<h6>Daftar Mahasiswa</h6>

<div class="table-responsive">
<table class="table table-striped table-bordered">

<thead>
<tr>
    <th>NIM</th>
    <th>Nama</th>
    <th>Program Studi</th>
    <th>Angkatan</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php foreach ($mahasiswa as $m): ?>
<tr>
    <td><?= e($m['nim']) ?></td>
    <td><?= e($m['nama']) ?></td>
    <td><?= e($m['prodi']) ?></td>
    <td><?= e($m['angkatan']) ?></td>

    <td>
        <a
            href="master.php?edit=<?= urlencode($m['nim']) ?>#mahasiswa"
            class="btn btn-warning btn-sm">
            Edit
        </a>

        <form method="POST"
              class="d-inline"
              onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">

            <input type="hidden" name="aksi" value="hapus">
            <input type="hidden" name="nim" value="<?= e($m['nim']) ?>">

            <button type="submit" class="btn btn-danger btn-sm">
                Hapus
            </button>
        </form>
    </td>
</tr>
<?php endforeach; ?>

<?php if (count($mahasiswa) === 0): ?>
<tr>
    <td colspan="5" class="text-center">
        Belum ada data mahasiswa.
    </td>
</tr>
<?php endif; ?>

</tbody>
</table>
</div>

<h3 class="mt-4">Data Dosen</h3>

<form method="POST" class="card card-body mb-3">
    <input type="hidden" name="aksi"
           value="<?= $editDosen ? 'ubah_dosen' : 'tambah_dosen' ?>">

    <div class="mb-2">
        <label class="form-label">NIDN</label>
        <input type="text" name="nidn" class="form-control"
               maxlength="10" required
               value="<?= e($editDosen['nidn'] ?? '') ?>"
               <?= $editDosen ? 'readonly' : '' ?>>
    </div>

    <div class="mb-2">
        <label class="form-label">Nama Dosen</label>
        <input type="text" name="nama_dosen" class="form-control"
               maxlength="50" required
               value="<?= e($editDosen['nama_dosen'] ?? '') ?>">
    </div>

    <div class="mb-2">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               maxlength="50"
               value="<?= e($editDosen['email'] ?? '') ?>">
    </div>

    <button type="submit" class="btn btn-primary">
        <?= $editDosen ? 'Simpan Perubahan' : 'Tambah Dosen' ?>
    </button>

    <?php if ($editDosen): ?>
        <a href="master.php" class="btn btn-secondary mt-2">Batal Edit</a>
    <?php endif; ?>
</form>

<table class="table table-bordered table-striped">
    <tr>
        <th>NIDN</th>
        <th>Nama Dosen</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($dosen as $d): ?>
        <tr>
            <td><?= e($d['nidn']) ?></td>
            <td><?= e($d['nama_dosen']) ?></td>
            <td><?= e($d['email']) ?></td>
            <td>
                <a href="master.php?edit_dosen=<?= e($d['nidn']) ?>"
                   class="btn btn-warning btn-sm">Edit</a>

                <form method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin ingin menghapus dosen ini?')">
                    <input type="hidden" name="aksi" value="hapus_dosen">
                    <input type="hidden" name="nidn"
                           value="<?= e($d['nidn']) ?>">
                    <button type="submit" class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>


<hr>

<!-- CRUD MATA KULIAH -->
<h3 class="mt-4" id="matakuliah">Data Mata Kuliah</h3>

<h6 class="mt-3">
    <?= $editMk ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah' ?>
</h6>

<form method="POST" class="card card-body mb-3">

    <input type="hidden" name="aksi"
           value="<?= $editMk ? 'ubah_mk' : 'tambah_mk' ?>">

    <div class="mb-2">
        <label class="form-label">Kode Mata Kuliah</label>
        <input type="text" name="kode_mk"
               class="form-control" maxlength="10" required
               value="<?= e($editMk['kode_mk'] ?? '') ?>"
               <?= $editMk ? 'readonly' : '' ?>>
    </div>

    <div class="mb-2">
        <label class="form-label">Nama Mata Kuliah</label>
        <input type="text" name="nama_mk"
               class="form-control" maxlength="100" required
               value="<?= e($editMk['nama_mk'] ?? '') ?>">
    </div>

    <div class="mb-2">
        <label class="form-label">SKS</label>
        <input type="number" name="sks"
               class="form-control" min="1" required
               value="<?= e($editMk['sks'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Dosen Pengampu</label>
        <select name="nidn" class="form-select" required>
            <option value="">-- Pilih Dosen --</option>

            <?php foreach ($dosen as $d): ?>
                <option value="<?= e($d['nidn']) ?>"
                    <?= ($editMk['nidn'] ?? '') === $d['nidn']
                        ? 'selected' : '' ?>>
                    <?= e($d['nama_dosen']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        <?= $editMk ? 'Simpan Perubahan' : 'Tambah Mata Kuliah' ?>
    </button>

    <?php if ($editMk): ?>
        <a href="master.php#matakuliah"
           class="btn btn-secondary mt-2">
            Batal Edit
        </a>
    <?php endif; ?>

</form>

<!-- TABEL MATA KULIAH -->
<h6>Daftar Mata Kuliah</h6>

<div class="table-responsive">
<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Dosen Pengampu</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($matakuliah as $mk): ?>
        <tr>
            <td><?= e($mk['kode_mk']) ?></td>
            <td><?= e($mk['nama_mk']) ?></td>
            <td><?= e($mk['sks']) ?></td>
            <td><?= e($mk['nama_dosen'] ?? '-') ?></td>

            <td>
                <a href="master.php?edit_mk=<?= urlencode($mk['kode_mk']) ?>#matakuliah"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">

                    <input type="hidden" name="aksi" value="hapus_mk">
                    <input type="hidden" name="kode_mk"
                           value="<?= e($mk['kode_mk']) ?>">

                    <button type="submit"
                            class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>

        <?php if (count($matakuliah) === 0): ?>
        <tr>
            <td colspan="5" class="text-center">
                Belum ada data mata kuliah.
            </td>
        </tr>
        <?php endif; ?>
    </tbody>

</table>
</div>


<?php include __DIR__.'/../app/views/layout_bottom.php'; ?>

