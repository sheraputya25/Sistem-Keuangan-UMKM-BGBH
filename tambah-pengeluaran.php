<?php
require __DIR__ . '/../includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl = isset($_POST['tanggal']) ? $_POST['tanggal'] : '';
    $kat = isset($_POST['kategori']) ? $_POST['kategori'] : '';
    $jml = int_in(isset($_POST['jumlah']) ? $_POST['jumlah'] : 0);
    $ket = trim(isset($_POST['keterangan']) ? $_POST['keterangan'] : '');
    if (valid_date($tgl) && in_array($kat, KATEGORI_KELUAR, true) && $jml > 0 && $ket !== '') {
        dbq('INSERT INTO pengeluaran (tanggal, kategori, keterangan, jumlah) VALUES (?,?,?,?)', [$tgl, $kat, mb_substr($ket, 0, 255), $jml]);
        flash('Pengeluaran ' . rp($jml) . ' tersimpan.');
        header('Location: riwayat-pengeluaran.php'); exit;
    }
    flash('Data belum lengkap, periksa kembali isian.');
    header('Location: tambah-pengeluaran.php'); exit;
}
erp_head([
    'base' => '../', 'active' => 'pengeluaran', 'title' => 'Tambah Pengeluaran', 'crumbs' => ['Transaksi', 'Pengeluaran', 'Tambah Pengeluaran'],
    'desc' => 'Catat belanja bahan, kemasan, atau biaya lain yang keluar dari usaha.',
]);
?>
<div class="callout"><?= ico('info') ?><span>Kolom bertanda <b class="required">*</b> wajib diisi. Pilih kategori yang sesuai agar laporan pengeluaran mudah dibaca.</span></div>
<form class="card form-card" method="post">
  <div class="form-sec">
    <h3>Informasi Pengeluaran</h3><p class="hint-top">Kapan, untuk apa, dan berapa uang yang keluar.</p>
    <div class="form-grid">
      <div class="field"><label for="tgl">Tanggal <span class="required">*</span></label><input id="tgl" name="tanggal" class="input" type="date" required value="<?= date('Y-m-d') ?>"></div>
      <div class="field"><label for="kat">Kategori <span class="required">*</span></label>
        <select id="kat" name="kategori" required><option value="">Pilih kategori</option>
<?php foreach (KATEGORI_KELUAR as $k): ?><option><?= e($k) ?></option><?php endforeach; ?>
        </select></div>
    </div>
    <div class="field" style="margin-top:16px"><label for="jml">Jumlah <span class="required">*</span></label><div class="money"><span>Rp</span><input id="jml" name="jumlah" class="input" data-money inputmode="numeric" required placeholder="500.000"></div></div>
    <div class="field" style="margin-top:16px"><label for="ket">Keterangan <span class="required">*</span></label><textarea id="ket" name="keterangan" class="textarea" required maxlength="255" placeholder="Contoh: Pembelian bebek 10 ekor"></textarea></div>
  </div>
  <div class="form-actions"><a class="btn btn-light" href="riwayat-pengeluaran.php">Batal</a><button class="btn btn-primary" type="submit"><?= ico('check') ?>Simpan Pengeluaran</button></div>
</form>
<?php erp_foot('../'); ?>
