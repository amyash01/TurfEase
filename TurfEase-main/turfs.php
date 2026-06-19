<?php
$pageTitle = 'Browse Turfs';
require_once 'includes/header.php';

$sportFilter = isset($_GET['sport']) ? sanitize($_GET['sport']) : null;
$turfs = getAllTurfs($sportFilter);
?>

<section class="section" style="padding-top: 8rem;">
    <div class="container">
        <a href="index.php" class="back-link">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div class="section-header" style="text-align: left; margin-bottom: 2rem;">
            <h1 style="font-size: 2rem;">Browse <span class="text-primary">Turfs</span></h1>
            <p>Find the perfect turf for your game</p>
        </div>
        
        <!-- Filters -->
        <div style="display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap;">
            <a href="turfs.php" class="btn <?php echo !$sportFilter ? 'btn-primary' : 'btn-outline'; ?>">All</a>
            <a href="turfs.php?sport=football" class="btn <?php echo $sportFilter === 'football' ? 'btn-primary' : 'btn-outline'; ?>">Football</a>
            <a href="turfs.php?sport=cricket" class="btn <?php echo $sportFilter === 'cricket' ? 'btn-primary' : 'btn-outline'; ?>">Cricket</a>
            <a href="turfs.php?sport=badminton" class="btn <?php echo $sportFilter === 'badminton' ? 'btn-primary' : 'btn-outline'; ?>">Badminton</a>
            <a href="turfs.php?sport=multi" class="btn <?php echo $sportFilter === 'multi' ? 'btn-primary' : 'btn-outline'; ?>">Multi-Sport</a>
            <a href="turfs.php?sport=golf" class="btn <?php echo $sportFilter === 'golf' ? 'btn-primary' : 'btn-outline'; ?>">Golf</a>
        </div>
        
        <?php if (empty($turfs)): ?>
        <div class="empty-state">
            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <h3>No turfs found</h3>
            <p>Try adjusting your filters</p>
        </div>
        <?php else: ?>
        <div class="turf-grid">
            <?php foreach ($turfs as $turf): ?>
            <div class="turf-card">
                <div class="turf-image">
                    <img src="<?php echo sanitize(getImageUrl($turf['image_url'])); ?>" alt="<?php echo sanitize($turf['name']); ?>">
                    <span class="sport-badge"><?php echo ucfirst(sanitize($turf['sport_type'])); ?></span>
                </div>
                <div class="turf-content">
                    <h3><?php echo sanitize($turf['name']); ?></h3>
                    <div class="turf-location">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($turf['location']); ?>" target="_blank" style="color: var(--primary); text-decoration: underline;">View on Map</a>
                    </div>
                    <div class="turf-meta">
                        <div class="turf-price">
                            <?php echo formatCurrency($turf['price_per_hour']); ?>
                            <span>/hour</span>
                        </div>
                        <div class="turf-rating">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <span><?php echo number_format($turf['rating'], 1); ?></span>
                            <span class="text-muted">(<?php echo $turf['total_reviews']; ?>)</span>
                        </div>
                    </div>
                </div>
                <a href="book.php?turf=<?php echo $turf['id']; ?>" class="btn btn-primary btn-full" style="margin: 0 1.5rem 1.5rem; width: calc(100% - 3rem);">Book Now</a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
