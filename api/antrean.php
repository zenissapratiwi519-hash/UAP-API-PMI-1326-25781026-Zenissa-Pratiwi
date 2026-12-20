<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';
require_auth();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    json_response(['success' => false, 'error' => 'Metode tidak didukung'], 405);
}

$stmt = $pdo->query(
    "SELECT p.id, p.pelanggan_id, pl.nama AS pelanggan_nama, pl.no_hp, pl.alamat,
            p.berat_kg, p.paket, p.catatan, p.kategori_ai, p.saran_ai, p.status, p.created_at
     FROM pesanan p
     JOIN pelanggan pl ON pl.id = p.pelanggan_id
     WHERE p.status NOT IN ('diambil', 'batal')
     ORDER BY CASE WHEN p.paket = 'kilat' THEN 0 ELSE 1 END ASC, p.created_at ASC, p.id ASC"
);

json_response([
    'success' => true,
    'data' => $stmt->fetchAll(),
]);
