<?php
/**
 * AidPak Login Page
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
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $conn = getDbConnection();
        
        $stmt = $conn->prepare("SELECT id, first_name, last_name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = 'user'; // Default role
                
                $success = 'Login successful! Redirecting...';
                header("Refresh: 1; url=index.php");
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
        $stmt->close();
        $conn->close();
    }
}

$page_title = 'Login - AidPak';
include 'includes/header.php';
?>

<!-- Modern Login Page -->
<section class="auth-section auth-header-offset" style="padding-bottom: 80px; position: relative; background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.9)), url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat; min-height: 100vh; display: flex; align-items: center;">
    
    <div class="container" style="position: relative; z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="glass-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 24px; padding: 3rem; backdrop-filter: blur(20px); box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
                    <!-- Auth Header -->
                    <div class="auth-header text-center mb-4">
                        <div class="auth-logo" style="width: 70px; height: 70px; background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);">
                            <i class="bi bi-box-arrow-in-right" style="font-size: 2rem; color: white;"></i>
                        </div>
                        <h2 style="color: white; font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                            Sign In
                        </h2>
                        <p style="color: #94a3b8; font-size: 1.1rem; margin-bottom: 2rem;">
                            Welcome back to AidPak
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
                    
                    <!-- Login Form -->
                    <form method="POST" action="login.php">
                        <div class="mb-4">
                            <label class="form-label text-white fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control auth-input" placeholder="name@example.com" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-white fw-bold">Password</label>
                            <input type="password" name="password" class="form-control auth-input" placeholder="••••••••" required>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="rememberMe">
                                <label class="form-check-label text-white-50" for="rememberMe">Remember me</label>
                            </div>
                            <a href="#" class="text-info text-decoration-none small">Forgot password?</a>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 fw-bold py-3" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: none; border-radius: 12px; font-size: 1.1rem; box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);">
                            Sign In
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p style="color: #94a3b8;">Don't have an account? <a href="signup.php" style="color: #60a5fa; text-decoration: none; font-weight: 600;">Sign Up</a></p>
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
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2) !important;
}
.auth-input::placeholder {
    color: rgba(255, 255, 255, 0.3) !important;
}
.form-check-input:checked {
    background-color: #3b82f6;
    border-color: #3b82f6;
}
</style>

<?php include 'includes/footer.php'; ?>
