<?php
require __DIR__ . '/../includes/layout.php';
erp_head([
    'base' => '../', 'active' => 'pengeluaran', 'title' => 'Pengeluaran', 'crumbs' => ['Transaksi', 'Pengeluaran'],
    'desc' => 'Riwayat belanja bahan dan biaya operasional usaha BGBH.',
    'actions' => '<a class="btn btn-primary" href="tambah-pengeluaran.php">' . ico('plus') . 'Tambah Pengeluaran</a>',
]);
$PENGELUARAN = get_pengeluaran();
$total = array_sum(array_column($PENGELUARAN, 'jumlah'));
$tone = ['Bahan Baku' => 'amber', 'Kemasan' => 'blue', 'Operasional' => 'gray', 'Transportasi' => 'green', 'Lainnya' => 'gray'];
?>
<div class="card panel">
  <div class="toolbar">
    <div class="search"><?= ico('search') ?><input data-filter placeholder="Cari keterangan…" aria-label="Cari pengeluaran"></div>
    <select data-filter-cat aria-label="Filter kategori"><option value="">Semua kategori</option>
<?php foreach (KATEGORI_KELUAR as $k): ?><option><?= e($k) ?></option><?php endforeach; ?>
    </select>
    <span class="count" data-count></span>
  </div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>No. Dokumen</th><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th class="num">Jumlah</th><th class="num">Aksi</th></tr></thead>
    <tbody>
<?php foreach ($PENGELUARAN as $r): ?>
      <tr data-filter-row data-cat="<?= e($r['kategori']) ?>" data-date="<?= $r['tgl'] ?>">
        <td class="code"><?= e($r['no']) ?></td><td><?= tgl($r['tgl']) ?></td><td><?= badge($r['kategori'], $tone[$r['kategori']] ?? 'gray') ?></td>
        <td class="strong"><?= e($r['ket']) ?></td><td class="num"><?= rp($r['jumlah']) ?></td><?= row_actions($r['no'], 'pengeluaran', $r['id']) ?>
      </tr>
<?php endforeach; ?>
      <tr class="empty" data-empty hidden><td colspan="6">Belum ada pengeluaran, atau tidak ada yang cocok dengan filter.</td></tr>
    </tbody>
  </table></div>
  <div class="total-bar"><span>Total pengeluaran pada daftar ini</span><strong><?= rp($total) ?></strong></div>
</div>
<?php erp_foot('../'); ?>
