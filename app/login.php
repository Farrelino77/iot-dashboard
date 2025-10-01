<?php
session_start();
require '../config/db.php';

// Jika pengguna sudah login, arahkan ke dashboard yang sesuai
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = null;

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password_input = $_POST['password'];

    // Gunakan Prepared Statements untuk keamanan maksimal
    $stmt = mysqli_prepare($koneksi, "SELECT id, username, password, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user && password_verify($password_input, $user['password'])) {
        // Regenerasi ID session untuk keamanan
        session_regenerate_id(true);

        $_SESSION['login'] = true;
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id']; // Simpan info user jika perlu

        if ($user['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Fish Feeder</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
        .card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(74, 222, 128, 0.1);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 text-gray-100">

    <div class="flex items-center space-x-3 mb-8">
        <div class="p-3 bg-green-500/10 rounded-xl">
            <i class="fas fa-fish text-blue-400 text-2xl"></i>
        </div>
        <h2 class="text-3xl font-bold text-white">
            Feed<span class="text-blue-400">Dash</span>
        </h2>
    </div>

    <form method="POST" class="card w-full max-w-md p-8 rounded-2xl shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6 text-center">Login to Your Account</h2>

        <?php if (isset($error)): ?>
        <div class="bg-red-500/20 text-red-300 p-3 rounded-lg mb-4 text-center text-sm">
            <?= htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <div class="mb-4">
            <label for="username" class="block text-sm font-medium text-gray-300 mb-2">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" class="w-full p-3 rounded-lg bg-slate-800/50 border border-gray-700 text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500/0 outline-none transition" required>
        </div>
        
        <div class="mb-6">
            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" class="w-full p-3 rounded-lg bg-slate-800/50 border border-gray-700 text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500/0 outline-none transition" required>
        </div>
        
        <button type="submit" name="submit" class="w-full py-3 rounded-lg text-white font-bold text-lg transition duration-300 ease-in-out transform hover:scale-105" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);">
            Login
        </button>
    </form>
    
    <div class="mt-8 text-xs text-gray-500 text-center">
        Crafted by Farrelino, Faisal, Naura
    </div>

</body>
</html>