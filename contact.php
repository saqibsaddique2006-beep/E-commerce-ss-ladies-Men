<?php
/**
 * ============================================================================
 * File Name: contact.php
 * Ye Contact Us Page hai.
 * Is mein ek contact form mojood hai jo JavaScript aur PHP dono se validate
 * hota hai aur customer ka paigham MySQL ke 'messages' table mein save karta hai.
 * Ye file db.php, header.php aur footer.php se connect hai.
 * ============================================================================
 */

// Database connection aur session load karein
require_once __DIR__ . '/db.php';

$errors = array();
$success_msg = '';
$name = '';
$email = '';
$phone = '';
$subject = '';
$message_text = '';

// ============================================================================
// PHP POST HANDLER: Contact Form submit hone par validation aur DB Insert
// ============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name         = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email        = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone        = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $subject      = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message_text = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Server-side validation
    if (strlen($name) < 2) {
        $errors[] = 'Barah-e-karam apna naam likhein.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Sahih email address darj karein.';
    }
    if (strlen($subject) < 3) {
        $errors[] = 'Subject likhna zaroori hai.';
    }
    if (strlen($message_text) < 8) {
        $errors[] = 'Paigham kam az kam 8 huroof ka hona chahiye.';
    }

    if (count($errors) === 0) {
        // SQL QUERY: Prepared statement ke zariye messages table mein paigham save karein
        $stmt = $conn->prepare("INSERT INTO messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param('sssss', $name, $email, $phone, $subject, $message_text);
            if ($stmt->execute()) {
                $success_msg = 'Shukriya ' . e($name) . '! Aap ka paigham database mein save ho gaya hai. Hamari team jald rabta karegi.';
                // Form fields clear karein
                $name = $email = $phone = $subject = $message_text = '';
            } else {
                $errors[] = 'Message save nahi ho saka. Dobara koshish karein.';
            }
            $stmt->close();
        } else {
            $errors[] = 'Database query tayyar nahi ho saki.';
        }
    }
}

$page_title = 'Contact Us — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';
?>

<!-- ========================================================================
     SECTION 1: Contact Page Header
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:22px 24px;margin-bottom:24px;">
    <h1 style="margin:0 0 6px 0;color:#6B1426;font-size:28px;">Contact SS E-Commerce (Libaas Lane)</h1>
    <p style="margin:0;color:#5A382E;font-size:14px;">
        Kisi bhi dress ke size, fabric ya order ke bare mein sawal puchne ke liye neeche form bhar kar bhejein.
    </p>
</section>

<!-- ========================================================================
     SECTION 2: Contact Form (Left) & Store Info (Right)
     ======================================================================== -->
<div style="display:flex;flex-wrap:wrap;gap:24px;align-items:flex-start;">

    <!-- Left Side: Contact Form -->
    <div style="flex:2 1 420px;min-width:260px;background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:22px;box-sizing:border-box;">
        <h2 style="margin:0 0 14px 0;color:#6B1426;font-size:20px;border-bottom:2px solid #FFF6D1;padding-bottom:8px;">
            Send Us a Message
        </h2>

        <?php if ($success_msg !== ''): ?>
            <div style="background-color:#ECFDF5;color:#065F46;border:1px solid #10B981;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-weight:bold;font-size:14px;">
                <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>

        <?php if (count($errors) > 0): ?>
            <div style="background-color:#FDE8E8;color:#7F1D1D;border:1px solid #DC2626;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:14px;">
                <ul style="margin:0;padding-left:18px;">
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="contact.php" onsubmit="return validateContactForm()">
            <div style="margin-bottom:12px;">
                <label for="c_name" style="display:block;font-weight:bold;color:#6B1426;margin-bottom:5px;font-size:14px;">Your Name *</label>
                <input type="text" id="c_name" name="name" value="<?php echo e($name); ?>" required
                       placeholder="e.g. Sana Tariq"
                       style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFF9E2;font-size:14px;">
            </div>

            <div style="margin-bottom:12px;">
                <label for="c_email" style="display:block;font-weight:bold;color:#6B1426;margin-bottom:5px;font-size:14px;">Email Address *</label>
                <input type="email" id="c_email" name="email" value="<?php echo e($email); ?>" required
                       placeholder="e.g. sana@gmail.com"
                       style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFF9E2;font-size:14px;">
            </div>

            <div style="margin-bottom:12px;">
                <label for="c_phone" style="display:block;font-weight:bold;color:#6B1426;margin-bottom:5px;font-size:14px;">Phone (Optional)</label>
                <input type="text" id="c_phone" name="phone" value="<?php echo e($phone); ?>"
                       placeholder="e.g. 03001234567"
                       style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFF9E2;font-size:14px;">
            </div>

            <div style="margin-bottom:12px;">
                <label for="c_subject" style="display:block;font-weight:bold;color:#6B1426;margin-bottom:5px;font-size:14px;">Subject *</label>
                <input type="text" id="c_subject" name="subject" value="<?php echo e($subject); ?>" required
                       placeholder="e.g. Size inquiry for Maroon Lawn Suit"
                       style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFF9E2;font-size:14px;">
            </div>

            <div style="margin-bottom:14px;">
                <label for="c_message" style="display:block;font-weight:bold;color:#6B1426;margin-bottom:5px;font-size:14px;">Message *</label>
                <textarea id="c_message" name="message" rows="4" required
                          placeholder="Apna sawal ya paigham yahan likhein..."
                          style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #C89B3C;border-radius:8px;background-color:#FFF9E2;font-size:14px;font-family:inherit;"><?php echo e($message_text); ?></textarea>
            </div>

            <p id="jsContactError" style="display:none;color:#B91C1C;font-weight:bold;font-size:13px;margin-bottom:10px;"></p>

            <button type="submit"
                    style="background-color:#6B1426;color:#FFF6D1;border:2px solid #D4AF37;border-radius:10px;padding:12px 24px;font-size:15px;font-weight:bold;cursor:pointer;">
                Send Message
            </button>
        </form>
    </div>

    <!-- Right Side: Store Information -->
    <div style="flex:1 1 260px;min-width:230px;background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:14px;padding:20px;box-sizing:border-box;">
        <h2 style="margin:0 0 12px 0;color:#6B1426;font-size:19px;border-bottom:2px solid #E5C87B;padding-bottom:8px;">
            Store Contact Info
        </h2>
        <p style="margin:0 0 10px 0;font-size:14px;color:#4E0D1B;">
            <strong>Brand:</strong> SS E-Commerce (Libaas Lane)
        </p>
        <p style="margin:0 0 10px 0;font-size:14px;color:#4E0D1B;">
            <strong>City:</strong> Liberty Market, Gulberg III, Lahore, Pakistan
        </p>
        <p style="margin:0 0 10px 0;font-size:14px;color:#4E0D1B;">
            <strong>Timings:</strong> Monday - Saturday (10:00 AM - 9:00 PM)
        </p>
        <div style="margin:0 0 12px 0;background-color:#ECFDF5;border:1px solid #10B981;border-radius:8px;padding:10px;font-size:13px;">
            <strong style="color:#065F46;display:block;margin-bottom:5px;">&#128241; WhatsApp Order &amp; Support:</strong>
            <a href="<?php echo e(whatsapp_url(WHATSAPP_1_DIGITS, 'Assalam o Alaikum! Mujhe Libaas Lane se maloomat chahiye.')); ?>" target="_blank" style="display:block;color:#065F46;font-weight:bold;text-decoration:underline;margin-bottom:4px;">
                <?php echo e(WHATSAPP_1_DISPLAY); ?>
            </a>
            <a href="<?php echo e(whatsapp_url(WHATSAPP_2_DIGITS, 'Assalam o Alaikum! Mujhe Libaas Lane se maloomat chahiye.')); ?>" target="_blank" style="display:block;color:#065F46;font-weight:bold;text-decoration:underline;">
                <?php echo e(WHATSAPP_2_DISPLAY); ?>
            </a>
        </div>
        <p style="margin:0;font-size:13px;color:#5A382E;background-color:#FFFDF7;padding:10px;border-radius:8px;border:1px solid #E5C87B;">
            Har bheja gaya message seedha MySQL database ki <strong>messages</strong> table mein save hota hai.
        </p>
    </div>
</div>

<script>
/**
 * JavaScript Function: validateContactForm()
 * Kaam: Contact form submit hone se pehle naam, email, subject aur message check karta hai.
 */
function validateContactForm() {
    var name = document.getElementById('c_name').value.trim();
    var email = document.getElementById('c_email').value.trim();
    var subject = document.getElementById('c_subject').value.trim();
    var msg = document.getElementById('c_message').value.trim();
    var errBox = document.getElementById('jsContactError');
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (name.length < 2) {
        errBox.textContent = 'Please enter your name.';
        errBox.style.display = 'block';
        return false;
    }
    if (!emailPattern.test(email)) {
        errBox.textContent = 'Please enter a valid email address.';
        errBox.style.display = 'block';
        return false;
    }
    if (subject.length < 3) {
        errBox.textContent = 'Please enter a subject.';
        errBox.style.display = 'block';
        return false;
    }
    if (msg.length < 8) {
        errBox.textContent = 'Message must be at least 8 characters long.';
        errBox.style.display = 'block';
        return false;
    }

    errBox.style.display = 'none';
    return true;
}
</script>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
