<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$gasUrl = getenv('GAS_WEBAPP_URL') ?: '';
$apiKey = getenv('API_SECRET_KEY') ?: '';

if ($gasUrl === '' || $apiKey === '') {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'Konfigurasi server belum lengkap (GAS_WEBAPP_URL / API_SECRET_KEY).'
    ]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($method === 'GET') {
    $query = $_GET;
    $query['api_key'] = $apiKey;

    $separator = str_contains($gasUrl, '?') ? '&' : '?';
    $targetUrl = $gasUrl . $separator . http_build_query($query);

    $ch = curl_init($targetUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_CONNECTTIMEOUT => 10,
    ]);
    $response = curl_exec($ch);
    $errno = curl_errno($ch);
    $error = curl_error($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($errno !== 0) {
        http_response_code(502);
        echo json_encode(['ok' => false, 'message' => 'Gagal menghubungi server data: ' . $error]);
        exit;
    }

    http_response_code($httpCode >= 200 && $httpCode < 600 ? $httpCode : 200);
    echo $response;
    exit;
}

if ($method === 'POST') {
    $rawInput = file_get_contents('php://input') ?: '{}';
    $decoded = json_decode($rawInput, true);

    if (!is_array($decoded)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'message' => 'Format JSON tidak valid.']);
        exit;
    }

    // Batasi ukuran payload sederhana
    if (strlen($rawInput) > 262144) {
        http_response_code(413);
        echo json_encode(['ok' => false, 'message' => 'Payload terlalu besar.']);
        exit;
    }

    $decoded['api_key'] = $apiKey;
    $payload = json_encode($decoded, JSON_UNESCAPED_UNICODE);

    $ch = curl_init($gasUrl);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 45,
        CURLOPT_CONNECTTIMEOUT => 10,
    ]);
    $response = curl_exec($ch);
    $errno = curl_errno($ch);
    $error = curl_error($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($errno !== 0) {
        http_response_code(502);
        echo json_encode(['ok' => false, 'message' => 'Gagal mengirim data ke server: ' . $error]);
        exit;
    }

    http_response_code($httpCode >= 200 && $httpCode < 600 ? $httpCode : 200);
    echo $response;
    exit;
}

http_response_code(405);
echo json_encode(['ok' => false, 'message' => 'Method tidak diizinkan.']);
