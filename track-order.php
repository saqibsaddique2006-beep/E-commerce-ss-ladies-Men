<?php
/**
 * ============================================================================
 * File Name: track-order.php
 * Ye Order Tracking Page hai.
 * Customer apna Order Number (maslan SS-20261224-1234) aur Phone Number darj
 * karke MySQL database se apne order ki mukammal tafseel aur items check kar sakta hai.
 * Ye file db.php, header.php, footer.php aur checkout.php se connect hai.
 * ============================================================================
 */

// Database connection aur header helpers load karein
require_once __DIR__ . '/db.php';

$order_number_input = isset($_GET['order_number']) ? trim($_GET['order_number']) : '';
$phone_input = isset($_GET['phone']) ? trim($_GET['phone']) : '';

$tracked_order = null;
$tracked_items = array();
$track_error = '';

// ============================================================================
// SQL QUERY: Order Number aur Phone Number match karke order details fetch karein
// ============================================================================
if ($order_number_input !== '' || $phone_input !== '') {
    if ($order_number_input === '' || $phone_input === '') {
        $track_error = 'Order track karne ke liye Order Number aur Phone Number dono likhna zaroori hai.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM orders WHERE order_number = ? AND phone = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('ss', $order_number_input, $phone_input);
            $stmt->execute();
            $res = $stmt->get_result();
            $tracked_order = $res->fetch_assoc();
            $stmt->close();
        }

        if ($tracked_order) {
            $oid = (int)$tracked_order['id'];
            $stmt_items = $conn->prepare("SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC");
            if ($stmt_items) {
                $stmt_items->bind_param('i', $oid);
                $stmt_items->execute();
                $res_items = $stmt_items->get_result();
                while ($row = $res_items->fetch_assoc()) {
                    $tracked_items[] = $row;
                }
                $stmt_items->close();
            }
        } else {
            $track_error = 'Is Order Number aur Phone Number ke sath koi order nahi mila. Apni maloomat dobara check karein.';
        }
    }
}

$page_title = 'Track Order — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';
?>

<!-- ========================================================================
     SECTION 1: Track Order Form Box
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:24px;margin-bottom:26px;">
    <h1 style="margin:0 0 6px 0;color:#6B1426;font-size:28px;">Track Your Order</h1>
    <p style="margin:0 0 18px 0;color:#5A382E;font-size:14px;">
        Checkout ke baad mila hua apna <strong>Order Number</strong> aur <strong>Phone Number</strong> likh kar order ki live details dekhein.
    </p>

    <form method="get" action="track-order.php" onsubmit="return validateTrackForm()" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
        <div style="flex:1 1 220px;min-width:190px;">
            <label for="t_order" style="display:block;font-weight:bold;color:#6B1426;font-size:13px;margin-bottom:4px;">Order Number *</label>
            <input type="text" id="t_order" name="order_number" value="<?php echo e($order_number_input); ?>"
                   placeholder="e.g. SS-20261224-4821" required
                   style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFFDF7;font-size:14px;">
        </div>

        <div style="flex:1 1 220px;min-width:190px;">
            <label for="t_phone" style="display:block;font-weight:bold;color:#6B1426;font-size:13px;margin-bottom:4px;">Phone Number *</label>
            <input type="text" id="t_phone" name="phone" value="<?php echo e($phone_input); ?>"
                   placeholder="e.g. 03001234567" required
                   style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFFDF7;font-size:14px;">
        </div>

        <button type="submit" style="background-color:#6B1426;color:#FFF6D1;border:2px solid #D4AF37;border-radius:8px;padding:10px 22px;font-weight:bold;font-size:14px;cursor:pointer;">
            Check Order Status
        </button>
    </form>
</section>

<!-- ========================================================================
     SECTION 2: Tracked Order Details Result
     ======================================================================== -->
<?php if ($track_error !== ''): ?>
    <div style="background-color:#FDE8E8;color:#7F1D1D;border:1px solid #DC2626;border-radius:12px;padding:16px 20px;font-weight:bold;font-size:14px;">
        <?php echo e($track_error); ?>
    </div>
<?php elseif ($tracked_order): ?>
    <section style="background-color:#FFFDF7;border:2px solid #D4AF37;border-radius:16px;padding:22px;">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;border-bottom:2px solid #FFF6D1;padding-bottom:12px;margin-bottom:16px;">
            <div>
                <h2 style="margin:0;color:#6B1426;font-size:22px;">Order: <?php echo e($tracked_order['order_number']); ?></h2>
                <span style="font-size:13px;color:#5A382E;">Placed on: <?php echo e($tracked_order['created_at']); ?></span>
            </div>
            <span style="background-color:#ECFDF5;color:#065F46;border:1px solid #10B981;padding:6px 14px;border-radius:20px;font-weight:bold;font-size:13px;">
                Confirmed (Processing for COD Delivery)
            </span>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:18px;margin-bottom:18px;font-size:14px;color:#3B1720;">
            <div><strong>Customer:</strong> <?php echo e($tracked_order['customer_name']); ?></div>
            <div><strong>City:</strong> <?php echo e($tracked_order['city']); ?></div>
            <div><strong>Address:</strong> <?php echo e($tracked_order['address']); ?></div>
            <div><strong>Payment:</strong> <?php echo e($tracked_order['payment_method']); ?></div>
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;min-width:440px;font-size:14px;">
                <thead>
                    <tr style="background-color:#6B1426;color:#FFF6D1;text-align:left;">
                        <th style="padding:10px;">Dress Name</th>
                        <th style="padding:10px;">Size</th>
                        <th style="padding:10px;">Qty</th>
                        <th style="padding:10px;">Unit Price</th>
                        <th style="padding:10px;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tracked_items as $ti): ?>
                        <tr style="border-bottom:1px solid #E5C87B;">
                            <td style="padding:10px;font-weight:bold;"><?php echo e($ti['product_name']); ?></td>
                            <td style="padding:10px;"><?php echo e($ti['size']); ?></td>
                            <td style="padding:10px;"><?php echo (int)$ti['quantity']; ?></td>
                            <td style="padding:10px;"><?php echo format_pkr($ti['unit_price']); ?></td>
                            <td style="padding:10px;font-weight:bold;color:#6B1426;"><?php echo format_pkr($ti['line_total']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top:14px;text-align:right;font-size:19px;font-weight:bold;color:#6B1426;">
            Total Amount: <?php echo format_pkr($tracked_order['total_amount']); ?>
        </div>
        <div style="margin-top:14px;background-color:#ECFDF5;border:1px solid #10B981;border-radius:10px;padding:12px;font-size:13px;">
            <strong style="color:#065F46;">Order Update ke liye WhatsApp Support:</strong>
            <a href="<?php echo e(whatsapp_url(WHATSAPP_1_DIGITS, 'Assalam o Alaikum! Mujhe apne order ' . $tracked_order['order_number'] . ' ki update chahiye.')); ?>" target="_blank" style="color:#065F46;font-weight:bold;text-decoration:underline;margin-left:8px;">
                <?php echo e(WHATSAPP_1_DISPLAY); ?>
            </a>
            &nbsp;|&nbsp;
            <a href="<?php echo e(whatsapp_url(WHATSAPP_2_DIGITS, 'Assalam o Alaikum! Mujhe apne order ' . $tracked_order['order_number'] . ' ki update chahiye.')); ?>" target="_blank" style="color:#065F46;font-weight:bold;text-decoration:underline;">
                <?php echo e(WHATSAPP_2_DISPLAY); ?>
            </a>
        </div>
    </section>
<?php endif; ?>

<script>
/**
 * JavaScript Function: validateTrackForm()
 * Kaam: Check karta hai ke Order Number aur Phone Number khali na hon.
 */
function validateTrackForm() {
    var o = document.getElementById('t_order').value.trim();
    var p = document.getElementById('t_phone').value.trim();
    if (o.length < 5 || p.length < 7) {
        alert('Barah-e-karam sahih Order Number aur Phone Number likhein.');
        return false;
    }
    return true;
}
</script>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
