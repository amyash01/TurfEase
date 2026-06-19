<?php
$pageTitle = 'Secure Payment - Membership';
require_once 'includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('membership.php');
}

$csrfToken = $_POST['csrf_token'] ?? '';
$amount = 499.00;

require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem; min-height: 80vh;">
    <div class="container" style="max-width: 500px;">
        <div style="background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 2rem; text-align: center;">
            <div style="margin-bottom: 2rem;">
                <svg width="64" height="64" fill="none" stroke="#fbbf24" stroke-width="1.5" viewBox="0 0 24 24" style="margin: 0 auto;">
                    <rect x="2" y="5" width="20" height="14" rx="2" />
                    <line x1="2" y1="10" x2="22" y2="10" />
                </svg>
            </div>
            
            <h1 style="font-size: 1.75rem; margin-bottom: 0.5rem;">Payment Gateway</h1>
            <p class="text-muted" style="margin-bottom: 2rem;">Complete your secure transaction</p>
            
            <div style="background: var(--background); padding: 1.5rem; border-radius: var(--radius-sm); margin-bottom: 2rem; text-align: left;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>Item</span>
                    <span style="font-weight: 600; color: #fbbf24;">Gold Membership</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>Duration</span>
                    <span>1 Month</span>
                </div>
                <div style="border-top: 1px solid var(--border); margin: 1rem 0;"></div>
                <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700;">
                    <span>Total Amount</span>
                    <span class="text-primary"><?php echo formatCurrency($amount); ?></span>
                </div>
            </div>
            
            <form action="process_membership.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="amount" value="<?php echo $amount; ?>">
                
                <button type="submit" class="btn btn-primary btn-full btn-lg" style="background: #fbbf24; color: #000;">Pay & Upgrade</button>
                <a href="membership.php" class="btn btn-outline btn-full" style="margin-top: 1rem;">Cancel</a>
            </form>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>