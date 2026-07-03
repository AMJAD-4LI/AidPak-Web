<?php
/**
 * AidPak Signup Page
 * Completely rebuilt for stability and security
 */

require_once 'includes/auth_helper.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // Database check
        $conn = getDbConnection();
        
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Email is already registered.';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $first_name, $last_name, $email, $hashed_password);
            
            if ($stmt->execute()) {
                $success = 'Account created successfully! You can now log in.';
                // Optional: Redirect to login after delay
                header("Refresh: 2; url=login.php");
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
        $stmt->close();
        $conn->close();
    }
}

$page_title = 'Create Account - AidPak';
include 'includes/header.php';
?>

<!-- Modern Signup Page -->
<section class="auth-section auth-header-offset" style="padding-bottom: 80px; position: relative; background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.9)), url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat; min-height: 100vh; display: flex; align-items: center;">
    
    <div class="container" style="position: relative; z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="glass-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 24px; padding: 3rem; backdrop-filter: blur(20px); box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
                    <!-- Auth Header -->
                    <div class="auth-header text-center mb-4">
                        <div class="auth-logo" style="width: 70px; height: 70px; background: linear-gradient(135deg, #ef4444, #dc2626); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);">
                            <i class="bi bi-person-plus-fill" style="font-size: 2rem; color: white;"></i>
                        </div>
                        <h2 style="color: white; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                            Create Account
                        </h2>
                        <p style="color: #94a3b8; font-size: 1.1rem; margin-bottom: 2rem;">
                            Join our lifesaving community
                        </p>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger" style="border-radius: 12px; background: rgba(220, 38, 38, 0.2); border: 1px solid rgba(220, 38, 38, 0.3); color: #fca5a5;">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success" style="border-radius: 12px; background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.3); color: #6ee7b7;">
                            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Signup Form -->
                    <form method="POST" action="signup.php">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-white fw-bold">First Name</label>
                                <input type="text" name="first_name" class="form-control auth-input" placeholder="John" required value="<?php echo htmlspecialchars($first_name ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white fw-bold">Last Name</label>
                                <input type="text" name="last_name" class="form-control auth-input" placeholder="Doe" required value="<?php echo htmlspecialchars($last_name ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-white fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control auth-input" placeholder="name@example.com" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-white fw-bold">Password</label>
                            <input type="password" name="password" class="form-control auth-input" placeholder="••••••••" required minlength="8">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-white fw-bold">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control auth-input" placeholder="••••••••" required minlength="8">
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 fw-bold py-3" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; border-radius: 12px; font-size: 1.1rem; box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);">
                            Sign Up
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p style="color: #94a3b8;">Already have an account? <a href="login.php" style="color: #60a5fa; text-decoration: none; font-weight: 600;">Log In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.auth-header-offset{
    /* Header is absolutely positioned; ensure form starts below it */
    padding-top: 180px !important;
}
@media (max-width: 768px){
    .auth-header-offset{
        padding-top: 140px !important;
    }
}
.auth-input {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    color: white !important;
    border-radius: 12px !important;
    padding: 0.8rem 1rem !important;
}
.auth-input:focus {
    background: rgba(255, 255, 255, 0.12) !important;
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2) !important;
}
.auth-input::placeholder {
    color: rgba(255, 255, 255, 0.3) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
