<?php
$pageTitle = 'Write Review';
require_once 'includes/auth.php';
requireLogin();

$turfId = intval($_GET['turf_id'] ?? 0);
$bookingId = intval($_GET['booking_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = intval($_POST['rating']);
    $comment = sanitize($_POST['comment']);
    $turfId = intval($_POST['turf_id']);
    $bookingId = intval($_POST['booking_id'] ?? 0);
    
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, turf_id, booking_id, rating, comment) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $turfId, $bookingId ?: null, $rating, $comment]);
    
    // Update turf average rating
    $stmt = $pdo->prepare("UPDATE turfs SET rating = (SELECT AVG(rating) FROM reviews WHERE turf_id = ?), total_reviews = (SELECT COUNT(*) FROM reviews WHERE turf_id = ?) WHERE id = ?");
    $stmt->execute([$turfId, $turfId, $turfId]);
    
    setFlash('success', 'Review submitted successfully!');
    redirect('dashboard.php');
}

require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem;">
    <div class="container" style="max-width: 600px;">
        <a href="dashboard.php" class="back-link">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div style="background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 2rem;">
            <h1 style="font-size: 1.5rem; margin-bottom: 1.5rem;">Rate Your Experience</h1>
            
            <form method="POST">
                <input type="hidden" name="turf_id" value="<?php echo $turfId; ?>">
                <input type="hidden" name="booking_id" value="<?php echo $bookingId; ?>">
                
                <div class="form-group">
                    <label>Rating</label>
                    <div style="display: flex; gap: 1rem; font-size: 1.5rem;">
                        <?php for($i=1; $i<=5; $i++): ?>
                        <label style="cursor: pointer;">
                            <input type="radio" name="rating" value="<?php echo $i; ?>" required style="display: none;" onchange="updateStars(this)">
                            <span class="star" style="color: var(--foreground-muted);">★</span>
                        </label>
                        <?php endfor; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Comment</label>
                    <textarea name="comment" rows="4" required style="width: 100%; padding: 0.75rem; background: var(--input); border: 1px solid var(--border); color: var(--foreground); border-radius: var(--radius-sm);"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Submit Review</button>
            </form>
        </div>
    </div>
</section>

<script>
function updateStars(input) {
    const stars = document.querySelectorAll('.star');
    const val = parseInt(input.value);
    stars.forEach((star, index) => {
        star.style.color = index < val ? '#fbbf24' : 'var(--foreground-muted)';
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>