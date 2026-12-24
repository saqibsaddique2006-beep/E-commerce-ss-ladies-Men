<?php
/**
 * ============================================================================
 * File Name: report.php
 * Ye Project Report Page hai jo user ki khwahish par banaya gaya hai taake
 * student ko poori maloomat mil sake ke is website mein kya kya technology,
 * database tables, pages, aur features istemal hue hain.
 * Ye file db.php, header.php aur footer.php se connect hai aur live database
 * counts (total products, orders, messages) bhi show karti hai.
 * ============================================================================
 */

// Database connection aur header load karein
require_once __DIR__ . '/db.php';
$page_title = 'Project Report — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';

// ============================================================================
// SQL QUERIES: Live Database Statistics fetch karna report page ke liye
// ============================================================================
$total_products = 0;
$total_orders = 0;
$total_messages = 0;

$res1 = $conn->query("SELECT COUNT(*) AS cnt FROM products");
if ($res1 && $row1 = $res1->fetch_assoc()) {
    $total_products = (int)$row1['cnt'];
}

$res2 = $conn->query("SELECT COUNT(*) AS cnt FROM orders");
if ($res2 && $row2 = $res2->fetch_assoc()) {
    $total_orders = (int)$row2['cnt'];
}

$res3 = $conn->query("SELECT COUNT(*) AS cnt FROM messages");
if ($res3 && $row3 = $res3->fetch_assoc()) {
    $total_messages = (int)$row3['cnt'];
}
?>

<!-- ========================================================================
     SECTION 1: Report Page Banner
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:24px;margin-bottom:26px;">
    <span style="display:inline-block;background-color:#6B1426;color:#FFF6D1;padding:4px 12px;border-radius:14px;font-size:11px;font-weight:bold;margin-bottom:8px;">
        PROJECT DOCUMENTATION &amp; LIVE REPORT
    </span>
    <h1 style="margin:0 0 8px 0;color:#6B1426;font-size:30px;">SS E-Commerce (Libaas Lane) — Complete Website Report</h1>
    <p style="margin:0;color:#4E0D1B;font-size:15px;line-height:1.6;">
        Is page par aap dekh sakte hain ke poori website mein kaun-kaun si technologies, PHP files, MySQL tables,
        design colors, animated SVG logo aur security features istemal kiye gaye hain.
    </p>
</section>

<!-- ========================================================================
     SECTION 2: Live Database Counters (Products, Orders, Messages)
     ======================================================================== -->
<section style="display:flex;flex-wrap:wrap;gap:18px;margin-bottom:28px;">
    <div style="flex:1 1 200px;background-color:#FFFDF7;border:2px solid #C89B3C;border-radius:14px;padding:18px;text-align:center;">
        <div style="font-size:32px;font-weight:bold;color:#6B1426;"><?php echo $total_products; ?></div>
        <div style="font-size:14px;font-weight:bold;color:#5A382E;">Total Products in MySQL</div>
    </div>
    <div style="flex:1 1 200px;background-color:#FFFDF7;border:2px solid #C89B3C;border-radius:14px;padding:18px;text-align:center;">
        <div style="font-size:32px;font-weight:bold;color:#6B1426;"><?php echo $total_orders; ?></div>
        <div style="font-size:14px;font-weight:bold;color:#5A382E;">Total Saved Orders</div>
    </div>
    <div style="flex:1 1 200px;background-color:#FFFDF7;border:2px solid #C89B3C;border-radius:14px;padding:18px;text-align:center;">
        <div style="font-size:32px;font-weight:bold;color:#6B1426;"><?php echo $total_messages; ?></div>
        <div style="font-size:14px;font-weight:bold;color:#5A382E;">Contact Messages Saved</div>
    </div>
</section>

<!-- ========================================================================
     SECTION 3: Technologies Used
     ======================================================================== -->
<section style="background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:22px;margin-bottom:26px;">
    <h2 style="margin:0 0 12px 0;color:#6B1426;font-size:22px;border-left:5px solid #C89B3C;padding-left:10px;">
        1. Technologies &amp; Design Choices Used
    </h2>
    <ul style="margin:0;padding-left:20px;line-height:1.85;font-size:14px;color:#3B1720;">
        <li><strong>Frontend Structure:</strong> Pure HTML5 + Inline CSS only (<code>style="..."</code> har element par, koi external CSS file ya <code>&lt;style&gt;</code> block nahi).</li>
        <li><strong>Color Palette:</strong> Off-White (<code>#FAF7F0</code> / <code>#FFFDF7</code>) aur Light Yellow (<code>#FFF6D1</code> / <code>#FFF9E2</code>) backgrounds, Deep Maroon (<code>#6B1426</code>) aur Gold (<code>#D4AF37</code>) accents ke sath.</li>
        <li><strong>Animated Logo:</strong> Pure SVG logo with built-in <code>&lt;animate&gt;</code> aur <code>&lt;animateTransform&gt;</code> animations jo har page ke header aur footer mein chalta hai.</li>
        <li><strong>Responsive Layout:</strong> CSS Flexbox (<code>display:flex; flex-wrap:wrap</code>) aur percentage/flexible widths taake mobile aur laptop dono par website saaf chale.</li>
        <li><strong>Client Validation &amp; Interactivity:</strong> Basic Vanilla JavaScript (mobile menu toggle, size selection highlight, cart actions, checkout aur contact form validation).</li>
        <li><strong>Backend &amp; Sessions:</strong> Core PHP + <code>$_SESSION['cart']</code> shopping cart ke liye, aur server-side price calculation (taake koi client price tamper na kar sake).</li>
        <li><strong>Database:</strong> MySQL (<code>libaas_lane</code>) with <strong>mysqli prepared statements</strong> SQL injection se bachao ke liye.</li>
        <li><strong>Email Notification:</strong> PHPMailer (<code>phpmailer/src/</code>) Gmail SMTP ke zariye har naye order ki email bhejne ke liye (agar email fail ho tab bhi order DB mein save rehta hai).</li>
    </ul>
</section>

<!-- ========================================================================
     SECTION 4: Pages & Files Summary Table
     ======================================================================== -->
<section style="background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:22px;margin-bottom:26px;overflow-x:auto;">
    <h2 style="margin:0 0 14px 0;color:#6B1426;font-size:22px;border-left:5px solid #6B1426;padding-left:10px;">
        2. Website ke Tamam Pages aur Unka Kaam
    </h2>
    <table style="width:100%;border-collapse:collapse;min-width:600px;font-size:14px;">
        <thead>
            <tr style="background-color:#6B1426;color:#FFF6D1;text-align:left;">
                <th style="padding:10px;">File Name</th>
                <th style="padding:10px;">Page Ka Kaam (Roman Urdu Explanation)</th>
                <th style="padding:10px;">Visit Link</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $pages_info = array(
                array('index.php', 'Home Page: Hero banner, Ladies & Men categories, Featured products aur Festive Sale products.', 'index.php'),
                array('ladies.php', 'Tamam Ladies (Girls\') dresses database se load karta hai; search aur sale filter ke sath.', 'ladies.php'),
                array('men.php', 'Tamam Men\'s (Boys\') dresses database se load karta hai; search aur sale filter ke sath.', 'men.php'),
                array('sale.php', 'Festive Sale Page: Sirf discount wale Ladies aur Men dresses dikhata hai.', 'sale.php'),
                array('search.php', 'Global Search Page: Naam, fabric ya max budget price ke zariye dress dhoondne ke liye.', 'search.php'),
                array('product.php?id=1', 'Product Detail Page: Badi image, description, fabric, discount, size select, Add to Cart, Order Now aur Similar Dresses.', 'product.php?id=1'),
                array('price-list.php', 'Tamam products ki mukammal table jismein old price, discount % aur final price ek sath hain.', 'price-list.php'),
                array('size-guide.php', 'Size Chart & Fabric Care: S/M/L/XL measurements (inches mein), washing guide aur FAQs.', 'size-guide.php'),
                array('cart.php', 'Shopping Cart: PHP session mein save kapre dekhna, quantity badalna, item remove karna aur grand total.', 'cart.php'),
                array('checkout.php', 'Checkout Form: Name, phone, email, address, city, Cash on Delivery; DB mein order save + PHPMailer email.', 'checkout.php'),
                array('order-success.php', 'Order Confirmation: Order number aur customer ke order ki poori receipt database se dikhata hai.', 'order-success.php'),
                array('track-order.php', 'Track Order: Order Number aur Phone Number se customer apna live order status aur items dekh sakta hai.', 'track-order.php'),
                array('about.php', 'About Brand: SS E-Commerce (Libaas Lane) ka taruf aur khasiyat.', 'about.php'),
                array('contact.php', 'Contact Form: JavaScript + PHP validation ke sath customer ka paigham MySQL messages table mein save karta hai.', 'contact.php'),
                array('report.php', 'Ye khud Project Report page hai jo technologies, files aur live DB counts dikhata hai.', 'report.php'),
                array('config.php / db.php / header.php / footer.php', 'Shared configuration (Gmail SMTP), mysqli DB connection, helper functions, animated SVG logo aur footer.', '')
            );

            $i = 0;
            foreach ($pages_info as $p):
                $bg = ($i++ % 2 === 0) ? '#FFF9E2' : '#FFFDF7';
            ?>
                <tr style="background-color:<?php echo $bg; ?>;border-bottom:1px solid #E5C87B;">
                    <td style="padding:10px;font-weight:bold;color:#6B1426;"><code><?php echo e($p[0]); ?></code></td>
                    <td style="padding:10px;color:#3B1720;"><?php echo e($p[1]); ?></td>
                    <td style="padding:10px;">
                        <?php if ($p[2] !== ''): ?>
                            <a href="<?php echo e($p[2]); ?>" style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:5px 10px;border-radius:6px;font-size:12px;font-weight:bold;">Open</a>
                        <?php else: ?>
                            <span style="color:#7A5A4F;font-size:12px;">Shared Include</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<!-- ========================================================================
     SECTION 5: Database Schema Summary
     ======================================================================== -->
<section style="background-color:#FFF9E2;border:2px solid #D4AF37;border-radius:14px;padding:22px;">
    <h2 style="margin:0 0 12px 0;color:#6B1426;font-size:22px;border-left:5px solid #6B1426;padding-left:10px;">
        3. MySQL Database Structure (<code>libaas_lane</code>)
    </h2>
    <div style="display:flex;flex-wrap:wrap;gap:16px;">
        <div style="flex:1 1 220px;background-color:#FFFDF7;border:1px solid #C89B3C;border-radius:10px;padding:14px;">
            <strong style="color:#6B1426;">1. products</strong>
            <p style="margin:6px 0 0 0;font-size:13px;color:#5A382E;">id, name, category, description, fabric, price, discount_percent, sizes, image, is_featured, is_sale</p>
        </div>
        <div style="flex:1 1 220px;background-color:#FFFDF7;border:1px solid #C89B3C;border-radius:10px;padding:14px;">
            <strong style="color:#6B1426;">2. orders</strong>
            <p style="margin:6px 0 0 0;font-size:13px;color:#5A382E;">id, order_number, customer_name, phone, email, address, city, payment_method, total_amount, email_status, created_at</p>
        </div>
        <div style="flex:1 1 220px;background-color:#FFFDF7;border:1px solid #C89B3C;border-radius:10px;padding:14px;">
            <strong style="color:#6B1426;">3. order_items</strong>
            <p style="margin:6px 0 0 0;font-size:13px;color:#5A382E;">id, order_id (FK), product_id (FK), product_name, size, quantity, unit_price, line_total</p>
        </div>
        <div style="flex:1 1 220px;background-color:#FFFDF7;border:1px solid #C89B3C;border-radius:10px;padding:14px;">
            <strong style="color:#6B1426;">4. messages</strong>
            <p style="margin:6px 0 0 0;font-size:13px;color:#5A382E;">id, name, email, phone, subject, message, created_at</p>
        </div>
    </div>
</section>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
