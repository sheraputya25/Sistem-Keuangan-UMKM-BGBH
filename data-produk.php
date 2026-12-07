<?php
require __DIR__ . '/includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['aksi']) && $_POST['aksi'] === 'urutkan') {
        header('Content-Type: application/json; charset=utf-8');
        $ids = json_decode(isset($_POST['urutan']) ? $_POST['urutan'] : '', true);
        $ok = is_array($ids) && urutkan_produk($ids);
        if (!$ok) http_response_code(400);
        echo json_encode(['ok' => $ok, 'msg' => $ok ? '' : 'Urutan produk tidak valid.']);
        exit;
    }

    $editMode = isset($_POST['id']) && $_POST['id'] !== '';
    $id = $editMode ? int_in($_POST['id']) : 0;
    $nama = trim(isset($_POST['nama']) ? $_POST['nama'] : '');
    $kat = isset($_POST['kategori']) ? $_POST['kategori'] : '';
    $harga = int_in(isset($_POST['harga']) ? $_POST['harga'] : 0);
    $produkAda = !$editMode || ($id > 0 && (bool)dbq('SELECT id FROM produk WHERE id = ?', [$id])->fetch());
    if ($produkAda && $nama !== '' && in_array($kat, ['Makanan', 'Minuman'], true) && $harga > 0) {
        $gambar = null;
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['gambar'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                flash($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE
                    ? 'Ukuran foto melebihi batas upload server.'
                    : 'Foto gagal diunggah. Silakan coba lagi.');
                header('Location: data-produk.php'); exit;
            }
            if ($file['size'] > 5 * 1024 * 1024) {
                flash('Ukuran foto maksimal 5 MB.');
                header('Location: data-produk.php'); exit;
            }

            $jenisGambar = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $infoGambar = getimagesize($file['tmp_name']);
            if (!isset($jenisGambar[$mime]) || $infoGambar === false || $infoGambar['mime'] !== $mime) {
                flash('Format foto harus JPG, PNG, atau WebP yang valid.');
                header('Location: data-produk.php'); exit;
            }

            $folderGambar = __DIR__ . '/uploads/produk';
            if (!is_dir($folderGambar) && !mkdir($folderGambar, 0755, true) && !is_dir($folderGambar)) {
                flash('Folder penyimpanan foto tidak dapat dibuat.');
                header('Location: data-produk.php'); exit;
            }
            $namaFile = bin2hex(random_bytes(16)) . '.' . $jenisGambar[$mime];
            if (!move_uploaded_file($file['tmp_name'], $folderGambar . '/' . $namaFile)) {
                flash('Foto gagal disimpan. Periksa izin folder aplikasi.');
                header('Location: data-produk.php'); exit;
            }
            $gambar = 'uploads/produk/' . $namaFile;
        }

        if ($editMode) {
            ubah_produk($id, $nama, $kat, $harga, $gambar);
            flash('Produk "' . $nama . '" berhasil diperbarui.');
        } else {
            simpan_produk($nama, $kat, $harga, $gambar);
            flash('Produk "' . $nama . '" tersimpan.');
        }
    } else {
        flash($produkAda ? 'Data produk belum lengkap.' : 'Produk yang akan diedit tidak ditemukan.');
    }
    header('Location: data-produk.php'); exit;
}
erp_head([
    'base' => '', 'active' => 'produk', 'title' => 'Data Produk', 'crumbs' => ['Master Data', 'Data Produk'],
    'desc' => 'Geser baris produk untuk mengatur urutan menu. Urutan ini juga dipakai di halaman kasir.',
    'actions' => '<button class="btn btn-primary" type="button" data-open-dialog="dlg-produk">' . ico('plus') . 'Tambah Produk</button>',
]);
$PRODUK = get_produk();
?>
<div class="card panel">
  <div class="toolbar">
    <div class="search"><?= ico('search') ?><input data-filter placeholder="Cari nama atau kode produk…" aria-label="Cari produk"></div>
    <select data-filter-cat aria-label="Filter kategori"><option value="">Semua kategori</option><option>Makanan</option><option>Minuman</option></select>
    <span class="count" data-count></span>
  </div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Geser</th><th>Kode</th><th>Produk</th><th>Kategori</th><th class="num">Harga</th><th>Status</th><th class="num">Aksi</th></tr></thead>
    <tbody data-product-sort>
<?php foreach ($PRODUK as $p): ?>
      <tr data-filter-row data-cat="<?= e($p['kategori']) ?>" data-product-id="<?= (int)$p['id'] ?>">
        <td><span class="drag-handle" draggable="true" title="Tarik untuk mengubah urutan" aria-label="Geser <?= e($p['nama']) ?>">&#x2807;</span></td>
        <td class="code"><?= e($p['kode']) ?></td>
        <td><div class="product-cell"><img class="product-img" src="<?= e($p['gambar'] ?: 'logo bgbh.jpeg') ?>" alt="" loading="lazy"><span class="strong"><?= e($p['nama']) ?></span></div></td>
        <td><?= badge($p['kategori'], $p['kategori'] === 'Makanan' ? 'amber' : 'blue') ?></td>
        <td class="num"><?= rp($p['harga']) ?></td>
        <td><?= badge('Aktif', 'green') ?></td>
        <?= row_actions($p['nama'], 'produk', $p['id'], $p) ?>
      </tr>
<?php endforeach; ?>
      <tr class="empty" data-empty hidden><td colspan="7">Belum ada produk, atau tidak ditemukan. Coba kata kunci lain.</td></tr>
    </tbody>
  </table></div>
</div>

<dialog id="dlg-produk">
  <form method="post" enctype="multipart/form-data">
    <div class="dlg-head"><h3 data-product-dialog-title>Tambah Produk</h3><button class="dlg-x" type="button" data-close-dialog aria-label="Tutup"><?= ico('x') ?></button></div>
    <div class="dlg-body">
      <input type="hidden" name="id" value="">
      <div class="field"><label>Nama produk <span class="required">*</span></label><input class="input" name="nama" required maxlength="150" placeholder="Contoh: Bebek Goreng Bumbu Hitam"></div>
      <div class="form-grid">
        <div class="field"><label>Kategori <span class="required">*</span></label><select name="kategori" required><option value="">Pilih…</option><option>Makanan</option><option>Minuman</option></select></div>
        <div class="field"><label>Harga jual <span class="required">*</span></label><div class="money"><span>Rp</span><input class="input" name="harga" data-money inputmode="numeric" required placeholder="20.000"></div></div>
      </div>
      <div class="field product-photo-field">
        <label for="gambar-produk">Foto produk</label>
        <input class="input" id="gambar-produk" name="gambar" type="file" accept="image/jpeg,image/png,image/webp">
        <p class="hint">Opsional. JPG, PNG, atau WebP; ukuran maksimal 5 MB.</p>
        <img class="product-photo-preview" id="preview-gambar-produk" alt="Pratinjau foto produk" hidden>
      </div>
    </div>
    <div class="dlg-foot"><button class="btn btn-light" type="button" data-close-dialog>Batal</button><button class="btn btn-primary" type="submit" data-product-submit>Simpan Produk</button></div>
  </form>
</dialog>
<?php erp_foot(''); ?>
