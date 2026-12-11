<?php
<<<<<<< HEAD
require_once __DIR__ . '/../app/auth.php';
 require_once __DIR__.'/../app/models/Akademik.php';
$sem = $_GET['semester'] ?? config()['SEMESTER_AKTIF']; $batas = (float)($_GET['batas'] ?? config()['BATAS_LULUS']);
$kode = $_GET['kode_mk'] ?? 'IF201'; $ang = ($_GET['angkatan'] ?? '2024') !== '' ? (int)($_GET['angkatan'] ?? '2024') : null;
include __DIR__.'/../app/views/layout_top.php'; ?>
<h3>Statistik Mata Kuliah</h3>
<form class="row g-2 mb-3" method="get">
 <div class="col-auto"><select name="semester" class="form-select"><?php foreach (daftarSemester() as $s): ?><option <?=$s['semester']===$sem?'selected':''?>><?=e($s['semester'])?></option><?php endforeach; ?></select></div>
 <div class="col-auto"><input name="batas" type="number" value="<?=e($batas)?>" class="form-control" style="width:90px"></div>
 <div class="col-auto"><button class="btn btn-primary">Terapkan</button></div>
</form>
<h6>Ringkasan per MK (2g, 2h, 2j)</h6>
<table class="table table-sm"><tr><th>Mata Kuliah</th><th>Peserta</th><th>Tertinggi</th><th>Terendah</th><th>Tdk Lulus</th></tr>
<?php foreach (statistikMk($sem, $batas) as $r): ?>
<?php if ((int)$r['jumlah_peserta'] === 0): ?><tr class="table-secondary text-muted"><td><?=e($r['nama_mk'])?></td><td colspan="4">tidak ada peserta</td></tr>
<?php else: ?><tr><td><?=e($r['nama_mk'])?></td><td><?=e($r['jumlah_peserta'])?></td><td><?=e($r['nilai_tertinggi'])?></td><td><?=e($r['nilai_terendah'])?></td><td><?=e($r['jumlah_tidak_lulus'])?></td></tr><?php endif; endforeach; ?></table>
<h6 class="mt-4">Rata-rata nilai, semua semester (2c)</h6>
<table class="table table-sm" style="max-width:500px"><?php foreach (rataNilaiPerMk() as $r): ?><tr><td><?=e($r['kode_mk'])?></td><td><?=e($r['nama_mk'])?></td><td><?=e($r['rata_rata'])?></td></tr><?php endforeach; ?></table>
<h6 class="mt-4">Soal 2f — Daftar peserta mata kuliah berdasarkan angkatan</h6>
<form class="row g-2 mb-2" method="get"><input type="hidden" name="semester" value="<?=e($sem)?>">
 <div class="col-auto"><select name="kode_mk" class="form-select"><?php foreach (mkDanDosen() as $r): ?><option value="<?=e($r['kode_mk'])?>" <?=$r['kode_mk']===$kode?'selected':''?>><?=e($r['nama_mk'])?></option><?php endforeach; ?></select></div>
 <div class="col-auto"><input name="angkatan" placeholder="Angkatan" value="<?=e($ang)?>" class="form-control" style="width:110px"></div>
 <div class="col-auto"><button class="btn btn-outline-primary">Filter</button></div></form>
<table class="table table-sm" style="max-width:600px"><tr><th>NIM</th><th>Nama</th><th>Nilai</th></tr>
<?php foreach (pesertaMk($kode, $ang) as $r): ?><tr><td><?=e($r['nim'])?></td><td><?=e($r['nama'])?></td><td><?=$r['nilai_angka']===null?'–':e($r['nilai_angka'])?></td></tr><?php endforeach; ?></table>
<h6 class="mt-4">MK dengan minimal 2 mahasiswa tidak lulus (2j)</h6>
<table class="table table-sm" style="max-width:400px"><?php foreach (mkTidakLulus($batas) as $r): ?><tr><td><?=e($r['nama_mk'])?></td><td><?=e($r['jumlah_tidak_lulus'])?></td></tr><?php endforeach; ?></table>
<?php include __DIR__.'/../app/views/layout_bottom.php';
=======
require_once __DIR__.'/../app/auth.php';require_once __DIR__.'/../app/models/KrsNilai.php';wajib_login();
$default=function_exists('config')?(config()['SEMESTER_AKTIF']??'2026/2027 Ganjil'):'2026/2027 Ganjil';$semester=trim($_GET['semester']??$default);
$total=total_sks_mahasiswa($semester);$peserta=peserta_per_mk($semester);$rata=rata_rata_tertimbang($semester);
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?><!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Statistik Akademik</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><body class="bg-light">
<nav class="navbar navbar-dark px-3" style="background:#0e3b2c"><a class="navbar-brand" href="index.php">SiAkad</a><a class="text-white" href="logout.php">Keluar</a></nav><main class="container py-4"><h2>Statistik Akademik</h2>
<form method="get" class="d-flex gap-2 mb-4"><input class="form-control" name="semester" value="<?=h($semester)?>"><button class="btn btn-success">Tampilkan</button></form>
<?php foreach([['Total SKS per Mahasiswa (2e)',$total,['nim'=>'NIM','nama'=>'Nama','total_sks'=>'Total SKS']],['Peserta per Mata Kuliah (2f)',$peserta,['kode_mk'=>'Kode MK','nama_mk'=>'Mata Kuliah','jumlah_peserta'=>'Jumlah Peserta']],['Rata-rata Nilai Tertimbang SKS (2i)',$rata,['nim'=>'NIM','nama'=>'Nama','rata_tertimbang'=>'Rata-rata Tertimbang']]] as [$title,$rows,$cols]):?>
<section class="card card-body mb-4"><h5><?=h($title)?></h5><div class="table-responsive"><table class="table table-striped"><thead><tr><?php foreach($cols as $label):?><th><?=h($label)?></th><?php endforeach;?></tr></thead><tbody><?php foreach($rows as $r):?><tr><?php foreach($cols as $field=>$label):?><td><?=($field==='rata_tertimbang'&&$r[$field]===null)?'–':h($r[$field])?></td><?php endforeach;?></tr><?php endforeach;?></tbody></table></div></section><?php endforeach;?>
</main></body></html>
>>>>>>> c263c60718b40703960b5796a790a032ecc3f8df
