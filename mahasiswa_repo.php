
<?php

require_once __DIR__ . '/db.php';

// Mengambil semua data mahasiswa
function mhs_semua(): array {
    global $pdo;

    $stmt = $pdo->query(
        "SELECT * FROM mahasiswa ORDER BY id DESC"
    );

    return $stmt->fetchAll();
}

// Mencari mahasiswa berdasarkan ID
function mhs_cari(int $id): ?array {
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT * FROM mahasiswa WHERE id = ?"
    );

    $stmt->execute([$id]);

    $data = $stmt->fetch();

    return $data ?: null;
}

// Menambahkan mahasiswa
function mhs_tambah(array $data): string {
    global $pdo;

    $stmt = $pdo->prepare(
        "INSERT INTO mahasiswa (nama, nim, email)
         VALUES (?, ?, ?)"
    );

    $stmt->execute([
        $data['nama'],
        $data['nim'],
        $data['email']
    ]);

    return $pdo->lastInsertId();
}

// Mengubah mahasiswa
function mhs_ubah(int $id, array $data): bool {
    global $pdo;

    $stmt = $pdo->prepare(
        "UPDATE mahasiswa
         SET nama = ?, nim = ?, email = ?
         WHERE id = ?"
    );

    return $stmt->execute([
        $data['nama'],
        $data['nim'],
        $data['email'],
        $id
    ]);
}

// Menghapus mahasiswa
function mhs_hapus(int $id): bool {
    global $pdo;

    $stmt = $pdo->prepare(
        "DELETE FROM mahasiswa WHERE id = ?"
    );

    return $stmt->execute([$id]);
}
