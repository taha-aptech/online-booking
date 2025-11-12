<?php
include 'db.php';
session_start();
include 'header.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role'];

            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Login Successful!',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => window.location='" . 
                    ($row['role'] === 'admin' ? "../backend/dashboard.php" : "../frontend/index.php") . 
                "');
            </script>";
            exit;
        } else {
            $message = "Invalid password.";
        }
    } else {
        $message = "Email not found.";
    }
}
?>


<style>
    /* Authentication Pages Specific Styles */
    .auth-container {
        min-height: calc(100vh - 160px);
        display: flex;
        align-items: center;
        padding: 40px 0;
    }
    
    .auth-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    
    .auth-image {
        background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        position: relative;
        overflow: hidden;
        width: 100%;
    }
    
    .auth-image::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="rgba(255,255,255,0.1)"><polygon points="50,0 100,100 0,100"/></svg>');
        animation: float 20s infinite linear;
    }
    
    @keyframes float {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .auth-content {
        padding: 40px 30px;
    }
    
    .auth-icon {
        font-size: 3rem;
        color: white;
        margin-bottom: 15px;
        position: relative;
        z-index: 2;
    }
    
    .auth-title {
        color: white;
        font-weight: 700;
        font-size: 1.5rem;
        margin-bottom: 10px;
        position: relative;
        z-index: 2;
        text-align: center;
    }
    
    .auth-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1rem;
        position: relative;
        z-index: 2;
        text-align: center;
    }
    
    .form-title {
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 25px;
        font-size: 1.6rem;
        text-align: center;
    }
    
    .form-control {
        padding: 12px 15px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        transition: all 0.3s;
        margin-bottom: 20px;
    }
    
    .form-control:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 0.2rem rgba(30, 136, 229, 0.25);
    }
    
    .input-group {
        position: relative;
    }
    
    .input-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        z-index: 5;
    }
    
    .btn-auth {
        background-color: var(--primary-blue);
        border-color: var(--primary-blue);
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
        width: 100%;
        margin-top: 10px;
        transition: all 0.3s;
    }
    
    .btn-auth:hover {
        background-color: var(--dark-blue);
        border-color: var(--dark-blue);
        transform: translateY(-2px);
    }
    
    .auth-links {
        text-align: center;
        margin-top: 25px;
    }
    
    .auth-links a {
        color: var(--primary-blue);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }
    
    .auth-links a:hover {
        color: var(--dark-blue);
    }
    
    .password-toggle {
        cursor: pointer;
        transition: color 0.3s;
    }
    
    .password-toggle:hover {
        color: var(--primary-blue);
    }
    
    .remember-forgot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .form-check-input:checked {
        background-color: var(--primary-blue);
        border-color: var(--primary-blue);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .auth-content {
            padding: 30px 20px;
        }
        
        .auth-image {
            height: 180px;
            padding: 15px;
        }
        
        .auth-icon {
            font-size: 2.5rem;
        }
        
        .auth-title {
            font-size: 1.3rem;
        }
        
        .auth-subtitle {
            font-size: 0.9rem;
        }
        
        .remember-forgot {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }
    
    @media (max-width: 576px) {
        .auth-image {
            height: 160px;
        }
        
        .auth-content {
            padding: 25px 15px;
        }
        
        .form-title {
            font-size: 1.4rem;
        }
    }
</style>

<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card auth-card">
                    <!-- Image Section - Top -->
                    <div class="auth-image">
                        <div class="text-center">
                            <div class="auth-icon">
                                <i class="fas fa-sign-in-alt"></i>
                            </div>
                            <h2 class="auth-title">Welcome Back to SkyWings</h2>
                            <p class="auth-subtitle">Sign in to your account to continue your journey</p>
                        </div>
                    </div>
                    
                    <!-- Form Section - Below -->
                    <div class="auth-content">
                        <h3 class="form-title">Sign In</h3>
                        
                        <!-- Login Form -->
                        <form id="loginForm" action="" method="POST">
                            <!-- Email Field -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required pattern="^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$">
                                    <span class="input-icon">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Password Field -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                                    <span class="input-icon password-toggle" onclick="togglePassword('password')">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Remember Me & Forgot Password -->
                            <div class="remember-forgot">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="rememberMe">
                                    <label class="form-check-label" for="rememberMe">
                                        Remember me
                                    </label>
                                </div>
                                <div>
                                    <a href="forgot-password.php" class="text-primary">Forgot password?</a>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary btn-auth">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                            </button>
                            
                            <!-- Signup Link -->
                            <div class="auth-links">
                                <p>Don't have an account? <a href="signup.php">Create one here</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const passwordField = document.getElementById(fieldId);
    const icon = passwordField.parentElement.querySelector('.password-toggle i');
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

document.getElementById('loginForm').addEventListener('submit', function(e) {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    // Regexes (client-side)
    const emailRe = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
    const passRe = /^.{6,}$/; // at least 6 chars

    if (!emailRe.test(email)) {
        e.preventDefault();
        alert('Please enter a valid email address.');
        return false;
    }

    if (!passRe.test(password)) {
        e.preventDefault();
        alert('Password must be at least 6 characters long.');
        return false;
    }

    // All good client-side; form can submit to server for final validation
    return true;
});

// Optional: Add some interactive features
document.addEventListener('DOMContentLoaded', function() {
    // Focus on email field when page loads
    document.getElementById('email').focus();
    
    // Add loading state to submit button
    const loginForm = document.getElementById('loginForm');
    const submitBtn = loginForm.querySelector('button[type="submit"]');
    
    loginForm.addEventListener('submit', function() {
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Signing In...';
        submitBtn.disabled = true;
    });
});
</script>

<?php include 'footer.php'; ?>