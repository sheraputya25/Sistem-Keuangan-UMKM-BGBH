<?php
require __DIR__ . '/../includes/layout.php';
$P = periode_from_get('bulanan');
$R = ringkasan($P['start'], $P['end']);
$S = seri_periode($P);
$top = produk_terlaris($P['start'], $P['end'], 10);
$trx = $P['p'] === 'harian' ? get_penjualan($P['start'], $P['end']) : [];
erp_head([
    'base' => '../', 'active' => 'lap-penjualan', 'title' => 'Laporan Penjualan', 'crumbs' => ['Laporan', 'Laporan Penjualan'],
    'desc' => 'Hasil penjualan, periode ' . $P['label'] . ' (' . $P['p'] . ').',
    'actions' => '<button class="btn btn-primary" type="button" onclick="window.print()">' . ico('printer') . 'Cetak / Simpan PDF</button>',
]);
echo periode_bar($P);
$rata = $R['trx_jual'] ? rp($R['penjualan'] / $R['trx_jual']) : rp(0);
?>
<div class="kpis three">
  <?= kpi('Total Penjualan', rp($R['penjualan']), 'Pemasukan dari semua transaksi', 'cart', 'green') ?>
  <?= kpi('Jumlah Transaksi', $R['trx_jual'] . ' transaksi', 'Rata-rata ' . $rata . ' per transaksi', 'receipt', 'blue') ?>
  <?= kpi('Produk Terjual', $R['item_terjual'] . ' item', 'Total porsi/produk laku', 'box', 'amber') ?>
</div>
<div class="card panel" style="margin-bottom:18px">
  <div class="panel-head"><div><h2 class="panel-title">Grafik Penjualan</h2><p class="panel-sub"><?= e($P['chart_title']) ?></p></div></div>
  <?= chart($S['labels'], [['Penjualan', 's-green', $S['penjualan']]]) ?>
</div>
<div class="card panel" style="margin-bottom:18px">
  <div class="panel-head"><h2 class="panel-title">Rekap Penjualan</h2></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Periode</th><th class="num">Penjualan</th></tr></thead>
    <tbody>
<?php foreach ($S['labels'] as $i => $lab): ?>
      <tr><td><?= e($lab) ?></td><td class="num"><?= rp($S['penjualan'][$i]) ?></td></tr>
<?php endforeach; ?>
    </tbody>
    <tfoot><tr><td>Total</td><td class="num"><?= rp(array_sum($S['penjualan'])) ?></td></tr></tfoot>
  </table></div>
</div>
<div class="card panel" style="margin-bottom:18px">
  <div class="panel-head"><h2 class="panel-title">Produk Terlaris</h2><p class="panel-sub">10 produk dengan jumlah terjual terbanyak pada periode ini.</p></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Produk</th><th class="num">Terjual</th><th class="num">Nilai Penjualan</th></tr></thead>
    <tbody>
<?php foreach ($top as $r): ?>
      <tr><td><?= e($r['nama']) ?></td><td class="num"><?= (int)$r['qty'] ?></td><td class="num"><?= rp($r['total']) ?></td></tr>
<?php endforeach; if (!$top) echo empty_row(3); ?>
    </tbody>
  </table></div>
</div>
<?php if ($P['p'] === 'harian'): ?>
<div class="card panel">
  <div class="panel-head"><h2 class="panel-title">Rincian Transaksi Hari Ini</h2></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>No. Transaksi</th><th>Jam</th><th>Produk</th><th>Pembayaran</th><th class="num">Total</th></tr></thead>
    <tbody>
<?php foreach ($trx as $t): ?>
      <tr><td class="code"><?= e($t['no']) ?></td><td><?= e($t['jam']) ?></td>
        <td><?= e(implode(', ', array_map(function ($l) { return $l['nama'] . ' ×' . $l['qty']; }, $t['lines']))) ?></td>
        <td><?= e($t['bayar']) ?></td><td class="num"><?= rp($t['total']) ?></td></tr>
<?php endforeach; if (!$trx) echo empty_row(5, 'Belum ada transaksi pada tanggal ini.'); ?>
    </tbody>
    <tfoot><tr><td colspan="4">Total</td><td class="num"><?= rp($R['penjualan']) ?></td></tr></tfoot>
  </table></div>
</div>
<?php endif; ?>
<?php erp_foot('../'); ?>
