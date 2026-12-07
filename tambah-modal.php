<?php
require __DIR__ . '/../includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl = isset($_POST['tanggal']) ? $_POST['tanggal'] : '';
    $jenis = isset($_POST['jenis']) && $_POST['jenis'] === 'awal' ? 'awal' : 'tambahan';
    $jml = int_in(isset($_POST['jumlah']) ? $_POST['jumlah'] : 0);
    $ket = trim(isset($_POST['keterangan']) ? $_POST['keterangan'] : '');
    if (valid_date($tgl) && $jml > 0 && $ket !== '') {
        dbq('INSERT INTO modal (tanggal, jenis, keterangan, jumlah) VALUES (?,?,?,?)', [$tgl, $jenis, mb_substr($ket, 0, 255), $jml]);
        flash('Modal ' . rp($jml) . ' tersimpan.');
        header('Location: riwayat-modal.php'); exit;
    }
    flash('Data belum lengkap, periksa kembali isian.');
    header('Location: tambah-modal.php'); exit;
}
erp_head([
    'base' => '../', 'active' => 'modal', 'title' => 'Tambah Modal', 'crumbs' => ['Transaksi', 'Modal Usaha', 'Tambah Modal'],
    'desc' => 'Catat dana yang masuk untuk menjalankan usaha.',
]);
$ada = (int)dbq('SELECT COUNT(*) FROM modal')->fetchColumn();
?>
<div class="callout"><?= ico('info') ?><span>Kolom bertanda <b class="required">*</b> wajib diisi. Setelah disimpan, data muncul di riwayat modal dan masuk ke Laporan Modal.</span></div>
<form class="card form-card" method="post">
  <div class="form-sec">
    <h3>Informasi Modal</h3><p class="hint-top">Isi tanggal, jenis, dan jumlah dana yang diterima.</p>
    <div class="form-grid">
      <div class="field"><label for="tgl">Tanggal <span class="required">*</span></label><input id="tgl" name="tanggal" class="input" type="date" required value="<?= date('Y-m-d') ?>"></div>
      <div class="field"><label for="jenis">Jenis <span class="required">*</span></label>
        <select id="jenis" name="jenis"><option value="awal"<?= $ada ? '' : ' selected' ?>>Modal Awal</option><option value="tambahan"<?= $ada ? ' selected' : '' ?>>Tambahan Modal</option></select></div>
    </div>
    <div class="field" style="margin-top:16px"><label for="jml">Jumlah <span class="required">*</span></label><div class="money"><span>Rp</span><input id="jml" name="jumlah" class="input" data-money inputmode="numeric" required placeholder="1.000.000"></div><div class="hint">Ketik angka saja, titik ribuan otomatis.</div></div>
    <div class="field" style="margin-top:16px"><label for="ket">Keterangan <span class="required">*</span></label><textarea id="ket" name="keterangan" class="textarea" required maxlength="255" placeholder="Contoh: Modal awal usaha"></textarea></div>
  </div>
  <div class="form-actions"><a class="btn btn-light" href="riwayat-modal.php">Batal</a><button class="btn btn-primary" type="submit"><?= ico('check') ?>Simpan Modal</button></div>
</form>
<?php erp_foot('../'); ?>
