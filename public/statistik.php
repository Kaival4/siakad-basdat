
<?php
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/models/Akademik.php';

wajib_login();

// FILTER
$sem = $_GET['semester'] ?? config()['SEMESTER_AKTIF'];
$batas = (float)($_GET['batas'] ?? config()['BATAS_LULUS']);

$kode = $_GET['kode_mk'] ?? 'IF201';

$angkatanInput = $_GET['angkatan'] ?? '2024';
$ang = $angkatanInput !== '' ? (int)$angkatanInput : null;

// AMBIL DATA STATISTIK
$dataStatistik = statistikMk($sem, $batas);
$dataRata = rataNilaiPerMk();
$dataPeserta = pesertaMk($kode, $ang);
$dataTidakLulus = mkTidakLulus($batas);

$daftarMK = mkDanDosen();

include __DIR__ . '/../app/views/layout_top.php';
?>

<div class="kepala-halaman">
    <h3>Statistik Mata Kuliah</h3>
    <p>
        Informasi statistik akademik, persebaran peserta,
        dan hasil evaluasi mata kuliah.
    </p>
</div>


<!-- FILTER STATISTIK -->
<section class="panel mb-4">
    <h6>Filter Statistik</h6>

    <form method="get" class="row g-3">

        <div class="col-md-5">
            <label class="form-label">Semester</label>

            <select name="semester" class="form-select">
                <?php foreach (daftarSemester() as $s): ?>
                    <option
                        value="<?= e($s['semester']) ?>"
                        <?= $s['semester'] === $sem ? 'selected' : '' ?>
                    >
                        <?= e($s['semester']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Batas Kelulusan</label>

            <input
                type="number"
                name="batas"
                class="form-control"
                value="<?= e($batas) ?>"
                min="0"
                max="100"
                step="0.01"
            >
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary w-100">
                Terapkan Filter
            </button>
        </div>

    </form>
</section>


<!-- STATISTIK MATA KULIAH -->
<section class="panel mb-4">

    <h6>Ringkasan per Mata Kuliah (2g, 2h, 2j)</h6>

    <div class="table-responsive">
        <table class="table">

            <thead>
                <tr>
                    <th>Mata Kuliah</th>
                    <th>Peserta</th>
                    <th>Nilai Tertinggi</th>
                    <th>Nilai Terendah</th>
                    <th>Tidak Lulus</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($dataStatistik as $r): ?>

                    <?php if ((int)$r['jumlah_peserta'] === 0): ?>

                        <tr class="table-secondary">
                            <td><?= e($r['nama_mk']) ?></td>
                            <td colspan="4" class="text-muted">
                                Belum ada peserta
                            </td>
                        </tr>

                    <?php else: ?>

                        <tr>
                            <td><?= e($r['nama_mk']) ?></td>

                            <td>
                                <span class="lencana">
                                    <?= e($r['jumlah_peserta']) ?>
                                </span>
                            </td>

                            <td><?= e($r['nilai_tertinggi']) ?></td>

                            <td><?= e($r['nilai_terendah']) ?></td>

                            <td>
                                <?php if ((int)$r['jumlah_tidak_lulus'] > 0): ?>
                                    <span class="lencana merah">
                                        <?= e($r['jumlah_tidak_lulus']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="lencana">0</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endif; ?>

                <?php endforeach; ?>

                <?php if (!$dataStatistik): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada data statistik.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>
    </div>

</section>


<!-- RATA-RATA NILAI -->
<section class="panel mb-4">

    <h6>Rata-rata Nilai Semua Semester (2c)</h6>

    <div class="table-responsive">
        <table class="table">

            <thead>
                <tr>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>Rata-rata Nilai</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($dataRata as $r): ?>

                    <tr>
                        <td><?= e($r['kode_mk']) ?></td>
                        <td><?= e($r['nama_mk']) ?></td>
                        <td>
                            <span class="lencana emas">
                                <?= e($r['rata_rata']) ?>
                            </span>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (!$dataRata): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Belum ada data nilai.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>
    </div>

</section>


<!-- PESERTA BERDASARKAN ANGKATAN -->
<section class="panel mb-4">

    <h6>Daftar Peserta Mata Kuliah Berdasarkan Angkatan (2f)</h6>

    <form method="get" class="row g-3 mb-3">

        <input type="hidden" name="semester" value="<?= e($sem) ?>">
        <input type="hidden" name="batas" value="<?= e($batas) ?>">

        <div class="col-md-6">
            <label class="form-label">Mata Kuliah</label>

            <select name="kode_mk" class="form-select">

                <?php foreach ($daftarMK as $r): ?>

                    <option
                        value="<?= e($r['kode_mk']) ?>"
                        <?= $r['kode_mk'] === $kode ? 'selected' : '' ?>
                    >
                        <?= e($r['kode_mk'] . ' - ' . $r['nama_mk']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Angkatan</label>

            <input
                type="number"
                name="angkatan"
                class="form-control"
                placeholder="Contoh: 2024"
                value="<?= e($angkatanInput) ?>"
            >
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100">
                Filter Peserta
            </button>
        </div>

    </form>


    <div class="table-responsive">
        <table class="table">

            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Nilai</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($dataPeserta as $r): ?>

                    <tr>
                        <td><?= e($r['nim']) ?></td>
                        <td><?= e($r['nama']) ?></td>

                        <td>
                            <?= $r['nilai_angka'] === null
                                ? '–'
                                : e($r['nilai_angka']) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (!$dataPeserta): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Tidak ada peserta yang sesuai dengan filter.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>
    </div>

</section>


<!-- MATA KULIAH DENGAN MAHASISWA TIDAK LULUS -->
<section class="panel mb-4">

    <h6>MK dengan Minimal 2 Mahasiswa Tidak Lulus (2j)</h6>

    <p class="text-muted">
        Batas kelulusan: <?= e($batas) ?>
    </p>

    <div class="table-responsive">
        <table class="table">

            <thead>
                <tr>
                    <th>Nama Mata Kuliah</th>
                    <th>Jumlah Tidak Lulus</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($dataTidakLulus as $r): ?>

                    <tr>
                        <td><?= e($r['nama_mk']) ?></td>

                        <td>
                            <span class="lencana merah">
                                <?= e($r['jumlah_tidak_lulus']) ?>
                            </span>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (!$dataTidakLulus): ?>
                    <tr>
                        <td colspan="2" class="text-center text-muted">
                            Tidak ada mata kuliah yang memenuhi kriteria.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>
    </div>

</section>


<?php include __DIR__ . '/../app/views/layout_bottom.php'; ?>
