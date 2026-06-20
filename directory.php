<?php
include 'includes/db_connect.php';
include 'includes/header.php';

$sql = "SELECT id, name, description, address, phone FROM users WHERE role = 'organization' AND is_verified = 1";
$result = $conn->query($sql);
?>

<div class="hero" style="min-height: 40vh; background: var(--secondary);">
    <div class="hero-content text-center" style="max-width: 800px; margin: 0 auto;">
        <h1 style="background:none; -webkit-text-fill-color:white; color:white;">Verified Partners</h1>
        <p style="color: #dbeafe;">Browse our network of trusted orphanages and disabled care homes.</p>
    </div>
</div>

<div class="container" style="padding: 4rem 5%;">
    <div class="card-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="card text-center">
                    <div class="card-body">
                        <div
                            style="width: 80px; height: 80px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-building fa-2x" style="color: var(--secondary);"></i>
                        </div>
                        <h3 class="card-title">
                            <?php echo $row['name']; ?>
                        </h3>
                        <p class="card-text">
                            <?php echo $row['description']; ?>
                        </p>
                        <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #e5e7eb;">
                        <p style="font-size: 0.9rem; color: #4b5563; margin-bottom: 0.5rem;"><i
                                class="fas fa-map-marker-alt"></i>
                            <?php echo $row['address']; ?>
                        </p>
                        <p style="font-size: 0.9rem; color: #4b5563;"><i class="fas fa-phone"></i>
                            <?php echo $row['phone']; ?>
                        </p>
                        <div class="mt-4">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <?php if ($_SESSION['role'] === 'donor'): ?>
                                    <a href="donate_food.php?org_id=<?php echo $row['id']; ?>" class="btn btn-outline"
                                        style="font-size: 0.9rem;">Donate to This Org</a>
                                <?php else: ?>
                                    <a href="#" class="btn btn-outline" style="font-size: 0.9rem; cursor: not-allowed; opacity: 0.6;"
                                        title="Only donors can donate.">Donate to This Org</a>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-outline" style="font-size: 0.9rem;">Login to Donate</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; grid-column: 1/-1;">
                <p>No verified organizations found yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>