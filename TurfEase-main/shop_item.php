<?php
$pageTitle = 'Order Equipment';
require_once 'includes/auth.php';
requireLogin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$mode = isset($_GET['mode']) ? sanitize($_GET['mode']) : 'buy';

$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT * FROM equipment WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    setFlash('error', 'Item not found.');
    redirect('index.php#shop');
}

$error = '';
$success = '';

require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem;">
    <div class="container">
        <a href="index.php#shop" class="back-link">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div style="display: grid; grid-template-columns: 1fr 400px; gap: 2rem; align-items: start;">
            <!-- Item Details -->
            <div>
                <div class="turf-card" style="margin-bottom: 2rem;">
                    <div class="turf-image" style="height: 400px;">
                        <?php if (!empty($item['image_url'])): ?>
                            <img src="<?php echo sanitize(getImageUrl($item['image_url'])); ?>" alt="<?php echo sanitize($item['name']); ?>">
                        <?php else: ?>
                            <div class="placeholder-icon" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--background-secondary); color: var(--foreground-muted);">
                                <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 6v6l4 2"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="turf-content">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                            <div>
                                <span class="equipment-category" style="display: inline-block; margin-bottom: 0.5rem;"><?php echo ucfirst(sanitize($item['category'])); ?></span>
                                <h1 style="font-size: 2rem; margin: 0;"><?php echo sanitize($item['name']); ?></h1>
                            </div>
                            <?php if ($item['stock_quantity'] < 5): ?>
                                <div class="stock-badge" style="position: static; box-shadow: none;">Only <?php echo $item['stock_quantity']; ?> left</div>
                            <?php endif; ?>
                        </div>
                        
                        <p style="color: var(--foreground-muted); margin-bottom: 2rem; font-size: 1.1rem; line-height: 1.6;">
                            <?php echo nl2br(sanitize($item['description'])); ?>
                        </p>
                        
                        <div class="turf-meta" style="border-top: 1px solid var(--border); padding-top: 1.5rem;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                                <?php if ($item['buy_price'] > 0): ?>
                                <div>
                                    <div class="price-label">Buy Price</div>
                                    <div class="price-value" style="font-size: 1.5rem;"><?php echo formatCurrency($item['buy_price']); ?></div>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($item['rent_price_per_day'] > 0): ?>
                                <div>
                                    <div class="price-label">Rent Price</div>
                                    <div class="price-value" style="font-size: 1.5rem;"><?php echo formatCurrency($item['rent_price_per_day']); ?><small>/day</small></div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Form -->
            <div style="position: sticky; top: 100px;">
                <div style="background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.5rem;">
                    <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">Order Summary</h2>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo sanitize($error); ?></div>
                    <?php endif; ?>
                    
                    <form action="order_equipment.php" method="POST" id="orderForm">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" name="equipment_id" value="<?php echo $item['id']; ?>">
                        
                        <div class="form-group">
                            <label>Order Type</label>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <?php if ($item['buy_price'] > 0): ?>
                                <label style="cursor: pointer; border: 1px solid var(--border); padding: 0.75rem; border-radius: var(--radius-sm); text-align: center; transition: var(--transition);" class="type-option">
                                    <input type="radio" name="order_type" value="buy" <?php echo $mode === 'buy' ? 'checked' : ''; ?> onchange="updateForm()">
                                    <span style="display: block; font-weight: 600;">Buy</span>
                                </label>
                                <?php endif; ?>
                                
                                <?php if ($item['rent_price_per_day'] > 0): ?>
                                <label style="cursor: pointer; border: 1px solid var(--border); padding: 0.75rem; border-radius: var(--radius-sm); text-align: center; transition: var(--transition);" class="type-option">
                                    <input type="radio" name="order_type" value="rent" <?php echo $mode === 'rent' ? 'checked' : ''; ?> onchange="updateForm()">
                                    <span style="display: block; font-weight: 600;">Rent</span>
                                </label>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Quantity</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?php echo $item['stock_quantity']; ?>" required onchange="updateTotal()" oninput="updateTotal()">
                        </div>
                        
                        <div id="rentDates" style="display: none;">
                            <div class="form-group">
                                <label>Start Date</label>
                                <input type="date" name="rent_start_date" id="rentStart" onchange="updateTotal()">
                            </div>
                            <div class="form-group">
                                <label>End Date</label>
                                <input type="date" name="rent_end_date" id="rentEnd" onchange="updateTotal()">
                            </div>
                        </div>
                        
                        <div style="border-top: 1px solid var(--border); padding-top: 1.5rem; margin-top: 1.5rem;">
                            <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700;">
                                <span>Total</span>
                                <span class="text-primary" id="totalDisplay">₹0</span>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top: 1.5rem;">
                            Confirm Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const buyPrice = <?php echo floatval($item['buy_price']); ?>;
    const rentPrice = <?php echo floatval($item['rent_price_per_day']); ?>;
    
    function updateForm() {
        const typeOption = document.querySelector('input[name="order_type"]:checked');
        if (!typeOption) return; // Handle case where no option is checked (e.g. only one type available but not pre-checked)
        
        const type = typeOption.value;
        const rentDates = document.getElementById('rentDates');
        const rentStart = document.getElementById('rentStart');
        const rentEnd = document.getElementById('rentEnd');
        
        // Update active styling for radio buttons
        document.querySelectorAll('.type-option').forEach(opt => {
            const input = opt.querySelector('input');
            if (input.checked) {
                opt.style.borderColor = 'var(--primary)';
                opt.style.backgroundColor = 'rgba(57, 255, 20, 0.05)';
            } else {
                opt.style.borderColor = 'var(--border)';
                opt.style.backgroundColor = 'transparent';
            }
        });
        
        if (type === 'rent') {
            rentDates.style.display = 'block';
            rentStart.required = true;
            rentEnd.required = true;
            
            // Set min date to today
            const today = new Date().toISOString().split('T')[0];
            rentStart.min = today;
            rentEnd.min = today;
        } else {
            rentDates.style.display = 'none';
            rentStart.required = false;
            rentEnd.required = false;
        }
        
        updateTotal();
    }
    
    function updateTotal() {
        const typeOption = document.querySelector('input[name="order_type"]:checked');
        if (!typeOption) return;
        
        const type = typeOption.value;
        const quantity = parseInt(document.getElementById('quantity').value) || 1;
        let total = 0;
        
        if (type === 'buy') {
            total = buyPrice * quantity;
        } else {
            const start = new Date(document.getElementById('rentStart').value);
            const end = new Date(document.getElementById('rentEnd').value);
            
            if (start && end && !isNaN(start) && !isNaN(end) && end >= start) {
                const days = (end - start) / (1000 * 60 * 60 * 24) + 1;
                total = rentPrice * quantity * days;
            }
        }
        
        document.getElementById('totalDisplay').textContent = '₹' + total.toLocaleString('en-IN');
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Ensure one radio is checked if not already
        if (!document.querySelector('input[name="order_type"]:checked')) {
            const firstRadio = document.querySelector('input[name="order_type"]');
            if (firstRadio) firstRadio.checked = true;
        }
        updateForm();
    });
</script>

<?php require_once 'includes/footer.php'; ?>