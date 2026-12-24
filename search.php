<?php
/**
 * ============================================================================
 * File Name: search.php
 * Ye Global Search Page hai jahan customer poori website ke Ladies aur Men
 * dresses mein naam, fabric ya maximum budget price ke hisab se talash kar sakta hai.
 * Ye file db.php, header.php, footer.php aur product.php se connect hai.
 * ============================================================================
 */

// Database connection aur helper functions load karein
require_once __DIR__ . '/db.php';

$page_title = 'Search Dresses — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';

// Form se search keyword, category aur max price hasil karein
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : 'All';
$max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : 0;

// ============================================================================
// SQL QUERY: Dynamic prepared statement se Ladies aur Men products search karein
// ============================================================================
$sql = "SELECT * FROM products WHERE 1=1";
$types = '';
$params = array();

if ($keyword !== '') {
    $sql .= " AND (name LIKE ? OR fabric LIKE ? OR description LIKE ?)";
    $like = '%' . $keyword . '%';
    $types .= 'sss';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($category === 'Ladies' || $category === 'Men') {
    $sql .= " AND category = ?";
    $types .= 's';
    $params[] = $category;
} else {
    $category = 'All';
}

if ($max_price > 0) {
    // Final discounted price ko check karein ke max_price ke andar ho
    $sql .= " AND (price - (price * discount_percent / 100)) <= ?";
    $types .= 'd';
    $params[] = $max_price;
}

$sql .= " ORDER BY id ASC";

$search_results = array();
$stmt = $conn->prepare($sql);
if ($stmt) {
    if ($types !== '') {
        // PHP 5.6+ argument unpacking se dynamic parameters bind karein
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $search_results[] = $row;
    }
    $stmt->close();
}
?>

<!-- ========================================================================
     SECTION 1: Search Filter Form Box
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:24px;margin-bottom:26px;">
    <h1 style="margin:0 0 8px 0;color:#6B1426;font-size:28px;">Search Our Collection</h1>
    <p style="margin:0 0 16px 0;color:#5A382E;font-size:14px;">
        Naam, fabric (maslan Lawn, Chiffon, Cotton, Linen, Boski, Sherwani) ya apni maximum price ke hisab se dress dhoondein.
    </p>

    <form method="get" action="search.php" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
        <div style="flex:2 1 220px;min-width:180px;">
            <label for="s_q" style="display:block;font-weight:bold;color:#6B1426;font-size:13px;margin-bottom:4px;">Keyword / Fabric</label>
            <input type="text" id="s_q" name="q" value="<?php echo e($keyword); ?>"
                   placeholder="e.g. Lawn, Kurta, Sherwani, Maroon..."
                   style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFFDF7;font-size:14px;">
        </div>

        <div style="flex:1 1 140px;min-width:130px;">
            <label for="s_cat" style="display:block;font-weight:bold;color:#6B1426;font-size:13px;margin-bottom:4px;">Category</label>
            <select id="s_cat" name="category"
                    style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFFDF7;font-size:14px;">
                <option value="All" <?php echo ($category === 'All') ? 'selected' : ''; ?>>All (Ladies &amp; Men)</option>
                <option value="Ladies" <?php echo ($category === 'Ladies') ? 'selected' : ''; ?>>Ladies Only</option>
                <option value="Men" <?php echo ($category === 'Men') ? 'selected' : ''; ?>>Men Only</option>
            </select>
        </div>

        <div style="flex:1 1 140px;min-width:130px;">
            <label for="s_price" style="display:block;font-weight:bold;color:#6B1426;font-size:13px;margin-bottom:4px;">Max Price (Rs.)</label>
            <input type="number" id="s_price" name="max_price" value="<?php echo ($max_price > 0) ? (int)$max_price : ''; ?>"
                   placeholder="e.g. 5000" min="500" step="100"
                   style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFFDF7;font-size:14px;">
        </div>

        <div style="display:flex;gap:8px;">
            <button type="submit" style="background-color:#6B1426;color:#FFF6D1;border:2px solid #D4AF37;border-radius:8px;padding:10px 20px;font-weight:bold;font-size:14px;cursor:pointer;">
                Search
            </button>
            <a href="search.php" style="background-color:#FFFDF7;color:#6B1426;text-decoration:none;border:1px solid #6B1426;border-radius:8px;padding:10px 14px;font-weight:bold;font-size:14px;">
                Reset
            </a>
        </div>
    </form>
</section>

<!-- ========================================================================
     SECTION 2: Search Results Grid
     ======================================================================== -->
<section>
    <p style="margin:0 0 16px 0;font-size:14px;color:#6D554B;">
        Found <strong><?php echo count($search_results); ?></strong> matching dresses
    </p>

    <div style="display:flex;flex-wrap:wrap;gap:20px;justify-content:center;">
        <?php
        if (count($search_results) > 0) {
            foreach ($search_results as $product) {
                render_product_card($product);
            }
        } else {
            echo '<div style="background-color:#FFF6D1;border:1px solid #C89B3C;border-radius:12px;padding:24px;text-align:center;width:100%;">';
            echo '<h3 style="margin:0 0 8px 0;color:#6B1426;">Koi Dress Nahi Mila</h3>';
            echo '<p style="margin:0 0 12px 0;color:#5A382E;">Koi aur keyword ya zyada budget range try karein.</p>';
            echo '<a href="search.php" style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:9px 16px;border-radius:8px;font-weight:bold;">Show All Products</a>';
            echo '</div>';
        }
        ?>
    </div>
</section>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
