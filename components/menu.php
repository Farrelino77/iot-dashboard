<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <aside id="mobile-menu" class="p-6 w-64 flex-shrink-0 bg-gray-900 border-l border-gray-700/50 fixed top-0 h-full z-40 right-0 transform translate-x-full transition-transform duration-300 ease-in-out md:relative md:left-0 md:translate-x-0 md:border-l-0 md:border-r">
            <div class="flex items-center space-x-3 mb-10">
                <div class="p-3 bg-green-500/10 rounded-xl"><i class="fas fa-fish text-blue-400 text-xl"></i></div>
                <h2 class="text-xl font-bold text-white">Feed<span class="text-blue-400">Dash</span></h2>
            </div>

            <nav class="space-y-4 text-center">
                <a href="index.php" class="card card-nav-active block rounded-xl py-5">
                    <i class="fas fa-fire text-blue-400 text-2xl mb-2"></i>
                    <span class="text-sm font-medium text-white">Live Data</span>
                </a>
                <a href="settings.php" class="card block rounded-xl py-5 text-gray-300 hover:text-white">
                    <i class="fas fa-cogs text-2xl mb-2"></i>
                    <span class="text-sm font-medium">Settings</span>
                </a>
                <a href="#" class="card block rounded-xl py-5 text-gray-300 hover:text-white">
                    <i class="fas fa-history text-2xl mb-2"></i>
                    <span class="text-sm font-medium">History</span>
                </a>
            </nav>
            
            <a href="logout.php" class="w-full mt-10 text-white bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg flex items-center justify-center space-x-3"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </aside>
</body>
</html>