<?php
require_once 'includes/header.php';

// Fetch data
$turfs = getAllTurfs();
$tournaments = getAllTournaments('upcoming');
$equipment = getAllEquipment();

// Get user's tournament registrations to update button states
$myRegistrations = [];
if (isLoggedIn()) {
    $regs = getUserRegistrations($_SESSION['user_id']);
    foreach ($regs as $r) $myRegistrations[$r['tournament_id']] = $r;
}
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg">
        <img src="<?php echo getImageUrl('https://www.aturf.com/wp-content/uploads/2025/11/cropped-About-us-1.jpg'); ?>" alt="Sports turf at night with floodlights">
        <div class=""></div>
    </div>
    
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
                <span>Pune, Maharashtra</span>
            </div>
            
            <h1>Play Your Game,<br><span class="text-primary">Anywhere in Pune</span></h1>
            
            <p>Book premium sports turfs for cricket, football, and badminton. Join tournaments, rent or buy sports equipment - all in one place.</p>
            
            <!-- Search Box -->
            <div class="search-box">
                <form action="turfs.php" method="GET" class="search-form">
                    <div class="search-field">
                        <label for="sport">Sport</label>
                        <select name="sport" id="sport">
                            <option value="">All Sports</option>
                            <option value="football">Football</option>
                            <option value="cricket">Cricket</option>
                            <option value="badminton">Badminton</option>
                            <option value="multi">Multi-Sport</option>
                            <option value="golf">Golf</option>
                        </select>
                    </div>
                    
                    <div class="search-field">
                        <label for="location">Location</label>
                        <select name="location" id="location">
                            <option value="">All Areas</option>
                            <option value="koregaon-park">Koregaon Park</option>
                            <option value="kothrud">Kothrud</option>
                            <option value="baner">Baner</option>
                            <option value="viman-nagar">Viman Nagar</option>
                            <option value="hadapsar">Hadapsar</option>
                        </select>
                    </div>
                    
                    <div class="search-field">
                        <label for="date">Date</label>
                        <input type="date" name="date" id="date">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg">Search Turfs</button>
                </form>
            </div>
            
            <!-- Stats -->
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-value">50+</div>
                    <div class="stat-label">Turfs</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">10K+</div>
                    <div class="stat-label">Bookings</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">4.8</div>
                    <div class="stat-label">Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Turfs Section -->
<section class="section" id="turfs">
    <div class="container">
        <div class="section-header">
            <h2>Top Rated <span class="text-primary">Turfs</span></h2>
            <p>Discover the best sports facilities in Pune with excellent amenities and great reviews.</p>
        </div>
        
        <div class="turf-grid">
            <?php foreach ($turfs as $turf): ?>
            <div class="turf-card">
                <div class="turf-image">
                    <img src="<?php echo sanitize(getImageUrl($turf['image_url'])); ?>" alt="<?php echo sanitize($turf['name']); ?>">
                    <span class="sport-badge"><?php echo ucfirst(sanitize($turf['sport_type'])); ?></span>
                    <?php if (strtotime($turf['created_at']) > strtotime('-7 days')): ?>
                    <span class="sport-badge" style="left: auto; right: 1rem; background: var(--primary); color: #000;">New</span>
                    <?php endif; ?>
                </div>
                <div class="turf-content">
                    <h3><?php echo sanitize($turf['name']); ?></h3>
                    <div class="turf-location">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span><?php echo sanitize($turf['location']); ?></span>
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
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="turfs.php" class="btn btn-outline btn-lg">View All Turfs</a>
        </div>
    </div>
</section>

<!-- Tournaments Section -->
<section class="section" id="tournaments" style="background: var(--background-secondary);">
    <div class="container">
        <div class="section-header">
            <h2>Upcoming <span class="text-primary">Tournaments</span></h2>
            <p>Compete with the best teams in Pune. Register now and showcase your skills.</p>
        </div>
        
        <div class="tournament-grid">
            <?php foreach ($tournaments as $tournament): 
                $spotsLeft = $tournament['max_teams'] - $tournament['registered_teams'];
                $progressPercent = ($tournament['registered_teams'] / $tournament['max_teams']) * 100;
                $userReg = $myRegistrations[$tournament['id']] ?? null;
            ?>
            <div class="tournament-card">
                <div class="tournament-header">
                    <h3><?php echo sanitize($tournament['name']); ?></h3>
                    <span class="tournament-sport"><?php echo ucfirst(sanitize($tournament['sport_type'])); ?></span>
                </div>
                
                <div class="tournament-info">
                    <div class="tournament-info-item">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        <span><?php echo formatDate($tournament['start_date']); ?></span>
                    </div>
                    <div class="tournament-info-item">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span><?php echo sanitize($tournament['location']); ?></span>
                    </div>
                </div>
                
                <div class="tournament-stats">
                    <div class="tournament-stat">
                        <div class="tournament-stat-value"><?php echo formatCurrency($tournament['entry_fee']); ?></div>
                        <div class="tournament-stat-label">Entry Fee</div>
                    </div>
                    <div class="tournament-stat">
                        <div class="tournament-stat-value"><?php echo formatCurrency($tournament['prize_pool']); ?></div>
                        <div class="tournament-stat-label">Prize Pool</div>
                    </div>
                    <div class="tournament-stat">
                        <div class="tournament-stat-value"><?php echo $tournament['max_teams']; ?></div>
                        <div class="tournament-stat-label">Teams</div>
                    </div>
                </div>
                
                <div class="tournament-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo $progressPercent; ?>%;"></div>
                    </div>
                    <div class="progress-text"><?php echo $spotsLeft; ?> spots remaining</div>
                </div>
                
                <?php if ($userReg): ?>
                    <?php if ($userReg['payment_status'] === 'approved'): ?>
                        <a href="tournament_payment.php?id=<?php echo $userReg['id']; ?>" class="btn btn-primary btn-full btn-pulse" style="background-color: var(--primary); color: #000; font-weight: 700;">Pay Now</a>
                    <?php elseif ($userReg['payment_status'] === 'paid'): ?>
                        <a href="tournament.php?id=<?php echo $tournament['id']; ?>" class="btn btn-outline btn-full" style="border-color: var(--success); color: var(--success);">Registered ✓</a>
                    <?php else: ?>
                        <a href="tournament.php?id=<?php echo $tournament['id']; ?>" class="btn btn-secondary btn-full">Pending</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="tournament.php?id=<?php echo $tournament['id']; ?>" class="btn btn-primary btn-full">Register Now</a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Gear Shop Section -->
<section class="section" id="shop">
    <div class="container">
        <div class="section-header">
            <h2>Gear <span class="text-primary">Shop</span></h2>
            <p>Buy or rent premium sports equipment at unbeatable prices.</p>
        </div>
        
        <div class="equipment-grid">
            <?php foreach ($equipment as $item): ?>
            <div class="equipment-card">
                <?php if ($item['stock_quantity'] < 5): ?>
                <div class="stock-badge">Only <?php echo $item['stock_quantity']; ?> left</div>
                <?php endif; ?>
                
                <div class="equipment-image">
                    <?php if (!empty($item['image_url'])): ?>
                        <img src="<?php echo sanitize(getImageUrl($item['image_url'])); ?>" alt="<?php echo sanitize($item['name']); ?>">
                    <?php else: ?>
                        <div class="placeholder-icon">
                            <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 6v6l4 2"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="equipment-content">
                    <h3><?php echo sanitize($item['name']); ?></h3>
                    <div class="equipment-category"><?php echo ucfirst(sanitize($item['category'])); ?></div>
                    
                    <div class="equipment-pricing">
                        <?php if ($item['buy_price'] > 0): ?>
                        <div class="price-row">
                            <span class="price-label">Buy</span>
                            <span class="price-value"><?php echo formatCurrency($item['buy_price']); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($item['rent_price_per_day'] > 0): ?>
                        <div class="price-row">
                            <span class="price-label">Rent</span>
                            <span class="price-value"><?php echo formatCurrency($item['rent_price_per_day']); ?><small>/day</small></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="equipment-actions">
                        <?php if ($item['buy_price'] > 0): ?>
                        <a href="shop_item.php?id=<?php echo $item['id']; ?>&mode=buy" class="btn btn-primary btn-sm">Buy Now</a>
                        <?php endif; ?>
                        
                        <?php if ($item['rent_price_per_day'] > 0): ?>
                        <a href="shop_item.php?id=<?php echo $item['id']; ?>&mode=rent" class="btn btn-outline btn-sm">Rent</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
