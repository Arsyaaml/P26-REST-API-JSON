
<?php

function kirim_json($data, int $status = 200): void
{
    http_response_code($status);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        $data,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    exit;
}

function baca_json(): array
{
    $isi = file_get_contents('php://input');

    $data = json_decode($isi, true);

    if (!is_array($data)) {
        kirim_json([
            'pesan' => 'JSON tidak valid'
        ], 400);
    }

    return $data;
}

function peran_dari_token(): ?string
{
    global $config;

    $headers = function_exists('getallheaders')
        ? getallheaders()
        : [];

    $authorization = $headers['Authorization']
        ?? $headers['authorization']
        ?? $_SERVER['HTTP_AUTHORIZATION']
        ?? '';

    if ($authorization === '') {
        kirim_json([
            'pesan' => 'Token tidak ada'
        ], 401);
    }

    if (!preg_match('/^Bearer\s+(.+)$/i', $authorization, $matches)) {
        kirim_json([
            'pesan' => 'Token tidak valid'
        ], 401);
    }

    $token = trim($matches[1]);

    if (hash_equals($config['API_TOKEN_ADMIN'], $token)) {
        return 'admin';
    }

    if (hash_equals($config['API_TOKEN_BACA'], $token)) {
        return 'baca';
    }

    kirim_json([
        'pesan' => 'Token tidak valid'
    ], 401);
}

set_exception_handler(function ($e) {
    error_log($e->getMessage());

    kirim_json([
        'pesan' => 'Terjadi kesalahan pada server'
    ], 500);
});
