<?php
/**
 * ============================================================================
 * File Name: sale.php
 * Ye Festive & Clearance Sale Page hai.
 * Is mein sirf wohi Ladies aur Men dresses dikhaye jate hain jin par
 * discount chal raha ho (discount_percent > 0).
 * Customer yahan All Sale, Ladies Sale ya Men Sale filter kar sakta hai.
 * Ye file db.php, header.php, footer.php aur product.php se connect hai.
 * ============================================================================
 */

// Database connection aur helper functions load karein
require_once __DIR__ . '/db.php';

// Page title aur shared header include karein
$page_title = 'Festive Sale — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';

// URL se category filter hasil karein (All, Ladies ya Men)
$cat = isset($_GET['cat']) ? trim($_GET['cat']) : 'All';

// ============================================================================
// SQL QUERY: Sirf discount wale products (discount_percent > 0) fetch karein
// ============================================================================
$sale_items = array();
if ($cat === 'Ladies' || $cat === 'Men') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE discount_percent > 0 AND category = ? ORDER BY discount_percent DESC, id ASC");
    $stmt->bind_param('s', $cat);
} else {
    $cat = 'All';
    $stmt = $conn->prepare("SELECT * FROM products WHERE discount_percent > 0 ORDER BY discount_percent DESC, id ASC");
}

if ($stmt) {
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $sale_items[] = $row;
    }
    $stmt->close();
}
?>

<!-- ========================================================================
     SECTION 1: Sale Page Banner & Filter Tabs
     Deep maroon aur light yellow highlight box up to 25% OFF sale ke liye
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:24px;margin-bottom:26px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;">
    <div>
        <span style="display:inline-block;background-color:#6B1426;color:#FDE68A;padding:5px 12px;border-radius:16px;font-size:11px;font-weight:bold;margin-bottom:8px;">
            UP TO 25% OFF — LIMITED STOCK
        </span>
        <h1 style="margin:0 0 6px 0;color:#6B1426;font-size:28px;">Festive &amp; Seasonal Sale</h1>
        <p style="margin:0;color:#5A382E;font-size:14px;">
            Tamam discount wale Ladies aur Men's suits ek jagah — zyada discount wale products sab se upar.
        </p>
    </div>

    <!-- Category Filter Buttons -->
    <div style="display:flex;flex-wrap:wrap;gap:8px;">
        <a href="sale.php"
           style="text-decoration:none;padding:8px 14px;border-radius:8px;font-weight:bold;font-size:13px;border:1px solid #6B1426;background-color:<?php echo ($cat === 'All') ? '#6B1426' : '#FFFDF7'; ?>;color:<?php echo ($cat === 'All') ? '#FFF6D1' : '#6B1426'; ?>;">
            All Sale (<?php echo count($sale_items); ?>)
        </a>
        <a href="sale.php?cat=Ladies"
           style="text-decoration:none;padding:8px 14px;border-radius:8px;font-weight:bold;font-size:13px;border:1px solid #6B1426;background-color:<?php echo ($cat === 'Ladies') ? '#6B1426' : '#FFFDF7'; ?>;color:<?php echo ($cat === 'Ladies') ? '#FFF6D1' : '#6B1426'; ?>;">
            Ladies Sale
        </a>
        <a href="sale.php?cat=Men"
           style="text-decoration:none;padding:8px 14px;border-radius:8px;font-weight:bold;font-size:13px;border:1px solid #6B1426;background-color:<?php echo ($cat === 'Men') ? '#6B1426' : '#FFFDF7'; ?>;color:<?php echo ($cat === 'Men') ? '#FFF6D1' : '#6B1426'; ?>;">
            Men's Sale
        </a>
    </div>
</section>

<!-- ========================================================================
     SECTION 2: Discounted Products Grid
     ======================================================================== -->
<section>
    <div style="display:flex;flex-wrap:wrap;gap:20px;justify-content:center;">
        <?php
        if (count($sale_items) > 0) {
            foreach ($sale_items as $product) {
                render_product_card($product);
            }
        } else {
            echo '<p style="background-color:#FFF6D1;padding:18px;border-radius:10px;border:1px solid #C89B3C;">Is category mein abhi koi sale product mojood nahi hai.</p>';
        }
        ?>
    </div>
</section>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
