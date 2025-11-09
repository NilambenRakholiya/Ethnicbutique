<?php
// Note: session_start() and require_once 'db_connect.php' should be in index.php (or the file where header.php is included)

// Placeholder for logic that fetches category links (Women, Men, Kids)
// In a real scenario, this would dynamically fetch from the 'categories' table.
// Since db_connect is included in the main file, we can use $pdo here.
global $pdo; // Access the PDO object established in the parent file (index.php or category.php)

$nav_categories = [];

// 1. Fetch Categories from the database
if (isset($pdo)) {
    try {
        $stmt = $pdo->prepare("SELECT category_name, category_slug FROM categories WHERE status = 'active' ORDER BY category_id ASC");
        $stmt->execute();
        $db_categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Map database results to the navigation structure
        foreach ($db_categories as $cat) {
            $nav_categories[] = [
                'name' => strtoupper($cat['category_name']), 
                'slug' => 'category.php?category=' . $cat['category_slug']
            ];
        }
    } catch (PDOException $e) {
        error_log("Error fetching categories for header: " . $e->getMessage());
        // Fallback in case of database error
        $nav_categories = []; 
    }
}
// 2. Define all primary navigation items (Static and Dynamic)
$nav_items = [
    ['name' => 'HOME', 'slug' => 'index.php'],
    ...$nav_categories, // Insert dynamic categories here
    ['name' => 'CONTACT', 'slug' => 'contact.php'],
    ['name' => 'ALTERATION', 'slug' => 'alteration.php'],
];

// Placeholder for checking the active page
$current_page = basename($_SERVER['PHP_SELF']); 
$current_slug = $_GET['category'] ?? ''; // Check for category slug if on category page

// NEW AUTHENTICATION LOGIC
$is_logged_in = isset($_SESSION['user_id']);
$user_link = $is_logged_in ? 'profile.php' : 'login.php';
$user_icon_class = $is_logged_in ? 'logged-in' : ''; // For color change via CSS
?>

<header class="header">
    <div class="container">
        <div class="nav-wrapper">
            <div class="logo">
                <a href="index.php">ETHNICBOUTIQUE</a>
            </div>
            
            <!-- Main Navigation Menu -->
            <nav class="nav-menu">
                <ul>
                    <?php foreach ($nav_items as $item): 
                        // Determine if the link is active for highlighting
                        $is_active = false;
                        
                        // 1. Check for exact filename match (for index.php, contact.php, etc.)
                        if ($item['slug'] === $current_page) {
                            $is_active = true;
                        }
                        
                        // 2. Check for category page match (only if on category.php)
                        // This uses a strict match for the category slug in the URL
                        if ($current_page === 'category.php' && strpos($item['slug'], '?category=' . $current_slug) !== false) {
                            $is_active = true;
                        }

                        // Special case: If the current page is index.php, ensure only the HOME link is active
                        if ($current_page === 'index.php' && $item['slug'] !== 'index.php') {
                            $is_active = false;
                        }
                        
                    ?>
                        <li>
                            <a 
                                href="<?php echo htmlspecialchars($item['slug']); ?>" 
                                class="<?php echo $is_active ? 'active' : ''; ?>"
                            >
                                <?php echo htmlspecialchars($item['name']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <!-- Navigation Icons (User, Wishlist, Cart) -->
            <div class="nav-icons">
                <!-- User/Login Icon -->
                <a href="<?php echo $user_link; ?>" class="icon-link user-icon <?php echo $user_icon_class; ?>" title="Account">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </a>

                <!-- Wishlist Icon (Placeholder for future implementation) -->
                <a href="wishlist.php" class="icon-link" title="Wishlist">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                </a>

                <!-- Cart Icon -->
                <a href="cart.php" class="icon-link cart-icon" title="Cart">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <!-- Cart count will be updated by client-side JavaScript -->
                    <span class="cart-count" id="cartCount">0</span> 
                </a>
                
                <!-- Mobile Menu Toggle Button -->
                <button class="mobile-menu-toggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>
</header>
