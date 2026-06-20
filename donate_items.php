<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'donor') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $quantity = $conn->real_escape_string($_POST['quantity']);
    $pickup_location = $conn->real_escape_string($_POST['pickup_location']);
    $donor_id = $_SESSION['user_id'];

    $sql = "INSERT INTO donations (donor_id, type, title, description, quantity, pickup_location, status) 
            VALUES ('$donor_id', '$type', '$title', '$description', '$quantity', '$pickup_location', 'available')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert success'>Donation posted successfully!</div>";
    } else {
        $message = "<div class='alert error'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="dashboard-container">
    <div class="sidebar">
        <h3 class="mb-4 text-center">Donor Panel</h3>
        <ul class="sidebar-menu">
            <li><a href="dashboard_donor.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="donate_food.php"><i class="fas fa-utensils"></i> Donate Food</a></li>
            <li><a href="donate_items.php" class="active"><i class="fas fa-box-open"></i> Donate Items</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Donate Essentials</h2>
        <p class="mb-4">Clothes, books, medicines, and more.</p>

        <?php echo $message; ?>

        <div class="form-container" style="max-width: 600px; margin: 0;">
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Donation Type</label>
                    <select name="type" class="form-control" required>
                        <option value="clothes">Clothes</option>
                        <option value="books">Books & Stationery</option>
                        <option value="medical">Medicines & Medical Aids</option>
                        <option value="other">Other Essentials</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Title / Item Name</label>
                    <input type="text" name="title" class="form-control"
                        placeholder="e.g., School Textbooks (Class 1-5)" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="Describe the condition and details..." required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Quantity</label>
                    <input type="text" name="quantity" class="form-control" placeholder="e.g., 2 Boxes" required>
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

<?php include 'includes/footer.php'; ?>