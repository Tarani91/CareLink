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
    $content = $conn->real_escape_string($_POST['content']);
    $target_amount = !empty($_POST['target_amount']) ? $_POST['target_amount'] : 0.00;
    $org_id = $_SESSION['user_id'];

    // File upload logic
    $image_path = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
        $filename = $_FILES["image"]["name"];
        $filetype = $_FILES["image"]["type"];
        $filesize = $_FILES["image"]["size"];

        // Verify file extension
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if (!array_key_exists($ext, $allowed)) {
            $message = "<div class='alert error'>Error: Please select a valid file format.</div>";
        } else {
            // Check whether file exists before uploading it
            if (file_exists("uploads/stories/" . $filename)) {
                $filename = time() . "_" . $filename;
            }
            if (!file_exists("uploads/stories/")) {
                mkdir("uploads/stories/", 0777, true);
            }
            if (move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/stories/" . $filename)) {
                $image_path = "uploads/stories/" . $filename;
            } else {
                $message = "<div class='alert error'>Error: Failed to upload image.</div>";
            }
        }
    }

    if (empty($message)) {
        $sql = "INSERT INTO stories (org_id, title, content, target_amount, raised_amount, image_path) 
                VALUES ('$org_id', '$title', '$content', '$target_amount', 0.00, '$image_path')";

        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert success'>Story shared successfully!</div>";
        } else {
            $message = "<div class='alert error'>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<div class="dashboard-container">
    <div class="sidebar">
        <h3 class="mb-4 text-center">Org Panel</h3>
        <ul class="sidebar-menu">
            <li><a href="dashboard_org.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="view_donations.php"><i class="fas fa-search"></i> Find Donations</a></li>
            <li><a href="post_need.php"><i class="fas fa-bullhorn"></i> Post Request</a></li>
            <li><a href="post_story.php" class="active"><i class="fas fa-heart"></i> Share Story</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Share an Impact Story</h2>
        <p class="mb-4">Inspire others or raise funds for a cause.</p>

        <?php echo $message; ?>

        <div class="form-container" style="max-width: 600px; margin: 0;">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Story / Content</label>
                    <textarea name="content" class="form-control" rows="6" required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Crowdfunding Goal (₹) (Optional)</label>
                    <input type="number" name="target_amount" class="form-control" placeholder="0.00">
                </div>

                <div class="form-group">
                    <label class="form-label">Upload Image</label>
                    <input type="file" name="image" id="image" class="form-control" accept=".jpg, .jpeg, .png, .gif">
                </div> 

                <button type="submit" class="btn btn-primary">Publish Story</button>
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