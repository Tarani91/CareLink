<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'organization') {
    header("Location: login.php");
    exit();
}

$org_id = $_SESSION['user_id'];

// Handle Mark as Collected
if (isset($_POST['collected_id'])) {
    $collected_id = intval($_POST['collected_id']);
    $conn->query("UPDATE donations SET status = 'collected' WHERE id = $collected_id AND claimed_by = $org_id");
}

// Get my requests
$sql_req = "SELECT * FROM requests WHERE org_id = $org_id ORDER BY created_at DESC";
$result_req = $conn->query($sql_req);

// Get my claimed donations
$sql_claimed = "SELECT * FROM donations WHERE claimed_by = $org_id ORDER BY created_at DESC";
$result_claimed = $conn->query($sql_claimed);
?>

<div class="dashboard-container">
    <div class="sidebar">
        <h3 class="mb-4 text-center">Org Panel</h3>
        <ul class="sidebar-menu">
            <li><a href="dashboard_org.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="view_donations.php"><i class="fas fa-search"></i> Find Donations</a></li>
            <li><a href="post_need.php"><i class="fas fa-bullhorn"></i> Post Request</a></li>
            <li><a href="post_story.php"><i class="fas fa-heart"></i> Share Story</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>
        <p class="mb-4">Find support and manage your requests.</p>

        <div class="stats-container"
            style="padding: 0; margin-bottom: 2rem; background: transparent; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="stat-card" style="padding: 1.5rem;">
                <div class="stat-number"><?php echo $result_req->num_rows; ?></div>
                <p>Active Requests</p>
            </div>
            <div class="stat-card" style="padding: 1.5rem;">
                <div class="stat-number"><?php echo $result_claimed->num_rows; ?></div>
                <p>Donations Received</p>
            </div>
        </div>

        <h3>Your Claimed Donations</h3>
        <div class="card" style="margin-top: 1rem; margin-bottom: 2rem; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f3f4f6; text-align: left;">
                        <th style="padding: 1rem;">Item</th>
                        <th style="padding: 1rem;">Quantity</th>
                        <th style="padding: 1rem;">Pickup Location</th>
                        <th style="padding: 1rem;">Date Claimed</th>
                        <th style="padding: 1rem;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_claimed->num_rows > 0): ?>
                        <?php while ($row = $result_claimed->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                <td style="padding: 1rem;"><?php echo $row['title']; ?> <span
                                        style="color:#6b7280; font-size:0.9em;">(<?php echo $row['type']; ?>)</span></td>
                                <td style="padding: 1rem;">
                                    <?php echo htmlspecialchars($row['quantity'] . ' ' . ($row['quantity_unit'] ?? '')); ?></td>
                                <td style="padding: 1rem;"><?php echo $row['pickup_location']; ?></td>
                                <td style="padding: 1rem;"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td style="padding: 1rem;">
                                    <?php if ($row['status'] == 'claimed'): ?>
                                        <form method="POST" style="margin:0;">
                                            <input type="hidden" name="collected_id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" class="btn btn-outline"
                                                style="padding:0.25rem 0.5rem; font-size:0.8rem;">Mark as Collected</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: green; font-weight: bold;"><i class="fas fa-check"></i> Collected</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="padding: 1rem;">You haven't claimed any donations yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h3>Your Active Requests</h3>
        <div class="card" style="margin-top: 1rem; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f3f4f6; text-align: left;">
                        <th style="padding: 1rem;">Title</th>
                        <th style="padding: 1rem;">Urgency</th>
                        <th style="padding: 1rem;">Status</th>
                        <th style="padding: 1rem;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_req->num_rows > 0): ?>
                        <?php while ($row = $result_req->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                <td style="padding: 1rem;"><?php echo $row['title']; ?></td>
                                <td style="padding: 1rem;">
                                    <span style="color: <?php echo ($row['urgency'] == 'critical') ? 'red' : 'orange'; ?>">
                                        <?php echo ucfirst($row['urgency']); ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem;"><?php echo ucfirst($row['status']); ?></td>
                                <td style="padding: 1rem;"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="padding: 1rem;">No active requests.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>