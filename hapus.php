<?php
require __DIR__ . '/includes/data.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok' => false]); exit; }
$ok = hapus_data(isset($_POST['jenis']) ? $_POST['jenis'] : '', isset($_POST['id']) ? $_POST['id'] : 0);
if ($ok) flash('Data berhasil dihapus.');
echo json_encode(['ok' => $ok, 'msg' => $ok ? '' : 'Data tidak ditemukan.']);
