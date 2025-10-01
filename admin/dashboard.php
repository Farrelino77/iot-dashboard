<?php
require_once '../config/middleware.php';
require_once '../config/db.php';
isAdmin();

// Ambil semua data user dan simpan dalam array
$query = "SELECT id, username, role FROM users ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($koneksi));
}

$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - User Management</title>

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
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(37, 91, 239, 0.2);
        }
        .nav-link.active {
            background: rgba(59, 130, 246, 0.2); /* Biru dengan transparansi */
            color: #60a5fa; /* Teks Biru terang */
        }
        .nav-link:not(.active):hover {
            background: rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 text-gray-100">

    <div class="w-full max-w-6xl rounded-2xl overflow-hidden flex flex-col md:flex-row shadow-xl bg-gradient-to-br from-gray-900 to-gray-800 border border-gray-700/50">
        
        <aside class="p-6 w-full md:w-64 flex-shrink-0 border-b md:border-b-0 md:border-r border-gray-700/50">
            <div class="flex items-center space-x-3 mb-10">
                <div class="p-3 bg-blue-500/10 rounded-xl">
                    <i class="fas fa-user-shield text-blue-400 text-xl"></i>
                </div>
                <h2 class="text-xl font-bold text-white">
                    Admin<span class="text-blue-400">Panel</span>
                </h2>
            </div>

            <nav class="space-y-2">
                <a href="dashboard.php" class="nav-link active flex items-center space-x-3 px-4 py-3 rounded-lg">
                    <i class="fas fa-users w-5"></i>
                    <span>User Management</span>
                </a>
                <a href="add_user.php" class="nav-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300">
                    <i class="fas fa-user-plus w-5"></i>
                    <span>Add User</span>
                </a>
                <a href="../layout/index.php" class="nav-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Live Dashboard</span>
                </a>
            </nav>

            <a href="../layout/logout.php" class="block w-full text-center mt-10 text-white bg-red-600/80 hover:bg-red-600 px-4 py-2 rounded-lg">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </a>
        </aside>

        <main class="flex-1 p-6 md:p-8 overflow-y-auto" style="height: 90vh;">
            <header class="mb-8">
                <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">
                    User <span class="text-blue-400">Management</span>
                </h1>
                <p class="text-gray-400">
                    Kelola semua pengguna yang terdaftar di sistem.
                </p>
            </header>

            <div class="hidden md:block card rounded-xl overflow-hidden">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="px-6 py-4 bg-gray-800/50 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 bg-gray-800/50 text-left text-xs font-medium uppercase tracking-wider">Username</th>
                            <th class="px-6 py-4 bg-gray-800/50 text-left text-xs font-medium uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 bg-gray-800/50 text-center text-xs font-medium uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700/50">
                        <?php if(!empty($users)): ?>
                            <?php foreach($users as $user) : ?>
                                <tr class="hover:bg-gray-800/40 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($user['id']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium"><?= htmlspecialchars($user['username']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full <?= $user['role'] == 'admin' ? 'bg-blue-500/30 text-blue-300' : 'bg-green-500/30 text-green-300'; ?>">
                                            <?= htmlspecialchars($user['role']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <form action="delete_user.php" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus user ini?');">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']); ?>">
                                            <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-medium">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-400">Belum ada pengguna.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-4">
                <?php if(!empty($users)): ?>
                    <?php foreach($users as $user) : ?>
                        <div class="card p-4 rounded-xl">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-lg font-bold"><?= htmlspecialchars($user['username']); ?></p>
                                    <p class="text-sm text-gray-400">ID: <?= htmlspecialchars($user['id']); ?></p>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full <?= $user['role'] == 'admin' ? 'bg-blue-500/30 text-blue-300' : 'bg-green-500/30 text-green-300'; ?>">
                                    <?= htmlspecialchars($user['role']); ?>
                                </span>
                            </div>
                            <div class="mt-4 pt-3 border-t border-gray-700/50">
                                <form action="delete_user.php" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus user ini?');">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']); ?>">
                                    <button type="submit" class="w-full text-center bg-red-600/80 hover:bg-red-600 text-white py-2 rounded-lg">Hapus User</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card p-4 rounded-xl text-center text-gray-400">
                        <p>Belum ada pengguna.</p>
                    </div>
                <?php endif; ?>
            </div>

        </main>
    </div>

</body>
</html>