<?php
header("Access-Control-Allow-Origin: *");  // Mengizinkan akses dari semua origin
header("Content-Type: application/json");  // Mengatur tipe konten menjadi JSON

// Koneksi ke database
require_once 'C:/xampp/htdocs/iot-dashboard/config/db.php';  // Sesuaikan dengan lokasi file db.php kamu

// Mengambil data terakhir dari tabel datasensor
$query = "SELECT esp_suhu, esp_kelembapan, timestamp FROM datasensor ORDER BY id DESC LIMIT 1";
$result = $koneksi->query($query);

if ($result) {
    if ($result->num_rows > 0) {
        // Ambil data
        $row = $result->fetch_assoc();
        
        // Membentuk response JSON
        $response = [
            'temperature' => $row['esp_suhu'],
            'humidity' => $row['esp_kelembapan'],
            'timestamp' => $row['timestamp'],
            'sisaPakan' => rand(20, 100) // Anggap data ini didapat dari perhitungan atau sensor lainnya
        ];
        
        // Kirim response JSON
        echo json_encode($response);
    } else {
        echo json_encode([
            'error' => 'Data tidak ditemukan'
        ]);
    }
} else {
    // Jika query gagal
    echo json_encode([
        'error' => 'Query gagal dijalankan'
    ]);
}
