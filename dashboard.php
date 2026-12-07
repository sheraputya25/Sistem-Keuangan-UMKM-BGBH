<?php
require __DIR__ . '/includes/layout.php';
$P = periode_from_get('bulanan');
$R = ringkasan($P['start'], $P['end']);
$S = seri_periode($P);
$T = terbaru(8);
erp_head([
    'base' => '', 'active' => 'dashboard', 'title' => 'Dashboard', 'crumbs' => ['Dashboard'],
    'desc' => 'Ringkasan keuangan usaha BGBH, periode ' . $P['label'] . '.',
]);
echo periode_bar($P);
$margin = $R['penjualan'] ? round($R['laba'] / $R['penjualan'] * 100, 1) : 0;
?>
<div class="kpis">
  <?= kpi('Total Modal', rp($R['modal_total']), 'Akumulasi sampai akhir periode', 'wallet', 'blue') ?>
  <?= kpi('Total Penjualan', rp($R['penjualan']), $R['trx_jual'] . ' transaksi', 'cart', 'green') ?>
  <?= kpi('Total Pengeluaran', rp($R['pengeluaran']), $R['trx_keluar'] . ' catatan', 'receipt', 'red') ?>
  <?= kpi('Laba Bersih', rp($R['laba']), 'Penjualan − Pengeluaran · margin ' . str_replace('.', ',', $margin) . '%', 'coins', 'amber') ?>
</div>

<div class="card panel" style="margin-bottom:18px">
  <div class="panel-head"><div><h2 class="panel-title">Aksi Cepat</h2><p class="panel-sub">Pintasan untuk pekerjaan yang paling sering dilakukan.</p></div></div>
  <div class="quick">
    <a href="penjualan-baru.php"><span class="q-ico"><?= ico('cart') ?></span><span>Transaksi Baru<small>Catat pembelian pelanggan</small></span></a>
    <a href="pengeluaran/tambah-pengeluaran.php"><span class="q-ico"><?= ico('receipt') ?></span><span>Catat Pengeluaran<small>Belanja &amp; biaya</small></span></a>
    <a href="modal/tambah-modal.php"><span class="q-ico"><?= ico('wallet') ?></span><span>Tambah Modal<small>Dana masuk usaha</small></span></a>
    <a href="laporan/laporan-laba-bersih.php"><span class="q-ico"><?= ico('chart') ?></span><span>Lihat Laba Bersih<small>Hasil usaha</small></span></a>
  </div>
</div>

<div class="grid-2">
  <div class="card panel">
    <div class="panel-head"><div><h2 class="panel-title">Penjualan vs Pengeluaran</h2><p class="panel-sub"><?= e($P['chart_title']) ?></p></div></div>
    <?= chart($S['labels'], [['Penjualan', 's-green', $S['penjualan']], ['Pengeluaran', 's-red', $S['pengeluaran']]]) ?>
  </div>
  <div class="card panel">
    <div class="panel-head"><div><h2 class="panel-title">Transaksi Terbaru</h2><p class="panel-sub">Catatan terakhir dari semua modul.</p></div></div>
    <div class="table-wrap"><table class="table" style="min-width:0">
      <thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th class="num">Jumlah</th></tr></thead>
      <tbody>
<?php foreach ($T as $t):
    $tone = ['Penjualan' => 'green', 'Pengeluaran' => 'red', 'Modal' => 'blue'][$t['jenis']]; ?>
        <tr><td><?= tgl($t['tanggal']) ?></td><td><?= badge($t['jenis'], $tone) ?></td><td><?= e($t['ket']) ?></td><td class="num"><?= rp($t['jumlah']) ?></td></tr>
<?php endforeach; if (!$T) echo empty_row(4, 'Belum ada transaksi. Mulai dari Modal Usaha atau Transaksi Baru.'); ?>
      </tbody>
    </table></div>
  </div>
</div>

<div class="card panel" style="margin-top:18px">
  <div class="panel-head"><div><h2 class="panel-title">Alur Kerja Sistem</h2><p class="panel-sub">Urutan penggunaan yang disarankan, dari persiapan sampai laporan.</p></div></div>
  <div class="flow">
    <a href="modal/riwayat-modal.php"><strong>Modal</strong><span>Catat dana awal usaha</span></a>
    <a href="data-produk.php"><strong>Produk</strong><span>Siapkan menu &amp; harga</span></a>
    <a href="penjualan.php"><strong>Penjualan</strong><span>Catat transaksi harian</span></a>
    <a href="pengeluaran/riwayat-pengeluaran.php"><strong>Pengeluaran</strong><span>Catat belanja &amp; biaya</span></a>
    <a href="laporan/laporan-laba-bersih.php"><strong>Laporan</strong><span>Pantau laba &amp; rugi</span></a>
  </div>
</div>
<?php erp_foot(''); ?>
