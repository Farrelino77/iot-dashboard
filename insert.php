<?php
require "db.php";  // Pastikan ini adalah file koneksi ke database

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Mendapatkan data yang dikirim melalui POST (body)
$data = json_decode(file_get_contents("php://input"), true);

// Mengambil data suhu dan kelembapan
$suhu = $data['esp_suhu'] ?? null;
$kelembapan = $data['esp_kelembapan'] ?? null;

// Validasi suhu dan kelembapan
if ($suhu !== null && $kelembapan !== null) {
    // Pastikan data yang diterima adalah angka
    if (is_numeric($suhu) && is_numeric($kelembapan)) {
        // Menyiapkan query menggunakan prepared statement untuk mencegah SQL injection
        $stmt = $koneksi->prepare("INSERT INTO datasensor (esp_suhu, esp_kelembapan) VALUES (?, ?)");
        $stmt->bind_param("dd", $suhu, $kelembapan);  // 'd' menunjukkan tipe data double (angka desimal)

        // Eksekusi query dan cek apakah berhasil
        if ($stmt->execute()) {
            echo json_encode(["message" => "Data masuk bro - Suhu: $suhu, Kelembapan: $kelembapan"]);
        } else {
            echo json_encode(["error" => "Gagal memasukkan data: " . $stmt->error]);
        }

        // Menutup statement
        $stmt->close();
    } else {
        echo json_encode(["error" => "Data suhu dan kelembapan harus berupa angka"]);
    }
} else {
    echo json_encode(["error" => "Data tidak lengkap. Pastikan suhu dan kelembapan dikirim"]);
}
?>

C:\xampp\htdocs\iot-dashboard\insert.php