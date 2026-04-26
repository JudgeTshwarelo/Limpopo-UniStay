<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../classes/Database.php';

$db = Database::getInstance();

// Handle login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $user = $db->fetchOne("SELECT * FROM users WHERE email = '" . $db->escape($email) . "'");
    
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = [
            'user_id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['name'],
            'role' => $user['role'],
            'avatar_url' => $user['avatar_url']
        ];
        
        logAction('user_login', ['email' => $email]);
        redirect('/');
    } else {
        setFlash('error', 'Invalid email or password');
    }
}

// Redirect if already logged in
if (isAuthenticated()) {
    redirect('/');
}

startPage('Sign In - UniStay');
?>

<div class="container py-20">
    <div class="max-w-md mx-auto card p-8">
        <h1 class="text-3xl font-bold text-center mb-8">Sign In</h1>
        
        <?php
        $flash = getFlash();
        if ($flash) {
            echo '<div class="alert alert-' . $flash['type'] . ' mb-6">' . htmlspecialchars($flash['message']) . '</div>';
        }
        ?>
        
        <form method="POST" class="space-y-4">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="you@example.com">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Your password">
            </div>
            
            <button type="submit" class="btn btn-primary w-full">Sign In</button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-gray-600 mb-4">Don't have an account?</p>
            <a href="/register" class="btn btn-outline w-full">Create Account</a>
        </div>
    </div>
</div>

<?php endPage(); ?>
