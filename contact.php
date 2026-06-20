<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@gmail\.com$/i', $email)) {
        $error = "Email must be a valid @gmail.com address.";
    } elseif (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
        $error = "Name must contain only letters and spaces.";
    } else {
        // In a real application, you would save this to a database or send an email
        // For now, we just simulate a successful submission
        $success = "Thank you for reaching out, $name. We have received your message and will respond to $email shortly.";
    }2=
}

include 'includes/header.php';
?>

<section class="hero" style="min-height: 40vh; display:flex; align-items:center;">
    <div class="container text-center">
        <h1 class="hero-title" style="font-size: clamp(3rem, 6vw, 5rem);">Contact Us</h1>
        <p class="hero-subtitle">We would love to hear from you. Whether you have an
        inquiry, feedback, or need support.</p>
    </div>
</section>

<section>
    <div class="container mb-4">
        <div class="grid grid-cols-2" style="align-items: start; gap: 4rem;">

            <!-- Contact Information -->
            <div class="card" style="background-color: var(--accent-color); border: none; box-shadow: none;">
                <div class="card-icon" style="background: var(--white); color: var(--primary-light);">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                </div>
                <h2 class="mb-3" style="font-family: var(--font-heading); color: var(--primary-dark); font-size: 2.5rem; letter-spacing: -0.04em;">Get In Touch</h2>
                <p style="margin-bottom: 2.5rem; color: var(--text-light); font-size: 1.1rem; line-height: 1.8;">
                    If you encounter any issues connecting with donors, or if you're an orphanage seeking urgent assistance,
                    do not hesitate to contact our core support team.
                </p>
                <div style="margin-bottom: 2rem;">
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem; font-size: 1.2rem;">Email Support</h4>
                    <p style="color: var(--text-light); font-weight: 500; font-size: 1.1rem;">support@carelink.com</p>
                </div>
                <div style="margin-bottom: 2rem;">
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem; font-size: 1.2rem;">Helpline</h4>
                    <p style="color: var(--text-light); font-weight: 500; font-size: 1.1rem;">+1 (800) 123-4567</p>
                </div>
                <div>
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem; font-size: 1.2rem;">Head Office</h4>
                    <p style="color: var(--text-light); font-size: 1.1rem;">123 CareLink Avenue,<br>Charity District,<br>Global City 10001</p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="card" style="padding: 4rem 3rem;">
                <h3 class="card-title" style="font-size: 2.5rem; font-family:var(--font-heading); letter-spacing:-0.04em;">Send a Message</h3>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php else: ?>
                <form method="POST" action="" id="contactForm" onsubmit="return validateContactForm(event);">
                    <div class="form-group">
                        <label class="form-label" for="name">Your Name *</label>
                        <input type="text" id="name" name="name" class="form-control" required placeholder="John Doe">
                        <small id="nameError" class="error-msg" style="display: none; color: var(--error-color);">Name must
                            contain only letters and spaces.</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" required
                            placeholder="john@example.com">
                        <small id="emailError" class="error-msg" style="display: none; color: var(--error-color);">Please
                            enter a valid @gmail.com address.</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="message">Message *</label>
                        <textarea id="message" name="message" class="form-textarea" required
                            placeholder="How can we help you?" style="min-height: 150px;"></textarea>
                        <small id="messageError" class="error-msg" style="display: none; color: var(--error-color);">Message
                            must be at least 10 characters.</small>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Send Message</button>
                </form>
            <?php endif; ?>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const nameInput = document.getElementById('name');
                const emailInput = document.getElementById('email');
                const messageInput = document.getElementById('message');

                const nameError = document.getElementById('nameError');
                const emailError = document.getElementById('emailError');
                const messageError = document.getElementById('messageError');

                function validateNameLive() {
                    const originalValue = nameInput.value;
                    const sanitizedValue = originalValue.replace(/[^a-zA-Z\s]/g, '');

                    if (originalValue !== sanitizedValue) {
                        nameInput.value = sanitizedValue;
                        nameError.style.display = 'block';
                    } else {
                        nameError.style.display = 'none';
                    }
                }

                function validateEmailLive() {
                    if (emailInput.value.trim() !== '' && !/^[^\s@]+@gmail\.com$/i.test(emailInput.value.trim())) {
                        emailError.style.display = 'block';
                    } else {
                        emailError.style.display = 'none';
                    }
                }

                function validateMessageLive() {
                    if (messageInput.value.trim() !== '' && messageInput.value.trim().length < 10) {
                        messageError.style.display = 'block';
                    } else {
                        messageError.style.display = 'none';
                    }
                }

                nameInput.addEventListener('input', validateNameLive);
                emailInput.addEventListener('input', validateEmailLive);
                messageInput.addEventListener('input', validateMessageLive);
            });

            function validateContactForm(e) {
                let valid = true;
                const name = document.getElementById('name').value.trim();
                const email = document.getElementById('email').value.trim();
                const message = document.getElementById('message').value.trim();

                document.getElementById('nameError').style.display = 'none';
                document.getElementById('emailError').style.display = 'none';
                document.getElementById('messageError').style.display = 'none';

                if (!/^[a-zA-Z\s]+$/.test(name)) {
                    document.getElementById('nameError').style.display = 'block';
                    valid = false;
                }

                if (!/^[^\s@]+@gmail\.com$/i.test(email)) {
                    document.getElementById('emailError').style.display = 'block';
                    valid = false;
                }

                if (message.length < 10) {
                    document.getElementById('messageError').style.display = 'block';
                    valid = false;
                }

                if (!valid) e.preventDefault();
                return valid;
            }
        </script>

    </div>
</div>
</section>

<?php include 'includes/footer.php'; ?>