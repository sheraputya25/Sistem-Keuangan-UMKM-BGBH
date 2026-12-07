<?php
require __DIR__ . '/../includes/layout.php';
$P = periode_from_get('bulanan');
$R = ringkasan($P['start'], $P['end']);
$S = seri_periode($P);
$kat = pengeluaran_per_kategori($P['start'], $P['end']);
$rows = get_pengeluaran($P['start'], $P['end']);
erp_head([
    'base' => '../', 'active' => 'lap-pengeluaran', 'title' => 'Laporan Pengeluaran', 'crumbs' => ['Laporan', 'Laporan Pengeluaran'],
    'desc' => 'Biaya yang keluar, periode ' . $P['label'] . ' (' . $P['p'] . ').',
    'actions' => '<button class="btn btn-primary" type="button" onclick="window.print()">' . ico('printer') . 'Cetak / Simpan PDF</button>',
]);
echo periode_bar($P);
$rata = $R['trx_keluar'] ? rp($R['pengeluaran'] / $R['trx_keluar']) : rp(0);
?>
<div class="kpis three">
  <?= kpi('Total Pengeluaran', rp($R['pengeluaran']), 'Seluruh biaya pada periode ini', 'receipt', 'red') ?>
  <?= kpi('Jumlah Catatan', $R['trx_keluar'] . ' catatan', 'Rata-rata ' . $rata . ' per catatan', 'info', 'blue') ?>
  <?= kpi('Kategori Terbesar', $kat ? $kat[0]['kategori'] : '-', $kat ? rp($kat[0]['total']) : 'Belum ada data', 'coins', 'amber') ?>
</div>
<div class="card panel" style="margin-bottom:18px">
  <div class="panel-head"><div><h2 class="panel-title">Grafik Pengeluaran</h2><p class="panel-sub"><?= e($P['chart_title']) ?></p></div></div>
  <?= chart($S['labels'], [['Pengeluaran', 's-red', $S['pengeluaran']]]) ?>
</div>
<div class="grid-2" style="margin-bottom:18px">
  <div class="card panel">
    <div class="panel-head"><h2 class="panel-title">Per Kategori</h2></div>
    <div class="table-wrap"><table class="table" style="min-width:0">
      <thead><tr><th>Kategori</th><th class="num">Catatan</th><th class="num">Jumlah</th></tr></thead>
      <tbody>
<?php foreach ($kat as $k): ?>
        <tr><td><?= e($k['kategori']) ?></td><td class="num"><?= (int)$k['n'] ?></td><td class="num"><?= rp($k['total']) ?></td></tr>
<?php endforeach; if (!$kat) echo empty_row(3); ?>
      </tbody>
    </table></div>
  </div>
  <div class="card panel">
    <div class="panel-head"><h2 class="panel-title">Rekap Pengeluaran</h2></div>
    <div class="table-wrap"><table class="table" style="min-width:0">
      <thead><tr><th>Periode</th><th class="num">Pengeluaran</th></tr></thead>
      <tbody>
<?php foreach ($S['labels'] as $i => $lab): ?>
        <tr><td><?= e($lab) ?></td><td class="num"><?= rp($S['pengeluaran'][$i]) ?></td></tr>
<?php endforeach; ?>
      </tbody>
      <tfoot><tr><td>Total</td><td class="num"><?= rp(array_sum($S['pengeluaran'])) ?></td></tr></tfoot>
    </table></div>
  </div>
</div>
<div class="card panel">
  <div class="panel-head"><h2 class="panel-title">Rincian Pengeluaran</h2></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th class="num">Jumlah</th></tr></thead>
    <tbody>
<?php foreach ($rows as $r): ?>
      <tr><td><?= tgl($r['tgl']) ?></td><td><?= e($r['kategori']) ?></td><td><?= e($r['ket']) ?></td><td class="num"><?= rp($r['jumlah']) ?></td></tr>
<?php endforeach; if (!$rows) echo empty_row(4); ?>
    </tbody>
    <tfoot><tr><td colspan="3">Total</td><td class="num"><?= rp($R['pengeluaran']) ?></td></tr></tfoot>
  </table></div>
</div>
<?php erp_foot('../'); ?>
