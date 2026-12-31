<?php
/**
 * ============================================================================
 * File Name: order-success.php
 * Ye Order Confirmation Page hai jo checkout.php ke baad khulta hai.
 * Is mein URL ke zariye order number (?order=SS-...) liya jata hai aur
 * database ke 'orders' aur 'order_items' tables se mukammal order details
 * dikhai jati hain.
 * Ye file db.php, header.php, footer.php aur index.php se connect hai.
 * ============================================================================
 */

// Database connection load karein
require_once __DIR__ . '/db.php';

// URL se order number hasil karein
$order_number = isset($_GET['order']) ? trim($_GET['order']) : '';

// ============================================================================
// SQL QUERY 1: Order ki main details orders table se fetch karein
// ============================================================================
$order = null;
if ($order_number !== '') {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_number = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('s', $order_number);
        $stmt->execute();
        $res = $stmt->get_result();
        $order = $res->fetch_assoc();
        $stmt->close();
    }
}

// ============================================================================
// SQL QUERY 2: Order ke andar shamil tamam kapron ki list order_items se fetch karein
// ============================================================================
$order_items = array();
if ($order) {
    $oid = (int)$order['id'];
    $stmt_items = $conn->prepare("SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC");
    if ($stmt_items) {
        $stmt_items->bind_param('i', $oid);
        $stmt_items->execute();
        $res_items = $stmt_items->get_result();
        while ($row = $res_items->fetch_assoc()) {
            $order_items[] = $row;
        }
        $stmt_items->close();
    }
}

$page_title = 'Order Confirmed — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';
?>

<?php if (!$order): ?>
    <div style="background-color:#FFF6D1;border:2px solid #6B1426;border-radius:14px;padding:30px;text-align:center;max-width:600px;margin:20px auto;">
        <h2 style="margin:0 0 10px 0;color:#6B1426;">Order Record Nahi Mila</h2>
        <p style="margin:0 0 16px 0;color:#5A382E;">Order number ghalat hai ya abhi koi order place nahi hua.</p>
        <a href="index.php" style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:10px 20px;border-radius:8px;font-weight:bold;">
            Return to Home
        </a>
    </div>
<?php else: ?>
    <!-- ====================================================================
         SECTION 1: Order Confirmation Success Banner
         ==================================================================== -->
    <section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:28px 22px;text-align:center;margin-bottom:24px;">
        <div style="display:inline-block;background-color:#065F46;color:#FFFFFF;padding:6px 16px;border-radius:20px;font-size:13px;font-weight:bold;margin-bottom:10px;">
            &#10004; ORDER SUCCESSFULLY PLACED
        </div>
        <h1 style="margin:0 0 8px 0;color:#6B1426;font-size:30px;">Shukriya, <?php echo e($order['customer_name']); ?>!</h1>
        <p style="margin:0 0 12px 0;color:#4E0D1B;font-size:16px;">
            Aap ka order kamyabi se database mein save ho gaya hai.
        </p>
        <div style="display:inline-block;background-color:#FFFDF7;border:2px dashed #6B1426;border-radius:10px;padding:10px 22px;font-size:18px;color:#6B1426;font-weight:bold;">
            Order Number: <?php echo e($order['order_number']); ?>
        </div>
    </section>

    <!-- ====================================================================
         SECTION 2: Customer Details & Ordered Items Receipt
         ==================================================================== -->
    <div style="display:flex;flex-wrap:wrap;gap:22px;">
        <!-- Customer Information Card -->
        <div style="flex:1 1 300px;min-width:250px;background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:20px;box-sizing:border-box;">
            <h2 style="margin:0 0 14px 0;color:#6B1426;font-size:19px;border-bottom:2px solid #FFF6D1;padding-bottom:8px;">
                Customer &amp; Delivery Info
            </h2>
            <p style="margin:0 0 8px 0;font-size:14px;"><strong>Name:</strong> <?php echo e($order['customer_name']); ?></p>
            <p style="margin:0 0 8px 0;font-size:14px;"><strong>Phone:</strong> <?php echo e($order['phone']); ?></p>
            <p style="margin:0 0 8px 0;font-size:14px;"><strong>Email:</strong> <?php echo e($order['email']); ?></p>
            <p style="margin:0 0 8px 0;font-size:14px;"><strong>City:</strong> <?php echo e($order['city']); ?></p>
            <p style="margin:0 0 8px 0;font-size:14px;"><strong>Address:</strong> <?php echo e($order['address']); ?></p>
            <p style="margin:0 0 8px 0;font-size:14px;"><strong>Payment:</strong> <?php echo e($order['payment_method']); ?></p>
            <p style="margin:0 0 8px 0;font-size:14px;"><strong>Order Date:</strong> <?php echo e($order['created_at']); ?></p>
            <p style="margin:0;font-size:13px;background-color:#FFF9E2;padding:8px 10px;border-radius:8px;border:1px solid #E5C87B;">
                <strong>Admin Email Status:</strong> <?php echo e($order['email_status']); ?>
            </p>
        </div>

        <!-- Ordered Items Table Card -->
        <div style="flex:2 1 460px;min-width:260px;background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:20px;overflow-x:auto;box-sizing:border-box;">
            <h2 style="margin:0 0 14px 0;color:#6B1426;font-size:19px;border-bottom:2px solid #FFF6D1;padding-bottom:8px;">
                Ordered Dresses
            </h2>
            <table style="width:100%;border-collapse:collapse;font-size:14px;min-width:440px;">
                <thead>
                    <tr style="background-color:#6B1426;color:#FFF6D1;text-align:left;">
                        <th style="padding:10px;">Dress Name</th>
                        <th style="padding:10px;">Size</th>
                        <th style="padding:10px;">Unit Price</th>
                        <th style="padding:10px;">Qty</th>
                        <th style="padding:10px;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $oi): ?>
                        <tr style="border-bottom:1px solid #E5C87B;">
                            <td style="padding:10px;font-weight:bold;color:#4E0D1B;"><?php echo e($oi['product_name']); ?></td>
                            <td style="padding:10px;"><?php echo e($oi['size']); ?></td>
                            <td style="padding:10px;"><?php echo format_pkr($oi['unit_price']); ?></td>
                            <td style="padding:10px;"><?php echo (int)$oi['quantity']; ?></td>
                            <td style="padding:10px;font-weight:bold;color:#6B1426;"><?php echo format_pkr($oi['line_total']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="margin-top:16px;text-align:right;font-size:20px;font-weight:bold;color:#6B1426;">
                Grand Total (COD): <?php echo format_pkr($order['total_amount']); ?>
            </div>

            <?php
            // Customer apne confirm order ki receipt ek click mein WhatsApp par bhej sake
            $wa_order_msg = "Assalam o Alaikum! Maine abhi SS E-Commerce (Libaas Lane) par order place kiya hai:\n" .
                            "Order No: " . $order['order_number'] . "\n" .
                            "Name: " . $order['customer_name'] . "\n" .
                            "Phone: " . $order['phone'] . "\n" .
                            "City: " . $order['city'] . "\n" .
                            "Total (COD): " . format_pkr($order['total_amount']);
            ?>
            <div style="margin-top:18px;background-color:#ECFDF5;border:1px solid #10B981;border-radius:10px;padding:14px;">
                <strong style="color:#065F46;display:block;margin-bottom:8px;font-size:14px;">
                    &#128241; Apna Order Number WhatsApp par Bhejein (Fast Confirmation ke liye):
                </strong>
                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                    <a href="<?php echo e(whatsapp_url(WHATSAPP_1_DIGITS, $wa_order_msg)); ?>" target="_blank" style="background-color:#065F46;color:#FFFFFF;text-decoration:none;padding:9px 14px;border-radius:8px;font-weight:bold;font-size:13px;">
                        Send on WhatsApp: <?php echo e(WHATSAPP_1_DISPLAY); ?>
                    </a>
                    <a href="<?php echo e(whatsapp_url(WHATSAPP_2_DIGITS, $wa_order_msg)); ?>" target="_blank" style="background-color:#047857;color:#FFFFFF;text-decoration:none;padding:9px 14px;border-radius:8px;font-weight:bold;font-size:13px;">
                        Send on WhatsApp: <?php echo e(WHATSAPP_2_DISPLAY); ?>
                    </a>
                </div>
            </div>

            <div style="margin-top:20px;display:flex;flex-wrap:wrap;gap:10px;justify-content:flex-end;">
                <a href="index.php" style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;border:1px solid #D4AF37;">
                    Continue Shopping
                </a>
                <a href="price-list.php" style="background-color:#FFF6D1;color:#6B1426;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;border:1px solid #6B1426;">
                    View Price List
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
