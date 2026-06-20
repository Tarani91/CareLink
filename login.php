<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

redirectIfLoggedIn();

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Both fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, password, role, status FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            if ($user['role'] !== 'admin' && $user['status'] === 'pending') {
                $error = "Account is pending admin approval.";
            } elseif ($user['role'] !== 'admin' && $user['status'] === 'rejected') {
                $error = "Your account registration was rejected.";
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_activity'] = time();

                if ($user['role'] === 'donor') {
                    header("Location: /CareLink/donor/donor_dashboard.php");
                } elseif ($user['role'] === 'receiver') {
                    header("Location: /CareLink/receiver/receiver_dashboard.php");
                } elseif ($user['role'] === 'admin') {
                    header("Location: /CareLink/admin/admin_dashboard.php");
                }
                exit;
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="card auth-card">
        <h2 class="text-center mb-2">Login to Your Account</h2>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="" id="loginForm" onsubmit="return validateLoginForm(event);">
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required>
                <small id="emailError" class="error-msg" style="display: none; color: var(--error-color);">Please enter
                    a valid email.</small>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
                <small id="passwordError" class="error-msg" style="display: none; color: var(--error-color);">Password
                    cannot be empty.</small>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Login</button>
            <p class="text-center mt-2">Don't have an account? <a href="/CareLink/register.php"
                    style="color: var(--primary-color);">Register here</a></p>
        </form>
    </div>
</div>

<script>
    function validateLoginForm(e) {
        let valid = true;
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value.trim();

        document.getElementById('emailError').style.display = 'none';
        document.getElementById('passwordError').style.display = 'none';

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            document.getElementById('emailError').style.display = 'block';
            valid = false;
        }
        if (password === '') {
            document.getElementById('passwordError').style.display = 'block';
            valid = false;
        }

        if (!valid) e.preventDefault();
        return valid;
    }
</script>

<?php include 'includes/footer.php'; ?>