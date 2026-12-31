<?php
/**
 * ============================================================================
 * File Name: cart.php
 * Ye Shopping Cart Page hai.
 * Is mein PHP session ($_SESSION['cart']) mein saved items dikhaye jate hain.
 * User yahan quantity update kar sakta hai, item remove kar sakta hai,
 * aur har item ki qeemat aur grand total server par calculate hote hain.
 * Ye file db.php, header.php, footer.php, product.php aur checkout.php se connect hai.
 * ============================================================================
 */

// Database connection aur session start karein
require_once __DIR__ . '/db.php';

// ============================================================================
// PHP ACTION HANDLER: Quantity Update, Remove Item, ya Clear Cart
// Redirect-After-Post pattern use karte hain taake refresh par dobara submit na ho
// ============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart_action = isset($_POST['cart_action']) ? $_POST['cart_action'] : '';

    if ($cart_action === 'update' && isset($_POST['quantities']) && is_array($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $key => $qty) {
            $qty = (int)$qty;
            if (isset($_SESSION['cart'][$key])) {
                if ($qty <= 0) {
                    unset($_SESSION['cart'][$key]);
                } else {
                    $_SESSION['cart'][$key]['quantity'] = min($qty, 20);
                }
            }
        }
    } elseif ($cart_action === 'remove' && isset($_POST['item_key'])) {
        $remove_key = $_POST['item_key'];
        if (isset($_SESSION['cart'][$remove_key])) {
            unset($_SESSION['cart'][$remove_key]);
        }
    } elseif ($cart_action === 'clear') {
        $_SESSION['cart'] = array();
    }

    header('Location: cart.php');
    exit;
}

// ============================================================================
// SERVER-SIDE CART DATA & TOTAL CALCULATION
// Har session item ki fresh qeemat aur naam database se fetch karte hain
// ============================================================================
$cart_items = array();
$grand_total = 0.0;
$total_savings = 0.0;

if (!empty($_SESSION['cart'])) {
    $stmt = $conn->prepare("SELECT id, name, category, fabric, price, discount_percent, image FROM products WHERE id = ? LIMIT 1");
    foreach ($_SESSION['cart'] as $cart_key => $entry) {
        $pid = isset($entry['product_id']) ? (int)$entry['product_id'] : 0;
        $size = isset($entry['size']) ? $entry['size'] : 'M';
        $qty = isset($entry['quantity']) ? max(1, (int)$entry['quantity']) : 1;

        if ($stmt && $pid > 0) {
            $stmt->bind_param('i', $pid);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                $old_price = (float)$row['price'];
                $discount = (int)$row['discount_percent'];
                $unit_price = calculate_final_price($old_price, $discount);
                $line_total = round($unit_price * $qty, 2);
                $line_savings = round(($old_price - $unit_price) * $qty, 2);

                $grand_total += $line_total;
                $total_savings += $line_savings;

                $cart_items[] = array(
                    'cart_key'   => $cart_key,
                    'product_id' => $pid,
                    'name'       => $row['name'],
                    'category'   => $row['category'],
                    'fabric'     => $row['fabric'],
                    'image'      => $row['image'],
                    'size'       => $size,
                    'quantity'   => $qty,
                    'old_price'  => $old_price,
                    'discount'   => $discount,
                    'unit_price' => $unit_price,
                    'line_total' => $line_total
                );
            } else {
                // Agar product DB mein delete ho gaya ho to session se bhi hata dein
                unset($_SESSION['cart'][$cart_key]);
            }
        }
    }
    if ($stmt) {
        $stmt->close();
    }
}

$page_title = 'Shopping Cart — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';
?>

<!-- ========================================================================
     SECTION 1: Cart Page Header
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:20px 24px;margin-bottom:24px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
    <div>
        <h1 style="margin:0 0 4px 0;color:#6B1426;font-size:28px;">Your Shopping Cart</h1>
        <p style="margin:0;color:#5A382E;font-size:14px;">
            Yahan aap quantity badal sakte hain, koi dress hata sakte hain ya Checkout par ja sakte hain.
        </p>
    </div>
    <a href="ladies.php" style="background-color:#FFFDF7;color:#6B1426;text-decoration:none;padding:9px 15px;border-radius:8px;border:1px solid #6B1426;font-weight:bold;font-size:13px;">
        &larr; Continue Shopping
    </a>
</section>

<!-- ========================================================================
     SECTION 2: Cart Items List & Grand Total Summary
     ======================================================================== -->
<?php if (count($cart_items) === 0): ?>
    <!-- Empty Cart Box -->
    <div style="background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:16px;padding:38px 20px;text-align:center;">
        <h2 style="margin:0 0 10px 0;color:#6B1426;">Aap ka Shopping Cart Khali Hai</h2>
        <p style="margin:0 0 20px 0;color:#5A382E;font-size:15px;">
            Abhi Ladies ya Men's collection se apna pasandida libaas select karein.
        </p>
        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:12px;">
            <a href="ladies.php" style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:11px 20px;border-radius:8px;font-weight:bold;border:1px solid #D4AF37;">
                Browse Ladies Dresses
            </a>
            <a href="men.php" style="background-color:#FFF6D1;color:#6B1426;text-decoration:none;padding:11px 20px;border-radius:8px;font-weight:bold;border:1px solid #6B1426;">
                Browse Men's Dresses
            </a>
        </div>
    </div>
<?php else: ?>
    <!-- Cart Update Form: Tamam items ki quantities ek click mein update hoti hain -->
    <form method="post" action="cart.php" id="cartUpdateForm">
        <input type="hidden" name="cart_action" value="update">

        <div style="display:flex;flex-wrap:wrap;gap:22px;align-items:flex-start;">
            <!-- Left Side: Cart Items Table -->
            <div style="flex:2 1 560px;min-width:260px;background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:16px;overflow-x:auto;box-sizing:border-box;">
                <table style="width:100%;border-collapse:collapse;min-width:540px;font-size:14px;">
                    <thead>
                        <tr style="background-color:#6B1426;color:#FFF6D1;text-align:left;">
                            <th style="padding:11px 10px;">Product</th>
                            <th style="padding:11px 10px;">Size</th>
                            <th style="padding:11px 10px;">Unit Price</th>
                            <th style="padding:11px 10px;">Qty</th>
                            <th style="padding:11px 10px;">Subtotal</th>
                            <th style="padding:11px 10px;">Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr style="border-bottom:1px solid #E5C87B;">
                                <td style="padding:12px 10px;">
                                    <a href="product.php?id=<?php echo $item['product_id']; ?>" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:#6B1426;font-weight:bold;">
                                        <img src="<?php echo e($item['image']); ?>" alt="<?php echo e($item['name']); ?>" style="width:52px;height:64px;object-fit:cover;object-position:top center;border-radius:8px;border:1px solid #C89B3C;">
                                        <div>
                                            <div><?php echo e($item['name']); ?></div>
                                            <div style="font-size:12px;color:#7A5A4F;font-weight:normal;"><?php echo e($item['fabric']); ?></div>
                                        </div>
                                    </a>
                                </td>
                                <td style="padding:12px 10px;">
                                    <span style="background-color:#FFF6D1;color:#6B1426;padding:4px 10px;border-radius:6px;font-weight:bold;border:1px solid #C89B3C;">
                                        <?php echo e($item['size']); ?>
                                    </span>
                                </td>
                                <td style="padding:12px 10px;font-weight:bold;color:#4E0D1B;">
                                    <?php echo format_pkr($item['unit_price']); ?>
                                </td>
                                <td style="padding:12px 10px;">
                                    <input type="number"
                                           name="quantities[<?php echo e($item['cart_key']); ?>]"
                                           value="<?php echo (int)$item['quantity']; ?>"
                                           min="1"
                                           max="20"
                                           style="width:65px;padding:7px;border:1px solid #C89B3C;border-radius:6px;background-color:#FFF9E2;font-weight:bold;color:#3B1720;">
                                </td>
                                <td style="padding:12px 10px;font-weight:bold;color:#6B1426;">
                                    <?php echo format_pkr($item['line_total']); ?>
                                </td>
                                <td style="padding:12px 10px;">
                                    <button type="button"
                                            onclick="removeCartItem('<?php echo e($item['cart_key']); ?>')"
                                            style="background-color:#FDE8E8;color:#991B1B;border:1px solid #F87171;border-radius:6px;padding:6px 10px;font-size:12px;font-weight:bold;cursor:pointer;">
                                        Remove
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Update & Clear Cart Buttons -->
                <div style="margin-top:16px;display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;">
                    <button type="submit"
                            style="background-color:#FFF6D1;color:#6B1426;border:2px solid #C89B3C;border-radius:8px;padding:10px 18px;font-weight:bold;font-size:14px;cursor:pointer;">
                        Update Quantities
                    </button>
                    <button type="button"
                            onclick="clearAllCart()"
                            style="background-color:#FFFDF7;color:#991B1B;border:1px solid #DC2626;border-radius:8px;padding:10px 16px;font-weight:bold;font-size:13px;cursor:pointer;">
                        Clear Cart
                    </button>
                </div>
            </div>

            <!-- Right Side: Order Summary Card -->
            <div style="flex:1 1 280px;min-width:240px;background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:14px;padding:20px;box-sizing:border-box;">
                <h2 style="margin:0 0 14px 0;color:#6B1426;font-size:20px;border-bottom:2px solid #E5C87B;padding-bottom:8px;">
                    Order Summary
                </h2>
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:14px;color:#4E0D1B;">
                    <span>Total Items:</span>
                    <strong><?php echo get_cart_count(); ?></strong>
                </div>
                <?php if ($total_savings > 0): ?>
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:14px;color:#065F46;">
                        <span>Your Discount Savings:</span>
                        <strong>- <?php echo format_pkr($total_savings); ?></strong>
                    </div>
                <?php endif; ?>
                <div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:14px;color:#4E0D1B;">
                    <span>Delivery Charges:</span>
                    <strong style="color:#065F46;">FREE (COD)</strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding-top:12px;border-top:2px dashed #C89B3C;margin-bottom:18px;font-size:20px;color:#6B1426;">
                    <strong>Grand Total:</strong>
                    <strong><?php echo format_pkr($grand_total); ?></strong>
                </div>

                <a href="checkout.php"
                   style="display:block;text-align:center;background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:13px 18px;border-radius:10px;font-size:15px;font-weight:bold;border:2px solid #D4AF37;">
                    Proceed to Checkout &rarr;
                </a>

                <?php
                // Cart items ka short summary text WhatsApp order ke liye tayyar karein
                $wa_cart_lines = array('Assalam o Alaikum! Mera Libaas Lane Cart Order:');
                foreach ($cart_items as $ci) {
                    $wa_cart_lines[] = '- ' . $ci['name'] . ' (Size: ' . $ci['size'] . ', Qty: ' . $ci['quantity'] . ') = ' . format_pkr($ci['line_total']);
                }
                $wa_cart_lines[] = 'Grand Total: ' . format_pkr($grand_total);
                $wa_cart_msg = implode("\n", $wa_cart_lines);
                ?>
                <div style="margin-top:14px;background-color:#ECFDF5;border:1px solid #10B981;border-radius:10px;padding:11px;font-size:12px;">
                    <strong style="color:#065F46;display:block;margin-bottom:6px;">Ya Seedha WhatsApp Par Order Karein:</strong>
                    <a href="<?php echo e(whatsapp_url(WHATSAPP_1_DIGITS, $wa_cart_msg)); ?>" target="_blank" style="display:block;background-color:#065F46;color:#FFFFFF;text-decoration:none;text-align:center;padding:8px;border-radius:7px;font-weight:bold;margin-bottom:6px;">
                        &#128241; WhatsApp: <?php echo e(WHATSAPP_1_DISPLAY); ?>
                    </a>
                    <a href="<?php echo e(whatsapp_url(WHATSAPP_2_DIGITS, $wa_cart_msg)); ?>" target="_blank" style="display:block;background-color:#047857;color:#FFFFFF;text-decoration:none;text-align:center;padding:8px;border-radius:7px;font-weight:bold;">
                        &#128241; WhatsApp: <?php echo e(WHATSAPP_2_DISPLAY); ?>
                    </a>
                </div>
            </div>
        </div>
    </form>

    <!-- Hidden form: Remove ya Clear action submit karne ke liye JS isay use karti hai -->
    <form method="post" action="cart.php" id="cartHiddenActionForm" style="display:none;">
        <input type="hidden" name="cart_action" id="hiddenCartAction" value="">
        <input type="hidden" name="item_key" id="hiddenItemKey" value="">
    </form>

    <script>
    /**
     * JavaScript Function: removeCartItem(cartKey)
     * Kaam: Ek makhsoos item ko cart se hatane ke liye hidden form submit karta hai.
     */
    function removeCartItem(cartKey) {
        document.getElementById('hiddenCartAction').value = 'remove';
        document.getElementById('hiddenItemKey').value = cartKey;
        document.getElementById('cartHiddenActionForm').submit();
    }

    /**
     * JavaScript Function: clearAllCart()
     * Kaam: Confirmation lekar poora cart khali kar deta hai.
     */
    function clearAllCart() {
        if (confirm('Kya aap waqai poora cart khali karna chahte hain?')) {
            document.getElementById('hiddenCartAction').value = 'clear';
            document.getElementById('cartHiddenActionForm').submit();
        }
    }
    </script>
<?php endif; ?>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
