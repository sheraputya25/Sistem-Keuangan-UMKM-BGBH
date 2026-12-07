<?php
/*
 * Lapisan data BGBH: semua halaman membaca & menulis lewat fungsi di sini.
 * Laporan memakai periode harian / mingguan / bulanan / tahunan (periode_resolve).
 */
require_once __DIR__ . '/db.php';

/* ---------- Login & alamat dasar ---------- */
define('APP_BASE', in_array(basename(dirname($_SERVER['SCRIPT_FILENAME'])), ['laporan', 'modal', 'pengeluaran'], true) ? '../' : '');
if (empty($_SESSION['bgbh_login'])) { header('Location: ' . APP_BASE . 'index.php'); exit; }

const KATEGORI_KELUAR = ['Bahan Baku', 'Kemasan', 'Operasional', 'Transportasi', 'Lainnya'];
const METODE_BAYAR = ['Tunai', 'QRIS', 'Transfer'];
const BULAN = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const BULAN_S = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const HARI_S = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

/* ---------- Helper umum ---------- */
function rp($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function tgl($iso) { return date('d/m/Y', strtotime($iso)); }
function tgl_id($iso, $short = false)
{
    $t = strtotime($iso);
    $b = $short ? BULAN_S : BULAN;
    return (int)date('j', $t) . ' ' . $b[(int)date('n', $t)] . ' ' . date('Y', $t);
}
function int_in($v) { return (int)preg_replace('/\D/', '', (string)$v); }
function valid_date($d)
{
    $x = DateTime::createFromFormat('Y-m-d', (string)$d);
    return $x && $x->format('Y-m-d') === $d;
}
function flash($msg = null)
{
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
    unset($_SESSION['flash']);
    return $m;
}
function dbq($sql, $args = [])
{
    $st = db()->prepare($sql);
    $st->execute($args);
    return $st;
}
function nomor($prefix, $id, $pad = 4) { return $prefix . '-' . str_pad((string)$id, $pad, '0', STR_PAD_LEFT); }

/* ---------- Periode laporan ---------- */
function periode_resolve($p, $anchor)
{
    $p = in_array($p, ['harian', 'mingguan', 'bulanan', 'tahunan'], true) ? $p : 'bulanan';
    $a = valid_date($anchor) ? new DateTime($anchor) : new DateTime('today');
    $f = 'Y-m-d';
    $b = [];
    if ($p === 'harian') {
        $s = clone $a; $e = clone $a;
        $label = tgl_id($s->format($f));
        $prev = (clone $a)->modify('-1 day'); $next = (clone $a)->modify('+1 day');
        for ($i = 6; $i >= 0; $i--) {
            $d = (clone $a)->modify("-$i day");
            $b[] = [HARI_S[(int)$d->format('w')] . ' ' . $d->format('j'), $d->format($f), $d->format($f)];
        }
        $ct = 'Tren 7 hari terakhir';
    } elseif ($p === 'mingguan') {
        $s = (clone $a)->modify('monday this week'); $e = (clone $s)->modify('+6 day');
        $label = tgl_id($s->format($f), true) . ' – ' . tgl_id($e->format($f), true);
        $prev = (clone $a)->modify('-7 day'); $next = (clone $a)->modify('+7 day');
        for ($i = 0; $i < 7; $i++) {
            $d = (clone $s)->modify("+$i day");
            $b[] = [HARI_S[(int)$d->format('w')] . ' ' . $d->format('j'), $d->format($f), $d->format($f)];
        }
        $ct = 'Per hari dalam minggu ini';
    } elseif ($p === 'bulanan') {
        $s = new DateTime($a->format('Y-m-01')); $e = (clone $s)->modify('last day of this month');
        $label = BULAN[(int)$s->format('n')] . ' ' . $s->format('Y');
        $prev = (clone $s)->modify('-1 month'); $next = (clone $s)->modify('+1 month');
        $last = (int)$e->format('j');
        for ($d = 1; $d <= $last; $d += 7) {
            $to = min($d + 6, $last);
            $b[] = [($d === $to ? $d : $d . '–' . $to) . ' ' . BULAN_S[(int)$s->format('n')],
                    $s->format('Y-m-') . str_pad((string)$d, 2, '0', STR_PAD_LEFT),
                    $s->format('Y-m-') . str_pad((string)$to, 2, '0', STR_PAD_LEFT)];
        }
        $ct = 'Per minggu dalam bulan ini';
    } else {
        $y = $a->format('Y');
        $s = new DateTime("$y-01-01"); $e = new DateTime("$y-12-31");
        $label = $y;
        $prev = (clone $s)->modify('-1 year'); $next = (clone $s)->modify('+1 year');
        for ($m = 1; $m <= 12; $m++) {
            $ms = new DateTime("$y-" . str_pad((string)$m, 2, '0', STR_PAD_LEFT) . '-01');
            $b[] = [BULAN_S[$m], $ms->format($f), (clone $ms)->modify('last day of this month')->format($f)];
        }
        $ct = 'Per bulan dalam tahun ini';
    }
    return ['p' => $p, 'anchor' => $a->format($f), 'start' => $s->format($f), 'end' => $e->format($f),
            'label' => $label, 'prev' => $prev->format($f), 'next' => $next->format($f),
            'buckets' => $b, 'chart_title' => $ct];
}

function periode_from_get($default = 'bulanan')
{
    return periode_resolve(isset($_GET['p']) ? $_GET['p'] : $default, isset($_GET['tgl']) ? $_GET['tgl'] : '');
}

/* ---------- Ringkasan & seri grafik ---------- */
function ringkasan($start, $end)
{
    $r = dbq('SELECT COALESCE(SUM(total),0) t, COUNT(*) n FROM penjualan WHERE tanggal BETWEEN ? AND ?', [$start, $end])->fetch();
    $R = ['penjualan' => (int)$r['t'], 'trx_jual' => (int)$r['n']];
    $r = dbq('SELECT COALESCE(SUM(jumlah),0) t, COUNT(*) n FROM pengeluaran WHERE tanggal BETWEEN ? AND ?', [$start, $end])->fetch();
    $R['pengeluaran'] = (int)$r['t']; $R['trx_keluar'] = (int)$r['n'];
    $r = dbq('SELECT COALESCE(SUM(jumlah),0) t, COUNT(*) n FROM modal WHERE tanggal BETWEEN ? AND ?', [$start, $end])->fetch();
    $R['modal_periode'] = (int)$r['t']; $R['modal_n'] = (int)$r['n'];
    $R['modal_total'] = (int)dbq('SELECT COALESCE(SUM(jumlah),0) FROM modal WHERE tanggal <= ?', [$end])->fetchColumn();
    $R['item_terjual'] = (int)dbq('SELECT COALESCE(SUM(i.qty),0) FROM penjualan_item i JOIN penjualan p ON p.id=i.penjualan_id WHERE p.tanggal BETWEEN ? AND ?', [$start, $end])->fetchColumn();
    $R['laba'] = $R['penjualan'] - $R['pengeluaran'];
    return $R;
}

function daily_map($table, $col, $from, $to)
{
    $m = [];
    foreach (dbq("SELECT tanggal, SUM($col) s FROM $table WHERE tanggal BETWEEN ? AND ? GROUP BY tanggal", [$from, $to]) as $r) {
        $m[$r['tanggal']] = (int)$r['s'];
    }
    return $m;
}

function seri_periode(array $P)
{
    $from = $P['buckets'][0][1];
    $to = $P['buckets'][count($P['buckets']) - 1][2];
    $jual = daily_map('penjualan', 'total', $from, $to);
    $keluar = daily_map('pengeluaran', 'jumlah', $from, $to);
    $S = ['labels' => [], 'penjualan' => [], 'pengeluaran' => [], 'laba' => [], 'trx' => []];
    foreach ($P['buckets'] as $b) {
        $j = 0; $k = 0;
        for ($t = strtotime($b[1]), $te = strtotime($b[2]); $t <= $te; $t = strtotime('+1 day', $t)) {
            $d = date('Y-m-d', $t);
            $j += isset($jual[$d]) ? $jual[$d] : 0;
            $k += isset($keluar[$d]) ? $keluar[$d] : 0;
        }
        $S['labels'][] = $b[0]; $S['penjualan'][] = $j; $S['pengeluaran'][] = $k; $S['laba'][] = $j - $k;
    }
    return $S;
}

/* ---------- Daftar data ---------- */
function range_sql($col, $start, $end, array &$args)
{
    if ($start === null) return '';
    $args[] = $start; $args[] = $end;
    return " WHERE $col BETWEEN ? AND ?";
}

function get_produk()
{
    return dbq('SELECT * FROM produk ORDER BY urutan, id')->fetchAll();
}

function get_penjualan($start = null, $end = null, $limit = 500)
{
    $args = [];
    $rows = dbq('SELECT * FROM penjualan' . range_sql('tanggal', $start, $end, $args) . ' ORDER BY tanggal DESC, id DESC LIMIT ' . (int)$limit, $args)->fetchAll();
    if (!$rows) return [];
    $ids = array_column($rows, 'id');
    $items = [];
    foreach (dbq('SELECT * FROM penjualan_item WHERE penjualan_id IN (' . implode(',', array_map('intval', $ids)) . ') ORDER BY id')->fetchAll() as $i) {
        $items[$i['penjualan_id']][] = ['nama' => $i['nama'], 'harga' => (int)$i['harga'], 'qty' => (int)$i['qty'], 'sub' => (int)$i['subtotal']];
    }
    $out = [];
    foreach ($rows as $r) {
        $lines = isset($items[$r['id']]) ? $items[$r['id']] : [];
        $out[] = ['id' => (int)$r['id'], 'no' => nomor('PJ', $r['id']), 'tgl' => $r['tanggal'], 'jam' => substr($r['jam'], 0, 5),
                  'bayar' => $r['metode'], 'total' => (int)$r['total'], 'qty' => array_sum(array_column($lines, 'qty')), 'lines' => $lines];
    }
    return $out;
}

function get_pengeluaran($start = null, $end = null, $limit = 500)
{
    $args = [];
    $out = [];
    foreach (dbq('SELECT * FROM pengeluaran' . range_sql('tanggal', $start, $end, $args) . ' ORDER BY tanggal DESC, id DESC LIMIT ' . (int)$limit, $args) as $r) {
        $out[] = ['id' => (int)$r['id'], 'no' => nomor('PG', $r['id']), 'tgl' => $r['tanggal'], 'kategori' => $r['kategori'], 'ket' => $r['keterangan'], 'jumlah' => (int)$r['jumlah']];
    }
    return $out;
}

function get_modal($start = null, $end = null, $limit = 500)
{
    $args = [];
    $out = [];
    foreach (dbq('SELECT * FROM modal' . range_sql('tanggal', $start, $end, $args) . ' ORDER BY tanggal DESC, id DESC LIMIT ' . (int)$limit, $args) as $r) {
        $out[] = ['id' => (int)$r['id'], 'no' => nomor('MD', $r['id']), 'tgl' => $r['tanggal'], 'jenis' => $r['jenis'],
                  'ket' => $r['keterangan'], 'jumlah' => (int)$r['jumlah']];
    }
    return $out;
}

function produk_terlaris($start, $end, $limit = 10)
{
    return dbq('SELECT i.nama, SUM(i.qty) qty, SUM(i.subtotal) total FROM penjualan_item i JOIN penjualan p ON p.id=i.penjualan_id
                WHERE p.tanggal BETWEEN ? AND ? GROUP BY i.nama ORDER BY qty DESC, total DESC LIMIT ' . (int)$limit, [$start, $end])->fetchAll();
}

function pengeluaran_per_kategori($start, $end)
{
    return dbq('SELECT kategori, COUNT(*) n, SUM(jumlah) total FROM pengeluaran WHERE tanggal BETWEEN ? AND ? GROUP BY kategori ORDER BY total DESC', [$start, $end])->fetchAll();
}

function terbaru($limit = 8)
{
    return dbq("(SELECT tanggal, 'Penjualan' jenis, CONCAT('Transaksi PJ-', LPAD(id,4,'0')) ket, total jumlah, dibuat FROM penjualan)
                UNION ALL (SELECT tanggal, 'Pengeluaran', CONCAT(kategori, ' - ', keterangan), jumlah, dibuat FROM pengeluaran)
                UNION ALL (SELECT tanggal, 'Modal', keterangan, jumlah, dibuat FROM modal)
                ORDER BY tanggal DESC, dibuat DESC LIMIT " . (int)$limit)->fetchAll();
}

/* ---------- Simpan & hapus ---------- */
function simpan_penjualan($tanggal, $metode, array $items)
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $pdo->prepare('INSERT INTO penjualan (tanggal, jam, metode, total) VALUES (?,?,?,0)')->execute([$tanggal, date('H:i:s'), $metode]);
        $id = (int)$pdo->lastInsertId();
        $total = 0;
        $find = $pdo->prepare('SELECT nama, harga FROM produk WHERE kode = ?');
        $ins = $pdo->prepare('INSERT INTO penjualan_item (penjualan_id, nama, harga, qty, subtotal) VALUES (?,?,?,?,?)');
        foreach ($items as $it) {
            $qty = (int)(isset($it[1]) ? $it[1] : 0);
            $find->execute([isset($it[0]) ? (string)$it[0] : '']);
            $p = $find->fetch();
            if (!$p || $qty < 1) continue;           // harga selalu diambil dari database, bukan dari browser
            $sub = (int)$p['harga'] * $qty;
            $ins->execute([$id, $p['nama'], $p['harga'], $qty, $sub]);
            $total += $sub;
        }
        if ($total <= 0) throw new Exception('Keranjang kosong');
        $pdo->prepare('UPDATE penjualan SET total = ? WHERE id = ?')->execute([$total, $id]);
        $pdo->commit();
        return [$id, $total];
    } catch (Exception $ex) {
        $pdo->rollBack();
        return null;
    }
}

function simpan_produk($nama, $kategori, $harga, $gambar = null)
{
    $urutan = (int)dbq('SELECT COALESCE(MAX(urutan), 0) + 1 FROM produk')->fetchColumn();
    dbq('INSERT INTO produk (kode, nama, kategori, harga, gambar, urutan) VALUES (?,?,?,?,?,?)', [uniqid('TMP'), $nama, $kategori, $harga, $gambar, $urutan]);
    $id = (int)db()->lastInsertId();
    dbq('UPDATE produk SET kode = ? WHERE id = ?', [nomor('PRD', $id, 3), $id]);
}

function ubah_produk($id, $nama, $kategori, $harga, $gambar = null)
{
    if ($gambar === null) {
        dbq('UPDATE produk SET nama = ?, kategori = ?, harga = ? WHERE id = ?', [$nama, $kategori, $harga, (int)$id]);
    } else {
        dbq('UPDATE produk SET nama = ?, kategori = ?, harga = ?, gambar = ? WHERE id = ?', [$nama, $kategori, $harga, $gambar, (int)$id]);
    }
    return true;
}

function urutkan_produk(array $ids)
{
    $produkIds = array_map('intval', dbq('SELECT id FROM produk')->fetchAll(PDO::FETCH_COLUMN));
    $urutanIds = array_map('intval', $ids);
    if (count($urutanIds) !== count(array_unique($urutanIds))
        || count($urutanIds) !== count($produkIds)
        || array_diff($produkIds, $urutanIds)
        || array_diff($urutanIds, $produkIds)) {
        return false;
    }

    $pdo = db();
    $pdo->beginTransaction();
    $st = $pdo->prepare('UPDATE produk SET urutan = ? WHERE id = ?');
    foreach ($urutanIds as $posisi => $id) {
        $st->execute([$posisi + 1, $id]);
    }
    $pdo->commit();
    return true;
}

function hapus_data($jenis, $id)
{
    $tbl = ['penjualan' => 'penjualan', 'pengeluaran' => 'pengeluaran', 'modal' => 'modal', 'produk' => 'produk'];
    if (!isset($tbl[$jenis])) return false;
    return dbq('DELETE FROM ' . $tbl[$jenis] . ' WHERE id = ?', [(int)$id])->rowCount() > 0;
}
