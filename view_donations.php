<?php
include 'includes/db_connect.php';
include 'includes/header.php';

// Logic to claim donation
if (isset($_POST['claim_id']) && isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'organization') {
        $claim_id = $_POST['claim_id'];
        $org_id = $_SESSION['user_id'];
        $sql = "UPDATE donations SET status='claimed', claimed_by=$org_id WHERE id=$claim_id AND status='available'";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Donation claimed successfully! Please contact the donor.'); window.location.href='view_donations.php';</script>";
        }
    } else {
        echo "<script>alert('Only organizations can claim donations.');</script>";
    }
}

// Filter logic
$type_filter = isset($_GET['type']) ? $_GET['type'] : 'all';
$sql = "SELECT donations.*, users.name as donor_name, users.phone as donor_phone 
        FROM donations 
        JOIN users ON donations.donor_id = users.id 
        WHERE status = 'available'";

if ($type_filter != 'all') {
    $sql .= " AND type = '$type_filter'";
}
$sql .= " ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="container" style="padding: 2rem 5%;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Available Donations</h2>
        <div>
            <a href="view_donations.php?type=all"
                class="btn <?php echo ($type_filter == 'all') ? 'btn-primary' : 'btn-outline'; ?>"
                style="margin-right:5px;">All</a>
            <a href="view_donations.php?type=food"
                class="btn <?php echo ($type_filter == 'food') ? 'btn-primary' : 'btn-outline'; ?>"
                style="margin-right:5px;">Food</a>
            <a href="view_donations.php?type=clothes"
                class="btn <?php echo ($type_filter == 'clothes') ? 'btn-primary' : 'btn-outline'; ?>">Clothes</a>
        </div>
    </div>

    <div class="card-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="card">
                    <div class="card-body">
                        <span class="tag <?php echo ($row['type'] == 'food') ? 'food' : 'clothes'; ?>">
                            <?php echo ucfirst($row['type']); ?>
                        </span>
                        <?php if ($row['type'] == 'food' && $row['expiry_time']): ?>
                            <span style="font-size:0.8rem; color:red; float:right;">Exp:
                                <?php echo date('d M H:i', strtotime($row['expiry_time'])); ?>
                            </span>
                        <?php endif; ?>

                        <h3 class="card-title">
                            <?php echo $row['title']; ?>
                        </h3>
                        <p class="card-text">
                            <?php echo $row['description']; ?>
                        </p>

                        <div style="font-size: 0.9rem; color: #4b5563; margin-bottom: 1rem;">
                            <p><i class="fas fa-box"></i> Qty:
                                <?php echo htmlspecialchars($row['quantity'] . ' ' . ($row['quantity_unit'] ?? '')); ?>
                            </p>
                            <p><i class="fas fa-map-marker-alt"></i> Loc:
                                <?php echo $row['pickup_location']; ?>
                            </p>
                            <p><i class="fas fa-user"></i> By:
                                <?php echo $row['donor_name']; ?>
                            </p>
                        </div>

                        <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'organization'): ?>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to claim this donation?');">
                                <input type="hidden" name="claim_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="btn btn-primary" style="width:100%;">Claim Donation</button>
                            </form>
                        <?php elseif (isset($_SESSION['user_id']) && $_SESSION['role'] === 'donor'): ?>
                            <button class="btn btn-outline" style="width:100%;" disabled>Donors cannot claim</button>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary" style="width:100%; display:block; text-align:center;">Login
                                to Claim</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No available donations at the moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>