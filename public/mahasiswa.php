<?php
require_once __DIR__ . '/../app/auth.php';
 require_once __DIR__.'/../app/models/Akademik.php';
$nim = $_GET['nim'] ?? '2401010002'; $sem = $_GET['semester'] ?? config()['SEMESTER_AKTIF'];
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (($_POST['aksi'] ?? '') === 'tambah') { $h = tambahKrs($_POST['nim'], $_POST['kode_mk'], $_POST['semester']); $pesan = $h === 'OK' ? ['success','MK ditambahkan.'] : ['danger',$h]; }
  if (($_POST['aksi'] ?? '') === 'nilai') { $n = $_POST['nilai'] === '' ? null : (float)$_POST['nilai']; ubahNilai($_POST['nim'], $_POST['kode_mk'], $_POST['semester'], $n); $pesan = ['success','Nilai disimpan.']; }
}
$m = mahasiswaByNim($nim); $krs = daftarKrs($nim, $sem); $rt = rataTertimbang($nim, $sem);
include __DIR__.'/../app/views/layout_top.php'; ?>
<h3>Profil Akademik Mahasiswa</h3>
<?php if ($pesan): ?><div class="alert alert-<?=$pesan[0]?>"><?=e($pesan[1])?></div><?php endif; ?>
<form class="row g-2 mb-3" method="get">
 <div class="col-auto"><select name="nim" class="form-select"><?php foreach (semuaMahasiswa() as $s): ?><option value="<?=e($s['nim'])?>" <?=$s['nim']===$nim?'selected':''?>><?=e($s['nim'].' - '.$s['nama'])?></option><?php endforeach; ?></select></div>
 <div class="col-auto"><select name="semester" class="form-select"><?php foreach (daftarSemester() as $s): ?><option <?=$s['semester']===$sem?'selected':''?>><?=e($s['semester'])?></option><?php endforeach; ?></select></div>
 <div class="col-auto"><button class="btn btn-primary">Tampilkan</button></div>
</form>
<?php if ($m): ?>
<p><b><?=e($m['nama'])?></b> | NIM <?=e($m['nim'])?> | <?=e($m['prodi'])?> | Angkatan <?=e($m['angkatan'])?></p>
<p>Total SKS semester terpilih: <b><?=e($rt['total_sks'] ?? 0)?></b>
   | Rata-rata tertimbang semester terpilih: <b><?=e($rt['rata_tertimbang'] ?? '–')?></b></p>
<table class="table table-sm"><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Huruf</th><th>Ubah nilai</th></tr>
<?php foreach ($krs as $r): ?><tr><td><?=e($r['kode_mk'])?></td><td><?=e($r['nama_mk'])?></td><td><?=e($r['sks'])?></td>
<td><?=$r['nilai_angka']===null?'–':e($r['nilai_angka'])?></td><td><?=huruf($r['nilai_angka'])?></td>
<td><form method="post" class="d-flex gap-1"><input type="hidden" name="aksi" value="nilai"><input type="hidden" name="nim" value="<?=e($nim)?>"><input type="hidden" name="kode_mk" value="<?=e($r['kode_mk'])?>"><input type="hidden" name="semester" value="<?=e($sem)?>">
<input name="nilai" type="number" step="0.01" min="0" max="100" class="form-control form-control-sm" style="width:90px"><button class="btn btn-sm btn-outline-primary">Simpan</button></form></td></tr><?php endforeach; ?></table>
<h6>Tambah MK ke KRS</h6>
<form method="post" class="row g-2"><input type="hidden" name="aksi" value="tambah"><input type="hidden" name="nim" value="<?=e($nim)?>"><input type="hidden" name="semester" value="<?=e($sem)?>">
<div class="col-auto"><select name="kode_mk" class="form-select"><?php foreach (mkDanDosen() as $r): ?><option value="<?=e($r['kode_mk'])?>"><?=e($r['kode_mk'].' - '.$r['nama_mk'])?></option><?php endforeach; ?></select></div>
<div class="col-auto"><button class="btn btn-success">Tambah</button></div></form>
<?php endif; ?>
<h6 class="mt-4">Soal 2e — Mahasiswa dengan total SKS lebih dari 8</h6>
<p class="text-muted small">Semester: <?=e($sem)?></p>
<div class="table-responsive"><table class="table table-sm table-striped" style="max-width:650px">
<thead><tr><th>NIM</th><th>Nama</th><th>Total SKS</th></tr></thead><tbody>
<?php $hasilSks = mhsSksLebihDari($sem); foreach ($hasilSks as $r): ?>
<tr><td><?=e($r['nim'])?></td><td><?=e($r['nama'])?></td><td><?=e($r['total_sks'])?></td></tr>
<?php endforeach; ?>
<?php if (!$hasilSks): ?><tr><td colspan="3" class="text-muted">Tidak ada data yang sesuai.</td></tr><?php endif; ?>
</tbody></table></div>
<h6 class="mt-4">Soal 2i — Rata-rata nilai tertimbang minimal 80</h6>
<p class="text-muted small">Perhitungan mencakup seluruh semester dan hanya nilai yang sudah diinput.</p>
<div class="table-responsive"><table class="table table-sm table-striped" style="max-width:650px">
<thead><tr><th>NIM</th><th>Nama</th><th>Rata-rata Tertimbang</th></tr></thead><tbody>
<?php $hasilTertimbang = mhsRataTertimbangMin(); foreach ($hasilTertimbang as $r): ?>
<tr><td><?=e($r['nim'])?></td><td><?=e($r['nama'])?></td><td><?=number_format((float)$r['rata_tertimbang'], 2)?></td></tr>
<?php endforeach; ?>
<?php if (!$hasilTertimbang): ?><tr><td colspan="3" class="text-muted">Tidak ada data yang sesuai.</td></tr><?php endif; ?>
</tbody></table></div>
<?php include __DIR__.'/../app/views/layout_bottom.php';
