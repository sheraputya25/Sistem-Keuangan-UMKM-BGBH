<?php
require __DIR__ . '/../includes/layout.php';
$P = periode_from_get('bulanan');
$R = ringkasan($P['start'], $P['end']);
$S = seri_periode($P);
erp_head([
    'base' => '../', 'active' => 'lap-laba', 'title' => 'Laporan Laba Bersih', 'crumbs' => ['Laporan', 'Laporan Laba Bersih'],
    'desc' => 'Laba bersih = total penjualan dikurangi total pengeluaran, periode ' . $P['label'] . ' (' . $P['p'] . ').',
    'actions' => '<button class="btn btn-primary" type="button" onclick="window.print()">' . ico('printer') . 'Cetak / Simpan PDF</button>',
]);
echo periode_bar($P);
$margin = $R['penjualan'] ? round($R['laba'] / $R['penjualan'] * 100, 1) : 0;
?>
<div class="kpis three">
  <?= kpi('Total Penjualan', rp($R['penjualan']), 'Pemasukan dari penjualan', 'cart', 'green') ?>
  <?= kpi('Total Pengeluaran', rp($R['pengeluaran']), 'Biaya selama periode', 'receipt', 'red') ?>
  <?= kpi($R['laba'] < 0 ? 'Rugi Bersih' : 'Laba Bersih', rp($R['laba']), 'Margin ' . str_replace('.', ',', $margin) . '%', 'coins', 'amber') ?>
</div>
<div class="card panel" style="margin-bottom:18px">
  <div class="panel-head"><div><h2 class="panel-title">Grafik Laba Bersih</h2><p class="panel-sub"><?= e($P['chart_title']) ?> · batang merah berarti rugi</p></div></div>
  <?= chart($S['labels'], [['Laba bersih', 's-blue', $S['laba']]]) ?>
</div>
<div class="card panel">
  <div class="panel-head"><h2 class="panel-title">Perhitungan Laba</h2></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Periode</th><th class="num">Penjualan</th><th class="num">Pengeluaran</th><th class="num">Laba Bersih</th></tr></thead>
    <tbody>
<?php foreach ($S['labels'] as $i => $lab): ?>
      <tr><td><?= e($lab) ?></td><td class="num"><?= rp($S['penjualan'][$i]) ?></td><td class="num"><?= rp($S['pengeluaran'][$i]) ?></td><td class="num strong"><?= rp($S['laba'][$i]) ?></td></tr>
<?php endforeach; ?>
    </tbody>
    <tfoot><tr><td>Total</td><td class="num"><?= rp($R['penjualan']) ?></td><td class="num"><?= rp($R['pengeluaran']) ?></td><td class="num"><?= rp($R['laba']) ?></td></tr></tfoot>
  </table></div>
</div>
<?php erp_foot('../'); ?>
