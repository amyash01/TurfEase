<?php
$pageTitle = 'Manage Equipment';
require_once '../includes/auth.php';
requireAdmin();

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $category = sanitize($_POST['category'] ?? '');
        $buyPrice = floatval($_POST['buy_price'] ?? 0);
        $rentPrice = floatval($_POST['rent_price_per_day'] ?? 0);
        $stock = intval($_POST['stock_quantity'] ?? 0);
        $imageUrl = sanitize($_POST['image_url'] ?? '');
        
        if (empty($name) || empty($category)) {
            setFlash('error', 'Name and Category are required.');
            redirect('admin/equipment.php');
        } else {
            if ($action === 'add') {
                $stmt = $pdo->prepare("INSERT INTO equipment (name, category, buy_price, rent_price_per_day, stock_quantity, image_url) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $category, $buyPrice, $rentPrice, $stock, $imageUrl]);
                setFlash('success', 'Item added successfully.');
            } else {
                $stmt = $pdo->prepare("UPDATE equipment SET name=?, category=?, buy_price=?, rent_price_per_day=?, stock_quantity=?, image_url=? WHERE id=?");
                $stmt->execute([$name, $category, $buyPrice, $rentPrice, $stock, $imageUrl, $id]);
                setFlash('success', 'Item updated successfully.');
            }
            redirect('admin/equipment.php');
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM equipment WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', 'Item deleted successfully.');
        redirect('admin/equipment.php');
    }
}

$equipment = $pdo->query("SELECT * FROM equipment ORDER BY created_at DESC")->fetchAll();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | TurfEase Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="../index.php" class="logo">Turf<span class="text-primary">Ease</span></a>
                <span class="admin-badge">Admin</span>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    Dashboard
                </a>
                <a href="turfs.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    Turfs
                </a>
                <a href="bookings.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Bookings
                </a>
                <a href="orders.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    Orders
                </a>
                <a href="tournaments.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                    Tournaments
                </a>
                <a href="equipment.php" class="nav-item active">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    Equipment
                </a>
                <a href="users.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    Users
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="../index.php" class="nav-item" target="_blank">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    </svg>
                    View Live Site
                </a>
                <a href="../logout.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Logout
                </a>
            </div>
        </aside>
        
        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <h1 style="margin: 0;">Manage Equipment</h1>
                    <p style="color: var(--foreground-muted); margin-top: 0.25rem;">Inventory for the pro shop</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <div style="text-align: right;">
                        <div style="font-weight: 600;"><?php echo sanitize($_SESSION['user_name']); ?></div>
                        <div style="font-size: 0.8rem; color: var(--foreground-muted);">Administrator</div>
                    </div>
                    <button class="btn btn-primary" onclick="openModal('addModal')">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="margin-right: 0.5rem;"><path d="M12 5v14M5 12h14"/></svg>
                        Add Item
                    </button>
                </div>
            </header>
            
            <div class="admin-content">
                <?php if ($flash): ?><div class="alert alert-<?php echo $flash['type']; ?>"><?php echo sanitize($flash['message']); ?></div><?php endif; ?>
                
                <div class="admin-card">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Category</th>
                                    <th>Pricing</th>
                                    <th>Stock</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($equipment as $item): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            <img src="<?php echo sanitize(getImageUrl($item['image_url'])); ?>" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                                            <span><?php echo sanitize($item['name']); ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo ucfirst($item['category']); ?></td>
                                    <td>
                                        <div>Buy: <?php echo formatCurrency($item['buy_price']); ?></div>
                                        <small class="text-muted">Rent: <?php echo formatCurrency($item['rent_price_per_day']); ?>/day</small>
                                    </td>
                                    <td><?php echo $item['stock_quantity']; ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="action-btn" onclick="editItem(<?php echo htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8'); ?>)">Edit</button>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this item?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" class="action-btn delete">Del</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Modal -->
    <div class="modal-overlay" id="addModal">
        <div class="modal">
            <div class="modal-header">
                <h2 id="modalTitle">Add Equipment</h2>
                <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
            </div>
            <form method="POST" class="modal-body">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="itemId">
                
                <div class="form-group">
                    <label>Item Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label>Category</label>
                    <select id="category" name="category" required>
                        <option value="football">Football</option>
                        <option value="cricket">Cricket</option>
                        <option value="badminton">Badminton</option>
                        <option value="fitness">Fitness</option>
                        <option value="golf">Golf</option>
                    </select>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Buy Price</label>
                        <input type="number" id="buy_price" name="buy_price" step="0.01">
                    </div>
                    <div class="form-group">
                        <label>Rent Price (per day)</label>
                        <input type="number" id="rent_price_per_day" name="rent_price_per_day" step="0.01">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Stock Quantity</label>
                    <input type="number" id="stock_quantity" name="stock_quantity" required>
                </div>
                
                <div class="form-group">
                    <label>Image URL</label>
                    <input type="text" id="image_url" name="image_url">
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function openModal(id) { 
            const el = document.getElementById(id);
            el.classList.add('active'); 
            el.scrollTop = 0; // Scroll to top
        }
        function closeModal(id) { document.getElementById(id).classList.remove('active'); document.querySelector('#addModal form').reset(); document.getElementById('formAction').value = 'add'; }
        function editItem(data) {
            document.getElementById('formAction').value = 'edit';
            document.getElementById('modalTitle').textContent = 'Edit Item';
            document.getElementById('itemId').value = data.id;
            ['name', 'category', 'buy_price', 'rent_price_per_day', 'stock_quantity', 'image_url'].forEach(f => {
                if(document.getElementById(f)) document.getElementById(f).value = data[f];
            });
            openModal('addModal');
        }
        
        // Check for auto-open
        if (new URLSearchParams(window.location.search).get('open') === 'add') {
            openModal('addModal');
        }
    </script>
</body>
</html>