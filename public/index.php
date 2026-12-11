<?php
require_once __DIR__ . '/../app/auth.php';
 require_once __DIR__.'/../app/models/Akademik.php'; include __DIR__.'/../app/views/layout_top.php';
$data = mhsPerProdi(); ?>
<h3>Dashboard</h3>
<h6 class="mt-3">Mahasiswa per Prodi (2a)</h6>
<div style="max-width:600px"><canvas id="c"></canvas></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>new Chart(document.getElementById('c'),{type:'bar',data:{labels:<?=json_encode(array_column($data,'prodi'))?>,datasets:[{label:'Jumlah mahasiswa',data:<?=json_encode(array_map('intval',array_column($data,'jumlah_mahasiswa')))?>}]}});</script>
<?php include __DIR__.'/../app/views/layout_bottom.php';
