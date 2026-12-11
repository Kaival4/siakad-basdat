<?php require_once __DIR__ . '/../app/auth.php'; require_once __DIR__.'/../app/models/Akademik.php';
$sem = $_GET['semester'] ?? config()['SEMESTER_AKTIF']; $batas = (float)($_GET['batas'] ?? config()['BATAS_LULUS']);
$kode = $_GET['kode_mk'] ?? 'IF201'; $ang = ($_GET['angkatan'] ?? '') !== '' ? (int)$_GET['angkatan'] : null;
include __DIR__.'/../app/views/layout_top.php'; ?>
<div class="kepala-halaman"><h3>Statistik mata kuliah</h3><p>Nilai tertinggi, terendah, dan mahasiswa tidak lulus per mata kuliah.</p></div>
<form class="row g-2 mb-3" method="get">
 <div class="col-auto"><select name="semester" class="form-select"><?php foreach (daftarSemester() as $s): ?><option <?=$s['semester']===$sem?'selected':''?>><?=e($s['semester'])?></option><?php endforeach; ?></select></div>
 <div class="col-auto"><input name="batas" type="number" value="<?=e($batas)?>" class="form-control" style="width:90px"></div>
 <div class="col-auto"><button class="btn btn-primary">Terapkan</button></div>
</form>
<h6>Ringkasan per MK (2g, 2h, 2j)</h6>
<table class="table table-sm"><tr><th>Mata Kuliah</th><th>Peserta</th><th>Tertinggi</th><th>Terendah</th><th>Tdk Lulus</th></tr>
<?php foreach (statistikMk($sem, $batas) as $r): ?>
<?php if ((int)$r['jumlah_peserta'] === 0): ?><tr class="table-secondary text-muted"><td><?=e($r['nama_mk'])?></td><td colspan="4">tidak ada peserta</td></tr>
<?php else: ?><tr><td><?=e($r['nama_mk'])?></td><td><?=e($r['jumlah_peserta'])?></td><td><?=e($r['nilai_tertinggi'])?></td><td><?=e($r['nilai_terendah'])?></td><td><span class="lencana <?=$r['jumlah_tidak_lulus']>0?'merah':''?>"><?=e($r['jumlah_tidak_lulus'])?></span></td></tr><?php endif; endforeach; ?></table>
<h6 class="mt-4">Rata-rata nilai, semua semester (2c)</h6>
<table class="table table-sm" style="max-width:500px"><?php foreach (rataNilaiPerMk() as $r): ?><tr><td><?=e($r['kode_mk'])?></td><td><?=e($r['nama_mk'])?></td><td><?=e($r['rata_rata'])?></td></tr><?php endforeach; ?></table>
<h6 class="mt-4">Daftar peserta MK (2f)</h6>
<form class="row g-2 mb-2" method="get"><input type="hidden" name="semester" value="<?=e($sem)?>">
 <div class="col-auto"><select name="kode_mk" class="form-select"><?php foreach (mkDanDosen() as $r): ?><option value="<?=e($r['kode_mk'])?>" <?=$r['kode_mk']===$kode?'selected':''?>><?=e($r['nama_mk'])?></option><?php endforeach; ?></select></div>
 <div class="col-auto"><input name="angkatan" placeholder="Angkatan" value="<?=e($ang)?>" class="form-control" style="width:110px"></div>
 <div class="col-auto"><button class="btn btn-outline-primary">Filter</button></div></form>
<table class="table table-sm" style="max-width:600px"><tr><th>NIM</th><th>Nama</th><th>Nilai</th></tr>
<?php foreach (pesertaMk($kode, $ang) as $r): ?><tr><td><?=e($r['nim'])?></td><td><?=e($r['nama'])?></td><td><?=$r['nilai_angka']===null?'–':e($r['nilai_angka'])?></td></tr><?php endforeach; ?></table>
<h6 class="mt-4">MK dengan minimal 2 mahasiswa tidak lulus (2j)</h6>
<table class="table table-sm" style="max-width:400px"><?php foreach (mkTidakLulus($batas) as $r): ?><tr><td><?=e($r['nama_mk'])?></td><td><?=e($r['jumlah_tidak_lulus'])?></td></tr><?php endforeach; ?></table>
<?php include __DIR__.'/../app/views/layout_bottom.php';
