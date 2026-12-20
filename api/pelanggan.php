<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';
require_auth();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    if (isset($_GET['id']) && $_GET['id'] !== '') {
        $idRaw = (string)$_GET['id'];
        if (!ctype_digit($idRaw) || (int)$idRaw <= 0) {
            json_response(['success' => false, 'error' => 'ID pelanggan tidak valid'], 422);
        }
        $id = (int)$idRaw;

        $stmt = $pdo->prepare('SELECT id, nama, no_hp, alamat, created_at FROM pelanggan WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $pelanggan = $stmt->fetch();
        if (!$pelanggan) {
            json_response(['success' => false, 'error' => 'Pelanggan tidak ditemukan'], 404);
        }

        $hist = $pdo->prepare(
            'SELECT id, created_at, paket, status, berat_kg, catatan, kategori_ai, saran_ai
             FROM pesanan
             WHERE pelanggan_id = ?
             ORDER BY created_at DESC, id DESC'
        );
        $hist->execute([$id]);

        json_response([
            'success' => true,
            'pelanggan' => $pelanggan,
            'riwayat' => $hist->fetchAll(),
        ]);
    }

    $q = trim((string)($_GET['q'] ?? ''));
    if ($q === '') {
        $stmt = $pdo->query(
            'SELECT id, nama, no_hp, alamat, created_at
             FROM pelanggan
             ORDER BY nama ASC, id ASC
             LIMIT 100'
        );
        json_response(['success' => true, 'data' => $stmt->fetchAll()]);
    }

    $like = '%' . $q . '%';
    $stmt = $pdo->prepare(
        'SELECT id, nama, no_hp, alamat, created_at
         FROM pelanggan
         WHERE nama LIKE ? OR no_hp LIKE ?
         ORDER BY nama ASC, id ASC
         LIMIT 100'
    );
    $stmt->execute([$like, $like]);
    json_response(['success' => true, 'data' => $stmt->fetchAll()]);
}

if ($method === 'POST') {
    $data = json_input();
    $nama = trim((string)($data['nama'] ?? ''));
    $noHp = trim((string)($data['no_hp'] ?? ''));
    $alamat = trim((string)($data['alamat'] ?? ''));

    if ($nama === '' || $noHp === '' || $alamat === '') {
        json_response(['success' => false, 'error' => 'nama, no_hp, dan alamat wajib diisi'], 422);
    }
    if (mb_strlen($nama) > 100) {
        json_response(['success' => false, 'error' => 'Nama maksimal 100 karakter'], 422);
    }
    if (mb_strlen($noHp) > 20) {
        json_response(['success' => false, 'error' => 'Nomor HP maksimal 20 karakter'], 422);
    }

    $check = $pdo->prepare('SELECT id FROM pelanggan WHERE no_hp = ? LIMIT 1');
    $check->execute([$noHp]);
    if ($check->fetch()) {
        json_response(['success' => false, 'error' => 'Nomor HP sudah terdaftar untuk pelanggan lain'], 409);
    }

    try {
        $stmt = $pdo->prepare('INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)');
        $stmt->execute([$nama, $noHp, $alamat]);
        $newId = (int)$pdo->lastInsertId();

        $fetch = $pdo->prepare('SELECT id, nama, no_hp, alamat, created_at FROM pelanggan WHERE id = ?');
        $fetch->execute([$newId]);

        json_response([
            'success' => true,
            'id' => $newId,
            'data' => $fetch->fetch(),
        ], 201);
    } catch (PDOException $e) {
        if ((int)($e->errorInfo[1] ?? 0) === 1062) {
            json_response(['success' => false, 'error' => 'Nomor HP sudah terdaftar untuk pelanggan lain'], 409);
        }
        json_response(['success' => false, 'error' => 'Gagal menyimpan data pelanggan'], 500);
    }
}

json_response(['success' => false, 'error' => 'Metode tidak didukung'], 405);
