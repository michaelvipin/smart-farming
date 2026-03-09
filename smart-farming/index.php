<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Smart Farming Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">

    <nav class="flex items-center justify-between px-8 py-4 bg-white shadow-sm">
        <div class="flex items-center gap-2">
            <div class="bg-green-600 p-2 rounded-lg">
                <i class="fas fa-seedling text-white text-xl"></i>
            </div>
            <span class="text-2xl font-bold text-gray-800 tracking-tight">Smart Farming</span>
        </div>
        
    </nav>

    <header class="relative bg-green-900 py-20 px-8 overflow-hidden">
        <div class="max-w-6xl mx-auto relative z-10">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">
                Precision Agriculture <br><span class="text-green-400">Powered by Data.</span>
            </h1>
            <p class="text-green-100 text-lg md:text-xl max-w-2xl mb-10">
                Monitor soil health, automate irrigation, and manage livestock from a single interface. Choose your gateway below to begin.
            </p>
        </div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-green-800 rounded-full opacity-50"></div>
    </header>

    <main class="max-w-6xl mx-auto px-8 -mt-16 relative z-20 pb-20">
        <div class="grid md:grid-cols-2 gap-8">
            
            <div class="bg-white rounded-2xl shadow-xl p-8 border-t-4 border-green-500 hover:transform hover:-translate-y-2 transition duration-300">
                <div class="flex items-center justify-between mb-6">
                    <div class="bg-green-100 p-4 rounded-full">
                        <i class="fas fa-tractor text-green-600 text-3xl"></i>
                    </div>
                    <span class="text-sm font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full uppercase">Field Access</span>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Farmer Portal</h2>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    Access real-time crop data, weather forecasts, and livestock health alerts. Manage your daily field operations and equipment.
                </p>
                <a href="/smart-farming/auth/login.php" class="block w-full text-center bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-green-200">
                    Login as Farmer
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-8 border-t-4 border-blue-500 hover:transform hover:-translate-y-2 transition duration-300">
                <div class="flex items-center justify-between mb-6">
                    <div class="bg-blue-100 p-4 rounded-full">
                        <i class="fas fa-user-shield text-blue-600 text-3xl"></i>
                    </div>
                    <span class="text-sm font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full uppercase">System Control</span>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Admin Dashboard</h2>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    Manage system users, monitor IoT gateway uptime, analyze regional yield reports, and configure global sensor thresholds.
                </p>
                <a href="/smart-farming/auth/login.php" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-blue-200">
                    Login as Administrator
                </a>
            </div>

        </div>

       
    </main>

    <footer class="bg-gray-800 text-gray-400 py-8 px-8 text-center text-sm">
        <p>&copy; 2026 TerraSmart Agriculture Systems. All rights reserved.</p>
    </footer>

</body>
</html>