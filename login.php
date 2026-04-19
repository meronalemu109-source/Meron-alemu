<?php
require_once 'functions.php';
require_once 'config.php';
requireGuest();

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = "Invalid security token. Please try again.";
    } else {
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        
        // Prepare statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session ID to prevent fixation
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['last_activity'] = time();
            $_SESSION['login_time'] = time();
            
            // Log the login activity
            logActivity($user['id'], 'User logged in', $conn);
            
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password";
            // Log failed attempt (optional but good for security)
            error_log("Failed login attempt for email: $email from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        }
    }
}

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AuthFlow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="animated-bg">
    <div class="min-h-screen flex items-center justify-center p-5">
        <div class="glass-card max-w-md w-full p-8 animate-float">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-gradient-to-tr from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto shadow-lg mb-4">
                    <i class="fas fa-sign-in-alt text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">Welcome Back</h2>
                <p class="text-gray-500 mt-2">Login to your account</p>
            </div>
            
            <?php if ($error): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 animate-shake" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php 
            $flash = getFlash();
            if ($flash): 
            ?>
                <div class="bg-<?php echo $flash['type'] === 'success' ? 'green' : 'yellow'; ?>-100 border-l-4 border-<?php echo $flash['type'] === 'success' ? 'green' : 'yellow'; ?>-500 text-<?php echo $flash['type'] === 'success' ? 'green' : 'yellow'; ?>-700 p-4 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-<?php echo $flash['type'] === 'success' ? 'check-circle' : 'info-circle'; ?> mr-2"></i>
                        <span><?php echo htmlspecialchars($flash['message']); ?></span>
                    </div>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="space-y-5">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-envelope mr-2 text-indigo-500"></i>Email Address
                    </label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all"
                           placeholder="you@example.com">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-lock mr-2 text-indigo-500"></i>Password
                    </label>
                    <input type="password" name="password" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all"
                           placeholder="Enter your password">
                </div>
                
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="text-sm text-indigo-600 hover:text-indigo-800 transition-colors">Forgot password?</a>
                </div>
                
                <button type="submit" class="btn-primary w-full py-3 text-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Don't have an account? 
                    <a href="register.php" class="text-indigo-600 font-semibold hover:text-indigo-800 transition-colors">
                        Create Account <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </p>
            </div>
            
            <div class="mt-6 pt-4 border-t border-gray-200 text-center">
                <a href="index.php" class="text-gray-500 hover:text-gray-700 text-sm transition-colors">
                    <i class="fas fa-home mr-1"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>