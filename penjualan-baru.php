<?php
require __DIR__ . '/includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $items = json_decode(isset($_POST['items']) ? $_POST['items'] : '[]', true);
    $tgl = isset($_POST['tanggal']) ? $_POST['tanggal'] : '';
    $met = isset($_POST['metode']) && in_array($_POST['metode'], METODE_BAYAR, true) ? $_POST['metode'] : 'Tunai';
    $hasil = (is_array($items) && valid_date($tgl)) ? simpan_penjualan($tgl, $met, $items) : null;
    if ($hasil) {
        flash('Transaksi ' . nomor('PJ', $hasil[0]) . ' tersimpan. Total ' . rp($hasil[1]));
        header('Location: penjualan.php');
    } else {
        flash('Transaksi gagal disimpan. Pilih produk dan periksa tanggal.');
        header('Location: penjualan-baru.php');
    }
    exit;
}
$PRODUK = get_produk();
erp_head([
    'base' => '', 'active' => 'penjualan', 'title' => 'Transaksi Baru', 'crumbs' => ['Transaksi', 'Penjualan', 'Transaksi Baru'],
    'desc' => 'Ketuk produk yang dibeli pelanggan, atur jumlahnya di keranjang, lalu simpan.',
    'actions' => '<a class="btn btn-light" href="penjualan.php">Kembali ke daftar</a>',
]);
?>
<div class="kasir" id="kasir">
  <div class="card panel">
    <div class="toolbar" style="margin-bottom:0">
      <div class="search"><?= ico('search') ?><input id="p-search" placeholder="Cari produk…" aria-label="Cari produk" autocomplete="off"></div>
      <div class="pill-row"><button type="button" class="pill on" data-cat="">Semua</button><button type="button" class="pill" data-cat="Makanan">Makanan</button><button type="button" class="pill" data-cat="Minuman">Minuman</button></div>
    </div>
    <div class="tiles">
<?php foreach ($PRODUK as $p): ?>
      <button type="button" class="tile" data-kode="<?= e($p['kode']) ?>" data-cat="<?= e($p['kategori']) ?>" data-nama="<?= e(strtolower($p['nama'])) ?>">
        <span class="tile-qty"></span>
        <img src="<?= e($p['gambar'] ?: 'logo bgbh.jpeg') ?>" alt="" loading="lazy">
        <span class="tile-body"><span class="tile-name"><?= e($p['nama']) ?></span><span class="tile-price"><?= rp($p['harga']) ?></span></span>
      </button>
<?php endforeach; ?>
    </div>
    <p class="cart-empty" id="tile-empty"<?= $PRODUK ? ' hidden' : '' ?>><?= $PRODUK ? 'Produk tidak ditemukan.' : 'Belum ada produk. Tambahkan dulu di menu Data Produk.' ?></p>
  </div>

  <form class="card cart" id="form-jual" method="post">
    <input type="hidden" name="items" id="items-json">
    <span id="keranjang"></span>
    <div class="cart-head"><div><h2>Keranjang</h2><small id="cart-count">0 item</small></div><span class="code" style="font-family:ui-monospace,monospace;color:var(--muted)">Nomor otomatis</span></div>
    <div class="cart-meta">
      <div class="field"><label for="tgl">Tanggal</label><input id="tgl" name="tanggal" class="input" type="date" value="<?= date('Y-m-d') ?>" required></div>
      <div class="field"><label for="metode">Pembayaran</label><select id="metode" name="metode"><option>Tunai</option><option>QRIS</option><option>Transfer</option></select></div>
    </div>
    <ul class="cart-items" id="cart-list"></ul>
    <div class="cart-empty" id="cart-empty"><?= ico('cart') ?><div>Belum ada produk.<br>Ketuk produk di sebelah kiri untuk menambah.</div></div>
    <div class="cart-foot">
      <div class="sum-line big"><span>Total</span><strong id="cart-total">Rp 0</strong></div>
      <div id="pay-cash">
        <div class="field"><label for="uang">Uang diterima</label><div class="money"><span>Rp</span><input id="uang" class="input" data-money inputmode="numeric" placeholder="0" autocomplete="off"></div></div>
        <div class="sum-line"><span>Kembalian</span><strong id="kembalian">Rp 0</strong></div>
        <div class="short-note" id="kurang"></div>
      </div>
      <div class="cart-btns"><button type="button" class="btn btn-light" id="btn-kosong">Kosongkan</button><button type="submit" class="btn btn-primary" id="btn-simpan" disabled><?= ico('check') ?>Simpan Transaksi</button></div>
    </div>
  </form>
</div>
<a class="cart-fab" href="#keranjang"><span id="cart-fab-text">Keranjang kosong</span><span>Lihat ›</span></a>
<script>window.PRODUK = <?= json_encode(array_map(function ($p) { return ['kode' => $p['kode'], 'nama' => $p['nama'], 'harga' => (int)$p['harga']]; }, $PRODUK), JSON_UNESCAPED_UNICODE) ?>;</script>
<?php erp_foot(''); ?>
