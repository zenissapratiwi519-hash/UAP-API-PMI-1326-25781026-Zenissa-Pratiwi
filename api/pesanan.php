<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';
require_auth();

const ALLOWED_PAKET = ['reguler', 'kilat'];
const ALLOWED_KATEGORI = ['biasa', 'noda', 'rawan_luntur'];
const ALLOWED_STATUS = ['diterima', 'dicuci', 'disetrika', 'siap', 'diambil', 'batal'];

function fetch_pesanan_by_id(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare(
        'SELECT p.id, p.pelanggan_id, pl.nama AS pelanggan_nama, pl.no_hp, pl.alamat,
                p.berat_kg, p.paket, p.catatan, p.kategori_ai, p.saran_ai, p.status, p.created_at
         FROM pesanan p
         JOIN pelanggan pl ON pl.id = p.pelanggan_id
         WHERE p.id = ?
         LIMIT 1'
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    return is_array($row) ? $row : null;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    if (isset($_GET['id']) && $_GET['id'] !== '') {
        $idRaw = (string)$_GET['id'];
        if (!ctype_digit($idRaw) || (int)$idRaw <= 0) {
            json_response(['success' => false, 'error' => 'ID pesanan tidak valid'], 422);
        }

        $row = fetch_pesanan_by_id($pdo, (int)$idRaw);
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

    $beratRounded = $berat !== false ? round((float)$berat, 2) : 0.0;
    if ($berat === false || !is_finite((float)$berat) || $beratRounded < 0.01 || $beratRounded > 999999.99) {
        json_response(['success' => false, 'error' => 'berat_kg wajib bernilai antara 0.01 sampai 999999.99'], 422);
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

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO pesanan (pelanggan_id, berat_kg, paket, catatan, kategori_ai, saran_ai, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            (int)$pelangganId,
            $beratRounded,
            $paket,
            $catatan !== '' ? $catatan : null,
            $kategori,
            $saranAi !== '' ? $saranAi : null,
            $status,
        ]);

        $newId = (int)$pdo->lastInsertId();
        json_response([
            'success' => true,
            'id' => $newId,
            'data' => fetch_pesanan_by_id($pdo, $newId),
        ], 201);
    } catch (PDOException $e) {
        json_response(['success' => false, 'error' => 'Gagal menyimpan data pesanan'], 500);
    }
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

    try {
        $params[] = (int)$id;
        $stmt = $pdo->prepare('UPDATE pesanan SET ' . implode(', ', $fields) . ' WHERE id = ?');
        $stmt->execute($params);

        json_response([
            'success' => true,
            'data' => fetch_pesanan_by_id($pdo, (int)$id),
        ]);
    } catch (PDOException $e) {
        json_response(['success' => false, 'error' => 'Gagal memperbarui data pesanan'], 500);
    }
}

json_response(['success' => false, 'error' => 'Metode tidak didukung'], 405);
