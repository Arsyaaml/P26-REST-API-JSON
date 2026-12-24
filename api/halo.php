
<?php

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    "status" => "success",
    "pesan" => "Halo! API P26 berhasil dijalankan."
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
