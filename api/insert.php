<?php
require '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    $suhu = $data['esp_suhu'];
    $kelembapan = $data['esp_kelembapan'];

    $query = "INSERT INTO datasensor (esp_suhu, esp_kelembapan) VALUES ('$suhu', '$kelembapan')";
    mysqli_query($koneksi, $query);

    echo json_encode(["message" => "Data inserted successfully"]);
} else {
    echo json_encode(["error" => "No data received"]);
}
