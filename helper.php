
<?php

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

function validasi_mhs(array $data): array {
    $errors = [];

    $nama = trim($data['nama'] ?? '');
    $nim = trim($data['nim'] ?? '');
    $email = trim($data['email'] ?? '');


    if ($nama === '') {
        $errors[] = "Nama wajib diisi.";
    }

   
    if (!preg_match('/^[0-9]{8}$/', $nim)) {
        $errors[] = "NIM harus 8 digit.";
    }


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid.";
    }

    return $errors;
}
