<?php
include 'db.php';
session_start();
include 'header.php';
$message = '';

if (isset($_POST['signup'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Regex validation
    if (!preg_match("/^[A-Za-z ]+$/", $name)) {
        $message = "Name must contain only letters and spaces.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
    } else {
        // Check if email exists
        $check_sql = "SELECT * FROM users WHERE email = ?";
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
            } else {
                $message = "Error creating account.";
            }
        }
    }
}
?>


<div class="container mt-5">
    <div class="card p-4 mx-auto" style="max-width:400px;">
        <h3 class="text-center">Sign Up</h3>
        <form method="POST" novalidate>
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
                <?php if($message && strpos($message, 'Name') !== false) echo "<span class='text-danger'>$message</span>"; ?>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
                <?php if($message && strpos($message, 'email') !== false) echo "<span class='text-danger'>$message</span>"; ?>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
                <?php if($message && strpos($message, 'Password') !== false) echo "<span class='text-danger'>$message</span>"; ?>
            </div>
            <button type="submit" name="signup" class="btn btn-primary w-100">Sign Up</button>
        </form>
        <p class="mt-3 text-center">Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>


<?php include 'footer.php'; ?>