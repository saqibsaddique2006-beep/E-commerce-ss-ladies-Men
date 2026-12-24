<?php
/**
 * ============================================================================
 * File Name: price-list.php
 * Ye website ka Full Price List Page hai.
 * Is mein database se tamam Ladies aur Men products ek saaf table mein
 * original price, discount %, aur final price ke sath dikhaye jate hain.
 * Har row par click karke product.php?id=... khola ja sakta hai.
 * Ye file db.php, header.php, footer.php aur product.php se connect hai.
 * ============================================================================
 */

// Database connection aur helper functions load karein
require_once __DIR__ . '/db.php';

// Page title set karein aur header include karein
$page_title = 'Price List — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';

// Category filter agar user URL mein ?cat=Ladies ya ?cat=Men bheje
$filter_cat = isset($_GET['cat']) ? trim($_GET['cat']) : 'All';

// ============================================================================
// SQL QUERY: Tamam products (ya filtered category) price list ke liye fetch karein
// ============================================================================
$all_products = array();
if ($filter_cat === 'Ladies' || $filter_cat === 'Men') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY id ASC");
    $stmt->bind_param('s', $filter_cat);
} else {
    $filter_cat = 'All';
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY category ASC, id ASC");
}

if ($stmt) {
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $all_products[] = $row;
    }
    $stmt->close();
}
?>

<!-- ========================================================================
     SECTION 1: Price List Header & Category Tabs
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:22px;margin-bottom:24px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;">
    <div>
        <h1 style="margin:0 0 6px 0;color:#6B1426;font-size:28px;">Complete Price &amp; Discount List</h1>
        <p style="margin:0;color:#5A382E;font-size:14px;">
            Tamam Ladies aur Men dresses ki asal qeemat, discount percentage aur final sale price ek jagah dekhein.
        </p>
    </div>

    <!-- Category Filter Links -->
    <div style="display:flex;flex-wrap:wrap;gap:8px;">
        <a href="price-list.php"
           style="text-decoration:none;padding:8px 15px;border-radius:8px;font-weight:bold;font-size:13px;border:1px solid #6B1426;background-color:<?php echo ($filter_cat === 'All') ? '#6B1426' : '#FFFDF7'; ?>;color:<?php echo ($filter_cat === 'All') ? '#FFF6D1' : '#6B1426'; ?>;">
            All Products
        </a>
        <a href="price-list.php?cat=Ladies"
           style="text-decoration:none;padding:8px 15px;border-radius:8px;font-weight:bold;font-size:13px;border:1px solid #6B1426;background-color:<?php echo ($filter_cat === 'Ladies') ? '#6B1426' : '#FFFDF7'; ?>;color:<?php echo ($filter_cat === 'Ladies') ? '#FFF6D1' : '#6B1426'; ?>;">
            Ladies Only
        </a>
        <a href="price-list.php?cat=Men"
           style="text-decoration:none;padding:8px 15px;border-radius:8px;font-weight:bold;font-size:13px;border:1px solid #6B1426;background-color:<?php echo ($filter_cat === 'Men') ? '#6B1426' : '#FFFDF7'; ?>;color:<?php echo ($filter_cat === 'Men') ? '#FFF6D1' : '#6B1426'; ?>;">
            Men Only
        </a>
    </div>
</section>

<!-- ========================================================================
     SECTION 2: Responsive Price List Table
     Overflow-x:auto mobile screens par table ko horizontally smooth scroll karne deta hai
     ======================================================================== -->
<section style="background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:16px;overflow-x:auto;box-shadow:0 4px 12px rgba(107,20,38,0.06);">
    <table style="width:100%;border-collapse:collapse;min-width:680px;font-size:14px;">
        <thead>
            <tr style="background-color:#6B1426;color:#FFF6D1;text-align:left;">
                <th style="padding:12px 10px;border-bottom:2px solid #D4AF37;">#</th>
                <th style="padding:12px 10px;border-bottom:2px solid #D4AF37;">Dress</th>
                <th style="padding:12px 10px;border-bottom:2px solid #D4AF37;">Category</th>
                <th style="padding:12px 10px;border-bottom:2px solid #D4AF37;">Fabric</th>
                <th style="padding:12px 10px;border-bottom:2px solid #D4AF37;">Old Price</th>
                <th style="padding:12px 10px;border-bottom:2px solid #D4AF37;">Discount</th>
                <th style="padding:12px 10px;border-bottom:2px solid #D4AF37;">Final Price</th>
                <th style="padding:12px 10px;border-bottom:2px solid #D4AF37;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sr = 1;
            foreach ($all_products as $item):
                $old_p = (float)$item['price'];
                $disc = (int)$item['discount_percent'];
                $final_p = calculate_final_price($old_p, $disc);
                $row_bg = ($sr % 2 === 0) ? '#FFF9E2' : '#FFFDF7';
            ?>
                <tr style="background-color:<?php echo $row_bg; ?>;border-bottom:1px solid #E5C87B;">
                    <td style="padding:10px;font-weight:bold;color:#6B1426;"><?php echo $sr++; ?></td>
                    <td style="padding:10px;">
                        <a href="product.php?id=<?php echo (int)$item['id']; ?>" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:#4E0D1B;font-weight:bold;">
                            <img src="<?php echo e($item['image']); ?>" alt="<?php echo e($item['name']); ?>" style="width:46px;height:56px;object-fit:cover;object-position:top center;border-radius:6px;border:1px solid #C89B3C;">
                            <span><?php echo e($item['name']); ?></span>
                        </a>
                    </td>
                    <td style="padding:10px;">
                        <span style="background-color:#FFF6D1;color:#6B1426;padding:3px 9px;border-radius:12px;font-size:12px;font-weight:bold;border:1px solid #C89B3C;">
                            <?php echo e($item['category']); ?>
                        </span>
                    </td>
                    <td style="padding:10px;color:#5A382E;"><?php echo e($item['fabric']); ?></td>
                    <td style="padding:10px;color:#7A5A4F;">
                        <?php echo ($disc > 0) ? '<span style="text-decoration:line-through;">' . format_pkr($old_p) . '</span>' : format_pkr($old_p); ?>
                    </td>
                    <td style="padding:10px;">
                        <?php if ($disc > 0): ?>
                            <span style="background-color:#6B1426;color:#FFF6D1;padding:3px 8px;border-radius:10px;font-size:12px;font-weight:bold;">
                                <?php echo $disc; ?>% OFF
                            </span>
                        <?php else: ?>
                            <span style="color:#8D756A;">0%</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:10px;font-weight:bold;color:#6B1426;font-size:15px;">
                        <?php echo format_pkr($final_p); ?>
                    </td>
                    <td style="padding:10px;">
                        <a href="product.php?id=<?php echo (int)$item['id']; ?>"
                           style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:6px 12px;border-radius:6px;font-size:12px;font-weight:bold;border:1px solid #D4AF37;display:inline-block;">
                            Select Size
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
