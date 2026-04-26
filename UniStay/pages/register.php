<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../classes/Database.php';

$db = Database::getInstance();

// Handle registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';
    $name = sanitize($_POST['name'] ?? '');
    $role = sanitize($_POST['role'] ?? 'student');
    $university = sanitize($_POST['university'] ?? '');
    
    // Validation
    if (!$email || !$password || !$name) {
        setFlash('error', 'Please fill in all required fields');
    } elseif ($password !== $passwordConfirm) {
        setFlash('error', 'Passwords do not match');
    } elseif (!validateEmail($email)) {
        setFlash('error', 'Invalid email address');
    } else {
        // Check if user exists
        $existing = $db->fetchOne("SELECT id FROM users WHERE email = '" . $db->escape($email) . "'");
        if ($existing) {
            setFlash('error', 'Email already registered');
        } else {
            $id = generateId();
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            
            try {
                $db->execute("INSERT INTO users (id, email, password_hash, name, role, university) 
                    VALUES ('$id', '" . $db->escape($email) . "', '" . $db->escape($passwordHash) . "', '" . $db->escape($name) . "', '" . $db->escape($role) . "', '" . $db->escape($university) . "')");
                
                logAction('user_registered', ['email' => $email, 'role' => $role]);
                
                $_SESSION['user'] = [
                    'user_id' => $id,
                    'email' => $email,
                    'name' => $name,
                    'role' => $role
                ];
                
                setFlash('success', 'Account created successfully!');
                redirect('/');
            } catch (Exception $e) {
                setFlash('error', 'Registration failed. Please try again.');
            }
        }
    }
}

// Redirect if already logged in
if (isAuthenticated()) {
    redirect('/');
}

startPage('Create Account - UniStay');
?>

<div class="container py-20">
    <div class="max-w-md mx-auto card p-8">
        <h1 class="text-3xl font-bold text-center mb-8">Create Account</h1>
        
        <?php
        $flash = getFlash();
        if ($flash) {
            echo '<div class="alert alert-' . $flash['type'] . ' mb-6">' . htmlspecialchars($flash['message']) . '</div>';
        }
        ?>
        
        <form method="POST" class="space-y-4">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required placeholder="Your name">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="you@example.com">
            </div>
            
            <div class="form-group">
                <label for="role">Account Type</label>
                <select id="role" name="role" required>
                    <option value="student">Student</option>
                    <option value="landlord">Landlord</option>
                </select>
            </div>
            
            <div class="form-group" id="university-field">
                <label for="university">University (Optional)</label>
                <select id="university" name="university">
                    <option value="">Select university...</option>
                    <?php foreach (UNIVERSITIES as $uni) { ?>
                        <option value="<?php echo htmlspecialchars($uni); ?>"><?php echo htmlspecialchars($uni); ?></option>
                    <?php } ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Create a strong password">
            </div>
            
            <div class="form-group">
                <label for="password_confirm">Confirm Password</label>
                <input type="password" id="password_confirm" name="password_confirm" required placeholder="Confirm password">
            </div>
            
            <button type="submit" class="btn btn-primary w-full">Create Account</button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-gray-600 mb-4">Already have an account?</p>
            <a href="/login" class="btn btn-outline w-full">Sign In</a>
        </div>
    </div>
</div>

<script>
document.getElementById('role').addEventListener('change', function() {
    const universityField = document.getElementById('university-field');
    if (this.value === 'student') {
        universityField.style.display = 'block';
    } else {
        universityField.style.display = 'none';
    }
});
</script>

<?php endPage(); ?>
