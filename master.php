<?php
require_once __DIR__.'/../app/auth.php'; wajib_login();
$types=[
 'mahasiswa'=>['Mahasiswa','mahasiswa','nim',['nim'=>'NIM','nama'=>'Nama','prodi'=>'Prodi','angkatan'=>'Angkatan']],
 'dosen'=>['Dosen','dosen','nidn',['nidn'=>'NIDN','nama_dosen'=>'Nama Dosen','email'=>'Email']],
 'matakuliah'=>['Mata Kuliah','matakuliah','kode_mk',['kode_mk'=>'Kode MK','nama_mk'=>'Nama MK','sks'=>'SKS','nidn'=>'Dosen (NIDN)']]
];
$type=$_GET['jenis']??'mahasiswa'; if(!isset($types[$type])) $type='mahasiswa';
[$title,$table,$pk,$cols]=$types[$type]; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 try {
  $action=$_POST['action']??'';
  if($action==='delete') { db()->prepare("DELETE FROM $table WHERE $pk=?")->execute([$_POST[$pk]]); $msg='Data dihapus.'; }
  if($action==='save') {
   $vals=[]; foreach($cols as $f=>$label) $vals[$f]=trim($_POST[$f]??'');
   if($type==='dosen' && $vals['email']==='') $vals['email']=null;
   $required = $vals;
   if($type==='dosen') unset($required['email']);
   if(in_array('', $required, true)) throw new Exception('Lengkapi semua kolom wajib.');
   if(($_POST['mode']??'')==='edit') {
    $set=[];$params=[]; foreach($vals as $f=>$v) if($f!==$pk){$set[]="$f=?";$params[]=$v;}
    $params[]=$_POST[$pk]; db()->prepare("UPDATE $table SET ".implode(',',$set)." WHERE $pk=?")->execute($params);
   } else { $fs=array_keys($vals); db()->prepare("INSERT INTO $table(".implode(',',$fs).") VALUES(".implode(',',array_fill(0,count($fs),'?')).")")->execute(array_values($vals)); }
   $msg='Data disimpan.';
  }
 } catch(Throwable $e){$msg='Gagal: '.$e->getMessage();}
}
$edit=null; if(isset($_GET['edit'])){$s=db()->prepare("SELECT * FROM $table WHERE $pk=?");$s->execute([$_GET['edit']]);$edit=$s->fetch(PDO::FETCH_ASSOC);}
$rows=db()->query("SELECT * FROM $table ORDER BY $pk")->fetchAll(PDO::FETCH_ASSOC);
$lecturers=$type==='matakuliah'?db()->query('SELECT nidn,nama_dosen FROM dosen ORDER BY nama_dosen')->fetchAll(PDO::FETCH_ASSOC):[];
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?><!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Master Data</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><body class="bg-light">
<nav class="navbar navbar-dark px-3" style="background:#0e3b2c"><a class="navbar-brand" href="index.php">SiAkad</a><a class="text-white" href="logout.php">Keluar</a></nav>
<main class="container py-4"><h2>Master Data - <?=h($title)?></h2><p><a href="?jenis=mahasiswa">Mahasiswa</a> | <a href="?jenis=dosen">Dosen</a> | <a href="?jenis=matakuliah">Mata Kuliah</a></p>
<?php if($msg):?><div class="alert alert-info"><?=h($msg)?></div><?php endif;?>
<div class="row g-3"><section class="col-lg-4"><div class="card card-body"><h5><?= $edit?'Edit':'Tambah' ?> <?=$title?></h5>
<form method="post"><input type="hidden" name="action" value="save"><input type="hidden" name="mode" value="<?=$edit?'edit':'new'?>">
<?php foreach($cols as $f=>$label):?><label class="form-label mt-2"><?=h($label)?></label>
<?php if($f==='nidn'&&$type==='matakuliah'):?><select class="form-select" name="nidn" required><option value="">Pilih dosen</option><?php foreach($lecturers as $d):?><option value="<?=h($d['nidn'])?>" <?=($edit['nidn']??'')===$d['nidn']?'selected':''?>><?=h($d['nidn'].' - '.$d['nama_dosen'])?></option><?php endforeach;?></select>
<?php else:?><input class="form-control" name="<?=h($f)?>" value="<?=h($edit[$f]??'')?>" <?=($edit&&$f===$pk)?'readonly':''?> <?=($f==='email')?'type="email"':'required'?>><?php endif; endforeach;?>
<?php if($edit):?><input type="hidden" name="<?=$pk?>" value="<?=h($edit[$pk])?>"><?php endif;?>
<button class="btn btn-success mt-3">Simpan</button></form></div></section>
<section class="col-lg-8"><div class="card card-body"><div class="table-responsive"><table class="table table-striped"><thead><tr><?php foreach($cols as $label):?><th><?=h($label)?></th><?php endforeach;?><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><?php foreach($cols as $f=>$label):?><td><?=h($r[$f]??'')?></td><?php endforeach;?><td><a class="btn btn-sm btn-warning" href="?jenis=<?=$type?>&edit=<?=urlencode($r[$pk])?>">Edit</a>
<form method="post" class="d-inline" onsubmit="return confirm('Hapus data?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="<?=$pk?>" value="<?=h($r[$pk])?>"><button class="btn btn-sm btn-danger">Hapus</button></form></td></tr><?php endforeach;?>
</tbody></table></div></div></section></div></main></body></html>