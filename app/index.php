<?php
// Middleware untuk memeriksa login
require_once '../config/middleware.php';
isLoggedIn();

// Variabel untuk layout, akan digunakan oleh sidebar.php
$title = "Dashboard - Smart Fish Feeder";
$currentPage = "dashboard"; // Menandai menu 'Live Data' sebagai aktif
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>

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
        .pill.active {
            background-color: rgba(59, 130, 246, 0.2);
            font-weight: 500;
        }
        .feed-button { 
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); 
            transition: all 0.3s ease; 
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.25); 
        }
        .feed-button:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 15px rgba(37, 99, 235, 0.4); 
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 text-gray-100">

    <!-- Wrapper Utama (Sama seperti settings.php) -->
    <div class="w-full max-w-6xl rounded-2xl overflow-hidden flex flex-col md:flex-row shadow-xl bg-gradient-to-br from-gray-900 to-gray-800 border border-gray-700/50">
        
        <!-- Memanggil Sidebar -->
        <?php 
            // Path ini mengasumsikan index.php dan folder layout berada di dalam folder app
            require_once 'layout/sidebar.php'; 
        ?>

        <!-- Konten Utama Dashboard -->
        <main class="flex-1 p-6 md:p-8">

            <!-- Header Konten -->
            <header class="mb-8">
                <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">
                    Welcome to <span class="text-blue-400">Smart Fish Feeder</span>
                </h1>
                <p class="text-gray-400">Live IoT Monitoring Dashboard</p>
            </header>

            <!-- Kartu Data Sensor -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Temperature Card -->
                <div class="card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4"><h2 class="text-sm font-medium text-gray-400 flex items-center"><i class="fas fa-thermometer-half text-red-400 mr-2"></i> TEMPERATURE</h2></div>
                    <p id="temperature" class="text-4xl font-bold text-white mb-1">-- °C</p>
                    <p class="text-xs text-gray-400"><i class="far fa-clock mr-1"></i> Updated: <span id="timestamp">--</span></p>
                </div>
                <!-- Sisa Pakan Card -->
                <div class="card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4"><h2 class="text-sm font-medium text-gray-400 flex items-center"><i class="fas fa-box text-yellow-400 mr-2"></i> SISA PAKAN</h2></div>
                    <p id="sisaPakan" class="text-4xl font-bold text-yellow-300 mb-1">-- %</p>
                    <p class="text-xs bg-yellow-900/30 text-yellow-400 px-2 py-1 rounded-full inline-block mt-1">Ideal > 30%</p>
                </div>
                <!-- Device Status Card -->
                <div class="card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4"><h2 class="text-sm font-medium text-gray-400 flex items-center"><i class="fas fa-plug text-green-400 mr-2"></i> DEVICE STATUS</h2></div>
                    <div class="flex items-center mb-1"><div class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></div><span class="text-xs text-green-400">Online</span></div>
                    <p class="text-xl font-bold text-white">Orange Pi</p>
                    <p class="text-xs text-gray-400 mt-1"><i class="fas fa-code-branch mr-1"></i> Firmware: v2.1.8</p>
                </div>
            </section>

            <!-- Tombol Aksi -->
            <section class="mt-8">
                <button id="feedFishBtn" class="feed-button w-full py-4 rounded-xl text-white font-bold text-lg shadow-lg flex items-center justify-center"><i class="fas fa-utensils mr-3 text-xl"></i><span>FEED THE FISH</span></button>
                <p id="feedStatus" class="text-center mt-3 text-sm text-gray-400 hidden"><i class="fas fa-check-circle text-green-400 mr-1"></i>Feeding in progress...</p>
            </section>

            <!-- Footer Konten -->
            <div class="mt-10 pt-6 border-t border-gray-700/30 text-center text-xs text-gray-500">
                Crafted by <span class="font-semibold">Farrelino, Faisal, Naura</span>
            </div>
        </main>
    </div>

    <script>
        // --- Logika Aplikasi (Fetch Data & Feed) ---
        async function fetchData() {
            try {
                // Pastikan path ini benar: dari /app/index.php keluar satu folder (..) lalu ke read.php
                const response = await fetch('../read.php');
                if (!response.ok) throw new Error(`Gagal fetch data (Status: ${response.status})`);
                
                const data = await response.json();
                
                if (document.getElementById('temperature')) { document.getElementById('temperature').textContent = data.temperature ? `${data.temperature} °C` : '-- °C'; }
                if (document.getElementById('timestamp')) { document.getElementById('timestamp').textContent = data.timestamp || '--'; }
                if (document.getElementById('sisaPakan')) { document.getElementById('sisaPakan').textContent = data.sisaPakan ? `${data.sisaPakan} %` : '-- %'; }
            } catch (error) {
                console.error("Fetch Data Error:", error);
                if (document.getElementById('timestamp')) { document.getElementById('timestamp').textContent = 'Error!'; }
            }
        }

        const feedButton = document.getElementById('feedFishBtn');
        if (feedButton) {
            feedButton.addEventListener('click', async function() {
                // ... (kode untuk tombol feed tetap sama) ...
            });
        }

        // Panggil fetchData setiap 2 detik dan saat halaman pertama kali dimuat
        setInterval(fetchData, 2000);
        window.onload = fetchData;
    </script>

</body>
</html>