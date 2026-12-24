<?php
/**
 * ============================================================================
 * File Name: ladies.php
 * Ye Ladies (Girls') Dresses ka dedicated page hai.
 * Is mein database se 'Ladies' category ke tamam 8+ kapre load hote hain.
 * Customer yahan naam/fabric se search ya sale filter bhi kar sakta hai.
 * Ye file db.php, header.php, footer.php aur product.php se connect hai.
 * ============================================================================
 */

// Database connection aur helper functions load karein
require_once __DIR__ . '/db.php';

// Page ka title set karein
$page_title = 'Ladies Collection — SS E-Commerce | Libaas Lane';

// Shared header include karein
require_once __DIR__ . '/header.php';

// Search aur Sale filter ke parameters URL (GET) se hasil karein
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$only_sale = isset($_GET['sale']) && $_GET['sale'] === '1';

// ============================================================================
// SQL QUERY: Ladies category ke products prepared statement ke zariye fetch karein
// Agar user ne search kiya ho to LIKE filter lagayein, warna sari Ladies dresses dikhayein
// ============================================================================
$ladies_products = array();

if ($search !== '' && $only_sale) {
    $like = '%' . $search . '%';
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = 'Ladies' AND is_sale = 1 AND discount_percent > 0 AND (name LIKE ? OR fabric LIKE ?) ORDER BY id ASC");
    $stmt->bind_param('ss', $like, $like);
} elseif ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = 'Ladies' AND (name LIKE ? OR fabric LIKE ?) ORDER BY id ASC");
    $stmt->bind_param('ss', $like, $like);
} elseif ($only_sale) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = 'Ladies' AND is_sale = 1 AND discount_percent > 0 ORDER BY id ASC");
} else {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = 'Ladies' ORDER BY id ASC");
}

if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $ladies_products[] = $row;
    }
    $stmt->close();
}
?>

<!-- ========================================================================
     SECTION 1: Ladies Page Top Banner
     Light yellow aur off-white header box jis mein title aur filter form hai
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:24px;margin-bottom:26px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;">
    <div>
        <span style="display:inline-block;background-color:#6B1426;color:#FFF6D1;padding:4px 12px;border-radius:14px;font-size:11px;font-weight:bold;margin-bottom:6px;">
            WOMEN'S &amp; GIRLS' WEAR
        </span>
        <h1 style="margin:0 0 6px 0;color:#6B1426;font-size:28px;">Ladies Dresses Collection</h1>
        <p style="margin:0;color:#5A382E;font-size:14px;">
            Lawn, Chiffon, Organza, Jacquard aur Winter Linen ke khoobsurat suits — Sizes S, M, L, XL mein dastiyab.
        </p>
    </div>

    <!-- Search & Sale Filter Form (GET method se ladies.php par submit hota hai) -->
    <form method="get" action="ladies.php" style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
        <input type="text"
               name="q"
               value="<?php echo e($search); ?>"
               placeholder="Search lawn, velvet, suit..."
               style="padding:9px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFFDF7;color:#3B1720;font-size:14px;min-width:190px;">
        <label style="display:inline-flex;align-items:center;gap:5px;background-color:#FFFDF7;padding:8px 11px;border-radius:8px;border:1px solid #E5C87B;font-size:13px;color:#6B1426;font-weight:bold;cursor:pointer;">
            <input type="checkbox" name="sale" value="1" <?php echo $only_sale ? 'checked' : ''; ?>>
            Only Sale
        </label>
        <button type="submit" style="background-color:#6B1426;color:#FFF6D1;border:1px solid #D4AF37;padding:9px 16px;border-radius:8px;font-weight:bold;font-size:14px;cursor:pointer;">
            Filter
        </button>
        <?php if ($search !== '' || $only_sale): ?>
            <a href="ladies.php" style="background-color:#FFFDF7;color:#6B1426;text-decoration:none;padding:9px 12px;border-radius:8px;border:1px solid #6B1426;font-size:13px;font-weight:bold;">
                Reset
            </a>
        <?php endif; ?>
    </form>
</section>

<!-- ========================================================================
     SECTION 2: Ladies Products Grid
     Database se aaye tamam Ladies products cards ki shakal mein show hote hain
     ======================================================================== -->
<section>
    <p style="margin:0 0 16px 0;font-size:14px;color:#6D554B;">
        Showing <strong><?php echo count($ladies_products); ?></strong> Ladies Dresses
    </p>

    <div style="display:flex;flex-wrap:wrap;gap:20px;justify-content:center;">
        <?php
        if (count($ladies_products) > 0) {
            foreach ($ladies_products as $product) {
                render_product_card($product);
            }
        } else {
            echo '<div style="background-color:#FFF6D1;border:1px solid #C89B3C;border-radius:12px;padding:24px;text-align:center;width:100%;">';
            echo '<h3 style="margin:0 0 8px 0;color:#6B1426;">Koi Ladies Dress nahi mila</h3>';
            echo '<p style="margin:0 0 12px 0;color:#5A382E;">Apna search keyword badlein ya Reset par click karein.</p>';
            echo '<a href="ladies.php" style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:9px 16px;border-radius:8px;font-weight:bold;">Show All Ladies Dresses</a>';
            echo '</div>';
        }
        ?>
    </div>
</section>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
