<?php

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../db.php';

header('Content-Type: application/json; charset=utf-8');

$metode = $_SERVER['REQUEST_METHOD'];

$peran = peran_dari_token();

if ($metode !== 'GET' && $peran !== 'admin') {
    kirim_json([
        'pesan' => 'Akses ditolak. Hanya admin yang boleh mengubah data.'
    ], 403);
}

switch ($metode) {
    case 'GET':
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        if (!ctype_digit($id)) {
            kirim_json([
                'pesan' => 'ID harus berupa angka'
            ], 400);
        }

        $stmt = $pdo->prepare(
            "SELECT * FROM mood WHERE mood_id = ?"
        );
        $stmt->execute([$id]);

        $data = $stmt->fetch();

        if (!$data) {
            kirim_json([
                'pesan' => 'Mood tidak ditemukan'
            ], 404);
        }

        kirim_json($data);
    }

    $stmt = $pdo->query("SELECT * FROM mood");
    $data = $stmt->fetchAll();

    kirim_json($data);
    break;

   case 'POST':
    $data = baca_json();

    $mood_name = trim($data['mood_name'] ?? '');
    $mood_emoji = trim($data['mood_emoji'] ?? '');
    $description = trim($data['description'] ?? '');

    if ($mood_name === '' || $mood_emoji === '') {
        kirim_json([
            'pesan' => 'Nama mood dan emoji wajib diisi'
        ], 422);
    }

    $stmt = $pdo->prepare(
        "INSERT INTO mood (mood_name, mood_emoji, description)
         VALUES (?, ?, ?)"
    );

    $stmt->execute([
        $mood_name,
        $mood_emoji,
        $description === '' ? null : $description
    ]);

    kirim_json([
        'pesan' => 'Mood berhasil ditambahkan',
        'data' => [
            'mood_id' => (int) $pdo->lastInsertId(),
            'mood_name' => $mood_name,
            'mood_emoji' => $mood_emoji,
            'description' => $description === '' ? null : $description
        ]
    ], 201);
    break;
        kirim_json([
            'pesan' => 'Metode tidak diizinkan'
        ], 405);
}