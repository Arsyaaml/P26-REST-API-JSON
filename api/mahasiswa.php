
<?php

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helper.php';


function isian_mhs(): array
{
    $data = baca_json();
    $errors = validasi_mhs($data);

    if (!empty($errors)) {
        kirim_json([
            'pesan' => 'Validasi gagal',
            'rinci' => $errors
        ], 422);
    }

    return [
        'nama' => trim($data['nama']),
        'nim' => trim($data['nim']),
        'email' => trim($data['email'])
    ];
}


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
                kirim_json(['pesan' => 'ID harus berupa angka'], 400);
            }

            $stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
            $stmt->execute([$id]);
            $mahasiswa = $stmt->fetch();

            if (!$mahasiswa) {
                kirim_json(['pesan' => 'Mahasiswa tidak ditemukan'], 404);
            }

            kirim_json([
                'pesan' => 'Data mahasiswa ditemukan',
                'data' => $mahasiswa
            ]);
        }

        $stmt = $pdo->query("SELECT * FROM mahasiswa");
        $mahasiswa = $stmt->fetchAll();

        kirim_json([
            'pesan' => 'Berhasil mengambil data mahasiswa',
            'data' => $mahasiswa
        ]);

    case 'POST':

        $data = isian_mhs();

        $stmt = $pdo->prepare(
            "INSERT INTO mahasiswa (nama, nim, email) VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $data['nama'],
            $data['nim'],
            $data['email']
        ]);

        $id = $pdo->lastInsertId();

        kirim_json([
            'pesan' => 'Mahasiswa berhasil ditambahkan',
            'data' => [
                'id' => $id,
                'nama' => $data['nama'],
                'nim' => $data['nim'],
                'email' => $data['email']
            ]
        ], 201);

    case 'PUT':

        if (!isset($_GET['id'])) {
            kirim_json([
                'pesan' => 'ID wajib diisi'
            ], 400);
        }

        $id = $_GET['id'];

        if (!ctype_digit($id)) {
            kirim_json([
                'pesan' => 'ID harus berupa angka'
            ], 400);
        }

        $data = isian_mhs();

        $stmt = $pdo->prepare(
            "UPDATE mahasiswa SET nama = ?, nim = ?, email = ? WHERE id = ?"
        );

        $stmt->execute([
            $data['nama'],
            $data['nim'],
            $data['email'],
            $id
        ]);

        if ($stmt->rowCount() === 0) {
            $cek = $pdo->prepare("SELECT id FROM mahasiswa WHERE id = ?");
            $cek->execute([$id]);

            if (!$cek->fetch()) {
                kirim_json([
                    'pesan' => 'Mahasiswa tidak ditemukan'
                ], 404);
            }
        }

        kirim_json([
            'pesan' => 'Mahasiswa berhasil diperbarui'
        ]);

    case 'DELETE':

        if (!isset($_GET['id'])) {
            kirim_json([
                'pesan' => 'ID wajib diisi'
            ], 400);
        }

        $id = $_GET['id'];

        if (!ctype_digit($id)) {
            kirim_json([
                'pesan' => 'ID harus berupa angka'
            ], 400);
        }

        $stmt = $pdo->prepare(
            "DELETE FROM mahasiswa WHERE id = ?"
        );

        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            kirim_json([
                'pesan' => 'Mahasiswa tidak ditemukan'
            ], 404);
        }

        kirim_json([
            'pesan' => 'Mahasiswa berhasil dihapus'
        ]);

    default:

        kirim_json([
            'pesan' => 'Metode tidak diizinkan'
        ], 405);
}
