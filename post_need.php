<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'organization') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $urgency = $_POST['urgency'];
    $org_id = $_SESSION['user_id'];

    $sql = "INSERT INTO requests (org_id, title, description, urgency, status) 
            VALUES ('$org_id', '$title', '$description', '$urgency', 'open')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert success'>Request posted successfully!</div>";
    } else {
        $message = "<div class='alert error'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="dashboard-container">
    <div class="sidebar">
        <h3 class="mb-4 text-center">Org Panel</h3>
        <ul class="sidebar-menu">
            <li><a href="dashboard_org.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="view_donations.php"><i class="fas fa-search"></i> Find Donations</a></li>
            <li><a href="post_need.php" class="active"><i class="fas fa-bullhorn"></i> Post Request</a></li>
            <li><a href="post_story.php"><i class="fas fa-heart"></i> Share Story</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Post a Requirement</h2>
        <p class="mb-4">Let donors know what you need (Food, items, etc)</p>

        <?php echo $message; ?>

        <div class="form-container" style="max-width: 600px; margin: 0;">
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Requirement Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g., Dinner for 30 Residents"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"
                        placeholder="Detailed description of what is needed..." required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Urgency Level</label>
                    <select name="urgency" class="form-control" required>
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="critical">Critical (Immediate Help Needed)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Submit Request</button>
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