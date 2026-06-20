<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'donor') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $quantity = $conn->real_escape_string($_POST['quantity']);
    $pickup_location = $conn->real_escape_string($_POST['pickup_location']);
    $expiry_time = $_POST['expiry_time'];
    $donor_id = $_SESSION['user_id'];

    $status = 'available';
    $claimed_by = 'NULL';

    if (isset($_POST['donate_to_org'])) {
        $status = 'claimed';
        $claimed_by = intval($_POST['donate_to_org']);
    }

    if (strtotime($expiry_time) < time()) {
        $message = "<div class='alert error'>Error: Expiry time cannot be in the past.</div>";
    } else {
        $sql = "INSERT INTO donations (donor_id, type, title, description, quantity, pickup_location, expiry_time, status, claimed_by) 
                VALUES ('$donor_id', 'food', '$title', '$description', '$quantity', '$pickup_location', '$expiry_time', '$status', $claimed_by)";

        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert success'>Food donation posted successfully!</div>";
        } else {
            $message = "<div class='alert error'>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<div class="dashboard-container">
    <div class="sidebar">
        <h3 class="mb-4 text-center">Donor Panel</h3>
        <ul class="sidebar-menu">
            <li><a href="dashboard_donor.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="donate_food.php" class="active"><i class="fas fa-utensils"></i> Donate Food</a></li>
            <li><a href="donate_items.php"><i class="fas fa-box-open"></i> Donate Items</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Donate Food</h2>
        <p class="mb-4">Help reduce hunger by donating surplus food.</p>

        <?php echo $message; ?>

        <div class="form-container" style="max-width: 600px; margin: 0;">
            <form method="POST" action="">
                <?php
                $prefill_org_name = "";
                if (isset($_GET['org_id'])) {
                    $org_id = intval($_GET['org_id']);
                    $org_query = $conn->query("SELECT name FROM users WHERE id = $org_id AND role = 'organization'");
                    if ($org_query->num_rows > 0) {
                        $org = $org_query->fetch_assoc();
                        $prefill_org_name = $org['name'];
                        echo "<input type='hidden' name='donate_to_org' value='$org_id'>";
                    }
                }
                ?>
                <?php if ($prefill_org_name): ?>
                    <div class="alert success text-center" style="margin-bottom: 20px;">
                        Direct Donation intended for: <strong><?php echo htmlspecialchars($prefill_org_name); ?></strong>.
                        <br><small>They will be notified to claim this donation as soon as you post it.</small>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label">Food Title / Type</label>
                    <input type="text" name="title" class="form-control"
                        placeholder="e.g., Leftover Wedding Buffet, 50 Meal Packets" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="Describe the food items (Veg/Non-Veg, items included)..." required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Quantity (Approx no. of people)</label>
                    <input type="text" name="quantity" class="form-control" placeholder="e.g., For 20 people" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Ideally Consumed Before</label>
                    <input type="datetime-local" id="expiry_time" name="expiry_time" class="form-control" required>
                    <script>
                        document.getElementById('expiry_time').min = new Date(new Date().getTime() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 16);
                    </script>
                </div>

                <div class="form-group">
                    <label class="form-label">Pickup Location</label>
                    <textarea name="pickup_location" class="form-control" rows="2" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Post Donation</button>
            </form>
        </div>
    </div>
</div>

<style>
    .alert {
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
    }

    .alert.error {
        background: #fee2e2;
        color: #b91c1c;
    }

    .alert.success {
        background: #d1fae5;
        color: #047857;
    }
</style>

<script>
    // Set minimum datetime-local to the EXACT current client time
    window.addEventListener('load', function () {
        const expiryInput = document.getElementById('expiry_time');
        if (expiryInput) {
            function updateMinTime() {
                const now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                return now.toISOString().slice(0, 16);
            }

            expiryInput.min = updateMinTime();

            // To ensure time stays locked when users stay on form for a while
            expiryInput.addEventListener('focus', function () {
                this.min = updateMinTime();
            });

            // Prevent selecting past times completely
            expiryInput.addEventListener('change', function () {
                if (this.value && this.value < updateMinTime()) {
                    alert('You cannot select a time in the past.');
                    this.value = updateMinTime(); // Force to current local time
                }
            });
        }
    });

    document.querySelector('form').addEventListener('submit', function (e) {
        const expiryInput = document.getElementById('expiry_time');
        if (expiryInput && expiryInput.value) {
            const expiryDate = new Date(expiryInput.value);
            const now = new Date();
            if (expiryDate <= now) {
                alert('Expiry time cannot be in the past. Please select a valid future time.');
                e.preventDefault();
            }
        }
    });
</script>

<?php include 'includes/footer.php'; ?>