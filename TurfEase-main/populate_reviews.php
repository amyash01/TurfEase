<?php
require_once 'includes/functions.php';

$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem; background: #111; color: #fff;'>";
echo "<h1>Populating Reviews...</h1>";

try {
    // 0. Create Tables & Columns
    echo "<h3>Step 0: Checking Database Schema</h3>";
    
    // Create reviews table
    $pdo->exec("CREATE TABLE IF NOT EXISTS reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        turf_id INT NOT NULL,
        booking_id INT DEFAULT NULL,
        rating INT NOT NULL,
        comment TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (turf_id) REFERENCES turfs(id) ON DELETE CASCADE
    )");
    echo "✓ Reviews table checked/created.<br>";

    // Add booking_id column to reviews if not exist (for backward compatibility)
    try {
        $pdo->exec("ALTER TABLE reviews ADD COLUMN booking_id INT DEFAULT NULL");
        echo "✓ Added booking_id column to reviews.<br>";
    } catch (PDOException $e) {
        // Column likely exists
    }

    // Add columns to turfs table if not exist
    try {
        $pdo->exec("ALTER TABLE turfs ADD COLUMN rating DECIMAL(3,2) DEFAULT 0");
        $pdo->exec("ALTER TABLE turfs ADD COLUMN total_reviews INT DEFAULT 0");
        echo "✓ Added rating columns to turfs.<br>";
    } catch (PDOException $e) {
        // Columns likely exist
    }

    // 1. Ensure we have some users to attribute reviews to
    $users = $pdo->query("SELECT id FROM users")->fetchAll(PDO::FETCH_COLUMN);

    if (count($users) < 5) {
        echo "<p>Creating dummy users for reviews...</p>";
        $dummyUsers = [
            ['Rahul Sharma', 'rahul.s@example.com'],
            ['Amit Patel', 'amit.p@example.com'],
            ['Priya Singh', 'priya.s@example.com'],
            ['Sneha Gupta', 'sneha.g@example.com'],
            ['Vikram Malhotra', 'vikram.m@example.com'],
            ['Anjali Desai', 'anjali.d@example.com'],
            ['Rohan Mehta', 'rohan.m@example.com'],
            ['Karan Johar', 'karan.j@example.com']
        ];

        foreach ($dummyUsers as $u) {
            // Check if exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$u[1]]);
            if (!$stmt->fetch()) {
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, '9999999999', ?, 'user')");
                // Hash a dummy password
                $pass = password_hash('password', PASSWORD_DEFAULT);
                $stmt->execute([$u[0], $u[1], $pass]);
            }
        }
        // Refresh user list
        $users = $pdo->query("SELECT id FROM users")->fetchAll(PDO::FETCH_COLUMN);
    }

    // 2. Review Templates
    $reviewTemplates = [
        ['rating' => 5, 'comment' => 'Absolutely fantastic turf! The surface is top-notch and the lighting is perfect for night games.'],
        ['rating' => 5, 'comment' => 'Great place to play with friends. Well maintained and clean washrooms.'],
        ['rating' => 4, 'comment' => 'Good turf, but a bit slippery when it rains. Otherwise, great experience.'],
        ['rating' => 5, 'comment' => 'Best turf in the area. The staff is very cooperative.'],
        ['rating' => 3, 'comment' => 'Decent turf, but the price is slightly on the higher side.'],
        ['rating' => 4, 'comment' => 'Nice location and good amenities. Parking can be a bit tight though.'],
        ['rating' => 5, 'comment' => 'Loved it! Will definitely book again.'],
        ['rating' => 2, 'comment' => 'The turf was worn out in some places. Needs maintenance.'],
        ['rating' => 4, 'comment' => 'Good for 5v5 football. Cricket pitch is also decent.'],
        ['rating' => 5, 'comment' => 'Amazing experience. The equipment provided was also in good condition.'],
        ['rating' => 1, 'comment' => 'Had a bad experience with the booking. Double booked slot.'],
        ['rating' => 3, 'comment' => 'Average facility. Nothing special.'],
        ['rating' => 4, 'comment' => 'Great vibe in the evening. Lots of teams playing.'],
        ['rating' => 5, 'comment' => 'Highly recommended!'],
        ['rating' => 4, 'comment' => 'Good quality turf. Changing rooms are clean.'],
        ['rating' => 5, 'comment' => 'Perfect for a weekend game. The turf quality is consistent.'],
        ['rating' => 5, 'comment' => 'Lighting is excellent, no dark spots on the field.'],
        ['rating' => 3, 'comment' => 'Parking is a bit of a hassle, but the turf is good.'],
        ['rating' => 4, 'comment' => 'Value for money. Will come back.'],
        ['rating' => 5, 'comment' => 'Best experience ever! The staff is super friendly.'],
        ['rating' => 5, 'comment' => 'Top class facility. Highly recommended for tournaments.'],
        ['rating' => 4, 'comment' => 'Good grip on the turf, played a fast game.'],
        ['rating' => 3, 'comment' => 'Okay for casual play, but could be cleaner.'],
        ['rating' => 5, 'comment' => 'Just played a match here, the turf quality is superior to others nearby.'],
        ['rating' => 4, 'comment' => 'Solid ground for a quick game. Booking process was smooth.'],
        ['rating' => 5, 'comment' => 'Excellent maintenance. The nets are high and the turf is flat.']
    ];

    // 3. Get Turfs
    $turfs = $pdo->query("SELECT id, name FROM turfs")->fetchAll();

    if (empty($turfs)) {
        die("No turfs found. Please add turfs first.");
    }

    // 4. Insert Reviews
    $pdo->beginTransaction();

    foreach ($turfs as $turf) {
        $turfId = $turf['id'];
        echo "<p>Processing turf: <strong style='color: #39FF14'>" . htmlspecialchars($turf['name']) . "</strong></p>";
        
        // Check how many reviews exist
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reviews WHERE turf_id = ?");
        $stmt->execute([$turfId]);
        $count = $stmt->fetchColumn();
        
        // Adding exactly 3 new reviews to all turfs as requested
        $numReviewsToAdd = 3;
        
        for ($i = 0; $i < $numReviewsToAdd; $i++) {
            $userId = $users[array_rand($users)];
            $template = $reviewTemplates[array_rand($reviewTemplates)];
            
            // Random date within last 3 months
            $daysAgo = rand(0, 90);
            $date = date('Y-m-d H:i:s', strtotime("-$daysAgo days"));
            
            $stmt = $pdo->prepare("INSERT INTO reviews (user_id, turf_id, rating, comment, created_at) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $turfId, $template['rating'], $template['comment'], $date]);
        }
        
        // Update Turf Stats
        $stmt = $pdo->prepare("
            UPDATE turfs 
            SET 
                rating = (SELECT AVG(rating) FROM reviews WHERE turf_id = ?),
                total_reviews = (SELECT COUNT(*) FROM reviews WHERE turf_id = ?)
            WHERE id = ?
        ");
        $stmt->execute([$turfId, $turfId, $turfId]);
        
        echo " - Added $numReviewsToAdd reviews.<br>";
    }
    
    $pdo->commit();
    echo "<h2 style='color: #39FF14'>Success! Reviews populated.</h2>";
    echo "<p><a href='index.php' style='display: inline-block; padding: 10px 20px; background: #39FF14; color: #000; text-decoration: none; border-radius: 5px; font-weight: bold;'>Go to Home & Check Reviews</a></p>";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "<h2 style='color: red'>Error: " . $e->getMessage() . "</h2>";
}
echo "</body></html>";
?>