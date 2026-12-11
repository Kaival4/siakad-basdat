<?php
require_once __DIR__.'/../app/auth.php'; require_once __DIR__.'/../app/models/KrsNilai.php'; wajib_login();
$default=function_exists('config')?(config()['SEMESTER_AKTIF']??'2026/2027 Ganjil'):'2026/2027 Ganjil';
$semester=trim($_REQUEST['semester']??$default); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{$a=$_POST['aksi']??'';
  if($a==='tambah'){$v=($_POST['nilai_angka']??'')===''?null:(float)$_POST['nilai_angka'];db()->prepare('INSERT INTO krs(nim,kode_mk,semester,nilai_angka) VALUES(?,?,?,?)')->execute([$_POST['nim'],$_POST['kode_mk'],$semester,$v]);$msg='KRS ditambahkan.';}
  elseif($a==='nilai'){$v=($_POST['nilai_angka']??'')===''?null:(float)$_POST['nilai_angka'];db()->prepare('UPDATE krs SET nilai_angka=? WHERE nim=? AND kode_mk=? AND semester=?')->execute([$v,$_POST['nim'],$_POST['kode_mk'],$semester]);$msg='Nilai diperbarui.';}
  elseif($a==='hapus'){db()->prepare('DELETE FROM krs WHERE nim=? AND kode_mk=? AND semester=?')->execute([$_POST['nim'],$_POST['kode_mk'],$semester]);$msg='KRS dihapus.';}
 }catch(Throwable $e){$msg='Gagal: '.$e->getMessage();}
}
$rows=daftar_krs($semester);$mhs=db()->query('SELECT nim,nama FROM mahasiswa ORDER BY nama')->fetchAll(PDO::FETCH_ASSOC);$mk=db()->query('SELECT kode_mk,nama_mk FROM matakuliah ORDER BY kode_mk')->fetchAll(PDO::FETCH_ASSOC);
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?><!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>KRS dan Nilai</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><body class="bg-light">
<nav class="navbar navbar-dark px-3" style="background:#0e3b2c"><a class="navbar-brand" href="index.php">SiAkad</a><a href="logout.php" class="text-white">Keluar</a></nav><main class="container py-4"><h2>KRS & Nilai</h2>
<?php if($msg):?><div class="alert alert-info"><?=h($msg)?></div><?php endif;?>
<form method="get" class="mb-3 d-flex gap-2"><input class="form-control" name="semester" value="<?=h($semester)?>"><button class="btn btn-outline-success">Pilih Semester</button></form>
<div class="card card-body mb-4"><h5>Tambah KRS</h5><form method="post" class="row g-2"><input type="hidden" name="aksi" value="tambah"><input type="hidden" name="semester" value="<?=h($semester)?>">
<div class="col-md-4"><select class="form-select" name="nim" required><option value="">Pilih mahasiswa</option><?php foreach($mhs as $m):?><option value="<?=h($m['nim'])?>"><?=h($m['nim'].' - '.$m['nama'])?></option><?php endforeach;?></select></div>
<div class="col-md-4"><select class="form-select" name="kode_mk" required><option value="">Pilih mata kuliah</option><?php foreach($mk as $x):?><option value="<?=h($x['kode_mk'])?>"><?=h($x['kode_mk'].' - '.$x['nama_mk'])?></option><?php endforeach;?></select></div>
<div class="col-md-2"><input class="form-control" type="number" name="nilai_angka" min="0" max="100" step=".01" placeholder="Nilai"></div><div class="col-md-2"><button class="btn btn-success w-100">Tambah</button></div></form></div>
<div class="card card-body"><h5>Data KRS <?=h($semester)?></h5><div class="table-responsive"><table class="table table-striped"><thead><tr><th>NIM</th><th>Nama</th><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=h($r['nim'])?></td><td><?=h($r['nama'])?></td><td><?=h($r['kode_mk'])?></td><td><?=h($r['nama_mk'])?></td><td><?=h($r['sks'])?></td><td><form method="post" class="d-flex gap-1"><input type="hidden" name="aksi" value="nilai"><input type="hidden" name="nim" value="<?=h($r['nim'])?>"><input type="hidden" name="kode_mk" value="<?=h($r['kode_mk'])?>"><input type="hidden" name="semester" value="<?=h($semester)?>"><input class="form-control form-control-sm" style="width:90px" type="number" min="0" max="100" step=".01" name="nilai_angka" value="<?=h($r['nilai_angka'])?>"><button class="btn btn-sm btn-outline-success">Simpan</button></form></td><td><form method="post" onsubmit="return confirm('Hapus KRS?')"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="nim" value="<?=h($r['nim'])?>"><input type="hidden" name="kode_mk" value="<?=h($r['kode_mk'])?>"><input type="hidden" name="semester" value="<?=h($semester)?>"><button class="btn btn-sm btn-danger">Hapus</button></form></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="7">Belum ada data KRS semester ini.</td></tr><?php endif;?></tbody></table></div></div></main></body></html>