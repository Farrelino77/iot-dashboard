<?php
$koneksi = mysqli_connect("localhost", "root", "", "iot_data");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>