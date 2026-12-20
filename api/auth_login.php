<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    $data = json_input();
    $username = trim((string)($data['username'] ?? ''));
    $password = (string)($data['password'] ?? '');

    if ($username === '' || $password === '') {
        json_response(['success' => false, 'error' => 'Username dan password wajib diisi'], 422);
    }

    $stmt = $pdo->prepare('SELECT id, username, password, nama FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, (string)$user['password'])) {
        json_response(['success' => false, 'error' => 'Username atau password salah'], 401);
    }

    session_regenerate_id(true);
    $_SESSION['petugas'] = [
        'id' => (int)$user['id'],
        'username' => (string)$user['username'],
        'nama' => (string)$user['nama'],
    ];

    json_response([
        'success' => true,
        'petugas' => $_SESSION['petugas'],
    ]);
}

if ($method === 'GET') {
    if (!empty($_SESSION['petugas']) && is_array($_SESSION['petugas'])) {
        json_response([
            'success' => true,
            'authenticated' => true,
            'petugas' => $_SESSION['petugas'],
        ]);
    }
    json_response([
        'success' => true,
        'authenticated' => false,
        'petugas' => null,
    ]);
}

if ($method === 'DELETE') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'] ?: '/',
            $params['domain'] ?: '',
            (bool)$params['secure'],
            (bool)$params['httponly']
        );
    }
    session_destroy();
    json_response(['success' => true, 'message' => 'Logout berhasil']);
}

json_response(['success' => false, 'error' => 'Metode tidak didukung'], 405);
