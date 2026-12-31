<?php
/**
 * ============================================================================
 * File Name: db.php
 * Ye file MySQL database ke sath connection banati hai (mysqli use karke),
 * PHP session start karti hai (taake shopping cart har page par chale),
 * aur poore project ke liye common helper functions faraham karti hai.
 * Ye file har page (index.php, ladies.php, men.php, product.php, price-list.php,
 * cart.php, checkout.php, order-success.php, about.php, contact.php, report.php)
 * mein include hoti hai.
 * ============================================================================
 */

// Sab se pehle config.php ko load karein taake DB aur SMTP constants mil jayein
require_once __DIR__ . '/config.php';

// Agar PHP session abhi start nahi hua to session start karein (Cart $_SESSION['cart'] ke liye)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Agar session mein cart array mojood nahi hai to khali array bana dein
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// MySQLi error reporting off rakhein taake hum khud clean aur beginner-friendly error dikha sakein
mysqli_report(MYSQLI_REPORT_OFF);

// Database se connection banane ke liye mysqli object banayein
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check karein ke database connection kamyab hua ya koi error aaya
if ($conn->connect_error) {
    die(
        '<div style="font-family:Arial,sans-serif;max-width:720px;margin:40px auto;padding:24px;' .
        'background-color:#FFF6D1;border:2px solid #6B1426;border-radius:12px;color:#4E0D1B;">' .
        '<h2 style="margin-top:0;color:#6B1426;">Database Connection Error</h2>' .
        '<p style="line-height:1.6;">MySQL database <strong>' . htmlspecialchars(DB_NAME) . '</strong> se rabta nahi ho saka.</p>' .
        '<p style="line-height:1.6;"><strong>Hal:</strong> XAMPP Control Panel mein <strong>Apache</strong> aur <strong>MySQL</strong> Start karein, ' .
        'phir <strong>phpMyAdmin</strong> khol kar <code>database.sql</code> file import karein.</p>' .
        '<p style="font-size:13px;color:#6B1426;">Technical Detail: ' . htmlspecialchars($conn->connect_error) . '</p>' .
        '</div>'
    );
}

// UTF-8 charset set karein taake har kisam ka text aur symbol sahi save aur show ho
$conn->set_charset('utf8mb4');

/**
 * PHP Function: e()
 * Kaam: HTML output ko safe banata hai (XSS attacks se bachne ke liye htmlspecialchars lagata hai).
 */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * PHP Function: calculate_final_price()
 * Kaam: Original price aur discount percentage se server par sahi final price nikalta hai.
 * Client/browser par bharosa karne ke bajaye hamesha server par calculation hoti hai.
 */
function calculate_final_price($price, $discount_percent)
{
    $price = (float)$price;
    $discount_percent = (int)$discount_percent;
    if ($discount_percent <= 0) {
        return round($price, 2);
    }
    if ($discount_percent > 90) {
        $discount_percent = 90;
    }
    $discount_amount = ($price * $discount_percent) / 100;
    return round($price - $discount_amount, 2);
}

/**
 * PHP Function: format_pkr()
 * Kaam: Qeemat ko khoobsurat Pakistani Rupees format (maslan Rs. 3,840) mein dikhata hai.
 */
function format_pkr($amount)
{
    return CURRENCY_SYMBOL . ' ' . number_format((float)$amount, 0);
}

/**
 * PHP Function: get_cart_count()
 * Kaam: Shopping cart mein mojood tamam items ki total tadad (quantity) ginta hai.
 */
function get_cart_count()
{
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += isset($item['quantity']) ? (int)$item['quantity'] : 0;
        }
    }
    return $total;
}

/**
 * PHP Function: whatsapp_url()
 * Kaam: Diye gaye WhatsApp number aur message ke sath clickable https://wa.me link banata hai.
 */
function whatsapp_url($digits, $message = '')
{
    $clean = preg_replace('/[^0-9]/', '', (string)$digits);
    $url = 'https://wa.me/' . $clean;
    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}

/**
 * PHP Function: render_product_card()
 * Kaam: Ek product ka card HTML + inline CSS ke sath render karta hai.
 * Ye function index.php, ladies.php, men.php aur product.php (Similar Dresses) mein
 * use hota hai taake har jagah design ek jaisa aur clean rahe.
 */
function render_product_card($product)
{
    $id = (int)$product['id'];
    $name = e($product['name']);
    $category = e($product['category']);
    $fabric = e($product['fabric']);
    $sizes = e($product['sizes']);
    $image = e($product['image']);
    $old_price = (float)$product['price'];
    $discount = (int)$product['discount_percent'];
    $final_price = calculate_final_price($old_price, $discount);
    $detail_url = 'product.php?id=' . $id;
    ?>
    <!-- Product Card Container: Off-white background, gold border, flexible width mobile aur laptop ke liye -->
    <div style="flex:1 1 240px;max-width:290px;min-width:220px;background-color:#FFFDF7;border:1px solid #E5C87B;border-radius:14px;overflow:hidden;box-shadow:0 4px 14px rgba(107,20,38,0.08);display:flex;flex-direction:column;justify-content:space-between;box-sizing:border-box;">
        <!-- Product Image Link: Click karne par product.php?id=... khulta hai -->
        <a href="<?php echo $detail_url; ?>" style="display:block;position:relative;text-decoration:none;background-color:#FFF6D1;">
            <!-- Model Photo: Uniform height aur clean crop ke sath -->
            <img src="<?php echo $image; ?>" alt="<?php echo $name; ?>" style="width:100%;height:300px;object-fit:cover;object-position:top center;display:block;border-bottom:2px solid #F3D98B;">
            <?php if ($discount > 0): ?>
                <!-- Discount Badge: Deep maroon aur gold badge upar corner par -->
                <span style="position:absolute;top:12px;left:12px;background-color:#6B1426;color:#FFF6D1;padding:5px 11px;border-radius:20px;font-size:12px;font-weight:bold;border:1px solid #D4AF37;letter-spacing:0.4px;">
                    <?php echo $discount; ?>% OFF
                </span>
            <?php endif; ?>
            <!-- Category Tag: Right corner par Ladies ya Men show karta hai -->
            <span style="position:absolute;top:12px;right:12px;background-color:#FFF6D1;color:#6B1426;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:bold;border:1px solid #C89B3C;">
                <?php echo $category; ?>
            </span>
        </a>

        <!-- Product Card Details Section: Naam, fabric, sizes aur qeemat -->
        <div style="padding:14px 16px;display:flex;flex-direction:column;gap:8px;flex-grow:1;justify-content:space-between;">
            <div>
                <!-- Product Title Link -->
                <a href="<?php echo $detail_url; ?>" style="text-decoration:none;color:#4E0D1B;">
                    <h3 style="margin:0 0 6px 0;font-size:16px;line-height:1.35;color:#6B1426;font-weight:bold;">
                        <?php echo $name; ?>
                    </h3>
                </a>
                <!-- Fabric aur Available Sizes info -->
                <p style="margin:0 0 4px 0;font-size:12px;color:#6D554B;">
                    <strong>Fabric:</strong> <?php echo $fabric; ?>
                </p>
                <p style="margin:0;font-size:12px;color:#6D554B;">
                    <strong>Sizes:</strong>
                    <span style="background-color:#FFF6D1;color:#6B1426;padding:2px 6px;border-radius:4px;font-weight:bold;border:1px solid #EDD284;">
                        <?php echo $sizes; ?>
                    </span>
                </p>
            </div>

            <!-- Price Section: Purani qeemat (agar discount hai) aur nayi final qeemat -->
            <div style="padding-top:8px;border-top:1px dashed #E5C87B;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:6px;">
                <div>
                    <?php if ($discount > 0): ?>
                        <!-- Purani qeemat kati hui (line-through) -->
                        <span style="font-size:13px;color:#8D756A;text-decoration:line-through;margin-right:6px;">
                            <?php echo format_pkr($old_price); ?>
                        </span>
                    <?php endif; ?>
                    <!-- Nayi final qeemat maroon bold color mein -->
                    <span style="font-size:18px;font-weight:bold;color:#6B1426;">
                        <?php echo format_pkr($final_price); ?>
                    </span>
                </div>

                <!-- View Detail Button: Product page par le jata hai -->
                <a href="<?php echo $detail_url; ?>"
                   onmouseover="this.style.backgroundColor='#8C1D35';"
                   onmouseout="this.style.backgroundColor='#6B1426';"
                   style="background-color:#6B1426;color:#FFF9E2;text-decoration:none;padding:7px 12px;border-radius:8px;font-size:12px;font-weight:bold;border:1px solid #C89B3C;display:inline-block;">
                    View Dress
                </a>
            </div>
        </div>
    </div>
    <?php
}
?>
