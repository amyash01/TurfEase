<?php
$pageTitle = 'Book Turf';
require_once 'includes/auth.php';
requireLogin();

$turfId = isset($_GET['turf']) ? intval($_GET['turf']) : 0;
$turf = getTurfById($turfId);

if (!$turf) {
    setFlash('error', 'Turf not found.');
    redirect('turfs.php');
}

$error = '';
$success = '';
$selectedDate = isset($_GET['date']) ? sanitize($_GET['date']) : date('Y-m-d');

// Note: Booking submission is now handled via payment.php -> process_booking.php

// Get or generate time slots for the selected date
$pdo = getDBConnection();

// Check if slots exist for this date
$stmt = $pdo->prepare("SELECT COUNT(*) FROM time_slots WHERE turf_id = ? AND slot_date = ?");
$stmt->execute([$turfId, $selectedDate]);
$slotsExist = $stmt->fetchColumn() > 0;

// Generate slots if they don't exist
if (!$slotsExist && $selectedDate >= date('Y-m-d')) {
    $slots = [];
    for ($hour = 6; $hour < 23; $hour++) {
        $startTime = sprintf('%02d:00:00', $hour);
        $endTime = sprintf('%02d:00:00', $hour + 1);
        
        $stmt = $pdo->prepare("INSERT INTO time_slots (turf_id, slot_date, start_time, end_time) VALUES (?, ?, ?, ?)");
        $stmt->execute([$turfId, $selectedDate, $startTime, $endTime]);
    }
}

// Fetch available slots
$availableSlots = getAvailableSlots($turfId, $selectedDate);

// Fetch ALL slots to show booked ones for waitlist
$stmt = $pdo->prepare("SELECT * FROM time_slots WHERE turf_id = ? AND slot_date = ? ORDER BY start_time");
$stmt->execute([$turfId, $selectedDate]);
$allSlots = $stmt->fetchAll();

$amenities = json_decode($turf['amenities'] ?? '[]', true) ?: [];

// Get Reviews
$reviews = getTurfReviews($turfId);

// Calculate Rating Breakdown
$ratingCounts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
foreach ($reviews as $r) {
    $ratingCounts[$r['rating']]++;
}
$totalReviews = count($reviews);

require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem;">
    <div class="container">
        <a href="turfs.php" class="back-link">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div style="display: grid; grid-template-columns: 1fr 400px; gap: 2rem; align-items: start;">
            <!-- Turf Details -->
            <div>
                <div class="turf-card" style="margin-bottom: 2rem;">
                    <div class="turf-image" style="height: 300px;">
                        <img src="<?php echo sanitize(getImageUrl($turf['image_url'])); ?>" alt="<?php echo sanitize($turf['name']); ?>">
                        <span class="sport-badge"><?php echo ucfirst(sanitize($turf['sport_type'])); ?></span>
                    </div>
                    <div class="turf-content">
                        <h1 style="font-size: 1.75rem; margin-bottom: 0.5rem;"><?php echo sanitize($turf['name']); ?></h1>
                        <div class="turf-location" style="margin-bottom: 1rem;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <span><?php echo sanitize($turf['location']); ?></span>
                        </div>
                        
                        <!-- Weather Widget -->
                        <div class="weather-widget" style="display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(59, 130, 246, 0.1); color: #3b82f6; padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.875rem; margin-bottom: 1.5rem;">
                            <span id="weatherIcon">☀️</span>
                            <span id="weatherText">Loading forecast...</span>
                        </div>
                        
                        <p style="color: var(--foreground-muted); margin-bottom: 1.5rem;">
                            <?php echo sanitize($turf['description']); ?>
                        </p>
                        
                        <?php if (!empty($amenities)): ?>
                        <div style="margin-bottom: 1.5rem;">
                            <h3 style="font-size: 1rem; margin-bottom: 0.75rem;">Amenities</h3>
                            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                                <?php foreach ($amenities as $amenity): ?>
                                <span style="padding: 0.375rem 0.75rem; background: var(--background); border-radius: 50px; font-size: 0.75rem;">
                                    <?php echo sanitize($amenity); ?>
                                </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        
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
                                <span class="text-muted">(<?php echo $turf['total_reviews']; ?> reviews)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reviews Section -->
                <div class="turf-card" style="padding: 1.5rem;">
                    <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">User Reviews</h2>
                    
                    <?php if (!empty($reviews)): ?>
                    <div class="review-summary" style="display: flex; gap: 2rem; margin-bottom: 2rem; align-items: center; padding-bottom: 2rem; border-bottom: 1px solid var(--border);">
                        <div class="total-rating" style="text-align: center; min-width: 100px;">
                            <div style="font-size: 3rem; font-weight: 800; color: var(--foreground); line-height: 1; margin-bottom: 0.5rem;"><?php echo number_format($turf['rating'], 1); ?></div>
                            <div style="color: #fbbf24; font-size: 1rem; margin-bottom: 0.25rem;">
                                <?php 
                                $stars = round($turf['rating']);
                                for($i=0; $i<$stars; $i++) echo '★';
                                for($i=$stars; $i<5; $i++) echo '☆';
                                ?>
                            </div>
                            <div class="text-muted" style="font-size: 0.875rem;"><?php echo $turf['total_reviews']; ?> reviews</div>
                        </div>
                        <div class="rating-bars" style="flex: 1;">
                            <?php for($i=5; $i>=1; $i--): 
                                $percent = $totalReviews > 0 ? ($ratingCounts[$i] / $totalReviews) * 100 : 0;
                            ?>
                            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.25rem;">
                                <span style="font-size: 0.75rem; width: 10px; font-weight: 600;"><?php echo $i; ?></span>
                                <div style="flex: 1; height: 6px; background: var(--background); border-radius: 3px; overflow: hidden;">
                                    <div style="height: 100%; width: <?php echo $percent; ?>%; background: #fbbf24; border-radius: 3px;"></div>
                                </div>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (empty($reviews)): ?>
                        <p class="text-muted">No reviews yet. Be the first to review after your game!</p>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                            <?php foreach ($reviews as $review): ?>
                            <div style="border-bottom: 1px solid var(--border); padding-bottom: 1rem;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <div style="font-weight: 600;"><?php echo sanitize($review['user_name']); ?></div>
                                    <div style="color: #fbbf24;">
                                        <?php for($i=0; $i<$review['rating']; $i++) echo '★'; ?>
                                        <?php for($i=$review['rating']; $i<5; $i++) echo '☆'; ?>
                                    </div>
                                </div>
                                <p style="color: var(--foreground-muted); font-size: 0.9rem;"><?php echo sanitize($review['comment']); ?></p>
                                <small class="text-muted" style="font-size: 0.75rem;"><?php echo formatDate($review['created_at']); ?></small>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Booking Form -->
            <div style="position: sticky; top: 100px;">
                <div style="background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem;">
                    <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">Book This Turf</h2>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo sanitize($error); ?></div>
                    <?php endif; ?>
                    
                    <!-- Date Selection -->
                    <form method="GET" style="margin-bottom: 1.5rem;">
                        <input type="hidden" name="turf" value="<?php echo $turfId; ?>">
                        <div class="form-group">
                            <label for="date">Select Date</label>
                            <input type="date" id="date" name="date" value="<?php echo $selectedDate; ?>" min="<?php echo date('Y-m-d'); ?>" onchange="this.form.submit()">
                        </div>
                    </form>
                    
                    <!-- Time Slots -->
                    <form method="POST" action="payment.php">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" name="turf_id" value="<?php echo $turfId; ?>">
                        <input type="hidden" name="booking_date" value="<?php echo $selectedDate; ?>">
                        
                        <div class="form-group">
                            <label>Select Time Slot</label>
                            
                            <?php if (empty($allSlots)): ?>
                            <p style="color: var(--foreground-muted); font-size: 0.875rem; padding: 1rem; background: var(--background); border-radius: var(--radius-sm); text-align: center;">
                                No slots available for this date.
                            </p>
                            <?php else: ?>
                            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.5rem; max-height: 300px; overflow-y: auto;">
                                <?php foreach ($allSlots as $slot): ?>
                                <?php 
                                    // Calculate dynamic price for display
                                    $pricing = calculateDynamicPrice($turf['price_per_hour'], $selectedDate, $slot['start_time'], $_SESSION['membership_tier'] ?? 'standard');
                                ?>
                                <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; background: <?php echo $slot['is_booked'] ? 'rgba(239, 68, 68, 0.1)' : 'var(--background)'; ?>; border: 1px solid <?php echo $slot['is_booked'] ? 'var(--error)' : 'var(--border)'; ?>; border-radius: var(--radius-sm); cursor: <?php echo $slot['is_booked'] ? 'default' : 'pointer'; ?>; transition: var(--transition); opacity: <?php echo $slot['is_booked'] ? '0.8' : '1'; ?>;">
                                    <?php if (!$slot['is_booked']): ?>
                                    <input type="checkbox" name="slot_ids[]" value="<?php echo $slot['id']; ?>" class="slot-checkbox" data-price="<?php echo $pricing['total']; ?>" style="accent-color: var(--primary); width: 18px; height: 18px;">
                                    <?php else: ?>
                                    <span style="font-size: 1.2rem; color: var(--error);">×</span>
                                    <?php endif; ?>
                                    <div style="display: flex; flex-direction: column;">
                                        <span style="font-size: 0.875rem;">
                                            <?php echo formatTime($slot['start_time']); ?>
                                        </span>
                                        <?php if (!$slot['is_booked']): ?>
                                            <span style="font-size: 0.7rem; color: var(--primary);">
                                                <?php echo formatCurrency($pricing['total']); ?>
                                                <?php if($pricing['is_peak']) echo '🔥'; ?>
                                            </span>
                                        <?php else: ?>
                                            <span style="font-size: 0.7rem; color: var(--foreground-muted);">Booked</span>
                                        <?php endif; ?>
                                    </div>
                                </label>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div style="border-top: 1px solid var(--border); padding-top: 1.5rem; margin-top: 1.5rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                                <span>Base Price</span>
                                <span><?php echo formatCurrency($turf['price_per_hour']); ?>/hr</span>
                            </div>
                            <?php if(($_SESSION['membership_tier'] ?? '') === 'gold'): ?>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: #fbbf24;">
                                <span>Gold Discount</span>
                                <span>-10%</span>
                            </div>
                            <?php endif; ?>
                            <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700;">
                                <span>Total</span>
                                <span class="text-primary" id="totalDisplay">₹0</span>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top: 1.5rem;" <?php echo empty($availableSlots) ? 'disabled' : ''; ?>>
                            Proceed to Pay
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Weather Widget
        const weatherIcon = document.getElementById('weatherIcon');
        const weatherText = document.getElementById('weatherText');
        const forecasts = [
            { icon: '☀️', text: 'Sunny, 28°C' },
            { icon: '⛅', text: 'Cloudy, 25°C' },
            { icon: '🌧️', text: 'Light Rain, 22°C' }
        ];
        // Pick random for demo (in real app, fetch API)
        const forecast = forecasts[Math.floor(Math.random() * forecasts.length)];
        weatherIcon.textContent = forecast.icon;
        weatherText.textContent = forecast.text;

        // Price Calculation
        const checkboxes = document.querySelectorAll('.slot-checkbox');
        const totalDisplay = document.getElementById('totalDisplay');

        function updateTotal() {
            let total = 0;
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    total += parseFloat(cb.dataset.price);
                }
            });
            
            totalDisplay.textContent = '₹' + total.toLocaleString('en-IN');
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateTotal);
        });
        
        // Initialize
        updateTotal();
    });
</script>

<?php require_once 'includes/footer.php'; ?>
