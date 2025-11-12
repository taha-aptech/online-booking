<?php
include 'db.php';
session_start();
include 'header.php';
$message = '';

if (isset($_POST['login'])) {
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
            // Store info in session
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
                }).then(() => window.location='" . ($row['role'] == 'admin' ? "dashboard.php" : "../frontend/index.php") . "');
            </script>";
        } else {
            $message = "Invalid password.";
        }
    } else {
        $message = "Email not found.";
    }
}
?>


<div class="container mt-5">
    <div class="card p-4 mx-auto" style="max-width:400px;">
        <h3 class="text-center">Login</h3>
        <form method="POST">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
                <?php if($message && strpos($message, 'Email') !== false) echo "<span class='text-danger'>$message</span>"; ?>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
                <?php if($message && strpos($message, 'password') !== false) echo "<span class='text-danger'>$message</span>"; ?>
            </div>
            <button type="submit" name="login" class="btn btn-success w-100">Login</button>
        </form>
        <p class="mt-3 text-center">Don't have an account? <a href="signup.php">Sign Up</a></p>
    </div>
</div>



<?php include 'footer.php'; ?>