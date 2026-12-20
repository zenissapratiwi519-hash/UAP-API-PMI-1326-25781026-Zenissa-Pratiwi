<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';
require_auth();

const ALLOWED_PAKET = ['reguler', 'kilat'];
const ALLOWED_KATEGORI = ['biasa', 'noda', 'rawan_luntur'];
const ALLOWED_STATUS = ['diterima', 'dicuci', 'disetrika', 'siap', 'diambil', 'batal'];

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    if (isset($_GET['id']) && $_GET['id'] !== '') {
        $idRaw = (string)$_GET['id'];
        if (!ctype_digit($idRaw) || (int)$idRaw <= 0) {
            json_response(['success' => false, 'error' => 'ID pesanan tidak valid'], 422);
        }
        $stmt = $pdo->prepare(
            'SELECT p.id, p.pelanggan_id, pl.nama AS pelanggan_nama, pl.no_hp, pl.alamat,
                    p.berat_kg, p.paket, p.catatan, p.kategori_ai, p.saran_ai, p.status, p.created_at
             FROM pesanan p
             JOIN pelanggan pl ON pl.id = p.pelanggan_id
             WHERE p.id = ?
             LIMIT 1'
        );
        $stmt->execute([(int)$idRaw]);
        $row = $stmt->fetch();
        if (!$row) {
            json_response(['success' => false, 'error' => 'Pesanan tidak ditemukan'], 404);
        }
        json_response(['success' => true, 'data' => $row]);
    }

    $stmt = $pdo->query(
        'SELECT p.id, p.pelanggan_id, pl.nama AS pelanggan_nama, pl.no_hp, pl.alamat,
                p.berat_kg, p.paket, p.catatan, p.kategori_ai, p.saran_ai, p.status, p.created_at
         FROM pesanan p
         JOIN pelanggan pl ON pl.id = p.pelanggan_id
         ORDER BY p.created_at DESC, p.id DESC'
    );
    json_response(['success' => true, 'data' => $stmt->fetchAll()]);
}

if ($method === 'POST') {
    $data = json_input();

    $pelangganId = filter_var($data['pelanggan_id'] ?? null, FILTER_VALIDATE_INT);
    $berat = filter_var($data['berat_kg'] ?? null, FILTER_VALIDATE_FLOAT);
    $paket = trim((string)($data['paket'] ?? ''));
    $kategori = trim((string)($data['kategori_ai'] ?? 'biasa'));
    $status = trim((string)($data['status'] ?? 'diterima'));
    $catatan = trim((string)($data['catatan'] ?? ''));
    $saranAi = isset($data['saran_ai']) ? trim((string)$data['saran_ai']) : '';

    if ($pelangganId === false || (int)$pelangganId <= 0) {
        json_response(['success' => false, 'error' => 'pelanggan_id wajib berupa angka bulat positif'], 422);
    }
    if ($berat === false || (float)$berat <= 0) {
        json_response(['success' => false, 'error' => 'berat_kg wajib lebih besar dari 0'], 422);
    }
    if (!in_array($paket, ALLOWED_PAKET, true)) {
        json_response(['success' => false, 'error' => 'Paket harus reguler atau kilat'], 422);
    }
    if (!in_array($kategori, ALLOWED_KATEGORI, true)) {
        json_response(['success' => false, 'error' => 'Kategori harus biasa, noda, atau rawan_luntur'], 422);
    }
    if (!in_array($status, ALLOWED_STATUS, true)) {
        json_response(['success' => false, 'error' => 'Status pesanan tidak valid'], 422);
    }

    $pel = $pdo->prepare('SELECT id FROM pelanggan WHERE id = ? LIMIT 1');
    $pel->execute([(int)$pelangganId]);
    if (!$pel->fetch()) {
        json_response(['success' => false, 'error' => 'Pelanggan tidak ditemukan'], 404);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO pesanan (pelanggan_id, berat_kg, paket, catatan, kategori_ai, saran_ai, status)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        (int)$pelangganId,
        round((float)$berat, 2),
        $paket,
        $catatan !== '' ? $catatan : null,
        $kategori,
        $saranAi !== '' ? $saranAi : null,
        $status,
    ]);

    $newId = (int)$pdo->lastInsertId();
    $fetch = $pdo->prepare(
        'SELECT p.id, p.pelanggan_id, pl.nama AS pelanggan_nama, pl.no_hp, pl.alamat,
                p.berat_kg, p.paket, p.catatan, p.kategori_ai, p.saran_ai, p.status, p.created_at
         FROM pesanan p
         JOIN pelanggan pl ON pl.id = p.pelanggan_id
         WHERE p.id = ?'
    );
    $fetch->execute([$newId]);

    json_response([
        'success' => true,
        'id' => $newId,
        'data' => $fetch->fetch(),
    ], 201);
}

if ($method === 'PATCH') {
    $data = json_input();
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id === false || (int)$id <= 0) {
        json_response(['success' => false, 'error' => 'id pesanan wajib berupa angka bulat positif'], 422);
    }

    $exists = $pdo->prepare('SELECT id FROM pesanan WHERE id = ? LIMIT 1');
    $exists->execute([(int)$id]);
    if (!$exists->fetch()) {
        json_response(['success' => false, 'error' => 'Pesanan tidak ditemukan'], 404);
    }

    $fields = [];
    $params = [];

    if (array_key_exists('status', $data)) {
        $status = trim((string)$data['status']);
        if (!in_array($status, ALLOWED_STATUS, true)) {
            json_response(['success' => false, 'error' => 'Status tidak valid'], 422);
        }
        $fields[] = 'status = ?';
        $params[] = $status;
    }

    if (array_key_exists('kategori_ai', $data)) {
        $kategori = trim((string)$data['kategori_ai']);
        if (!in_array($kategori, ALLOWED_KATEGORI, true)) {
            json_response(['success' => false, 'error' => 'Kategori harus biasa, noda, atau rawan_luntur'], 422);
        }
        $fields[] = 'kategori_ai = ?';
        $params[] = $kategori;
    }

    if (array_key_exists('saran_ai', $data)) {
        $saran = trim((string)$data['saran_ai']);
        $fields[] = 'saran_ai = ?';
        $params[] = $saran !== '' ? $saran : null;
    }

    if (empty($fields)) {
        json_response(['success' => false, 'error' => 'Minimal kirim status, kategori_ai, atau saran_ai'], 422);
    }

    $params[] = (int)$id;
    $stmt = $pdo->prepare('UPDATE pesanan SET ' . implode(', ', $fields) . ' WHERE id = ?');
    $stmt->execute($params);

    $fetch = $pdo->prepare(
        'SELECT p.id, p.pelanggan_id, pl.nama AS pelanggan_nama, pl.no_hp, pl.alamat,
                p.berat_kg, p.paket, p.catatan, p.kategori_ai, p.saran_ai, p.status, p.created_at
         FROM pesanan p
         JOIN pelanggan pl ON pl.id = p.pelanggan_id
         WHERE p.id = ?'
    );
    $fetch->execute([(int)$id]);

    json_response([
        'success' => true,
        'data' => $fetch->fetch(),
    ]);
}

json_response(['success' => false, 'error' => 'Metode tidak didukung'], 405);
