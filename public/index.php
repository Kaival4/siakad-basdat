<?php
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/models/Akademik.php';
require_once __DIR__ . '/../app/models/Dashboard.php';
$sem = config()['SEMESTER_AKTIF'];
$prodi = mhsPerProdi(); $rg = ringkasan($sem); $stat = statistikMk($sem);
include __DIR__ . '/../app/views/layout_top.php'; ?>
<div class="kepala-halaman"><h3>Ringkasan akademik</h3><p>Gambaran singkat data program studi pada semester <?=e($sem)?>.</p></div>

<div class="kartu-statistik">
<?php foreach ([['krs','Isian KRS semester ini','utama'],['mahasiswa','Mahasiswa',''],['dosen','Dosen',''],['matakuliah','Mata kuliah','']] as [$k,$label,$kelas]): ?>
  <div class="stat <?=$kelas?>"><span class="stat-angka"><?=e($rg[$k])?></span><span class="stat-label"><?=e($label)?></span></div>
<?php endforeach; ?>
</div>

<div class="grid-dua">
  <section class="panel"><h6>Mahasiswa per program studi (2a)</h6><canvas id="grafikProdi" height="150"></canvas></section>
  <section class="panel"><h6>Peserta per mata kuliah</h6>
    <ul class="daftar-mk">
    <?php foreach ($stat as $r): ?>
      <?php if ((int)$r['jumlah_peserta'] === 0): ?>
        <li class="kosong"><span><?=e($r['nama_mk'])?></span><span>belum ada peserta</span></li>
      <?php else: ?>
        <li><span><?=e($r['nama_mk'])?></span><span class="lencana"><?=e($r['jumlah_peserta'])?></span></li>
      <?php endif; ?>
    <?php endforeach; ?>
    </ul>
  </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('grafikProdi'),{type:'bar',
  data:{labels:<?=json_encode(array_column($prodi,'prodi'))?>,
        datasets:[{data:<?=json_encode(array_map('intval',array_column($prodi,'jumlah_mahasiswa')))?>,
                   backgroundColor:['#14513C','#E3A72F','#1F7A58'],borderRadius:8,maxBarThickness:70}]},
  options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1},grid:{color:'#E4EAE5'}},x:{grid:{display:false}}}}});
</script>
<?php include __DIR__ . '/../app/views/layout_bottom.php';
