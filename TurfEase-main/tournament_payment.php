<?php
$pageTitle = 'Secure Payment - Tournament';
require_once 'includes/auth.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$pdo = getDBConnection();

// Fetch registration details
$stmt = $pdo->prepare("
    SELECT tr.*, t.name as tournament_name, t.entry_fee 
    FROM tournament_registrations tr 
    JOIN tournaments t ON tr.tournament_id = t.id 
    WHERE tr.id = ? AND tr.user_id = ?
");
$stmt->execute([$id, $_SESSION['user_id']]);
$reg = $stmt->fetch();

if (!$reg || $reg['payment_status'] !== 'approved') {
    setFlash('error', 'Invalid registration or payment not required.');
    redirect('dashboard.php');
}

require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem; min-height: 80vh;">
    <div class="container" style="max-width: 500px;">
        <div style="background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 2rem; text-align: center;">
            <div style="margin-bottom: 2rem;">
                <svg width="64" height="64" fill="none" stroke="var(--primary)" stroke-width="1.5" viewBox="0 0 24 24" style="margin: 0 auto;">
                    <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                </svg>
            </div>
            
            <h1 style="font-size: 1.75rem; margin-bottom: 0.5rem;">Tournament Payment</h1>
            <p class="text-muted" style="margin-bottom: 2rem;">Complete registration for your team</p>
            
            <div style="background: var(--background); padding: 1.5rem; border-radius: var(--radius-sm); margin-bottom: 2rem; text-align: left;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>Tournament</span>
                    <span style="font-weight: 600;"><?php echo sanitize($reg['tournament_name']); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>Team Name</span>
                    <span><?php echo sanitize($reg['team_name']); ?></span>
                </div>
                <div style="border-top: 1px solid var(--border); margin: 1rem 0;"></div>
                <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700;">
                    <span>Entry Fee</span>
                    <span class="text-primary"><?php echo formatCurrency($reg['entry_fee']); ?></span>
                </div>
            </div>
            
            <form action="process_tournament_payment.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <input type="hidden" name="registration_id" value="<?php echo $id; ?>">
                
                <button type="submit" class="btn btn-primary btn-full btn-lg">Pay & Complete Registration</button>
                <a href="dashboard.php" class="btn btn-outline btn-full" style="margin-top: 1rem;">Cancel</a>
            </form>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>