<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

function require_auth(): array
{
    if (empty($_SESSION['petugas']) || !is_array($_SESSION['petugas'])) {
        json_response(['success' => false, 'error' => 'Autentikasi petugas diperlukan'], 401);
    }
    return $_SESSION['petugas'];
}

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath((string)$_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        json_response(['success' => false, 'error' => 'Metode tidak didukung'], 405);
    }
    $petugas = require_auth();
    json_response([
        'success' => true,
        'authenticated' => true,
        'petugas' => $petugas,
    ]);
}
