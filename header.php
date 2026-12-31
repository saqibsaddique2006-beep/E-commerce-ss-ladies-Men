<?php
/**
 * ============================================================================
 * File Name: header.php
 * Ye shared header file hai jo har page ke upar include hoti hai.
 * Is mein top announcement strip, animated SVG logo (SS E-Commerce / Libaas Lane),
 * navigation menu (tamam pages ke links) aur live shopping cart counter shamil hai.
 * Ye file index.php, ladies.php, men.php, product.php, price-list.php, cart.php,
 * checkout.php, order-success.php, about.php, contact.php aur report.php se connect hai.
 * ============================================================================
 */

// Agar page_title set na ho to default title set karein
if (!isset($page_title)) {
    $page_title = 'SS E-Commerce | Libaas Lane';
}

// Current file ka naam pata karein taake active menu link ko highlight kiya ja sake
$current_page = basename($_SERVER['PHP_SELF']);

// Cart mein mojood items ki tadad session se hasil karein
$cart_count = get_cart_count();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Character encoding aur mobile/laptop screen ke liye responsive viewport tag -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?></title>
</head>
<!-- Body: Off-white (#FAF7F0) background jo poori website par clean aur modern look deta hai -->
<body style="margin:0;padding:0;background-color:#FAF7F0;color:#3B1720;font-family:'Segoe UI',Arial,sans-serif;line-height:1.5;">

<!-- ========================================================================
     SECTION 1: Top Announcement Bar
     Deep maroon bar light yellow aur gold text ke sath delivery aur sale info ke liye
     ======================================================================== -->
<div style="background-color:#4E0D1B;color:#FFF6D1;text-align:center;padding:8px 14px;font-size:13px;border-bottom:2px solid #D4AF37;">
    <span>
        <strong style="color:#FDE68A;">SS E-Commerce — Libaas Lane</strong> |
        Cash on Delivery All Over Pakistan |
        WhatsApp Order:
        <a href="<?php echo e(whatsapp_url(WHATSAPP_1_DIGITS, 'Assalam o Alaikum! Mujhe SS E-Commerce (Libaas Lane) se order karna hai.')); ?>" target="_blank" style="color:#FDE68A;text-decoration:underline;font-weight:bold;"><?php echo e(WHATSAPP_1_DISPLAY); ?></a>
        &amp;
        <a href="<?php echo e(whatsapp_url(WHATSAPP_2_DIGITS, 'Assalam o Alaikum! Mujhe SS E-Commerce (Libaas Lane) se order karna hai.')); ?>" target="_blank" style="color:#FDE68A;text-decoration:underline;font-weight:bold;"><?php echo e(WHATSAPP_2_DISPLAY); ?></a> |
        <a href="price-list.php" style="color:#FFF6D1;text-decoration:underline;font-weight:bold;">Check Festive Sale</a>
    </span>
</div>

<!-- ========================================================================
     SECTION 2: Main Header & Animated Logo + Navigation Menu
     Light yellow accent strip aur off-white navbar, mobile par flex-wrap se adjust hota hai
     ======================================================================== -->
<header style="background-color:#FFFDF7;border-bottom:3px solid #C89B3C;box-shadow:0 3px 10px rgba(107,20,38,0.08);position:sticky;top:0;z-index:100;">
    <div style="max-width:1200px;margin:0 auto;padding:10px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">

        <!-- Brand Logo Link: Click karne par Home (index.php) par jata hai -->
        <a href="index.php" style="display:flex;align-items:center;gap:12px;text-decoration:none;">
            <!-- Custom Animated SVG Logo: Pure SVG <animate> aur <animateTransform> (bina kisi CSS style block ke) -->
            <svg width="56" height="56" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" style="display:block;flex-shrink:0;">
                <!-- Outer Gold Circle jo halka pulse animate karta hai -->
                <circle cx="32" cy="32" r="29" fill="#6B1426" stroke="#D4AF37" stroke-width="2.5">
                    <animate attributeName="stroke-width" values="2.5;4;2.5" dur="2.6s" repeatCount="indefinite" />
                </circle>

                <!-- Ghoomne wala Gold Diamond Frame (SVG rotate animation) -->
                <g>
                    <rect x="17" y="17" width="30" height="30" rx="4" fill="none" stroke="#FDE68A" stroke-width="1.5" stroke-dasharray="4 3" />
                    <animateTransform attributeName="transform" type="rotate" from="0 32 32" to="360 32 32" dur="14s" repeatCount="indefinite" />
                </g>

                <!-- Center Hanger / Crown Accent Gold Line -->
                <path d="M22 22 L32 15 L42 22" fill="none" stroke="#FDE68A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <animate attributeName="opacity" values="0.65;1;0.65" dur="2s" repeatCount="indefinite" />
                </path>

                <!-- Brand Initials 'SS' Light Yellow aur Gold mein -->
                <text x="32" y="38" text-anchor="middle" fill="#FFF6D1" font-family="Georgia,serif" font-size="19" font-weight="bold" letter-spacing="1">
                    SS
                    <animate attributeName="fill" values="#FFF6D1;#FDE68A;#FFF6D1" dur="3s" repeatCount="indefinite" />
                </text>

                <!-- Chota Chamakta Gold Star Dot -->
                <circle cx="48" cy="16" r="3" fill="#FDE68A">
                    <animate attributeName="r" values="2;3.6;2" dur="1.8s" repeatCount="indefinite" />
                </circle>
            </svg>

            <!-- Brand Name aur Tagline Text -->
            <div>
                <div style="font-size:21px;font-weight:bold;color:#6B1426;letter-spacing:0.5px;line-height:1.15;">
                    SS E-Commerce
                </div>
                <div style="font-size:12px;font-weight:bold;color:#B47B1E;letter-spacing:1.2px;text-transform:uppercase;">
                    Libaas Lane
                </div>
            </div>
        </a>

        <!-- Mobile Menu Toggle Button: Choti screen par menu kholne/band karne ke liye JS button -->
        <button type="button"
                onclick="toggleMobileMenu()"
                style="background-color:#FFF6D1;color:#6B1426;border:1px solid #C89B3C;border-radius:8px;padding:8px 14px;font-size:14px;font-weight:bold;cursor:pointer;display:none;"
                id="mobileMenuBtn">
            &#9776; Menu
        </button>

        <!-- Navigation Bar Links: Tamam pages ke links ek sath -->
        <nav id="mainNavLinks" style="display:flex;align-items:center;flex-wrap:wrap;gap:6px;">
            <?php
            // Navigation links ki list (Page File => Button Label)
            $nav_items = array(
                'index.php'       => 'Home',
                'ladies.php'      => 'Ladies',
                'men.php'         => 'Men',
                'sale.php'        => 'Sale',
                'price-list.php'  => 'Price List',
                'search.php'      => 'Search',
                'track-order.php' => 'Track Order',
                'size-guide.php'  => 'Size Guide',
                'about.php'       => 'About',
                'contact.php'     => 'Contact',
                'report.php'      => 'Report'
            );

            // Har link ko loop mein render karein; active page ko light yellow/maroon highlight milega
            foreach ($nav_items as $file => $label):
                $is_active = ($current_page === $file);
                $bg = $is_active ? '#6B1426' : '#FFF9E2';
                $color = $is_active ? '#FFF6D1' : '#6B1426';
                $border = $is_active ? '#6B1426' : '#E5C87B';
            ?>
                <a href="<?php echo $file; ?>"
                   style="text-decoration:none;background-color:<?php echo $bg; ?>;color:<?php echo $color; ?>;padding:7px 10px;border-radius:8px;font-size:13px;font-weight:bold;border:1px solid <?php echo $border; ?>;display:inline-block;">
                    <?php echo $label; ?>
                </a>
            <?php endforeach; ?>

            <!-- Cart Button with Live Item Counter Badge -->
            <a href="cart.php"
               style="text-decoration:none;background-color:#FFF6D1;color:#6B1426;padding:8px 14px;border-radius:8px;font-size:14px;font-weight:bold;border:2px solid #C89B3C;display:inline-flex;align-items:center;gap:6px;">
                <span>&#128722; Cart</span>
                <span style="background-color:#6B1426;color:#FFF6D1;padding:2px 8px;border-radius:12px;font-size:12px;">
                    <?php echo $cart_count; ?>
                </span>
            </a>
        </nav>
    </div>
</header>

<script>
/**
 * JavaScript Function: adjustNavbarForScreen()
 * Kaam: Screen ki width check karke mobile screens par 'Menu' button show karta hai
 * aur laptop screens par seedha poora menu dikhata hai (bina kisi CSS media query ke).
 */
function adjustNavbarForScreen() {
    var btn = document.getElementById('mobileMenuBtn');
    var nav = document.getElementById('mainNavLinks');
    if (!btn || !nav) {
        return;
    }
    if (window.innerWidth < 768) {
        btn.style.display = 'inline-block';
        if (nav.getAttribute('data-open') !== 'yes') {
            nav.style.display = 'none';
            nav.style.width = '100%';
        }
    } else {
        btn.style.display = 'none';
        nav.style.display = 'flex';
        nav.style.width = 'auto';
    }
}

/**
 * JavaScript Function: toggleMobileMenu()
 * Kaam: Mobile par Menu button dabane se navigation links ko kholta ya band karta hai.
 */
function toggleMobileMenu() {
    var nav = document.getElementById('mainNavLinks');
    if (!nav) {
        return;
    }
    if (nav.style.display === 'none') {
        nav.style.display = 'flex';
        nav.style.width = '100%';
        nav.setAttribute('data-open', 'yes');
    } else {
        nav.style.display = 'none';
        nav.setAttribute('data-open', 'no');
    }
}

// Page load aur window resize par navbar adjustment chalayein
window.addEventListener('load', adjustNavbarForScreen);
window.addEventListener('resize', adjustNavbarForScreen);
</script>

<!-- Main Page Content Wrapper: Har page ka main content is container ke andar aata hai -->
<main style="max-width:1200px;margin:0 auto;padding:22px 16px;min-height:65vh;box-sizing:border-box;">
