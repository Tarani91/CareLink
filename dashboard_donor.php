<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'donor') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle Mark as Collected
if (isset($_POST['collected_id'])) {
    $collected_id = intval($_POST['collected_id']);
    $conn->query("UPDATE donations SET status = 'collected' WHERE id = $collected_id AND donor_id = $user_id");
}

$sql = "SELECT * FROM donations WHERE donor_id = $user_id ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="dashboard-container">
    <div class="sidebar">
        <h3 class="mb-4 text-center">Donor Panel</h3>
        <ul class="sidebar-menu">
            <li><a href="dashboard_donor.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="donate_food.php"><i class="fas fa-utensils"></i> Donate Food</a></li>
            <li><a href="donate_items.php"><i class="fas fa-box-open"></i> Donate Items</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>Welcome,
            <?php echo $_SESSION['name']; ?>!
        </h2>
        <p class="mb-4">Manage your donations and track their status.</p>

        <div class="stats-container"
            style="padding: 0; margin-bottom: 2rem; background: transparent; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="stat-card" style="padding: 1.5rem;">
                <div class="stat-number">
                    <?php echo $result->num_rows; ?>
                </div>
                <p>Total Donations</p>
            </div>
            <!-- Add more stats if needed -->
        </div>

        <h3>Your Donation History</h3>
        <div class="card" style="margin-top: 1rem; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
                <thead>
                    <tr style="background: #f3f4f6; text-align: left;">
                        <th style="padding: 1rem;">ID</th>
                        <th style="padding: 1rem;">Type</th>
                        <th style="padding: 1rem;">Title</th>
                        <th style="padding: 1rem;">Quantity</th>
                        <th style="padding: 1rem;">Status</th>
                        <th style="padding: 1rem;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                <td style="padding: 1rem;">#
                                    <?php echo $row['id']; ?>
                                </td>
                                <td style="padding: 1rem; text-transform: capitalize;">
                                    <?php echo $row['type']; ?>
                                </td>
                                <td style="padding: 1rem;">
                                    <?php echo $row['title']; ?>
                                </td>
                                <td style="padding: 1rem;">
                                    <?php echo htmlspecialchars($row['quantity'] . ' ' . ($row['quantity_unit'] ?? '')); ?>
                                </td>
                                <td style="padding: 1rem;">
                                    <?php if ($row['status'] == 'claimed'): ?>
                                        <div style="display:flex; align-items:center; gap: 0.5rem;">
                                            <span class="tag" style="background: #fef08a; color: #854d0e; margin:0;">
                                                Claimed
                                            </span>
                                            <form method="POST" style="margin:0;">
                                                <input type="hidden" name="collected_id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" class="btn btn-outline"
                                                    style="padding:0.25rem 0.5rem; font-size:0.8rem; height: auto;">Verify
                                                    Collected</button>
                                            </form>
                                        </div>
                                    <?php elseif ($row['status'] == 'collected'): ?>
                                        <span style="color: green; font-weight: bold;"><i class="fas fa-check"></i> Collected</span>
                                    <?php else: ?>
                                        <span class="tag <?php echo ($row['status'] == 'available') ? 'food' : 'clothes'; ?>"
                                            style="margin:0;">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 1rem;">
                                    <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="padding: 2rem; text-align: center;">No donations found. Start donating
                                today!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>