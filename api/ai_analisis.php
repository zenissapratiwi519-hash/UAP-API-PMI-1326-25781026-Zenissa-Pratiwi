<?php
declare(strict_types=1);

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/ai.php';
require_auth();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    json_response(['success' => false, 'error' => 'Metode tidak didukung'], 405);
}

function ai_fallback(string $message, int $statusCode = 503): void
{
    json_response([
        'success' => false,
        'fallback' => true,
        'error' => $message,
        'kategori_ai' => null,
        'saran_ai' => null,
    ], $statusCode);
}

function extract_json_object(string $text): ?array
{
    $clean = trim($text);
    $clean = preg_replace('/^```(?:json)?\s*/i', '', $clean) ?? $clean;
    $clean = preg_replace('/\s*```$/', '', $clean) ?? $clean;

    $decoded = json_decode($clean, true);
    if (is_array($decoded)) {
        return $decoded;
    }

    if (preg_match('/\{[\s\S]*\}/', $clean, $matches) === 1) {
        $decoded = json_decode($matches[0], true);
        if (is_array($decoded)) {
            return $decoded;
        }
    }
    return null;
}

function sanitize_saran(string $saran): string
{
    $saran = trim(preg_replace('/\s+/', ' ', $saran) ?? $saran);
    // Pastikan tidak pernah menjanjikan noda pasti hilang
    if (preg_match('/\b(pasti\s+hilang|dijamin\s+hilang|100%\s*hilang|pasti\s+bersih\s+total|dijamin\s+bersih)\b/i', $saran) === 1) {
        $saran = preg_replace(
            '/\b(pasti\s+hilang|dijamin\s+hilang|100%\s*hilang|pasti\s+bersih\s+total|dijamin\s+bersih)\b/i',
            'diupayakan maksimal tanpa jaminan hilang sepenuhnya',
            $saran
        ) ?? $saran;
    }
    return $saran;
}

$data = json_input();
$catatan = trim((string)($data['catatan'] ?? ''));

if ($catatan === '') {
    json_response(['success' => false, 'error' => 'Catatan cucian wajib diisi untuk analisis AI'], 422);
}
if (mb_strlen($catatan) > 2000) {
    json_response(['success' => false, 'error' => 'Catatan cucian maksimal 2000 karakter'], 422);
}

$config = omni_config();
if ($config['api_key'] === '' || $config['model'] === '') {
    ai_fallback('Konfigurasi AI OmniRoute belum tersedia. Silakan pilih kategori secara manual dan tetap simpan pesanan.', 503);
}
if (!function_exists('curl_init')) {
    ai_fallback('Ekstensi PHP cURL tidak tersedia. Silakan pilih kategori secara manual dan tetap simpan pesanan.', 503);
}

$systemPrompt = 'Anda asisten operasional internal laundry. Tugas Anda membaca catatan cucian pelanggan, '
    . 'mengklasifikasikannya ke tepat satu kategori: "biasa", "noda", atau "rawan_luntur", '
    . 'serta memberi saran penanganan singkat (1-2 kalimat) dalam bahasa Indonesia. '
    . 'ATURAN PENTING: JANGAN PERNAH menjanjikan noda pasti hilang atau dijamin bersih total. '
    . 'Balas HANYA dengan JSON valid tanpa teks tambahan: {"kategori_ai":"biasa|noda|rawan_luntur","saran_ai":"..."}';

$userPrompt = 'Analisis catatan cucian berikut dan tentukan kategori serta saran penanganan singkat: ' . $catatan;

$payload = json_encode([
    'model' => $config['model'],
    'temperature' => 0.2,
    'messages' => [
        ['role' => 'system', 'content' => $systemPrompt],
        ['role' => 'user', 'content' => $userPrompt],
    ],
], JSON_UNESCAPED_UNICODE);

$ch = curl_init($config['endpoint']);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $config['api_key'],
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => (int)$config['timeout'],
    CURLOPT_CONNECTTIMEOUT => (int)$config['connect_timeout'],
]);

$response = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false || $curlError !== '') {
    ai_fallback('Layanan AI gagal dihubungi atau timeout. Silakan pilih kategori secara manual dan tetap simpan pesanan.', 503);
}

if ($httpCode < 200 || $httpCode >= 300) {
    ai_fallback('Layanan AI OmniRoute mengembalikan error HTTP ' . $httpCode . '. Silakan pilih kategori secara manual.', 502);
}

$body = json_decode((string)$response, true);
$content = (string)($body['choices'][0]['message']['content'] ?? '');
$result = extract_json_object($content);

$kategoriRaw = is_array($result) ? trim((string)($result['kategori_ai'] ?? '')) : '';
$kategori = strtolower(preg_replace('/[\s-]+/', '_', $kategoriRaw) ?? $kategoriRaw);
$saran = is_array($result) ? sanitize_saran((string)($result['saran_ai'] ?? '')) : '';

if (!in_array($kategori, ['biasa', 'noda', 'rawan_luntur'], true) || $saran === '') {
    ai_fallback('Respons AI tidak sesuai format. Silakan pilih kategori secara manual dan tetap simpan pesanan.', 502);
}

json_response([
    'success' => true,
    'fallback' => false,
    'kategori_ai' => $kategori,
    'saran_ai' => $saran,
    'pesan' => 'Hasil AI siap diperiksa. Petugas tetap dapat mengubah kategori sebelum menyimpan pesanan.',
]);
