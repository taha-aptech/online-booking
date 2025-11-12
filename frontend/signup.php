<?php
include 'db.php';
session_start();
include 'header.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if (!preg_match("/^[A-Za-z' -]+$/", $name)) {
        $message = "Invalid name format.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
    } else {
        $check_sql = "SELECT user_id FROM users WHERE email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "Email already registered!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $name, $email, $hashed_password);
            if ($stmt->execute()) {
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Account Created!',
                        text: 'You can now log in.',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => window.location='login.php');
                </script>";
                exit;
            } else {
                $message = "Error creating account.";
            }
        }
    }
}
?>

<style>
    /* Authentication Pages Specific Styles */
    .auth-container {
        min-height: calc(100vh - 160px);
        display: flex;
        align-items: center;
        padding: 30px 0;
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
                    <!-- Image Section - Now on top -->
                    <div class="auth-image">
                        <div class="text-center">
                            <div class="auth-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h2 class="auth-title">Join SkyWings Today</h2>
                            <p class="auth-subtitle">Create your account and start exploring the world with exclusive deals and offers.</p>
                        </div>
                    </div>
                    
                    <!-- Form Section - Now below the image -->
                    <div class="auth-content">
                        <h3 class="form-title">Create Account</h3>
                        
                        <!-- Signup Form -->
                        <form id="signupForm" action="" method="POST">
                            <!-- Name Field -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required pattern="^[A-Za-z' -]+$">
                                    <span class="input-icon">
                                        <i class="fas fa-user"></i>
                                    </span>
                                </div>
                                <div class="form-text">Enter your full name as it appears on your identification</div>
                            </div>
                            
                            <!-- Email Field -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required pattern="^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$">
                                    <span class="input-icon">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                </div>
                                <div class="form-text">We'll never share your email with anyone else</div>
                            </div>
                            
                            <!-- Password Field -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Create a password" required>
                                    <span class="input-icon password-toggle" onclick="togglePassword('password')">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                </div>
                                <div class="form-text">Password must be at least 8 characters long</div>
                            </div>
                            
                            <!-- Confirm Password Field -->
                            <div class="mb-4">
                                <label for="confirmPassword" class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required>
                                    <span class="input-icon password-toggle" onclick="togglePassword('confirmPassword')">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                </div>
                                <div class="form-text">Re-enter your password to confirm</div>
                            </div>
                            
                            <!-- Terms Agreement -->
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" class="text-primary">Terms of Service</a> and <a href="#" class="text-primary">Privacy Policy</a>
                                </label>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary btn-auth">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                            
                            <!-- Login Link -->
                            <div class="auth-links">
                                <p>Already have an account? <a href="login.php">Sign in here</a></p>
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

document.getElementById('signupForm').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const terms = document.getElementById('terms').checked;

    // Regexes (client-side)
    const nameRe = /^[A-Za-z' -]+$/;
    const emailRe = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
    const passRe = /^.{6,}$/; // at least 6 chars

    if (!nameRe.test(name)) {
        e.preventDefault();
        alert('Please enter a valid name (letters, spaces, hyphen, apostrophe only).');
        return false;
    }

    if (!emailRe.test(email)) {
        e.preventDefault();
        alert('Please enter a valid email address.');
        return false;
    }

    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match. Please try again.');
        return false;
    }

    if (!passRe.test(password)) {
        e.preventDefault();
        alert('Password must be at least 6 characters long.');
        return false;
    }

    if (!terms) {
        e.preventDefault();
        alert('Please agree to the Terms of Service and Privacy Policy.');
        return false;
    }

    // All good client-side; form can submit to server for final validation
    return true;
});
</script>

<?php include 'footer.php'; ?>