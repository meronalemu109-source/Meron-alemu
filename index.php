s<?php
require_once 'functions.php';
requireGuest();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuthFlow | Modern Authentication System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="animated-bg">
    <div class="min-h-screen flex items-center justify-center p-5">
        <div class="glass-card max-w-md w-full p-10 text-center animate-float">
            <div class="mb-6">
                <div class="w-20 h-20 bg-gradient-to-tr from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto shadow-lg">
                    <i class="fas fa-lock text-white text-3xl"></i>
                </div>
            </div>
            <h1 class="text-4xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-3">AuthFlow</h1>
            <p class="text-gray-500 mb-8">Secure authentication system with modern design</p>
            
            <div class="space-y-4">
                <a href="login.php" class="btn-primary inline-flex items-center justify-center gap-2 text-decoration-none">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="register.php" class="block w-full bg-white border-2 border-indigo-600 text-indigo-600 py-3.5 rounded-xl font-semibold text-lg transition-all hover:bg-indigo-50 hover:shadow-md transform hover:scale-[1.02] text-center">
                    <i class="fas fa-user-plus mr-2"></i> Register
                </a>
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex justify-center gap-6 text-sm text-gray-500">
                    <div class="flex items-center gap-1"><i class="fas fa-shield-alt text-green-500"></i> Secure</div>
                    <div class="flex items-center gap-1"><i class="fas fa-bolt text-yellow-500"></i> Fast</div>
                    <div class="flex items-center gap-1"><i class="fas fa-mobile-alt text-blue-500"></i> Responsive</div>
                </div>
            </div>
        </div>
    </div>
</body>
<script src="script.js"></script
</html>