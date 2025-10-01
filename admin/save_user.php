<?php
require '../config/db.php';
require '../config/middleware.php';
isAdmin();

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password_plain = $_POST['password'];
    $role = $_POST['role'];

    $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password_hashed', '$role')";
    mysqli_query($koneksi, $query);

    header("Location: dashboard.php");
}
