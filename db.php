<?php
/* Koneksi database BGBH; simpan pengaturan pribadi di includes/config.local.php. */
date_default_timezone_set('Asia/Jakarta');
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function db()
{
    static $pdo = null;
    if ($pdo) return $pdo;
    try {
        $config = require __DIR__ . '/config.php';
        $opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
        $dsn = 'mysql:host=' . $config['host'] . ';port=' . (int)$config['port']
            . ';charset=' . $config['charset'];
        if (!empty($config['create_database'])) {
            $pdo = new PDO($dsn, $config['user'], $config['pass'], $opt);
            $databaseName = str_replace('`', '``', $config['name']);
            $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . $databaseName . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $pdo->exec('USE `' . $databaseName . '`');
        } else {
            $pdo = new PDO($dsn . ';dbname=' . $config['name'], $config['user'], $config['pass'], $opt);
        }
        $initialAdminPassword = isset($config['initial_admin_password']) && is_string($config['initial_admin_password'])
            ? $config['initial_admin_password']
            : null;
        db_setup($pdo, $initialAdminPassword);
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        http_response_code(500);
        die('<h3>Database tidak bisa dibuka</h3><p>Pastikan MySQL aktif dan pengaturan database di '
            . '<code>includes/config.local.php</code> sudah benar. Periksa log PHP untuk detail teknis.</p>');
    } catch (RuntimeException $ex) {
        http_response_code(500);
        die('<h3>Konfigurasi aplikasi belum lengkap</h3><p>' . htmlspecialchars($ex->getMessage()) . '</p>');
    }
    return $pdo;
}

function db_setup(PDO $pdo, ?string $initialAdminPassword)
{
    $t = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_account (
        id TINYINT UNSIGNED NOT NULL,
        nama VARCHAR(80) NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        foto VARCHAR(255) DEFAULT NULL,
        PRIMARY KEY (id)) $t");
    $st = $pdo->prepare('SELECT id FROM admin_account WHERE id = 1');
    $st->execute();
    if (!$st->fetch()) {
        if ($initialAdminPassword === null || strlen($initialAdminPassword) < 8 || strlen($initialAdminPassword) > 72) {
            throw new RuntimeException('Atur initial_admin_password (8–72 karakter) di includes/config.local.php sebelum memakai database baru.');
        }
        $st = $pdo->prepare('INSERT INTO admin_account (id, nama, password_hash) VALUES (1, ?, ?)');
        $st->execute(['Admin', password_hash($initialAdminPassword, PASSWORD_DEFAULT)]);
    }
    if ($pdo->query("SHOW TABLES LIKE 'produk'")->fetch()
        && !$pdo->query("SHOW COLUMNS FROM produk LIKE 'urutan'")->fetch()) {
        $pdo->exec('ALTER TABLE produk ADD urutan INT UNSIGNED NOT NULL DEFAULT 0');
        $pdo->exec('UPDATE produk SET urutan = id');
    }
    if ($pdo->query("SHOW TABLES LIKE 'penjualan_item'")->fetch()) return;
    $pdo->exec("CREATE TABLE IF NOT EXISTS produk (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT, kode VARCHAR(30) NOT NULL, nama VARCHAR(150) NOT NULL,
        kategori VARCHAR(30) NOT NULL, harga INT UNSIGNED NOT NULL, gambar VARCHAR(255) DEFAULT NULL,
        urutan INT UNSIGNED NOT NULL DEFAULT 0,
        PRIMARY KEY (id), UNIQUE KEY uk_kode (kode)) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS penjualan (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT, tanggal DATE NOT NULL, jam TIME NOT NULL,
        metode VARCHAR(20) NOT NULL, total INT UNSIGNED NOT NULL DEFAULT 0,
        dibuat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id), KEY idx_tanggal (tanggal)) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS penjualan_item (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT, penjualan_id INT UNSIGNED NOT NULL, nama VARCHAR(150) NOT NULL,
        harga INT UNSIGNED NOT NULL, qty INT UNSIGNED NOT NULL, subtotal INT UNSIGNED NOT NULL,
        PRIMARY KEY (id), KEY idx_pj (penjualan_id),
        CONSTRAINT fk_item_pj FOREIGN KEY (penjualan_id) REFERENCES penjualan (id) ON DELETE CASCADE) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS pengeluaran (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT, tanggal DATE NOT NULL, kategori VARCHAR(50) NOT NULL,
        keterangan VARCHAR(255) NOT NULL, jumlah INT UNSIGNED NOT NULL,
        dibuat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id), KEY idx_tanggal (tanggal)) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS modal (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT, tanggal DATE NOT NULL, jenis VARCHAR(20) NOT NULL DEFAULT 'tambahan',
        keterangan VARCHAR(255) NOT NULL, jumlah INT UNSIGNED NOT NULL,
        dibuat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id), KEY idx_tanggal (tanggal)) $t");

    /* Menu awal (master data). Transaksi, modal, dan pengeluaran dibiarkan kosong. */
    $menu = [
        ['PRD-001', 'Ayam goreng', 'Makanan', 20000, 'Ayam goreng.jpeg'],
        ['PRD-002', 'Bebek Goreng Bumbu Hitam', 'Makanan', 18000, 'Bebek goreng.jpeg'],
        ['PRD-003', 'Nasi Putih', 'Makanan', 5000, 'nasi putih.jpg'],
        ['PRD-004', 'Ayam Bakar', 'Makanan', 20000, 'Ayam Bakar.jpeg'],
        ['PRD-005', 'Nasi Ayam Goreng', 'Makanan', 25000, 'Nasi Ayam Goreng.jpeg'],
        ['PRD-006', 'Nasi Bebek Goreng', 'Makanan', 25000, 'Nasi bebek goreng.jpeg'],
        ['PRD-007', 'Paket hemat nasi ayam goreng dan es jeruk', 'Makanan', 30000, 'Paket hemat nasi ayam goreng dan es jeruk.jpeg'],
        ['PRD-008', 'Paket hemat nasi bebek goreng dan es teh manis', 'Makanan', 30000, 'Paket hemat nasi bebek goreng dan es teh manis.jpeg'],
        ['PRD-009', 'Es Teh', 'Minuman', 5000, 'Es Tehhh.jpeg'],
        ['PRD-010', 'Es Teler', 'Minuman', 7000, 'Es Telerrrr.jpeg'],
    ];
    $st = $pdo->prepare('INSERT INTO produk (kode, nama, kategori, harga, gambar, urutan) VALUES (?,?,?,?,?,?)');
    foreach ($menu as $i => $m) { $m[] = $i + 1; $st->execute($m); }
}
