<?php
require_once '../config/middleware.php';
isLoggedIn();  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Fish Feeder Settings</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Font -->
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
            box-shadow: 0 10px 25px rgba(37, 91, 239, 0.3), 0 0 0 1px rgba(37, 91, 239, 0.3);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 text-gray-100">

    <div class="w-full max-w-6xl rounded-2xl overflow-hidden flex flex-col md:flex-row shadow-xl bg-gradient-to-br from-gray-900 to-gray-800 border border-gray-700/50">
        
        <!-- Sidebar -->
        <!-- <aside class="p-6 w-full md:w-64 flex-shrink-0 border-r border-gray-700/50">
            <div class="flex items-center space-x-3 mb-10">
                <div class="p-3 bg-green-500/10 rounded-xl">
                    <i class="fas fa-fish text-blue-400 text-xl"></i>
                </div>
                <h2 class="text-xl font-bold text-white">
                    Feed<span class="text-blue-400">Dash</span>
                </h2>
            </div>

            <nav class="space-y-2">
                <a href="index.php" class="pill flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white">
                    <i class="fas fa-fire w-5"></i>
                    <span>Live Data</span>
                </a>
                <a href="settings.php" class="pill active flex items-center space-x-3 px-4 py-3 rounded-lg text-white">
                    <i class="fas fa-cogs text-blue-400 w-5"></i>
                    <span>Settings</span>
                </a>
                <a href="#" class="pill flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white">
                    <i class="fas fa-history w-5"></i>
                    <span>History</span>
                </a>
            </nav>

                <a href="logout.php" button id="logoutBtn" class="w-full mt-6 text-white bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg flex items-center space-x-3">                
                    <i class="fas fa-sign-out-alt"></i>                
                    <span>Logout</span>            
                </a>
        </aside> -->

        <?php require_once '../app/layout/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-8">

            <!-- Header -->
            <header class="mb-8">
                <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">
                    Settings for <span class="text-blue-400">Smart Fish Feeder</span>
                </h1>
            </header>

            <!-- Settings Section -->
            <section class="grid grid-cols-1 md:grid-cols-1 gap-5">

                <!-- Feeding Amount Card -->
                <div class="card rounded-xl p-6">
                    <h2 class="text-sm font-medium text-gray-400 mb-4">Feeding Amount</h2>
                    <div class="mb-4">
                        <label for="feeding-amount" class="block text-gray-300 mb-2">Select Amount:</label>
                        <select id="feeding-amount" name="feeding_amount" class="w-full p-2 rounded-lg bg-gray-700 text-gray-300">
                            <option value="10">Small</option>
                            <option value="20">Medium</option>
                            <option value="30">Large</option>
                        </select>
                    </div>
                    <button class="mt-4 w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-lg">
                        Save Settings
                    </button>
                
                
                </div>
            </section>

            <!-- Footer -->
            <div class="mt-10 pt-6 border-t border-gray-700/30 text-center text-xs text-gray-500">
                This dashboard was crafted by <span class="signature">Farrelino, Faisal, Naura</span> • <i class="fas fa-heart text-red-400 mx-1"></i>
            </div>
        </main>
    </div>

</body>
</html>