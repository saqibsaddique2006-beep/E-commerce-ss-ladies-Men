<?php
/**
 * ============================================================================
 * File Name: product.php
 * Ye Product Detail Page hai (product.php?id=1).
 * Is mein ek dress ki badi tasveer, naam, tafseel (description), fabric,
 * purani qeemat, discount, nayi final qeemat, size selection (S/M/L/XL),
 * quantity, "Add to Cart" aur "Order Now" buttons hote hain.
 * Neeche isi category ki "Similar Dresses" bhi dikhai jati hain (clickable).
 * Ye file db.php, header.php, footer.php, cart.php aur checkout.php se connect hai.
 * ============================================================================
 */

// Database connection aur session load karein
require_once __DIR__ . '/db.php';

// URL se product ki ID hasil karein aur integer mein badlein
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ============================================================================
// SQL QUERY 1: Product ki mukammal maloomat prepared statement se fetch karein
// ============================================================================
$product = null;
if ($product_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();
    }
}

// Agar product na mile to user ko saaf message dikhayein
if (!$product) {
    $page_title = 'Product Not Found — SS E-Commerce | Libaas Lane';
    require_once __DIR__ . '/header.php';
    ?>
    <div style="background-color:#FFF6D1;border:2px solid #6B1426;border-radius:14px;padding:30px;text-align:center;margin:30px auto;max-width:600px;">
        <h2 style="margin:0 0 10px 0;color:#6B1426;">Product Nahi Mila</h2>
        <p style="margin:0 0 18px 0;color:#4E0D1B;">Ye dress mojood nahi hai ya link ghalat hai.</p>
        <a href="index.php" style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:10px 20px;border-radius:8px;font-weight:bold;">
            Home Page par Wapis Jayein
        </a>
    </div>
    <?php
    require_once __DIR__ . '/footer.php';
    exit;
}

// Form submission messages (Add to Cart / Order Now)
$feedback_error = '';
$feedback_success = '';

// Allowed sizes list product ke record se tayyar karein
$available_sizes = array_map('trim', explode(',', $product['sizes']));

// ============================================================================
// PHP POST HANDLER: Add to Cart ya Order Now button dabane par chalega
// ============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_size = isset($_POST['size']) ? trim($_POST['size']) : '';
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $action = isset($_POST['action']) ? trim($_POST['action']) : 'add_to_cart';

    // Server-side PHP validation: Size zaroor select honi chahiye
    if ($selected_size === '' || !in_array($selected_size, $available_sizes, true)) {
        $feedback_error = 'Barah-e-karam order karne se pehle size (S, M, L, XL) select karein.';
    } elseif ($quantity < 1 || $quantity > 20) {
        $feedback_error = 'Quantity 1 se 20 ke darmiyan honi chahiye.';
    } else {
        // Cart key banayein: productId_size taake ek hi dress ke mukhtalif sizes alag rahein
        $cart_key = $product['id'] . '_' . $selected_size;

        if (isset($_SESSION['cart'][$cart_key])) {
            $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
            if ($_SESSION['cart'][$cart_key]['quantity'] > 20) {
                $_SESSION['cart'][$cart_key]['quantity'] = 20;
            }
        } else {
            $_SESSION['cart'][$cart_key] = array(
                'product_id' => (int)$product['id'],
                'size'       => $selected_size,
                'quantity'   => $quantity
            );
        }

        // Agar "Order Now" dabaya gaya to seedha checkout.php par redirect karein
        if ($action === 'order_now') {
            header('Location: checkout.php');
            exit;
        } else {
            $feedback_success = 'Ye dress (Size: ' . e($selected_size) . ', Qty: ' . $quantity . ') aap ke cart mein add ho gayi hai!';
        }
    }
}

// Server par purani aur final qeemat calculate karein
$old_price = (float)$product['price'];
$discount = (int)$product['discount_percent'];
$final_price = calculate_final_price($old_price, $discount);
$savings = $old_price - $final_price;

// ============================================================================
// SQL QUERY 2: Similar Dresses (usi category ke doosre kapre) fetch karein
// ============================================================================
$similar_products = array();
$stmt_sim = $conn->prepare("SELECT * FROM products WHERE category = ? AND id != ? ORDER BY id ASC LIMIT 4");
if ($stmt_sim) {
    $stmt_sim->bind_param('si', $product['category'], $product_id);
    $stmt_sim->execute();
    $res_sim = $stmt_sim->get_result();
    while ($row = $res_sim->fetch_assoc()) {
        $similar_products[] = $row;
    }
    $stmt_sim->close();
}

// Page title set karke header include karein (cart counter ab updated hoga)
$page_title = $product['name'] . ' — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';
?>

<!-- Breadcrumb Link: User ko wapis Home ya Category page par le jane ke liye -->
<div style="margin-bottom:16px;font-size:13px;color:#6D554B;">
    <a href="index.php" style="color:#6B1426;text-decoration:none;font-weight:bold;">Home</a> &rsaquo;
    <a href="<?php echo ($product['category'] === 'Ladies') ? 'ladies.php' : 'men.php'; ?>" style="color:#6B1426;text-decoration:none;font-weight:bold;">
        <?php echo e($product['category']); ?> Collection
    </a> &rsaquo;
    <span><?php echo e($product['name']); ?></span>
</div>

<!-- ========================================================================
     SECTION 1: Product Detail Box (Left Large Image + Right Info & Form)
     ======================================================================== -->
<section style="background-color:#FFFDF7;border:2px solid #D4AF37;border-radius:16px;padding:24px;margin-bottom:36px;display:flex;flex-wrap:wrap;gap:28px;box-shadow:0 5px 18px rgba(107,20,38,0.08);">

    <!-- Left Portion: Product ki badi tasveer aur discount badge -->
    <div style="flex:1 1 320px;max-width:440px;min-width:250px;position:relative;">
        <img src="<?php echo e($product['image']); ?>"
             alt="<?php echo e($product['name']); ?>"
             style="width:100%;max-height:540px;object-fit:cover;object-position:top center;border-radius:14px;border:2px solid #C89B3C;background-color:#FFF6D1;display:block;">
        <?php if ($discount > 0): ?>
            <span style="position:absolute;top:16px;left:16px;background-color:#6B1426;color:#FFF6D1;padding:6px 14px;border-radius:20px;font-size:13px;font-weight:bold;border:1px solid #D4AF37;">
                SAVE <?php echo $discount; ?>%
            </span>
        <?php endif; ?>
    </div>

    <!-- Right Portion: Naam, Category, Description, Fabric, Price, Size aur Buttons -->
    <div style="flex:1 1 340px;min-width:260px;display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
        <div>
            <!-- Category Badge -->
            <span style="display:inline-block;background-color:#FFF6D1;color:#6B1426;padding:4px 12px;border-radius:14px;font-size:12px;font-weight:bold;border:1px solid #C89B3C;margin-bottom:8px;">
                <?php echo e($product['category']); ?> Collection
            </span>

            <!-- Product Name -->
            <h1 style="margin:0 0 10px 0;color:#6B1426;font-size:28px;line-height:1.25;">
                <?php echo e($product['name']); ?>
            </h1>

            <!-- Fabric Info Box -->
            <p style="margin:0 0 12px 0;font-size:14px;color:#4E0D1B;background-color:#FFF9E2;display:inline-block;padding:6px 12px;border-radius:8px;border:1px solid #E5C87B;">
                <strong>Fabric:</strong> <?php echo e($product['fabric']); ?>
            </p>

            <!-- Product Description -->
            <p style="margin:0 0 18px 0;font-size:15px;color:#4B2F27;line-height:1.65;">
                <?php echo e($product['description']); ?>
            </p>

            <!-- Price Breakdown Box: Old Price, Discount aur Final Price -->
            <div style="background-color:#FFF6D1;border:1px solid #D4AF37;border-radius:12px;padding:14px 18px;margin-bottom:18px;">
                <?php if ($discount > 0): ?>
                    <div style="font-size:14px;color:#7A5A4F;margin-bottom:4px;">
                        Original Price: <span style="text-decoration:line-through;"><?php echo format_pkr($old_price); ?></span>
                        &nbsp;|&nbsp;
                        <strong style="color:#6B1426;">Discount: <?php echo $discount; ?>% OFF (Bachat: <?php echo format_pkr($savings); ?>)</strong>
                    </div>
                <?php endif; ?>
                <div style="font-size:26px;font-weight:bold;color:#6B1426;">
                    Final Price: <?php echo format_pkr($final_price); ?>
                </div>
            </div>

            <!-- PHP Feedback Messages (Error ya Success) -->
            <?php if ($feedback_error !== ''): ?>
                <div style="background-color:#FDE8E8;color:#7F1D1D;border:1px solid #DC2626;padding:10px 14px;border-radius:8px;margin-bottom:14px;font-size:14px;font-weight:bold;">
                    <?php echo e($feedback_error); ?>
                </div>
            <?php endif; ?>

            <?php if ($feedback_success !== ''): ?>
                <div style="background-color:#ECFDF5;color:#065F46;border:1px solid #10B981;padding:12px 14px;border-radius:8px;margin-bottom:14px;font-size:14px;font-weight:bold;">
                    <?php echo $feedback_success; ?>
                    <div style="margin-top:8px;">
                        <a href="cart.php" style="color:#065F46;text-decoration:underline;margin-right:14px;">View Cart</a>
                        <a href="checkout.php" style="color:#6B1426;text-decoration:underline;">Proceed to Checkout &rarr;</a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- ============================================================
                 Add to Cart / Order Now Form
                 JavaScript validation ensure karti hai ke size select ho
                 ============================================================ -->
            <form method="post" action="product.php?id=<?php echo (int)$product['id']; ?>" onsubmit="return validateProductForm()">
                <!-- Hidden input jo batata hai user ne 'add_to_cart' dabaya ya 'order_now' -->
                <input type="hidden" name="size" id="selectedSizeInput" value="">
                <input type="hidden" name="action" id="formActionInput" value="add_to_cart">

                <!-- Size Selection Buttons -->
                <div style="margin-bottom:16px;">
                    <label style="display:block;font-weight:bold;color:#6B1426;margin-bottom:8px;font-size:14px;">
                        Select Size <span style="color:#B91C1C;">*</span>:
                        <a href="size-guide.php" style="font-size:12px;color:#9A6700;margin-left:8px;text-decoration:underline;">(View Size Chart)</a>
                    </label>
                    <div style="display:flex;flex-wrap:wrap;gap:10px;">
                        <?php foreach ($available_sizes as $sz): ?>
                            <button type="button"
                                    onclick="chooseSize('<?php echo e($sz); ?>', this)"
                                    class="size-btn"
                                    style="background-color:#FFF9E2;color:#6B1426;border:2px solid #C89B3C;border-radius:8px;padding:9px 18px;font-size:14px;font-weight:bold;cursor:pointer;">
                                <?php echo e($sz); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <p id="sizeErrorMsg" style="display:none;color:#B91C1C;font-size:13px;font-weight:bold;margin:8px 0 0 0;">
                        Please select a size (S, M, L, or XL) before adding or ordering!
                    </p>
                </div>

                <!-- Quantity Selection Input -->
                <div style="margin-bottom:20px;">
                    <label for="quantityInput" style="display:block;font-weight:bold;color:#6B1426;margin-bottom:6px;font-size:14px;">
                        Quantity:
                    </label>
                    <input type="number"
                           id="quantityInput"
                           name="quantity"
                           value="1"
                           min="1"
                           max="20"
                           style="width:90px;padding:9px 12px;border:2px solid #C89B3C;border-radius:8px;background-color:#FFFDF7;color:#3B1720;font-size:15px;font-weight:bold;">
                </div>

                <!-- Action Buttons: Add to Cart & Order Now -->
                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                    <button type="submit"
                            onclick="document.getElementById('formActionInput').value='add_to_cart';"
                            style="flex:1 1 160px;background-color:#6B1426;color:#FFF6D1;border:2px solid #D4AF37;border-radius:10px;padding:13px 18px;font-size:15px;font-weight:bold;cursor:pointer;">
                        &#128722; Add to Cart
                    </button>
                    <button type="submit"
                            onclick="document.getElementById('formActionInput').value='order_now';"
                            style="flex:1 1 160px;background-color:#FDE68A;color:#4E0D1B;border:2px solid #6B1426;border-radius:10px;padding:13px 18px;font-size:15px;font-weight:bold;cursor:pointer;">
                        Order Now (COD) &rarr;
                    </button>
                </div>

                <!-- Direct WhatsApp Order Box: Dono WhatsApp numbers ke clickable buttons -->
                <div style="margin-top:16px;background-color:#ECFDF5;border:1px solid #10B981;border-radius:10px;padding:12px 14px;">
                    <div style="font-weight:bold;color:#065F46;font-size:13px;margin-bottom:8px;">
                        &#128241; Order Directly on WhatsApp (Size &amp; Quantity ke sath):
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;">
                        <button type="button"
                                onclick="orderOnWhatsApp('<?php echo e(WHATSAPP_1_DIGITS); ?>')"
                                style="flex:1 1 170px;background-color:#065F46;color:#FFFFFF;border:none;border-radius:8px;padding:9px 12px;font-size:13px;font-weight:bold;cursor:pointer;">
                            WhatsApp: <?php echo e(WHATSAPP_1_DISPLAY); ?>
                        </button>
                        <button type="button"
                                onclick="orderOnWhatsApp('<?php echo e(WHATSAPP_2_DIGITS); ?>')"
                                style="flex:1 1 170px;background-color:#047857;color:#FFFFFF;border:none;border-radius:8px;padding:9px 12px;font-size:13px;font-weight:bold;cursor:pointer;">
                            WhatsApp: <?php echo e(WHATSAPP_2_DISPLAY); ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- ========================================================================
     SECTION 2: Similar Dresses (Same Category)
     Neeche usi category ke doosre clickable products show hote hain
     ======================================================================== -->
<section style="background-color:#FFF9E2;border:2px solid #E5C87B;border-radius:16px;padding:24px 18px;">
    <h2 style="margin:0 0 18px 0;color:#6B1426;font-size:22px;border-left:5px solid #6B1426;padding-left:12px;">
        Similar Dresses in <?php echo e($product['category']); ?> Collection
    </h2>
    <div style="display:flex;flex-wrap:wrap;gap:20px;justify-content:center;">
        <?php
        if (count($similar_products) > 0) {
            foreach ($similar_products as $sim) {
                render_product_card($sim);
            }
        } else {
            echo '<p style="margin:0;color:#5A382E;">Mazeed products jald aa rahe hain.</p>';
        }
        ?>
    </div>
</section>

<script>
/**
 * JavaScript Function: chooseSize(sizeValue, clickedButton)
 * Kaam: Jab user S, M, L ya XL button par click karta hai to hidden input mein size
 * set karta hai aur selected button ko deep maroon color se highlight karta hai.
 */
function chooseSize(sizeValue, clickedButton) {
    document.getElementById('selectedSizeInput').value = sizeValue;
    document.getElementById('sizeErrorMsg').style.display = 'none';

    var buttons = document.getElementsByClassName('size-btn');
    for (var i = 0; i < buttons.length; i++) {
        buttons[i].style.backgroundColor = '#FFF9E2';
        buttons[i].style.color = '#6B1426';
        buttons[i].style.borderColor = '#C89B3C';
    }

    clickedButton.style.backgroundColor = '#6B1426';
    clickedButton.style.color = '#FFF6D1';
    clickedButton.style.borderColor = '#D4AF37';
}

/**
 * JavaScript Function: validateProductForm()
 * Kaam: Form submit hone se pehle check karta hai ke user ne size select ki hai
 * aur quantity kam az kam 1 hai. Agar size khali ho to submit rok kar error dikhata hai.
 */
function validateProductForm() {
    var selectedSize = document.getElementById('selectedSizeInput').value;
    var qty = parseInt(document.getElementById('quantityInput').value, 10);

    if (selectedSize === '') {
        document.getElementById('sizeErrorMsg').style.display = 'block';
        return false;
    }
    if (isNaN(qty) || qty < 1 || qty > 20) {
        alert('Quantity 1 se 20 ke darmiyan honi chahiye.');
        return false;
    }
    return true;
}

/**
 * JavaScript Function: orderOnWhatsApp(phoneDigits)
 * Kaam: Selected size aur quantity ke sath WhatsApp chat kholta hai taake customer
 * seedha WhatsApp par dress order kar sake.
 */
function orderOnWhatsApp(phoneDigits) {
    var selectedSize = document.getElementById('selectedSizeInput').value;
    var qty = parseInt(document.getElementById('quantityInput').value, 10) || 1;
    if (selectedSize === '') {
        document.getElementById('sizeErrorMsg').style.display = 'block';
        alert('Barah-e-karam pehle Size (S, M, L, XL) select karein!');
        return;
    }
    var productName = <?php echo json_encode($product['name']); ?>;
    var productPrice = <?php echo json_encode(format_pkr($final_price)); ?>;
    var msg = 'Assalam o Alaikum! Mujhe SS E-Commerce (Libaas Lane) se ye dress order karni hai:\n' +
              'Dress: ' + productName + '\n' +
              'Size: ' + selectedSize + '\n' +
              'Quantity: ' + qty + '\n' +
              'Price: ' + productPrice;
    window.open('https://wa.me/' + phoneDigits + '?text=' + encodeURIComponent(msg), '_blank');
}
</script>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
