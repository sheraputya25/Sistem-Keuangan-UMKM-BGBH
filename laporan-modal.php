<?php
require __DIR__ . '/../includes/layout.php';
$P = periode_from_get('bulanan');
$R = ringkasan($P['start'], $P['end']);
$rows = get_modal($P['start'], $P['end']);
erp_head([
    'base' => '../', 'active' => 'lap-modal', 'title' => 'Laporan Modal', 'crumbs' => ['Laporan', 'Laporan Modal'],
    'desc' => 'Modal yang masuk, periode ' . $P['label'] . ' (' . $P['p'] . ').',
    'actions' => '<button class="btn btn-primary" type="button" onclick="window.print()">' . ico('printer') . 'Cetak / Simpan PDF</button>',
]);
echo periode_bar($P);
?>
<div class="kpis three">
  <?= kpi('Total Modal', rp($R['modal_total']), 'Akumulasi sampai akhir periode', 'wallet', 'blue') ?>
  <?= kpi('Modal Masuk Periode Ini', rp($R['modal_periode']), $R['modal_n'] . ' pencatatan', 'plus', 'green') ?>
  <?= kpi('Laba Bersih Periode Ini', rp($R['laba']), 'Penjualan − Pengeluaran', 'coins', 'amber') ?>
</div>
<div class="card panel">
  <div class="panel-head"><h2 class="panel-title">Rincian Modal</h2></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th class="num">Jumlah</th></tr></thead>
    <tbody>
<?php foreach ($rows as $r): ?>
      <tr><td><?= tgl($r['tgl']) ?></td><td><?= $r['jenis'] === 'awal' ? 'Modal Awal' : 'Tambahan Modal' ?></td><td><?= e($r['ket']) ?></td><td class="num"><?= rp($r['jumlah']) ?></td></tr>
<?php endforeach; if (!$rows) echo empty_row(4); ?>
    </tbody>
    <tfoot><tr><td colspan="3">Modal masuk pada periode ini</td><td class="num"><?= rp($R['modal_periode']) ?></td></tr></tfoot>
  </table></div>
</div>
<?php erp_foot('../'); ?>
