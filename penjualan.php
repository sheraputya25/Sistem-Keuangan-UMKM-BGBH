<?php
require __DIR__ . '/includes/layout.php';
erp_head([
    'base' => '', 'active' => 'penjualan', 'title' => 'Penjualan', 'crumbs' => ['Transaksi', 'Penjualan'],
    'desc' => 'Setiap baris adalah satu transaksi pelanggan. Klik "Detail" untuk melihat produk yang dibeli.',
    'actions' => '<a class="btn btn-primary" href="penjualan-baru.php">' . ico('plus') . 'Transaksi Baru</a>',
]);
$PENJUALAN = get_penjualan();
$total = array_sum(array_column($PENJUALAN, 'total'));
$metodeTone = ['Tunai' => 'green', 'QRIS' => 'blue', 'Transfer' => 'amber'];
?>
<div class="card panel">
  <div class="toolbar">
    <div class="search"><?= ico('search') ?><input data-filter placeholder="Cari no. transaksi atau nama produk…" aria-label="Cari transaksi"></div>
    <label class="lab" for="f-tgl">Dari tanggal</label><input id="f-tgl" class="input" type="date" data-filter-date>
    <span class="count" data-count></span>
  </div>
  <div class="table-wrap"><table class="table" style="min-width:760px">
    <thead><tr><th>No. Transaksi</th><th>Waktu</th><th>Produk dibeli</th><th class="num">Item</th><th>Pembayaran</th><th class="num">Total</th><th class="num">Aksi</th></tr></thead>
    <tbody>
<?php foreach ($PENJUALAN as $t):
    $names = array_map(function ($l) { return $l['nama'] . ' ×' . $l['qty']; }, $t['lines']);
    $first = array_slice($names, 0, 2); $more = count($names) - 2; ?>
      <tr data-filter-row data-date="<?= $t['tgl'] ?>" data-open="0">
        <td class="code"><?= e($t['no']) ?></td>
        <td><?= tgl($t['tgl']) ?><br><small style="color:var(--muted)"><?= e($t['jam']) ?></small></td>
        <td class="items-sum"><b><?= e(implode(', ', $first)) ?></b><?= $more > 0 ? ' dan ' . $more . ' produk lain' : '' ?><span hidden><?= e(implode(' ', $names)) ?></span></td>
        <td class="num"><?= $t['qty'] ?></td>
        <td><?= badge($t['bayar'], $metodeTone[$t['bayar']] ?? 'gray') ?></td>
        <td class="num strong"><?= rp($t['total']) ?></td>
        <td class="actions">
          <button class="action txt" type="button" data-toggle-detail aria-expanded="false">Detail <?= ico('arrow') ?></button>
          <button class="action danger" type="button" data-delete data-jenis="penjualan" data-id="<?= $t['id'] ?>" data-label="transaksi <?= e($t['no']) ?>" title="Hapus transaksi" aria-label="Hapus transaksi <?= e($t['no']) ?>"><?= ico('trash') ?></button>
        </td>
      </tr>
      <tr class="detail-row" hidden><td colspan="7"><div class="detail-box">
        <table class="table"><thead><tr><th>Produk</th><th class="num">Harga</th><th class="num">Qty</th><th class="num">Subtotal</th></tr></thead><tbody>
<?php foreach ($t['lines'] as $l): ?>
          <tr><td><?= e($l['nama']) ?></td><td class="num"><?= rp($l['harga']) ?></td><td class="num"><?= $l['qty'] ?></td><td class="num"><?= rp($l['sub']) ?></td></tr>
<?php endforeach; ?>
        </tbody><tfoot><tr><td colspan="3">Total transaksi</td><td class="num"><?= rp($t['total']) ?></td></tr></tfoot></table>
      </div></td></tr>
<?php endforeach; ?>
      <tr class="empty" data-empty hidden><td colspan="7">Belum ada transaksi, atau tidak ada yang cocok dengan filter.</td></tr>
    </tbody>
  </table></div>
  <div class="total-bar"><span>Total penjualan pada daftar ini</span><strong><?= rp($total) ?></strong></div>
</div>
<?php erp_foot(''); ?>
