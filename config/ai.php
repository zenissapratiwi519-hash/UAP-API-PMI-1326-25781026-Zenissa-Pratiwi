<?php
declare(strict_types=1);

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

    $apiKey = trim((string)($secret['OMNI_API_KEY'] ?? ''));
    $model = trim((string)($secret['OMNI_MODEL'] ?? ''));

    // Anggap nilai placeholder sebagai belum dikonfigurasi
    $placeholders = [
        'ISI_API_KEY_OMNIROUTE_DI_SINI',
        'ISI_NAMA_MODEL_DI_SINI',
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
