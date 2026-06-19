<?php
$pageTitle = 'Tournament Details';
require_once 'includes/auth.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$pdo = getDBConnection();

// Fetch tournament
$stmt = $pdo->prepare("SELECT * FROM tournaments WHERE id = ?");
$stmt->execute([$id]);
$tournament = $stmt->fetch();

// Check if user is already registered
$userRegistration = null;
if (isLoggedIn()) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM tournament_registrations WHERE tournament_id = ? AND user_id = ? AND status != 'cancelled'");
        $stmt->execute([$id, $_SESSION['user_id']]);
        $userRegistration = $stmt->fetch();
    } catch (PDOException $e) {
        // Fallback if status column doesn't exist
        $stmt = $pdo->prepare("SELECT * FROM tournament_registrations WHERE tournament_id = ? AND user_id = ?");
        $stmt->execute([$id, $_SESSION['user_id']]);
        $userRegistration = $stmt->fetch();
    }
}

// Handle Registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn() && !$userRegistration) {
    $teamName = sanitize($_POST['team_name']);
    if ($teamName) {
        $stmt = $pdo->prepare("INSERT INTO tournament_registrations (tournament_id, user_id, team_name, payment_status) VALUES (?, ?, ?, 'pending')");
        $stmt->execute([$id, $_SESSION['user_id'], $teamName]);
        
        // Update count
        $pdo->prepare("UPDATE tournaments SET registered_teams = registered_teams + 1 WHERE id = ?")->execute([$id]);
        
        try {
            // Notify Admin (Single)
            $adminId = $pdo->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1")->fetchColumn();
            if ($adminId) {
                createNotification($adminId, "New team registration request: '$teamName' for " . $tournament['name']);
            }
            
            // Notify User
            createNotification($_SESSION['user_id'], "Registration request sent for " . $tournament['name'] . ". Waiting for approval.");
        } catch (Exception $e) {
            // Continue even if notifications fail
        }
        
        setFlash('success', 'Registration requested! Waiting for admin approval.');
        redirect('dashboard.php');
    }
}

require_once 'includes/header.php';

if (!$tournament) {
    echo "<div class='container section' style='padding-top: 8rem;'><div class='alert alert-error'>Tournament not found.</div></div>";
    require_once 'includes/footer.php';
    exit;
}
?>

<section class="section" style="padding-top: 8rem;">
    <div class="container">
        <a href="index.php#tournaments" class="back-link">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div style="max-width: 800px; margin: 0 auto;">
            <div style="margin-bottom: 2rem;">
                <span class="sport-badge" style="position: static; display: inline-block; margin-bottom: 1rem;">
                    <?php echo ucfirst($tournament['sport_type']); ?>
                </span>
                <h1 style="font-size: 2.5rem; margin-bottom: 1rem;"><?php echo sanitize($tournament['name']); ?></h1>
                <div style="display: flex; gap: 2rem; color: var(--foreground-muted);">
                    <span>📍 <?php echo sanitize($tournament['location']); ?></span>
                    <span>📅 <?php echo formatDate($tournament['start_date']); ?></span>
                </div>
            </div>
            
            <div class="turf-card" style="padding: 2rem; margin-bottom: 2rem;">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; text-align: center; margin-bottom: 2rem;">
                    <div>
                        <div style="font-size: 0.875rem; color: var(--foreground-muted);">Entry Fee</div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary);"><?php echo formatCurrency($tournament['entry_fee']); ?></div>
                    </div>
                    <div>
                        <div style="font-size: 0.875rem; color: var(--foreground-muted);">Prize Pool</div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary);"><?php echo formatCurrency($tournament['prize_pool']); ?></div>
                    </div>
                    <div>
                        <div style="font-size: 0.875rem; color: var(--foreground-muted);">Teams</div>
                        <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $tournament['registered_teams']; ?>/<?php echo $tournament['max_teams']; ?></div>
                    </div>
                </div>
                
                <div style="margin-bottom: 2rem;">
                    <h3>About the Tournament</h3>
                    <p style="color: var(--foreground-muted); line-height: 1.6; margin-top: 0.5rem;">
                        <?php echo nl2br(sanitize($tournament['description'])); ?>
                    </p>
                </div>
                
                <?php if (isLoggedIn()): ?>
                    <?php if ($userRegistration): ?>
                        <div style="background: var(--card); padding: 1.5rem; border-radius: var(--radius-sm); border: 1px solid var(--border); text-align: center;">
                            <h3 style="margin-bottom: 1rem;">Registration Status</h3>
                            <div style="margin-bottom: 1rem;">
                                <span class="booking-status status-<?php echo $userRegistration['payment_status'] === 'paid' ? 'confirmed' : ($userRegistration['payment_status'] === 'approved' ? 'approved' : 'pending'); ?>" style="font-size: 1rem; padding: 0.5rem 1rem;">
                                    <?php echo ucfirst($userRegistration['payment_status']); ?>
                                </span>
                            </div>
                            <?php if ($userRegistration['payment_status'] === 'approved'): ?>
                                <p style="margin-bottom: 1rem; color: var(--foreground-muted);">Your team has been approved! Please pay the entry fee to confirm your spot.</p>
                                <a href="tournament_payment.php?id=<?php echo $userRegistration['id']; ?>" class="btn btn-primary btn-full btn-pulse" style="background-color: var(--primary); color: #000; font-weight: 700;">Pay Now</a>
                            <?php elseif ($userRegistration['payment_status'] === 'paid'): ?>
                                <p style="color: var(--success);">You are all set for the tournament!</p>
                            <?php endif; ?>
                        </div>
                    <?php elseif ($tournament['registered_teams'] < $tournament['max_teams']): ?>
                        <form method="POST" style="background: var(--background); padding: 1.5rem; border-radius: var(--radius-sm);">
                            <h3 style="margin-bottom: 1rem;">Register Your Team</h3>
                            <div class="form-group">
                                <label>Team Name</label>
                                <input type="text" name="team_name" required placeholder="Enter your team name" style="width: 100%; padding: 0.75rem; background: var(--input); border: 1px solid var(--border); color: var(--foreground); border-radius: var(--radius-sm);">
                            </div>
                            <button type="submit" class="btn btn-primary btn-full" style="margin-top: 1rem;">Confirm Registration</button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-error" style="text-align: center;">Registration Full</div>
                    <?php endif; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 2rem; background: var(--background); border-radius: var(--radius-sm);">
                        <p style="margin-bottom: 1rem;">Please login to register for this tournament.</p>
                        <a href="login.php" class="btn btn-primary">Login to Register</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>