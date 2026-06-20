<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

// Fetch all impact stories
$stmt = $conn->query("SELECT s.*, u.name as admin_name FROM impact_stories s JOIN users u ON s.created_by = u.id ORDER BY s.created_at DESC");
$stories = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero"
    style="background: linear-gradient(rgba(46, 125, 50, 0.85), rgba(27, 94, 32, 0.9)), url('https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover; color: white; padding: 6rem 1rem; text-align: center; margin-bottom: 4rem;">
    <div class="container">
        <span class="badge"
            style="background-color: var(--accent-color); color: white; padding: 0.5rem 1rem; font-size: 0.9rem; margin-bottom: 1rem; display: inline-block;">Real
            Impact</span>
        <h1 style="font-size: 3.5rem; margin-bottom: 1rem; font-weight: 800; letter-spacing: -1px;">Stories of Hope</h1>
        <p style="font-size: 1.25rem; max-width: 700px; margin: 0 auto; line-height: 1.8; opacity: 0.9;">
            See how CARELINK and our generous donors are making a tangible difference in the lives of many every single
            day. Every meal shared is a spark of hope.
        </p>
    </div>
</div>

<div class="container mb-4" style="padding-bottom: 4rem;">
    <?php if (count($stories) > 0): ?>
        <div class="grid grid-cols-3" style="gap: 2.5rem;">
            <?php foreach ($stories as $index => $story): ?>
                <?php
                // Rotate between a few beautiful default Unsplash charity/food images for visual variety if none provided
                $default_images = [
                    "https://images.unsplash.com/photo-1593113565214-80afcb4a45d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
                    "https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
                    "https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80",
                    "https://images.unsplash.com/photo-1509099836639-18ba1795216d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                ];
                $img_src = !empty($story['image']) ? htmlspecialchars($story['image']) : $default_images[$index % count($default_images)];
                ?>
                <div class="card"
                    style="padding: 0; overflow: hidden; display: flex; flex-direction: column; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: transform 0.3s ease, box-shadow 0.3s ease;">

                    <!-- Story Image -->
                    <div style="height: 240px; background: url('<?php echo $img_src; ?>') center/cover; position: relative;">
                        <div
                            style="position: absolute; bottom: 0; left: 0; width: 100%; height: 50%; background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);">
                        </div>
                        <span
                            style="position: absolute; bottom: 15px; left: 20px; color: white; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <?php echo date('M d, Y', strtotime($story['created_at'])); ?>
                        </span>
                    </div>

                    <!-- Story Content -->
                    <div style="padding: 2rem; flex: 1; display: flex; flex-direction: column; background-color: var(--white);">
                        <h3 class="card-title"
                            style="margin-bottom: 1rem; font-size: 1.4rem; color: var(--primary-dark); line-height: 1.4;">
                            <?php echo htmlspecialchars($story['title']); ?>
                        </h3>

                        <div style="flex: 1; margin-bottom: 1.5rem;">
                            <p style="color: #475569; line-height: 1.7; font-size: 1.05rem;">
                                <?php echo nl2br(htmlspecialchars($story['description'])); ?>
                            </p>
                        </div>

                        <div
                            style="border-top: 1px solid #e2e8f0; padding-top: 1.25rem; display: flex; justify-content: space-between; align-items: center;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div
                                    style="width: 35px; height: 35px; border-radius: 50%; background-color: var(--primary-light); color: var(--primary-dark); display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem;">
                                    <?php echo strtoupper(substr($story['admin_name'], 0, 1)); ?>
                                </div>
                                <span style="font-size: 0.95rem; color: #64748b; font-weight: 500;">
                                    <?php echo htmlspecialchars($story['admin_name']); ?>
                                </span>
                            </div>
                            <button class="btn btn-outline btn-sm" style="border-radius: 50px; padding: 0.4rem 1rem;">Share <svg
                                    style="display:inline; margin-left:4px;" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="18" cy="5" r="3"></circle>
                                    <circle cx="6" cy="12" r="3"></circle>
                                    <circle cx="18" cy="19" r="3"></circle>
                                    <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                                    <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                                </svg></button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card text-center"
            style="padding: 6rem 2rem; border: dashed 2px #cbd5e1; background-color: #f8fafc; box-shadow: none;">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5"
                style="margin: 0 auto 1.5rem auto;">
                <path
                    d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
            </svg>
            <h2 style="color: var(--primary-dark); margin-bottom: 0.5rem;">Our Journey is Just Beginning</h2>
            <p style="color: #64748b; font-size: 1.15rem; max-width: 500px; margin: 0 auto;">No impact stories have been
                published yet. Check back soon to read inspiring stories of generosity from our community.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Sticky Hover CSS Addition specifically for this page's cards -->
<style>
    .grid-cols-3 .card:hover {
        transform: translateY(-8px) scale(1.01);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12) !important;
    }

    .grid-cols-3 .card button:hover {
        background-color: var(--primary-color);
        color: white;
    }
</style>

<?php include 'includes/footer.php'; ?>