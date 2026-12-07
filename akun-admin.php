<?php
require __DIR__ . '/includes/layout.php';

$account = dbq('SELECT nama, password_hash, foto FROM admin_account WHERE id = 1')->fetch();
if (!$account) {
    http_response_code(500);
    die('Data akun admin tidak ditemukan.');
}

if (empty($_SESSION['bgbh_admin_csrf'])) {
    $_SESSION['bgbh_admin_csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!hash_equals($_SESSION['bgbh_admin_csrf'], $token)) {
        flash('Sesi formulir tidak valid. Silakan coba kembali.');
        header('Location: akun-admin.php');
        exit;
    }

    $nama = isset($_POST['nama']) && is_string($_POST['nama']) ? trim($_POST['nama']) : '';
    $newPassword = isset($_POST['password_baru']) && is_string($_POST['password_baru']) ? $_POST['password_baru'] : '';
    $confirmPassword = isset($_POST['konfirmasi_password']) && is_string($_POST['konfirmasi_password']) ? $_POST['konfirmasi_password'] : '';
    $currentPassword = isset($_POST['password_lama']) && is_string($_POST['password_lama']) ? $_POST['password_lama'] : '';
    $passwordChanged = $newPassword !== '' || $confirmPassword !== '' || $currentPassword !== '';
    $validNameEncoding = preg_match_all('/./us', $nama, $nameCharacters);
    $nameLength = function_exists('mb_strlen') ? mb_strlen($nama, 'UTF-8') : $validNameEncoding;

    if ($nama === '' || $validNameEncoding === false || $nameLength > 80) {
        flash('Nama admin wajib diisi dan maksimal 80 karakter.');
        header('Location: akun-admin.php');
        exit;
    }
    if ($passwordChanged && !password_verify($currentPassword, $account['password_hash'])) {
        flash('Password lama tidak sesuai.');
        header('Location: akun-admin.php');
        exit;
    }
    if ($passwordChanged && (strlen($newPassword) < 8 || strlen($newPassword) > 72 || $newPassword !== $confirmPassword)) {
        flash('Password baru harus 8–72 karakter dan sama dengan konfirmasinya.');
        header('Location: akun-admin.php');
        exit;
    }

    $foto = $account['foto'];
    $hapusFoto = isset($_POST['hapus_foto']) && $_POST['hapus_foto'] === '1';
    $file = isset($_FILES['foto']) ? $_FILES['foto'] : null;
    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            flash($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE
                ? 'Ukuran foto melebihi batas upload server.'
                : 'Foto gagal diunggah. Silakan coba lagi.');
            header('Location: akun-admin.php');
            exit;
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            flash('Ukuran foto maksimal 5 MB.');
            header('Location: akun-admin.php');
            exit;
        }

        $jenisGambar = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $infoGambar = getimagesize($file['tmp_name']);
        if (!isset($jenisGambar[$mime]) || $infoGambar === false || $infoGambar['mime'] !== $mime) {
            flash('Format foto harus JPG, PNG, atau WebP yang valid.');
            header('Location: akun-admin.php');
            exit;
        }

        $folderFoto = __DIR__ . '/uploads/admin';
        if (!is_dir($folderFoto) && !mkdir($folderFoto, 0755, true) && !is_dir($folderFoto)) {
            flash('Folder penyimpanan foto tidak dapat dibuat.');
            header('Location: akun-admin.php');
            exit;
        }
        $namaFile = bin2hex(random_bytes(16)) . '.' . $jenisGambar[$mime];
        if (!move_uploaded_file($file['tmp_name'], $folderFoto . '/' . $namaFile)) {
            flash('Foto gagal disimpan. Periksa izin folder aplikasi.');
            header('Location: akun-admin.php');
            exit;
        }
        $foto = 'uploads/admin/' . $namaFile;
    } elseif ($hapusFoto) {
        $foto = null;
    }

    if ($passwordChanged) {
        dbq('UPDATE admin_account SET nama = ?, foto = ?, password_hash = ? WHERE id = 1', [
            $nama,
            $foto,
            password_hash($newPassword, PASSWORD_DEFAULT),
        ]);
    } else {
        dbq('UPDATE admin_account SET nama = ?, foto = ? WHERE id = 1', [$nama, $foto]);
    }

    if ($account['foto'] && $account['foto'] !== $foto
        && strpos($account['foto'], 'uploads/admin/') === 0
        && basename($account['foto']) === substr($account['foto'], strlen('uploads/admin/'))) {
        $fotoLama = __DIR__ . '/' . $account['foto'];
        if (is_file($fotoLama)) {
            unlink($fotoLama);
        }
    }

    $_SESSION['bgbh_admin_name'] = $nama;
    $_SESSION['bgbh_admin_photo'] = $foto ?: '';
    if ($passwordChanged) {
        session_regenerate_id(true);
    }
    $_SESSION['bgbh_admin_csrf'] = bin2hex(random_bytes(32));
    flash('Profil admin berhasil diperbarui.');
    header('Location: akun-admin.php');
    exit;
}

$namaAdmin = $account['nama'];
$fotoAdmin = $account['foto'] ?: '';
erp_head([
    'base' => '',
    'active' => 'akun-admin',
    'title' => 'Profil Admin',
    'crumbs' => ['Akun', 'Profil Admin'],
    'desc' => 'Lihat dan perbarui informasi akun, keamanan login, serta foto profil admin.',
]);
?>
<div class="account-layout">
  <section class="card account-card">
    <div class="account-banner">
      <div class="account-avatar"><?= admin_avatar($namaAdmin, $fotoAdmin, '', 'account-avatar-image') ?></div>
      <div>
        <span class="account-eyebrow">Akun Administrator</span>
        <h2><?= e($namaAdmin) ?></h2>
        <p>Kelola informasi profil dan keamanan akun BGBH.</p>
      </div>
    </div>

    <form method="post" enctype="multipart/form-data" class="account-form">
      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['bgbh_admin_csrf']) ?>">
      <section class="form-sec">
        <h3>Informasi profil</h3>
        <p class="hint-top">Nama dan foto ini akan tampil pada menu admin.</p>
        <div class="field">
          <label for="nama">Nama admin <span class="required">*</span></label>
          <input class="input" id="nama" name="nama" type="text" maxlength="80" value="<?= e($namaAdmin) ?>" required>
        </div>
        <div class="field">
          <label for="foto">Foto profil</label>
          <input class="input" id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp">
          <p class="hint">JPG, PNG, atau WebP · maksimal 5 MB.</p>
          <?php if ($fotoAdmin): ?>
            <label class="account-remove-photo"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto profil saat ini</label>
          <?php endif; ?>
        </div>
      </section>

      <section class="form-sec">
        <h3>Ubah password login</h3>
        <p class="hint-top">Kosongkan bagian ini jika tidak ingin mengubah password.</p>
        <div class="form-grid">
          <div class="field">
            <label for="password-lama">Password saat ini</label>
            <input class="input" id="password-lama" name="password_lama" type="password" autocomplete="current-password">
          </div>
          <div class="field">
            <label for="password-baru">Password baru</label>
            <input class="input" id="password-baru" name="password_baru" type="password" minlength="8" maxlength="72" autocomplete="new-password">
          </div>
          <div class="field">
            <label for="konfirmasi-password">Konfirmasi password baru</label>
            <input class="input" id="konfirmasi-password" name="konfirmasi_password" type="password" minlength="8" maxlength="72" autocomplete="new-password">
          </div>
        </div>
        <p class="hint">Password baru 8–72 karakter dan perlu dikonfirmasi dengan password saat ini.</p>
      </section>

      <div class="form-actions">
        <button class="btn btn-primary" type="submit"><?= ico('check') ?>Simpan Perubahan</button>
      </div>
    </form>
  </section>

  <aside class="card account-note">
    <span class="account-note-icon"><?= ico('info') ?></span>
    <h3>Informasi login</h3>
    <p>Username login Anda tetap <strong>admin</strong>. Perubahan password berlaku untuk login berikutnya.</p>
    <a class="link" href="logout.php">Keluar dari akun <?= ico('arrow') ?></a>
  </aside>
</div>
<?php erp_foot(''); ?>
