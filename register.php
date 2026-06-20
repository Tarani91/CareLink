<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

redirectIfLoggedIn();

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    $address = sanitize($_POST['address']);

    // Backend Validation
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($role) || empty($address)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@gmail\.com$/i', $email)) {
        $error = "Email must be a valid @gmail.com address.";
    } elseif (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
        $error = "Name must contain only letters and spaces.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "Phone number must be exactly 10 digits.";
    } elseif (strlen($password) < 10 || !preg_match('/[0-9]/', $password) || !preg_match('/[^a-zA-Z0-9]/', $password)) {
        $error = "Password must be at least 10 chars, with 1 digit and 1 special character.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (!in_array($role, ['donor', 'receiver'])) {
        $error = "Invalid role selected.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $error = "Email is already registered.";
        } else {
            // Hash password and insert
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $status = ($role === 'donor') ? 'approved' : 'pending'; // Donors auto-approved, Receivers need admin approval

            $insert_query = "INSERT INTO users (name, email, phone, password, role, address, status) VALUES (:name, :email, :phone, :password, :role, :address, :status)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':status', $status);

            if ($stmt->execute()) {
                if ($status === 'approved') {
                    $success = "Registration successful! You can now login.";
                } else {
                    $success = "Registration successful! Please wait for admin approval.";
                }
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="card auth-card">
        <h2 class="text-center mb-2">Create an Account</h2>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php else: ?>
            <form method="POST" action="" onsubmit="return validateRegisterForm(event);">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                    <small id="nameError" class="error-msg" style="display: none; color: var(--error-color);">Name must
                        contain only letters and spaces.</small>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                    <small id="emailError" class="error-msg" style="display: none; color: var(--error-color);">Email must
                        end with @gmail.com.</small>
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number *</label>
                    <input type="text" id="phone" name="phone" class="form-control" required>
                    <small id="phoneError" class="error-msg" style="display: none; color: var(--error-color);">Phone number
                        must be exactly 10 digits.</small>
                </div>
                <div class="form-group">
                    <label class="form-label" for="role">Role *</label>
                    <select id="role" name="role" class="form-select" required>
                        <option value="" disabled selected>Select Role</option>
                        <option value="donor">Donor (Individual / Organization)</option>
                        <option value="receiver">Receiver (Orphanage / Care Home)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="address">Full Address *</label>
                    <textarea id="address" name="address" class="form-textarea" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                    <div id="passwordRequirements" style="display: none; font-size: 0.85em; margin-top: 5px;">
                        <div id="reqLength" style="color: var(--error-color);">At least 10 characters</div>
                        <div id="reqDigit" style="color: var(--error-color);">At least 1 digit</div>
                        <div id="reqSpecial" style="color: var(--error-color);">At least 1 special character</div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                    <small id="confirmError" class="error-msg" style="display: none; color: var(--error-color);">Passwords
                        do not match.</small>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Register</button>
                <p class="text-center mt-2">Already have an account? <a href="/CareLink/login.php"
                        style="color: var(--primary-color);">Login here</a></p>
            </form>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');

        const nameError = document.getElementById('nameError');
        const emailError = document.getElementById('emailError');
        const phoneError = document.getElementById('phoneError');
        const passwordRequirements = document.getElementById('passwordRequirements');
        const reqLength = document.getElementById('reqLength');
        const reqDigit = document.getElementById('reqDigit');
        const reqSpecial = document.getElementById('reqSpecial');
        const confirmError = document.getElementById('confirmError');

        // Instant validation functions
        function validateName() {
            const originalValue = nameInput.value;
            const sanitizedValue = originalValue.replace(/[^a-zA-Z\s]/g, '');

            if (originalValue !== sanitizedValue) {
                nameInput.value = sanitizedValue;
                nameError.style.display = 'block';
                return false;
            } else {
                nameError.style.display = 'none';
                return true;
            }
        }

        function validateEmail() {
            if (emailInput.value.trim() !== '' && !/^[^\s@]+@gmail\.com$/i.test(emailInput.value.trim())) {
                emailError.style.display = 'block';
                return false;
            } else {
                emailError.style.display = 'none';
                return true;
            }
        }

        function validatePhone() {
            const originalValue = phoneInput.value;
            const sanitizedValue = originalValue.replace(/[^0-9]/g, '');

            if (originalValue !== sanitizedValue) {
                phoneInput.value = sanitizedValue;
                phoneError.style.display = 'block';
                return false;
            } else if (phoneInput.value.trim() !== '' && phoneInput.value.trim().length !== 10) {
                phoneError.style.display = 'block';
                return false;
            } else {
                phoneError.style.display = 'none';
                return true;
            }
        }

        function validatePassword() {
            const pwd = passwordInput.value;
            let isValid = true;

            if (pwd === '') {
                passwordRequirements.style.display = 'none';
                return false;
            } else {
                passwordRequirements.style.display = 'block';
            }

            // Length check
            if (pwd.length < 10) {
                reqLength.style.display = 'block';
                isValid = false;
            } else {
                reqLength.style.display = 'none';
            }

            // Digit check
            if (!/[0-9]/.test(pwd)) {
                reqDigit.style.display = 'block';
                isValid = false;
            } else {
                reqDigit.style.display = 'none';
            }

            // Special character check
            if (!/[^a-zA-Z0-9]/.test(pwd)) {
                reqSpecial.style.display = 'block';
                isValid = false;
            } else {
                reqSpecial.style.display = 'none';
            }

            if (isValid) {
                passwordRequirements.style.display = 'none';
            }

            return isValid;
        }

        function validateConfirmPassword() {
            if (confirmPasswordInput.value !== '' && passwordInput.value !== confirmPasswordInput.value) {
                confirmError.style.display = 'block';
                return false;
            } else {
                confirmError.style.display = 'none';
                return true;
            }
        }

        // Attach live listeners for instant feedback on typing
        nameInput.addEventListener('input', validateName);
        emailInput.addEventListener('input', validateEmail);
        phoneInput.addEventListener('input', validatePhone);
        passwordInput.addEventListener('input', () => { validatePassword(); validateConfirmPassword(); });
        confirmPasswordInput.addEventListener('input', validateConfirmPassword);
    });

    function validateRegisterForm(e) {
        let valid = true;

        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');

        if (!/^[a-zA-Z\s]+$/.test(nameInput.value.trim())) {
            document.getElementById('nameError').style.display = 'block';
            valid = false;
        }

        if (!/^[^\s@]+@gmail\.com$/i.test(emailInput.value.trim())) {
            document.getElementById('emailError').style.display = 'block';
            valid = false;
        }

        if (!/^[0-9]{10}$/.test(phoneInput.value.trim())) {
            document.getElementById('phoneError').style.display = 'block';
            valid = false;
        }

        const pwd = passwordInput.value;
        if (pwd.length < 10 || !/[0-9]/.test(pwd) || !/[^a-zA-Z0-9]/.test(pwd)) {
            document.getElementById('passwordRequirements').style.display = 'block';
            document.getElementById('reqLength').style.display = pwd.length < 10 ? 'block' : 'none';
            document.getElementById('reqDigit').style.display = !/[0-9]/.test(pwd) ? 'block' : 'none';
            document.getElementById('reqSpecial').style.display = !/[^a-zA-Z0-9]/.test(pwd) ? 'block' : 'none';
            valid = false;
        }

        if (pwd !== confirmPasswordInput.value) {
            document.getElementById('confirmError').style.display = 'block';
            valid = false;
        }

        if (!valid) e.preventDefault();
        return valid;
    }
</script>

<?php include 'includes/footer.php'; ?>