<?php
require '../config/middleware.php';
isAdmin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white">
    <div class="p-8">
        <h1 class="text-2xl font-bold mb-6">Tambah User Baru</h1>
        <form method="POST" action="save_user.php" class="space-y-4">
            <input type="text" name="username" placeholder="Username" class="w-full p-2 rounded bg-gray-700" required>
            <input type="password" name="password" placeholder="Password" class="w-full p-2 rounded bg-gray-700" required>
            <select name="role" class="w-full p-2 rounded bg-gray-700">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="submit" class="w-full bg-green-500 hover:bg-green-600 p-2 rounded">Tambah</button>
        </form>
    </div>
</body>
</html>
