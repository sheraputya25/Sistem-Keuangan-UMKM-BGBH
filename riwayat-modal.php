<?php
require __DIR__ . '/../includes/layout.php';
erp_head([
    'base' => '../', 'active' => 'modal', 'title' => 'Modal Usaha', 'crumbs' => ['Transaksi', 'Modal Usaha'],
    'desc' => 'Riwayat dana yang masuk sebagai modal usaha BGBH.',
    'actions' => '<a class="btn btn-primary" href="tambah-modal.php">' . ico('plus') . 'Tambah Modal</a>',
]);
$MODAL = get_modal();
$total = array_sum(array_column($MODAL, 'jumlah'));
?>
<div class="card panel">
  <div class="toolbar">
    <div class="search"><?= ico('search') ?><input data-filter placeholder="Cari keterangan…" aria-label="Cari modal"></div>
    <label class="lab" for="f-tgl">Dari tanggal</label><input id="f-tgl" class="input" type="date" data-filter-date>
    <span class="count" data-count></span>
  </div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>No. Dokumen</th><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th class="num">Jumlah</th><th class="num">Aksi</th></tr></thead>
    <tbody>
<?php foreach ($MODAL as $r): ?>
      <tr data-filter-row data-date="<?= $r['tgl'] ?>">
        <td class="code"><?= e($r['no']) ?></td><td><?= tgl($r['tgl']) ?></td><td><?= $r['jenis'] === 'awal' ? 'Modal Awal' : 'Tambahan Modal' ?></td><td class="strong"><?= e($r['ket']) ?></td>
        <td class="num"><?= rp($r['jumlah']) ?></td><?= row_actions($r['no'], 'modal', $r['id']) ?>
      </tr>
<?php endforeach; ?>
      <tr class="empty" data-empty hidden><td colspan="6">Belum ada data modal, atau tidak ada yang cocok dengan filter.</td></tr>
    </tbody>
  </table></div>
  <div class="total-bar"><span>Total modal</span><strong><?= rp($total) ?></strong></div>
</div>
<?php erp_foot('../'); ?>
