<?php
require_once __DIR__ . '/data.php';

/* ---------- Ikon (SVG inline, tanpa file tambahan) ---------- */
function ico($name, $cls = '')
{
    static $p = [
        'home'     => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/>',
        'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
        'box'      => '<path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/>',
        'cart'     => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a1 1 0 001 .8h9.6a1 1 0 001-.8L21 7H6"/>',
        'wallet'   => '<path d="M3 7a2 2 0 012-2h13v4"/><path d="M3 7v11a2 2 0 002 2h16V9H5a2 2 0 01-2-2z"/><circle cx="17" cy="14.5" r="1"/>',
        'receipt'  => '<path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
        'chart'    => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
        'edit'     => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z"/>',
        'trash'    => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/>',
        'menu'     => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'download' => '<path d="M12 3v12M7 10l5 5 5-5M4 21h16"/>',
        'up'       => '<path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/>',
        'coins'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v10M9.5 9.5c0-1 1-1.5 2.5-1.5s2.5.7 2.5 1.8c0 2.2-5 1.2-5 3.4 0 1.1 1 1.8 2.5 1.8s2.5-.6 2.5-1.6"/>',
        'logout'   => '<path d="M9 21H5V3h4M16 17l5-5-5-5M21 12H9"/>',
        'x'        => '<path d="M6 6l12 12M18 6L6 18"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'info'     => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
        'check'    => '<path d="M5 12l5 5 9-10"/>',
        'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'printer'  => '<path d="M6 9V3h12v6M6 18H4v-7h16v7h-2M6 14h12v7H6z"/>',
    ];
    return '<svg class="ico ' . $cls . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
}

/* ---------- Menu sidebar (dikelompokkan per modul ERP) ---------- */
function erp_menu($base)
{
    return [
        ['title' => null, 'items' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home', 'href' => $base . 'dashboard.php'],
        ]],
        ['title' => 'Master Data', 'items' => [
            ['key' => 'produk', 'label' => 'Data Produk', 'icon' => 'box', 'href' => $base . 'data-produk.php'],
        ]],
        ['title' => 'Transaksi', 'items' => [
            ['key' => 'modal',       'label' => 'Modal Usaha', 'icon' => 'wallet',  'href' => $base . 'modal/riwayat-modal.php'],
            ['key' => 'penjualan',   'label' => 'Penjualan',   'icon' => 'cart',    'href' => $base . 'penjualan.php'],
            ['key' => 'pengeluaran', 'label' => 'Pengeluaran', 'icon' => 'receipt', 'href' => $base . 'pengeluaran/riwayat-pengeluaran.php'],
        ]],
        ['title' => 'Laporan', 'items' => [
            ['key' => 'lap-penjualan',   'label' => 'Laporan Penjualan',   'icon' => 'chart', 'href' => $base . 'laporan/laporan-penjualan.php'],
            ['key' => 'lap-pengeluaran', 'label' => 'Laporan Pengeluaran', 'icon' => 'chart', 'href' => $base . 'laporan/laporan-pengeluaran.php'],
            ['key' => 'lap-modal',       'label' => 'Laporan Modal',       'icon' => 'chart', 'href' => $base . 'laporan/laporan-modal.php'],
            ['key' => 'lap-laba',        'label' => 'Laporan Laba Bersih', 'icon' => 'chart', 'href' => $base . 'laporan/laporan-laba-bersih.php'],
        ]],
        ['title' => 'Akun', 'items' => [
            ['key' => 'akun-admin', 'label' => 'Profil Admin', 'icon' => 'user', 'href' => $base . 'akun-admin.php'],
        ]],
    ];
}

function e($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function admin_avatar($name, $photo, $base = '', $class = '')
{
    $className = 'avatar' . ($class !== '' ? ' ' . $class : '');
    if ($photo !== '') {
        return '<span class="' . e($className) . '"><img src="' . e($base . $photo) . '" alt=""></span>';
    }
    $initial = strtoupper(substr(trim((string)$name), 0, 1));
    return '<span class="' . e($className) . '">' . e($initial !== '' ? $initial : 'A') . '</span>';
}

/*
 * Membuka halaman: <head>, sidebar, topbar, judul halaman.
 * Opsi: base, active, title, desc, crumbs (array label), actions (html)
 */
function erp_head(array $o)
{
    $base    = $o['base'] ?? '';
    $active  = $o['active'] ?? '';
    $title   = $o['title'];
    $crumbs  = $o['crumbs'] ?? [$title];
    $adminName = $_SESSION['bgbh_admin_name'] ?? 'Admin';
    $adminPhoto = $_SESSION['bgbh_admin_photo'] ?? '';
    ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> - BGBH</title>
<link rel="icon" href="<?= $base ?>logo_bgbh-removebg-preview.png?v=2">
<link rel="stylesheet" href="<?= $base ?>assets/css/erp.css?v=4">
</head>
<body data-base="<?= $base ?>">
<div class="app">
<div class="scrim" data-close-menu></div>
<aside class="sidebar" id="sidebar">
  <a class="brand" href="<?= $base ?>dashboard.php">
    <span class="brand-mark"><img src="<?= $base ?>logo_bgbh-removebg-preview.png?v=2" alt="BGBH"></span>
    <span><span class="brand-name">BGBH</span><span class="brand-sub">Sistem Informasi Keuangan</span></span>
  </a>
  <nav class="nav" aria-label="Menu utama">
<?php foreach (erp_menu($base) as $g): ?>
    <div class="nav-group">
<?php if ($g['title']): ?>      <div class="nav-title"><?= e($g['title']) ?></div>
<?php endif; ?>
<?php foreach ($g['items'] as $it): ?>
      <a class="nav-item<?= $it['key'] === $active ? ' active' : '' ?>" href="<?= $it['href'] ?>"<?= $it['key'] === $active ? ' aria-current="page"' : '' ?>><?= ico($it['icon']) ?><span><?= e($it['label']) ?></span></a>
<?php endforeach; ?>
    </div>
<?php endforeach; ?>
  </nav>
  <div class="sidebar-bottom">
    <div class="user-mini"><?= admin_avatar($adminName, $adminPhoto, $base) ?><span><strong><?= e($adminName) ?></strong><small>Administrator</small></span></div>
    <a class="logout" href="<?= $base ?>logout.php" title="Keluar dari sistem"><?= ico('logout') ?><span>Keluar</span></a>
  </div>
</aside>

<main class="main">
<header class="topbar">
  <button class="menu-btn" type="button" aria-label="Buka menu" data-open-menu><?= ico('menu') ?></button>
  <nav class="breadcrumb" aria-label="Lokasi halaman">
    <span>BGBH</span>
<?php foreach ($crumbs as $i => $c): ?>
    <span class="sep">/</span><span<?= $i === count($crumbs) - 1 ? ' class="current"' : '' ?>><?= e($c) ?></span>
<?php endforeach; ?>
  </nav>
  <div class="top-right">
    <span class="chip" title="Tanggal hari ini"><?= ico('calendar') ?><?= e(tgl_id(date('Y-m-d'))) ?></span>
    <span class="top-user"><?= admin_avatar($adminName, $adminPhoto, $base, 'sm') ?><span class="hide-sm"><?= e($adminName) ?></span></span>
  </div>
</header>
<section class="page">
<div class="page-head">
  <div>
    <h1><?= e($title) ?></h1>
<?php if (!empty($o['desc'])): ?>    <p><?= e($o['desc']) ?></p>
<?php endif; ?>
  </div>
<?php if (!empty($o['actions'])): ?>  <div class="page-actions"><?= $o['actions'] ?></div>
<?php endif; ?>
</div>
<?php
}

function erp_foot($base = '')
{
    ?>
</section>
<footer class="foot">© 2026 BGBH · Sistem Informasi Keuangan</footer>
</main>
</div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<?php if ($fl = flash()): ?><script>window.__flash = <?= json_encode($fl, JSON_UNESCAPED_UNICODE) ?>;</script>
<?php endif; ?>
<script src="<?= $base ?>assets/js/app.js"></script>
</body>
</html>
<?php
}

/* ---------- Komponen ---------- */

function kpi($label, $value, $note, $icon, $tone)
{
    return '<div class="card kpi tone-' . $tone . '"><span class="kpi-icon">' . ico($icon) . '</span>'
        . '<div class="kpi-body"><div class="kpi-label">' . e($label) . '</div>'
        . '<div class="kpi-value">' . e($value) . '</div>'
        . '<div class="kpi-note">' . $note . '</div></div></div>';
}

function badge($text, $tone)
{
    return '<span class="badge b-' . $tone . '">' . e($text) . '</span>';
}

function row_actions($label, $jenis, $id, $editData = null)
{
    $actions = '<td class="actions">';
    if ($editData !== null) {
        $actions .= '<button class="action" type="button" data-edit-product data-id="' . (int)$id
            . '" data-nama="' . e($editData['nama']) . '" data-kategori="' . e($editData['kategori'])
            . '" data-harga="' . (int)$editData['harga'] . '" data-gambar="' . e($editData['gambar'] ?: '') . '"'
            . ' title="Edit ' . e($label) . '" aria-label="Edit ' . e($label) . '">' . ico('edit') . '</button>';
    }
    return $actions
        . '<button class="action danger" type="button" data-delete data-jenis="' . e($jenis) . '" data-id="' . (int)$id . '" data-label="' . e($label) . '" title="Hapus ' . e($label) . '" aria-label="Hapus ' . e($label) . '">' . ico('trash') . '</button>'
        . '</td>';
}

/* Pilihan periode laporan: Harian | Mingguan | Bulanan | Tahunan + navigasi */
function periode_bar(array $P)
{
    $tabs = ['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan', 'tahunan' => 'Tahunan'];
    $u = function ($p, $t) { return '?p=' . $p . '&amp;tgl=' . $t; };
    $h = '<div class="card panel periode-bar no-print"><div class="pill-row">';
    foreach ($tabs as $k => $lab) {
        $h .= '<a class="pill' . ($k === $P['p'] ? ' on' : '') . '" href="' . $u($k, $P['anchor']) . '">' . $lab . '</a>';
    }
    $h .= '</div><div class="periode-nav">'
        . '<a class="btn btn-light btn-sm" href="' . $u($P['p'], $P['prev']) . '" aria-label="Periode sebelumnya">‹</a>'
        . '<form method="get" class="periode-form"><input type="hidden" name="p" value="' . e($P['p']) . '">'
        . '<input class="input" type="date" name="tgl" value="' . e($P['anchor']) . '" onchange="this.form.submit()" aria-label="Pilih tanggal"></form>'
        . '<a class="btn btn-light btn-sm" href="' . $u($P['p'], $P['next']) . '" aria-label="Periode berikutnya">›</a>'
        . '<a class="btn btn-light btn-sm" href="' . $u($P['p'], date('Y-m-d')) . '">Hari ini</a>'
        . '</div><div class="periode-now"><span>Periode</span><strong>' . e($P['label']) . '</strong></div></div>';
    return $h;
}

function empty_row($cols, $text = 'Belum ada data pada periode ini.')
{
    return '<tr class="empty"><td colspan="' . (int)$cols . '">' . e($text) . '</td></tr>';
}

/*
 * Grafik batang CSS. $series = [[nama, kelas, [nilai rupiah...]], ...]
 * Satuan sumbu (rb / jt) dipilih otomatis dari nilai terbesar.
 */
function chart(array $labels, array $series)
{
    $max = 0;
    foreach ($series as $s) { foreach ($s[2] as $v) { $max = max($max, abs($v)); } }
    if ($max >= 1000000) { $div = 1000000; $suf = ' jt'; } elseif ($max >= 1000) { $div = 1000; $suf = ' rb'; } else { $div = 1; $suf = ''; }
    $m = $max / $div;
    $mag = pow(10, floor(log10(max($m, 1))));
    $top = $mag;
    foreach ([1, 2, 2.5, 4, 5, 10] as $n) { if ($n * $mag >= $m) { $top = $n * $mag; break; } }
    $fmtn = function ($x) use ($div) {
        $x = $x / $div;
        return number_format($x, ($div > 1 && abs($x) < 10 && floor($x) != $x) ? 1 : 0, ',', '.');
    };
    $topv = $top * $div;
    $h = '<div class="chart-wrap"><div class="legend">';
    foreach ($series as $s) { $h .= '<span><i class="dot ' . $s[1] . '"></i>' . e($s[0]) . '</span>'; }
    $h .= '</div><div class="chart"><div class="y-axis">';
    foreach ([1, 0.75, 0.5, 0.25, 0] as $f) { $h .= '<span>' . $fmtn($topv * $f) . $suf . '</span>'; }
    $h .= '</div><div class="plot">';
    foreach ($labels as $i => $lab) {
        $h .= '<div class="bar-group">';
        foreach ($series as $s) {
            $v = $s[2][$i];
            $neg = $v < 0 ? ';background:var(--red)' : '';
            $h .= '<i class="bar ' . $s[1] . '" style="height:' . round(abs($v) / $topv * 100, 1) . '%' . $neg . '" title="' . e($s[0]) . ': ' . rp($v) . '"><b>' . ($v == 0 ? '' : ($v < 0 ? '−' : '') . $fmtn(abs($v))) . '</b></i>';
        }
        $h .= '<span class="bar-label">' . e($lab) . '</span></div>';
    }
    return $h . '</div></div></div>';
}
