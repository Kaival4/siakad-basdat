
<?php
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/models/Akademik.php';

wajib_login();

$nim = $_GET['nim'] ?? $_POST['nim'] ?? '2401010002';
$sem = $_GET['semester'] ?? $_POST['semester'] ?? config()['SEMESTER_AKTIF'];

$pesan = null;

// PROSES FORM
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {

        $hasil = tambahKrs(
            $_POST['nim'],
            $_POST['kode_mk'],
            $_POST['semester']
        );

        $pesan = $hasil === 'OK'
            ? ['success', 'Mata kuliah berhasil ditambahkan ke KRS.']
            : ['danger', $hasil];

    } elseif ($aksi === 'nilai') {

        $nilai = ($_POST['nilai'] ?? '') === ''
            ? null
            : (float) $_POST['nilai'];

        ubahNilai(
            $_POST['nim'],
            $_POST['kode_mk'],
            $_POST['semester'],
            $nilai
        );

        $pesan = ['success', 'Nilai berhasil disimpan.'];

    } elseif ($aksi === 'hapus') {

        q(
            "DELETE FROM krs
             WHERE nim = ? AND kode_mk = ? AND semester = ?",
            [
                $_POST['nim'],
                $_POST['kode_mk'],
                $_POST['semester']
            ]
        );

        $pesan = ['success', 'Data KRS berhasil dihapus.'];
    }

    $nim = $_POST['nim'] ?? $nim;
    $sem = $_POST['semester'] ?? $sem;
}

// AMBIL DATA
$m = mahasiswaByNim($nim);
$krs = daftarKrs($nim, $sem);
$rt = rataTertimbang($nim, $sem);

$hasilSks = mhsSksLebihDari($sem);
$hasilTertimbang = mhsRataTertimbangMin();

$semuaMhs = semuaMahasiswa();
$semuaMk = mkDanDosen();

include __DIR__ . '/../app/views/layout_top.php';
?>

<div class="kepala-halaman">
    <h3>KRS & Nilai Mahasiswa</h3>
    <p>Kelola pengambilan mata kuliah dan nilai akademik mahasiswa.</p>
</div>

<?php if ($pesan): ?>
    <div class="alert alert-<?= e($pesan[0]) ?>">
        <?= e($pesan[1]) ?>
    </div>
<?php endif; ?>

<!-- PILIH MAHASISWA DAN SEMESTER -->
<section class="panel mb-4">
    <h6>Pilih Mahasiswa</h6>

    <form method="get" class="row g-3">

        <div class="col-md-5">
            <label class="form-label">Mahasiswa</label>

            <select name="nim" class="form-select">
                <?php foreach ($semuaMhs as $s): ?>
                    <option value="<?= e($s['nim']) ?>"
                        <?= $s['nim'] === $nim ? 'selected' : '' ?>>
                        <?= e($s['nim'] . ' - ' . $s['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Semester</label>

            <select name="semester" class="form-select">
                <?php foreach (daftarSemester() as $s): ?>
                    <option value="<?= e($s['semester']) ?>"
                        <?= $s['semester'] === $sem ? 'selected' : '' ?>>
                        <?= e($s['semester']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">
                Tampilkan Data
            </button>
        </div>

    </form>
</section>

<?php if ($m): ?>

    <!-- PROFIL MAHASISWA -->
    <section class="panel mb-4">
        <h6>Informasi Mahasiswa</h6>

        <p><strong>Nama:</strong> <?= e($m['nama']) ?></p>
        <p><strong>NIM:</strong> <?= e($m['nim']) ?></p>
        <p><strong>Program Studi:</strong> <?= e($m['prodi']) ?></p>
        <p><strong>Angkatan:</strong> <?= e($m['angkatan']) ?></p>

        <div class="row mt-3">
            <div class="col-md-6">
                <div class="stat">
                    <span class="stat-angka">
                        <?= e($rt['total_sks'] ?? 0) ?>
                    </span>
                    <span class="stat-label">Total SKS semester ini</span>
                </div>
            </div>

            <div class="col-md-6">
                <div class="stat">
                    <span class="stat-angka">
                        <?= e($rt['rata_tertimbang'] ?? '–') ?>
                    </span>
                    <span class="stat-label">Rata-rata tertimbang</span>
                </div>
            </div>
        </div>
    </section>

    <!-- TABEL KRS -->
    <section class="panel mb-4">
        <h6>Daftar KRS dan Nilai</h6>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Nilai</th>
                        <th>Huruf</th>
                        <th>Ubah Nilai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($krs as $r): ?>
                    <tr>
                        <td><?= e($r['kode_mk']) ?></td>
                        <td><?= e($r['nama_mk']) ?></td>
                        <td><?= e($r['sks']) ?></td>

                        <td>
                            <?= $r['nilai_angka'] === null
                                ? '–'
                                : e($r['nilai_angka']) ?>
                        </td>

                        <td><?= e(huruf($r['nilai_angka'])) ?></td>

                        <td>
                            <form method="post" class="d-flex gap-1">
                                <input type="hidden" name="aksi" value="nilai">
                                <input type="hidden" name="nim" value="<?= e($nim) ?>">
                                <input type="hidden" name="kode_mk" value="<?= e($r['kode_mk']) ?>">
                                <input type="hidden" name="semester" value="<?= e($sem) ?>">

                                <input
                                    type="number"
                                    name="nilai"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    value="<?= e($r['nilai_angka'] ?? '') ?>"
                                    class="form-control"
                                    style="width:90px"
                                >

                                <button class="btn btn-sm btn-outline-primary">
                                    Simpan
                                </button>
                            </form>
                        </td>

                        <td>
                            <form method="post"
                                onsubmit="return confirm('Yakin ingin menghapus KRS ini?')">

                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="nim" value="<?= e($nim) ?>">
                                <input type="hidden" name="kode_mk" value="<?= e($r['kode_mk']) ?>">
                                <input type="hidden" name="semester" value="<?= e($sem) ?>">

                                <button class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$krs): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada KRS untuk semester ini.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- TAMBAH KRS -->
    <section class="panel mb-4">
        <h6>Tambah Mata Kuliah ke KRS</h6>

        <form method="post" class="row g-3">

            <input type="hidden" name="aksi" value="tambah">
            <input type="hidden" name="nim" value="<?= e($nim) ?>">
            <input type="hidden" name="semester" value="<?= e($sem) ?>">

            <div class="col-md-9">
                <select name="kode_mk" class="form-select" required>
                    <option value="">Pilih Mata Kuliah</option>

                    <?php foreach ($semuaMk as $r): ?>
                        <option value="<?= e($r['kode_mk']) ?>">
                            <?= e($r['kode_mk'] . ' - ' . $r['nama_mk']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <button class="btn btn-success w-100">
                    + Tambah KRS
                </button>
            </div>

        </form>
    </section>

<?php else: ?>

    <div class="alert alert-danger">
        Data mahasiswa tidak ditemukan.
    </div>

<?php endif; ?>


<!-- SOAL 2E -->
<section class="panel mb-4">
    <h6>Soal 2e — Mahasiswa dengan Total SKS Lebih dari 8</h6>

    <p class="text-muted">
        Semester: <?= e($sem) ?>
    </p>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Total SKS</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($hasilSks as $r): ?>
                    <tr>
                        <td><?= e($r['nim']) ?></td>
                        <td><?= e($r['nama']) ?></td>
                        <td>
                            <span class="lencana">
                                <?= e($r['total_sks']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$hasilSks): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Tidak ada data yang sesuai.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>


<!-- SOAL 2I -->
<section class="panel mb-4">
    <h6>Soal 2i — Rata-rata Nilai Tertimbang Minimal 80</h6>

    <p class="text-muted">
        Perhitungan mencakup seluruh semester dan hanya nilai yang sudah diinput.
    </p>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Rata-rata Tertimbang</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($hasilTertimbang as $r): ?>
                    <tr>
                        <td><?= e($r['nim']) ?></td>
                        <td><?= e($r['nama']) ?></td>
                        <td>
                            <span class="lencana emas">
                                <?= number_format((float)$r['rata_tertimbang'], 2) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$hasilTertimbang): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Tidak ada data yang sesuai.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include __DIR__ . '/../app/views/layout_bottom.php'; ?>
