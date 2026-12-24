# Dokumentasi REST API Mood

## 1. Informasi API

- Nama Resource: Mood
- Endpoint: http://localhost/p26/api/mood.php
- Database: kampus
- Tabel: mood
- Format data: JSON
- Autentikasi: Bearer Token

## 2. Daftar Endpoint

| Method | Endpoint           | Fungsi                        |
| ------ | ------------------ | ----------------------------- |
| GET    | /api/mood.php      | Mengambil semua mood          |
| GET    | /api/mood.php?id=1 | Mengambil mood berdasarkan ID |
| POST   | /api/mood.php      | Menambahkan mood baru         |

## 3. Contoh Request POST

```json
{
  "mood_name": "Excited2",
  "mood_emoji": "🤩",
  "description": "Feeling very excited"
}
```

## 4. Aturan Validasi

- mood_name wajib diisi dan harus unik.
- mood_emoji wajib diisi.
- description boleh kosong.

## 5. Kode Status HTTP

| Status | Keterangan                       |
| ------ | -------------------------------- |
| 200    | Request berhasil                 |
| 201    | Data berhasil ditambahkan        |
| 400    | JSON atau ID tidak valid         |
| 401    | Token tidak ada atau tidak valid |
| 403    | Akses ditolak                    |
| 404    | Data tidak ditemukan             |
| 405    | Metode tidak diizinkan           |
| 422    | Validasi gagal                   |
| 500    | Kesalahan server                 |

## 6. Autentikasi

Gunakan header:

Authorization: Bearer TOKEN

Token admin digunakan untuk menambah data.
Token baca hanya digunakan untuk membaca data.

## 7. Frontend

Halaman mood.html menggunakan JavaScript fetch()
untuk mengambil dan menampilkan data dari API.
