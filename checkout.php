<?php
/**
 * ============================================================================
 * File Name: checkout.php
 * Ye Checkout Page hai jahan customer apna naam, phone, email, address aur city
 * darj karke Cash on Delivery (COD) order place karta hai.
 * Is mein JavaScript aur PHP dono se form validation hoti hai, server par
 * qeematein dobara calculate hoti hain, order database mein save hota hai,
 * aur PHPMailer (Gmail SMTP) se admin ko email bheji jati hai.
 * Agar email fail bhi ho jaye tab bhi order database mein zaroor save rehta hai.
 * Ye file db.php, config.php, phpmailer/, header.php, footer.php aur
 * order-success.php se connect hai.
 * ============================================================================
 */

// Database connection, config aur session load karein
require_once __DIR__ . '/db.php';

// PHPMailer ki 3 zaroori files include karein
require_once __DIR__ . '/phpmailer/src/Exception.php';
require_once __DIR__ . '/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ============================================================================
// SERVER-SIDE CART FETCH & PRICE CALCULATION
// Cart ke tamam items ki fresh qeemat hamesha database se calculate ki jati hai
// ============================================================================
$checkout_items = array();
$grand_total = 0.0;

if (!empty($_SESSION['cart'])) {
    $stmt_p = $conn->prepare("SELECT id, name, category, fabric, price, discount_percent, image FROM products WHERE id = ? LIMIT 1");
    foreach ($_SESSION['cart'] as $cart_key => $entry) {
        $pid = isset($entry['product_id']) ? (int)$entry['product_id'] : 0;
        $size = isset($entry['size']) ? trim($entry['size']) : 'M';
        $qty = isset($entry['quantity']) ? max(1, (int)$entry['quantity']) : 1;

        if ($stmt_p && $pid > 0) {
            $stmt_p->bind_param('i', $pid);
            $stmt_p->execute();
            $res_p = $stmt_p->get_result();
            if ($row = $res_p->fetch_assoc()) {
                $unit_price = calculate_final_price($row['price'], $row['discount_percent']);
                $line_total = round($unit_price * $qty, 2);
                $grand_total += $line_total;

                $checkout_items[] = array(
                    'product_id' => $pid,
                    'name'       => $row['name'],
                    'size'       => $size,
                    'quantity'   => $qty,
                    'unit_price' => $unit_price,
                    'line_total' => $line_total,
                    'image'      => $row['image']
                );
            }
        }
    }
    if ($stmt_p) {
        $stmt_p->close();
    }
}

// Form ke fields ki initial values aur error list
$errors = array();
$customer_name = '';
$phone = '';
$email = '';
$address = '';
$city = '';

// ============================================================================
// PHP POST HANDLER: Order Submit hone par Validation, DB Save aur Email Sending
// ============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : '';
    $phone         = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $email         = isset($_POST['email']) ? trim($_POST['email']) : '';
    $address       = isset($_POST['address']) ? trim($_POST['address']) : '';
    $city          = isset($_POST['city']) ? trim($_POST['city']) : '';
    $payment       = 'Cash on Delivery';

    // Step 1: PHP Server-side validation
    if (count($checkout_items) === 0) {
        $errors[] = 'Aap ka cart khali hai. Order karne ke liye pehle koi dress select karein.';
    }
    if (strlen($customer_name) < 3) {
        $errors[] = 'Barah-e-karam apna poora naam (kam az kam 3 huroof) likhein.';
    }
    if (!preg_match('/^[0-9+\-\s]{10,16}$/', $phone)) {
        $errors[] = 'Sahih phone number likhein (maslan 03001234567).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Sahih email address likhein (maslan name@gmail.com).';
    }
    if (strlen($address) < 8) {
        $errors[] = 'Mukammal ghar/delivery address likhein.';
    }
    if (strlen($city) < 2) {
        $errors[] = 'Apne shehar (City) ka naam likhein.';
    }

    // Step 2: Agar koi error na ho to Database mein Order Save karein
    if (count($errors) === 0) {
        // Unique Order Number generate karein (maslan SS-20261224-4821)
        $order_number = 'SS-' . date('Ymd') . '-' . rand(1000, 9999);
        $initial_email_status = 'Pending';

        // Transaction shuru karein taake orders aur order_items dono ek sath safe save hon
        $conn->begin_transaction();

        try {
            // SQL QUERY 1: orders table mein main order insert karein
            $stmt_order = $conn->prepare(
                "INSERT INTO orders (order_number, customer_name, phone, email, address, city, payment_method, total_amount, email_status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            if (!$stmt_order) {
                throw new Exception('Order insert query tayyar nahi ho saki.');
            }
            $stmt_order->bind_param(
                'sssssssds',
                $order_number,
                $customer_name,
                $phone,
                $email,
                $address,
                $city,
                $payment,
                $grand_total,
                $initial_email_status
            );
            if (!$stmt_order->execute()) {
                throw new Exception('Order database mein save nahi ho saka.');
            }
            $new_order_id = $stmt_order->insert_id;
            $stmt_order->close();

            // SQL QUERY 2: order_items table mein har dress ki tafseel insert karein
            $stmt_item = $conn->prepare(
                "INSERT INTO order_items (order_id, product_id, product_name, size, quantity, unit_price, line_total)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            if (!$stmt_item) {
                throw new Exception('Order items query tayyar nahi ho saki.');
            }

            foreach ($checkout_items as $item) {
                $stmt_item->bind_param(
                    'iissidd',
                    $new_order_id,
                    $item['product_id'],
                    $item['name'],
                    $item['size'],
                    $item['quantity'],
                    $item['unit_price'],
                    $item['line_total']
                );
                if (!$stmt_item->execute()) {
                    throw new Exception('Order item save karte waqt error aaya.');
                }
            }
            $stmt_item->close();

            // Database transaction commit karein — ab order 100% save ho chuka hai!
            $conn->commit();

            // Step 3: PHPMailer ke zariye Gmail SMTP par email bhejne ki koshish karein
            // Agar email fail bhi ho jaye to catch block error pakar lega aur order save rahega
            $email_status_text = 'Not Sent';

            // Pehle check karein ke config.php mein placeholder badle gaye hain ya nahi
            if (
                SMTP_USERNAME === 'your-email@gmail.com' ||
                SMTP_APP_PASSWORD === 'your-16-char-app-password' ||
                trim(SMTP_USERNAME) === '' ||
                trim(SMTP_APP_PASSWORD) === ''
            ) {
                $email_status_text = 'Skipped (Configure Gmail in config.php)';
            } else {
                $mail = new PHPMailer(true);
                try {
                    // Gmail SMTP server settings
                    $mail->isSMTP();
                    $mail->Host       = SMTP_HOST;
                    $mail->SMTPAuth   = true;
                    $mail->Username   = SMTP_USERNAME;
                    $mail->Password   = SMTP_APP_PASSWORD;
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = SMTP_PORT;
                    $mail->Timeout    = 10;

                    // Sender aur Receiver set karein
                    $mail->setFrom(SMTP_USERNAME, MAIL_FROM_NAME);
                    $mail->addAddress(ADMIN_ORDER_EMAIL);
                    $mail->addReplyTo($email, $customer_name);

                    // Email Body HTML format mein tayyar karein
                    $items_html = '';
                    foreach ($checkout_items as $ci) {
                        $items_html .= '<tr>' .
                            '<td style="padding:8px;border:1px solid #ddd;">' . e($ci['name']) . '</td>' .
                            '<td style="padding:8px;border:1px solid #ddd;">' . e($ci['size']) . '</td>' .
                            '<td style="padding:8px;border:1px solid #ddd;">' . (int)$ci['quantity'] . '</td>' .
                            '<td style="padding:8px;border:1px solid #ddd;">' . format_pkr($ci['line_total']) . '</td>' .
                            '</tr>';
                    }

                    $mail->isHTML(true);
                    $mail->Subject = 'New Order ' . $order_number . ' — SS E-Commerce (Libaas Lane)';
                    $mail->Body    = '
                        <div style="font-family:Arial,sans-serif;color:#333;max-width:650px;">
                            <h2 style="color:#6B1426;">New Order Received: ' . e($order_number) . '</h2>
                            <p><strong>Customer Name:</strong> ' . e($customer_name) . '</p>
                            <p><strong>Phone:</strong> ' . e($phone) . '</p>
                            <p><strong>Email:</strong> ' . e($email) . '</p>
                            <p><strong>City:</strong> ' . e($city) . '</p>
                            <p><strong>Address:</strong> ' . e($address) . '</p>
                            <p><strong>Payment Method:</strong> Cash on Delivery</p>
                            <table style="width:100%;border-collapse:collapse;margin-top:12px;">
                                <tr style="background:#FFF6D1;color:#6B1426;">
                                    <th style="padding:8px;border:1px solid #ddd;text-align:left;">Product</th>
                                    <th style="padding:8px;border:1px solid #ddd;text-align:left;">Size</th>
                                    <th style="padding:8px;border:1px solid #ddd;text-align:left;">Qty</th>
                                    <th style="padding:8px;border:1px solid #ddd;text-align:left;">Subtotal</th>
                                </tr>
                                ' . $items_html . '
                            </table>
                            <h3 style="color:#6B1426;">Grand Total: ' . format_pkr($grand_total) . '</h3>
                        </div>';

                    $mail->send();
                    $email_status_text = 'Sent to Admin Email';
                } catch (Exception $mailEx) {
                    // Email fail hone par bhi website crash nahi hogi
                    $email_status_text = 'Failed (Order Saved Safely)';
                }
            }

            // SQL QUERY 3: orders table mein email_status update karein
            $stmt_upd = $conn->prepare("UPDATE orders SET email_status = ? WHERE id = ?");
            if ($stmt_upd) {
                $stmt_upd->bind_param('si', $email_status_text, $new_order_id);
                $stmt_upd->execute();
                $stmt_upd->close();
            }

            // Order save hone ke baad shopping cart khali karein aur success page par bhejein
            $_SESSION['cart'] = array();
            header('Location: order-success.php?order=' . urlencode($order_number));
            exit;
        } catch (Exception $dbEx) {
            $conn->rollback();
            $errors[] = 'Order save karne mein masla aaya: ' . $dbEx->getMessage();
        }
    }
}

$page_title = 'Checkout — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';
?>

<!-- ========================================================================
     SECTION 1: Checkout Page Header
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:20px 24px;margin-bottom:24px;">
    <h1 style="margin:0 0 6px 0;color:#6B1426;font-size:28px;">Checkout (Cash on Delivery)</h1>
    <p style="margin:0;color:#5A382E;font-size:14px;">
        Apni delivery maloomat darj karein. Payment ghar par parcel wasool karte waqt (COD) ada karni hogi.
    </p>
</section>

<?php if (count($checkout_items) === 0): ?>
    <div style="background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:30px;text-align:center;">
        <h2 style="margin:0 0 10px 0;color:#6B1426;">Checkout ke liye aap ka Cart khali hai</h2>
        <p style="margin:0 0 16px 0;color:#5A382E;">Pehle kisi dress ka size select karke cart mein add karein.</p>
        <a href="index.php" style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:10px 20px;border-radius:8px;font-weight:bold;">
            Go to Home Page
        </a>
    </div>
<?php else: ?>

    <?php if (count($errors) > 0): ?>
        <div style="background-color:#FDE8E8;color:#7F1D1D;border:1px solid #DC2626;border-radius:10px;padding:14px 18px;margin-bottom:20px;">
            <strong style="display:block;margin-bottom:6px;">Meharbani farma kar darj zail ghaltiyan theek karein:</strong>
            <ul style="margin:0;padding-left:20px;">
                <?php foreach ($errors as $err): ?>
                    <li><?php echo e($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- ====================================================================
         SECTION 2: Checkout Form (Left) & Order Items Summary (Right)
         ==================================================================== -->
    <div style="display:flex;flex-wrap:wrap;gap:24px;align-items:flex-start;">

        <!-- Left Side: Delivery Details Form -->
        <div style="flex:1 1 420px;min-width:260px;background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:22px;box-sizing:border-box;">
            <h2 style="margin:0 0 16px 0;color:#6B1426;font-size:20px;border-bottom:2px solid #FFF6D1;padding-bottom:8px;">
                Customer Delivery Details
            </h2>

            <form method="post" action="checkout.php" onsubmit="return validateCheckoutForm()">
                <!-- Full Name -->
                <div style="margin-bottom:14px;">
                    <label for="customer_name" style="display:block;font-weight:bold;color:#6B1426;margin-bottom:5px;font-size:14px;">
                        Full Name *
                    </label>
                    <input type="text" id="customer_name" name="customer_name" value="<?php echo e($customer_name); ?>"
                           placeholder="e.g. Ayesha Khan / Bilal Ahmed" required
                           style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFF9E2;font-size:14px;">
                </div>

                <!-- Phone Number -->
                <div style="margin-bottom:14px;">
                    <label for="phone" style="display:block;font-weight:bold;color:#6B1426;margin-bottom:5px;font-size:14px;">
                        Mobile / Phone Number *
                    </label>
                    <input type="text" id="phone" name="phone" value="<?php echo e($phone); ?>"
                           placeholder="e.g. 03001234567" required
                           style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFF9E2;font-size:14px;">
                </div>

                <!-- Email Address -->
                <div style="margin-bottom:14px;">
                    <label for="email" style="display:block;font-weight:bold;color:#6B1426;margin-bottom:5px;font-size:14px;">
                        Email Address *
                    </label>
                    <input type="email" id="email" name="email" value="<?php echo e($email); ?>"
                           placeholder="e.g. customer@gmail.com" required
                           style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFF9E2;font-size:14px;">
                </div>

                <!-- City -->
                <div style="margin-bottom:14px;">
                    <label for="city" style="display:block;font-weight:bold;color:#6B1426;margin-bottom:5px;font-size:14px;">
                        City *
                    </label>
                    <input type="text" id="city" name="city" value="<?php echo e($city); ?>"
                           placeholder="e.g. Lahore, Karachi, Islamabad" required
                           style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFF9E2;font-size:14px;">
                </div>

                <!-- Full Address -->
                <div style="margin-bottom:16px;">
                    <label for="address" style="display:block;font-weight:bold;color:#6B1426;margin-bottom:5px;font-size:14px;">
                        Complete Delivery Address *
                    </label>
                    <textarea id="address" name="address" rows="3" required
                              placeholder="House No, Street, Sector/Mohalla, Landmark..."
                              style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFF9E2;font-size:14px;font-family:inherit;"><?php echo e($address); ?></textarea>
                </div>

                <!-- Payment Method: Cash on Delivery -->
                <div style="margin-bottom:18px;background-color:#FFF6D1;border:1px solid #D4AF37;border-radius:10px;padding:12px 14px;">
                    <label style="display:flex;align-items:center;gap:8px;font-weight:bold;color:#6B1426;font-size:14px;cursor:pointer;">
                        <input type="radio" name="payment_method" value="Cash on Delivery" checked>
                        Cash on Delivery (COD) — Pay when you receive your parcel
                    </label>
                </div>

                <p id="jsCheckoutError" style="display:none;color:#B91C1C;font-weight:bold;font-size:13px;margin-bottom:12px;"></p>

                <button type="submit"
                        style="width:100%;background-color:#6B1426;color:#FFF6D1;border:2px solid #D4AF37;border-radius:10px;padding:14px;font-size:16px;font-weight:bold;cursor:pointer;">
                    Place Order Now (<?php echo format_pkr($grand_total); ?>)
                </button>
            </form>
        </div>

        <!-- Right Side: Order Summary Box -->
        <div style="flex:1 1 300px;min-width:250px;background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:14px;padding:20px;box-sizing:border-box;">
            <h2 style="margin:0 0 14px 0;color:#6B1426;font-size:20px;border-bottom:2px solid #E5C87B;padding-bottom:8px;">
                Your Order Items
            </h2>

            <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:16px;">
                <?php foreach ($checkout_items as $ci): ?>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;background-color:#FFFDF7;padding:10px;border-radius:10px;border:1px solid #E5C87B;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <img src="<?php echo e($ci['image']); ?>" alt="<?php echo e($ci['name']); ?>" style="width:46px;height:56px;object-fit:cover;object-position:top center;border-radius:6px;border:1px solid #C89B3C;">
                            <div>
                                <div style="font-weight:bold;font-size:13px;color:#6B1426;"><?php echo e($ci['name']); ?></div>
                                <div style="font-size:12px;color:#5A382E;">
                                    Size: <strong><?php echo e($ci['size']); ?></strong> | Qty: <strong><?php echo (int)$ci['quantity']; ?></strong>
                                </div>
                            </div>
                        </div>
                        <div style="font-weight:bold;color:#6B1426;font-size:14px;white-space:nowrap;">
                            <?php echo format_pkr($ci['line_total']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="border-top:2px dashed #C89B3C;padding-top:12px;">
                <div style="display:flex;justify-content:space-between;font-size:14px;margin-bottom:6px;">
                    <span>Delivery:</span>
                    <strong style="color:#065F46;">FREE</strong>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:20px;font-weight:bold;color:#6B1426;">
                    <span>Total Payable:</span>
                    <span><?php echo format_pkr($grand_total); ?></span>
                </div>
            </div>

            <!-- WhatsApp Order Help Box -->
            <div style="margin-top:16px;background-color:#ECFDF5;border:1px solid #10B981;border-radius:10px;padding:12px;font-size:13px;">
                <strong style="color:#065F46;display:block;margin-bottom:6px;">&#128241; Order Help / WhatsApp Support:</strong>
                <a href="<?php echo e(whatsapp_url(WHATSAPP_1_DIGITS, 'Assalam o Alaikum! Mujhe Checkout / Order ke bare mein madad chahiye.')); ?>" target="_blank" style="display:block;color:#065F46;font-weight:bold;text-decoration:underline;margin-bottom:4px;">
                    WhatsApp 1: <?php echo e(WHATSAPP_1_DISPLAY); ?>
                </a>
                <a href="<?php echo e(whatsapp_url(WHATSAPP_2_DIGITS, 'Assalam o Alaikum! Mujhe Checkout / Order ke bare mein madad chahiye.')); ?>" target="_blank" style="display:block;color:#065F46;font-weight:bold;text-decoration:underline;">
                    WhatsApp 2: <?php echo e(WHATSAPP_2_DISPLAY); ?>
                </a>
            </div>
        </div>
    </div>

    <script>
    /**
     * JavaScript Function: validateCheckoutForm()
     * Kaam: Checkout submit karne se pehle customer name, phone, email, city
     * aur address ko browser par check karta hai taake khali ya ghalat data na jaye.
     */
    function validateCheckoutForm() {
        var name = document.getElementById('customer_name').value.trim();
        var phone = document.getElementById('phone').value.trim();
        var email = document.getElementById('email').value.trim();
        var city = document.getElementById('city').value.trim();
        var address = document.getElementById('address').value.trim();
        var errBox = document.getElementById('jsCheckoutError');

        var phonePattern = /^[0-9+\-\s]{10,16}$/;
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (name.length < 3) {
            errBox.textContent = 'Please enter your full name (at least 3 characters).';
            errBox.style.display = 'block';
            return false;
        }
        if (!phonePattern.test(phone)) {
            errBox.textContent = 'Please enter a valid mobile number (e.g. 03001234567).';
            errBox.style.display = 'block';
            return false;
        }
        if (!emailPattern.test(email)) {
            errBox.textContent = 'Please enter a valid email address.';
            errBox.style.display = 'block';
            return false;
        }
        if (city.length < 2) {
            errBox.textContent = 'Please enter your city name.';
            errBox.style.display = 'block';
            return false;
        }
        if (address.length < 8) {
            errBox.textContent = 'Please enter your complete street/house delivery address.';
            errBox.style.display = 'block';
            return false;
        }

        errBox.style.display = 'none';
        return true;
    }
    </script>
<?php endif; ?>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
