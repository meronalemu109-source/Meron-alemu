<?php
require_once 'functions.php';
require_once 'config.php';
requireAuth();

$userData = getUserData($_SESSION['user_id'], $conn);
$lastActivity = $_SESSION['last_activity'] ?? time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | AuthFlow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="animated-bg">
    <div class="min-h-screen p-6 md:p-10">
        <div class="max-w-5xl mx-auto">
            <!-- Welcome Header -->
            <div class="glass-card p-6 md:p-8 mb-6 animate-float">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="text-5xl wave-hand">👋</div>
                            <div>
                                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-800">
                                    Welcome, <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                        <?php echo htmlspecialchars($_SESSION['user']); ?>
                                    </span>!
                                </h1>
                                <p class="text-gray-500 mt-1 flex items-center gap-2">
                                    <i class="fas fa-envelope text-indigo-400"></i> 
                                    <?php echo htmlspecialchars($_SESSION['user_email']); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="bg-indigo-100 px-4 py-2 rounded-full text-indigo-700 text-sm font-semibold flex items-center gap-1">
                            <i class="fas fa-shield-alt"></i> Secure Session
                        </div>
                        <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-full font-semibold transition-all flex items-center gap-2 shadow-md hover:shadow-lg transform hover:scale-105">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Stats Grid -->
            <div class="grid md:grid-cols-3 gap-5 mb-8">
                <div class="dashboard-card">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-check-circle text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Status</p>
                            <p class="font-bold text-gray-800 text-lg">Authenticated</p>
                        </div>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-database text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Database</p>
                            <p class="font-bold text-gray-800 text-lg">MySQL Secure</p>
                        </div>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-lock text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Encryption</p>
                            <p class="font-bold text-gray-800 text-lg">Bcrypt + Prepared</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="glass-card p-6 md:p-8">
                <h2 class="text-2xl font-bold text-gray-700 flex items-center gap-2 mb-5">
                    <i class="fas fa-crown text-yellow-500"></i> Dashboard Overview
                </h2>
                
                <div class="space-y-4 text-gray-600">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <span>You have successfully logged in using <strong>PHP 8+ & MySQL</strong> with modern security practices.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fas fa-palette text-purple-500 mt-1"></i>
                        <span>This dashboard features <strong>glassmorphism design</strong>, smooth animations, and responsive layout.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fas fa-chart-line text-indigo-500 mt-1"></i>
                        <span>Session timeout set to 30 minutes for enhanced security.</span>
                    </div>
                </div>
                
                <div class="mt-8 pt-4 border-t border-gray-200 flex flex-wrap gap-3 justify-between items-center">
                    <div class="text-xs text-gray-400">
                        <i class="far fa-clock"></i> Member since: <?php echo date('F j, Y', strtotime($userData['created_at'] ?? 'now')); ?>
                    </div>
                    <div class="text-xs text-gray-400">
                        <i class="far fa-clock"></i> Last activity: <?php echo date('F j, Y, g:i a', $lastActivity); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>