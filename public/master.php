<?php require_once __DIR__ . '/../app/auth.php'; require_once __DIR__.'/../app/models/Akademik.php'; include __DIR__.'/../app/views/layout_top.php'; ?>
<h3>Master Data</h3>
<h6 class="mt-3">Mata Kuliah &amp; Dosen Pengampu (2b)</h6>
<table class="table table-sm table-striped"><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Dosen</th></tr>
<?php foreach (mkDanDosen() as $r): ?><tr><td><?=e($r['kode_mk'])?></td><td><?=e($r['nama_mk'])?></td><td><?=e($r['sks'])?></td><td><?=e($r['nama_dosen'])?></td></tr><?php endforeach; ?></table>
<h6 class="mt-4">Beban Mengajar, minimal 2 MK (2d)</h6>
<table class="table table-sm"><tr><th>Dosen</th><th>Jumlah MK</th></tr>
<?php foreach (bebanDosen() as $r): ?><tr><td><?=e($r['nama_dosen'])?></td><td><?=e($r['jumlah_mk'])?></td></tr><?php endforeach; ?></table>
<p class="text-muted">TODO (Orang A): CRUD mahasiswa, dosen, mata kuliah + tolak hapus dosen yang masih mengampu MK.</p>
<?php include __DIR__.'/../app/views/layout_bottom.php';
