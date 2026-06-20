<?php
require_once 'includes/auth.php';
require_once 'config/database.php';
include 'includes/header.php';

// Fetch recent active donations for the preview section
$stmt = $conn->prepare("SELECT d.*, u.name as donor_name 
                        FROM donations d
                        JOIN users u ON d.donor_id = u.id
                        WHERE d.status = 'available' AND d.expiry_time > NOW()
                        ORDER BY d.created_at DESC LIMIT 3");
$stmt->execute();
$recent_donations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch recent stories
$story_stmt = $conn->query("SELECT * FROM impact_stories ORDER BY created_at DESC LIMIT 3");
$stories = $story_stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!-- 2. HERO SECTION -->
<section class="hero">
    <div class="container">
        <h1 class="hero-title">Share Food and Essentials<br>with Those in Need</h1>
        <p class="hero-subtitle">CARELINK connects donors with orphanages and care homes to reduce food waste and
            support communities directly.</p>

        <div class="hero-buttons">
            <a href="/CareLink/register.php" class="btn btn-secondary">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M20.42 4.58a5.4 5.4 0 00-7.65 0l-.77.78-.77-.78a5.4 5.4 0 00-7.65 0C1.46 6.7 1.33 10.28 4 13l8 8 8-8c2.67-2.72 2.54-6.3.42-8.42z" />
                </svg>
                Donate Now
            </a>
            <a href="/CareLink/login.php" class="btn btn-outline" style="border-color: rgba(255,255,255,0.3); color: white !important;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                Browse Donations
            </a>
        </div>
    </div>
</section>

<!-- 3. HOW CARELINK WORKS -->
<section style="background-color: var(--white);">
    <div class="container">
        <h2 class="section-title">How CareLink Works</h2>
        <p class="section-subtitle">Bridging the gap between food waste and hunger in three simple, transparent steps.
        </p>

        <div class="grid grid-cols-3">
            <div class="card text-center">
                <div class="card-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                        <line x1="12" y1="22.08" x2="12" y2="12" />
                    </svg>
                </div>
                <h3 class="card-title">1. Post Donation</h3>
                <p class="card-body">Restaurants, hotels, or households list their surplus food, exact quantities, and
                    safe expiry times.</p>
            </div>

            <div class="card text-center">
                <div class="card-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
                <h3 class="card-title">2. Find Donations</h3>
                <p class="card-body">Verified orphanages and care homes securely browse and search for specific
                    requirements locally.</p>
            </div>

            <div class="card text-center">
                <div class="card-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14" />
                        <path d="M12 5l7 7-7 7" />
                    </svg>
                </div>
                <h3 class="card-title">3. Pickup & Distribute</h3>
                <p class="card-body">Receivers reserve the food and conduct timely pickups to ensure it reaches the
                    people who need it most.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. DONATION CATEGORIES -->
<section>
    <div class="container">
        <h2 class="section-title">What Can You Donate?</h2>
        <p class="section-subtitle">We accept a wide variety of essential resources beyond just food.</p>

        <div class="grid grid-cols-4">
            <div class="card category-card">
                <div class="card-icon">🍔</div>
                <h3 class="card-title">Food</h3>
                <ul class="category-list">
                    <li>Prepared Meals</li>
                    <li>Packaged Groceries</li>
                    <li>Veg / Non-Veg</li>
                </ul>
                <a href="/CareLink/register.php" class="btn btn-outline btn-block mt-auto">Donate Now</a>
            </div>

            <div class="card category-card">
                <div class="card-icon">👕</div>
                <h3 class="card-title">Clothes</h3>
                <ul class="category-list">
                    <li>Men's Wear</li>
                    <li>Women's Wear</li>
                    <li>Children's Fits</li>
                </ul>
                <a href="/CareLink/register.php" class="btn btn-outline btn-block mt-auto">Donate Now</a>
            </div>

            <div class="card category-card">
                <div class="card-icon">📚</div>
                <h3 class="card-title">Books</h3>
                <ul class="category-list">
                    <li>School Textbooks</li>
                    <li>Novels & Guides</li>
                    <li>Educational Kits</li>
                </ul>
                <a href="/CareLink/register.php" class="btn btn-outline btn-block mt-auto">Donate Now</a>
            </div>

            <div class="card category-card">
                <div class="card-icon">🧸</div>
                <h3 class="card-title">Essentials</h3>
                <ul class="category-list">
                    <li>Toys & Games</li>
                    <li>Warm Blankets</li>
                    <li>Hygiene Kits</li>
                </ul>
                <a href="/CareLink/register.php" class="btn btn-outline btn-block mt-auto">Donate Now</a>
            </div>
        </div>
    </div>
</section>

<!-- 5. AVAILABLE DONATIONS PREVIEW -->
<section style="background-color: var(--white);" id="browse">
    <div class="container">
        <h2 class="section-title">Live Donation Listings</h2>
        <p class="section-subtitle">A live feed of resources currently available to be picked up.</p>

        <div class="grid grid-cols-3">
            <?php if (count($recent_donations) > 0): ?>
                <?php foreach ($recent_donations as $donation): ?>
                    <div class="card">
                        <div class="d-flex justify-between align-center mb-2">
                            <span class="badge badge-available">🟢 Available</span>
                            <span style="font-size: 0.85rem; color: var(--text-light);">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" style="vertical-align: middle;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                <?php echo date('d M, h:i A', strtotime($donation['expiry_time'])); ?>
                            </span>
                        </div>

                        <h4 class="card-title" style="margin-bottom: 0.5rem; color: var(--text-color);">
                            <?php
                            if (!empty($donation['item_type'])) {
                                echo htmlspecialchars($donation['category'] ?? '') . " - " . htmlspecialchars($donation['item_type']);
                            } else {
                                echo htmlspecialchars($donation['category'] ?? 'General Donation');
                            }
                            ?>
                        </h4>
                        <p style="color: var(--text-light); margin-bottom: 1.5rem; font-size: 0.95rem;">
                            <strong>Quantity:</strong>
                            <?php echo htmlspecialchars($donation['quantity'] . ' ' . ($donation['quantity_unit'] ?? '')); ?><br>
                            <strong>Location:</strong>
                            <?php echo htmlspecialchars(substr($donation['pickup_location'], 0, 40)); ?>...
                        </p>

                        <a href="/CareLink/login.php" class="btn btn-primary btn-block mt-auto">Login to Accept</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Simulated Example Cards if no active DB data -->
                <div class="card">
                    <div class="d-flex justify-between align-center mb-2">
                        <span class="badge badge-available">🟢 Available</span>
                        <span style="font-size: 0.85rem; color: var(--error-color);">Today, 9:00 PM</span>
                    </div>
                    <h4 class="card-title" style="margin-bottom: 0.5rem; color: var(--text-color);">Wedding Surplus Meals
                        (Veg)</h4>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem; font-size: 0.95rem;">
                        <strong>Quantity:</strong> 30 Plates<br>
                        <strong>Location:</strong> Mysore Central Hall
                    </p>
                    <a href="/CareLink/login.php" class="btn btn-primary btn-block mt-auto">Login to Accept</a>
                </div>

                <div class="card">
                    <div class="d-flex justify-between align-center mb-2">
                        <span class="badge badge-available">🟢 Available</span>
                        <span style="font-size: 0.85rem; color: var(--text-light);">Tomorrow, 12:00 PM</span>
                    </div>
                    <h4 class="card-title" style="margin-bottom: 0.5rem; color: var(--text-color);">Winter Clothes
                        Assortment</h4>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem; font-size: 0.95rem;">
                        <strong>Quantity:</strong> 50 Jackets<br>
                        <strong>Location:</strong> Bangalore Sector 4
                    </p>
                    <a href="/CareLink/login.php" class="btn btn-primary btn-block mt-auto">Login to Accept</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 6. IMPACT STATISTICS -->
<section class="stats-section">
    <div class="container">
        <div class="grid grid-cols-4">
            <div class="stat-item">
                <div class="stat-number">150+</div>
                <div class="stat-label">Donations Completed</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">80+</div>
                <div class="stat-label">Registered Donors</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">40+</div>
                <div class="stat-label">Care Homes Supported</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">2000+</div>
                <div class="stat-label">Meals Shared Locally</div>
            </div>
        </div>
    </div>
</section>

<!-- 7. IMPACT STORIES -->
<section style="background-color: var(--bg-color);">
    <div class="container">
        <h2 class="section-title">Community Impact Stories</h2>
        <p class="section-subtitle">Real moments of joy created by our platform's generous members.</p>

        <div class="grid grid-cols-3">
            <?php if (count($stories) > 0): ?>
                <?php foreach ($stories as $story): ?>
                    <div class="card story-card">
                        <div
                            style="height: 200px; background-color: #e0e0e0; display:flex; align-items:center; justify-content:center; color:#9e9e9e;">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <polyline points="21 15 16 10 5 21" />
                            </svg>
                        </div>
                        <div class="story-content">
                            <h3 class="card-title" style="font-size: 1.15rem;"><?php echo htmlspecialchars($story['title']); ?>
                            </h3>
                            <p class="card-body" style="font-size: 0.95rem; margin-bottom: 1.5rem; flex:1;">
                                <?php echo htmlspecialchars(substr($story['description'], 0, 100)) . '...'; ?>
                            </p>
                            <a href="/CareLink/stories.php" class="btn btn-outline btn-block" style="padding: 0.5rem;">Read
                                More</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Placeholder stories -->
                <div class="card story-card">
                    <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&q=80"
                        alt="Impact" class="story-img">
                    <div class="story-content">
                        <h3 class="card-title" style="font-size: 1.15rem;">Restaurant feeds 50 children</h3>
                        <p class="card-body" style="font-size: 0.95rem; margin-bottom: 1.5rem; flex: 1;">
                            A local boutique restaurant partnered with us to clear out surplus buffet meals. It safely
                            reached...
                        </p>
                        <a href="/CareLink/stories.php" class="btn btn-outline btn-block" style="padding: 0.5rem;">Read
                            More</a>
                    </div>
                </div>
                <div class="card story-card">
                    <img src="https://images.unsplash.com/photo-1593113646773-028c64a8f1b8?auto=format&fit=crop&q=80"
                        alt="Impact" class="story-img">
                    <div class="story-content">
                        <h3 class="card-title" style="font-size: 1.15rem;">Winter Blankets Campaign</h3>
                        <p class="card-body" style="font-size: 0.95rem; margin-bottom: 1.5rem; flex: 1;">
                            During the harsh winter wave, our donors managed to source over 100+ thick blankets...
                        </p>
                        <a href="/CareLink/stories.php" class="btn btn-outline btn-block" style="padding: 0.5rem;">Read
                            More</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>



<!-- 9. CALL TO ACTION SECTION -->
<section class="cta-section" style="background: var(--primary-light); color: var(--primary-color); text-align: center; padding: 8rem 0; border-radius: 64px; margin: 4rem 2rem;">
    <div class="container">
        <h2 style="font-size: clamp(3rem, 6vw, 4rem); font-weight: 800; margin-bottom: 1rem; color: var(--primary-dark); font-family: var(--font-heading); letter-spacing:-0.04em;">Make a Difference Today</h2>
        <p style="font-size: 1.25rem; max-width: 700px; margin: 0 auto 4rem auto; color: var(--primary-color);">Join thousands of others transforming surplus items into smiles and opportunities.</p>

        <div class="d-flex justify-center" style="gap: 1.5rem; flex-wrap: wrap;">
            <a href="/CareLink/register.php" class="btn" style="background: var(--white); color: var(--primary-color);">Donate Food</a>
            <a href="/CareLink/register.php" class="btn" style="background: var(--white); color: var(--primary-color);">Donate Essentials</a>
            <a href="/CareLink/register.php" class="btn btn-primary" style="background-color: var(--primary-color);">Register as Receiver</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>