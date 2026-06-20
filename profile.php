<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch user data
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $description = isset($_POST['description']) ? $conn->real_escape_string($_POST['description']) : '';

    $update_sql = "UPDATE users SET phone = '$phone', address = '$address', description = '$description' WHERE id = $user_id";

    if ($conn->query($update_sql) === TRUE) {
        $message = "<div class='alert success'>Profile updated successfully!</div>";
        // Refresh data
        $result = $conn->query($sql);
        $user = $result->fetch_assoc();
    } else {
        $message = "<div class='alert error'>Error updating profile: " . $conn->error . "</div>";
    }
}
?>

<div class="dashboard-container">
    <div class="sidebar">
        <h3 class="mb-4 text-center"><?php echo ($role == 'donor') ? 'Donor Panel' : 'Org Panel'; ?></h3>
        <ul class="sidebar-menu">
            <?php if ($role == 'donor'): ?>
                <li><a href="dashboard_donor.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="donate_food.php"><i class="fas fa-utensils"></i> Donate Food</a></li>
                <li><a href="donate_items.php"><i class="fas fa-box-open"></i> Donate Items</a></li>
                <li><a href="profile.php" class="active"><i class="fas fa-user"></i> My Profile</a></li>
            <?php elseif ($role == 'organization'): ?>
                <li><a href="dashboard_org.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="view_donations.php"><i class="fas fa-search"></i> Find Donations</a></li>
                <li><a href="post_need.php"><i class="fas fa-bullhorn"></i> Post Request</a></li>
                <li><a href="post_story.php"><i class="fas fa-heart"></i> Share Story</a></li>
                <li><a href="profile.php" class="active"><i class="fas fa-user"></i> My Profile</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <div class="main-content">
        <h2>My Profile</h2>
        <p class="mb-4">Update your personal and contact information.</p>

        <?php echo $message; ?>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">Name / Organization Name</label>
                        <input type="text" id="name" class="form-control"
                            value="<?php echo htmlspecialchars($user['name']); ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" class="form-control"
                            value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" class="form-control"
                            value="<?php echo htmlspecialchars($user['phone']); ?>"
                            placeholder="Enter your phone number">
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="3"
                            placeholder="Enter your full address"><?php echo htmlspecialchars($user['address']); ?></textarea>
                    </div>

                    <?php if ($role == 'organization'): ?>
                        <div class="form-group">
                            <label for="description">Organization Description</label>
                            <textarea id="description" name="description" class="form-control" rows="4"
                                placeholder="Briefly describe your organization"><?php echo htmlspecialchars($user['description']); ?></textarea>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>