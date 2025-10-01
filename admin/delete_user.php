<?php
require '../config/middleware.php';
require '../config/db.php';
isAdmin();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $query = "DELETE FROM users WHERE id = $id";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header('Location: dashboard.php'); // sukses kembali ke dashboard
        exit();
    } else {
        echo "Gagal menghapus user.";
    }
} else {
    echo "ID tidak ditemukan.";
}
?>
