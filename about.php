<?php
/**
 * ============================================================================
 * File Name: about.php
 * Ye About Brand Page hai jo SS E-Commerce (Libaas Lane) brand ki kahani,
 * mission, fabric quality aur student project ke maqsad ke bare mein batata hai.
 * Ye file db.php, header.php, footer.php, ladies.php, men.php aur contact.php
 * se connect hai.
 * ============================================================================
 */

// Database connection aur header load karein
require_once __DIR__ . '/db.php';
$page_title = 'About Us — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';
?>

<!-- ========================================================================
     SECTION 1: About Brand Hero Box
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:28px 24px;margin-bottom:26px;">
    <span style="display:inline-block;background-color:#6B1426;color:#FFF6D1;padding:4px 12px;border-radius:14px;font-size:11px;font-weight:bold;margin-bottom:8px;">
        OUR STORY
    </span>
    <h1 style="margin:0 0 10px 0;color:#6B1426;font-size:30px;">About SS E-Commerce — Libaas Lane</h1>
    <p style="margin:0;color:#4E0D1B;font-size:15px;line-height:1.7;max-width:850px;">
        <strong>SS E-Commerce (Libaas Lane)</strong> ek modern Pakistani clothing store hai jo khawateen (Ladies/Girls) aur mardon (Men/Boys) ke liye
        behtareen quality ke traditional aur festive kapre pesh karta hai. Hamara maqsad saaf aur suthri stitching, pure kapra (Swiss Lawn, Chiffon,
        Boski, Egyptian Cotton, Velvet) aur munasib qeematein poore Pakistan ke ghar ghar tak pohanchana hai.
    </p>
</section>

<!-- ========================================================================
     SECTION 2: Brand Pillars (3 Highlight Cards)
     ======================================================================== -->
<section style="display:flex;flex-wrap:wrap;gap:20px;margin-bottom:28px;">
    <div style="flex:1 1 260px;min-width:220px;background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:20px;box-sizing:border-box;">
        <h3 style="margin:0 0 8px 0;color:#6B1426;font-size:18px;">1. Premium Fabrics</h3>
        <p style="margin:0;color:#5A382E;font-size:14px;line-height:1.6;">
            Garmi ke liye thandi Swiss Lawn aur Linen, sardi ke liye Silk Velvet aur Karandi, aur shadiyon ke liye Pure Chiffon aur Jamawar Sherwani.
        </p>
    </div>
    <div style="flex:1 1 260px;min-width:220px;background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:20px;box-sizing:border-box;">
        <h3 style="margin:0 0 8px 0;color:#6B1426;font-size:18px;">2. Honest Pricing &amp; Sale</h3>
        <p style="margin:0;color:#5A382E;font-size:14px;line-height:1.6;">
            Har dress ki asal qeemat aur discount wazeh taur par dikhayi jati hai. Price List page par aap tamam products ki qeematein compare kar sakte hain.
        </p>
    </div>
    <div style="flex:1 1 260px;min-width:220px;background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:20px;box-sizing:border-box;">
        <h3 style="margin:0 0 8px 0;color:#6B1426;font-size:18px;">3. Cash on Delivery (COD)</h3>
        <p style="margin:0;color:#5A382E;font-size:14px;line-height:1.6;">
            Online card ki zaroorat nahi! Aap apna order book karein aur jab parcel aap ke darwaze par pohanche tab paise ada karein.
        </p>
    </div>
</section>

<!-- ========================================================================
     SECTION 3: Call to Action Buttons
     ======================================================================== -->
<section style="background-color:#FFF9E2;border:2px solid #D4AF37;border-radius:14px;padding:22px;text-align:center;">
    <h2 style="margin:0 0 10px 0;color:#6B1426;font-size:22px;">Ready to Explore Our Collection?</h2>
    <p style="margin:0 0 16px 0;color:#5A382E;font-size:14px;">
        Hamare naye Ladies aur Men's designs dekhein ya kisi sawal ke liye Contact page par rabta karein.
    </p>
    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:12px;">
        <a href="ladies.php" style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;border:1px solid #D4AF37;">Ladies Dresses</a>
        <a href="men.php" style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;border:1px solid #D4AF37;">Men's Dresses</a>
        <a href="contact.php" style="background-color:#FFFDF7;color:#6B1426;text-decoration:none;padding:10px 18px;border-radius:8px;font-weight:bold;border:1px solid #6B1426;">Contact Us</a>
    </div>
</section>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
