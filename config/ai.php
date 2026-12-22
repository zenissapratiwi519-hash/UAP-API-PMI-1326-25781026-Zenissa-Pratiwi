<?php
declare(strict_types=1);

require_once __DIR__ . '/env.php';

function omni_config(): array
{
    $secretPath = __DIR__ . '/secret.php';
    $secret = [];
    if (is_file($secretPath)) {
        $loaded = require $secretPath;
        if (is_array($loaded)) {
            $secret = $loaded;
        }
    }

    $envKey = getenv('OMNI_API_KEY');
    $envModel = getenv('OMNI_MODEL');

    $apiKey = trim((string)($envKey !== false ? $envKey : ($secret['OMNI_API_KEY'] ?? '')));
    $model = trim((string)($envModel !== false ? $envModel : ($secret['OMNI_MODEL'] ?? '')));

    // Anggap nilai placeholder sebagai belum dikonfigurasi
    $placeholders = [
        'ISI_API_KEY_OMNIROUTE_DI_SINI',
        'ISI_NAMA_MODEL_DI_SINI',
        'API_KEY_DARI_RUANG_UJIAN',
        'NAMA_MODEL_DARI_RUANG_UJIAN',
        'API_KEY_ANDA',
        'nama-model',
        'model-anda',
    ];
    if (in_array($apiKey, $placeholders, true)) {
        $apiKey = '';
    }
    if (in_array($model, $placeholders, true)) {
        $model = '';
    }

    return [
        'endpoint' => 'https://omni.ib-center.com/v1/chat/completions',
        'api_key' => $apiKey,
        'model' => $model,
        'timeout' => 15,
        'connect_timeout' => 5,
    ];
}
