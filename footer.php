<?php
/**
 * ============================================================================
 * File Name: footer.php
 * Ye shared footer file hai jo har page ke end mein include hoti hai.
 * Is mein brand ka taruf (SS E-Commerce / Libaas Lane), quick navigation links,
 * customer support details aur project report page ka link mojood hai.
 * Ye file tamam website pages se connect hoti hai.
 * ============================================================================
 */
?>
</main>

<!-- ========================================================================
     SECTION: Website Footer
     Deep maroon background (#4E0D1B) gold border aur light yellow / off-white text ke sath
     ======================================================================== -->
<footer style="background-color:#4E0D1B;color:#FAF7F0;border-top:4px solid #D4AF37;margin-top:40px;padding:34px 18px 20px 18px;">
    <!-- Footer Columns Wrapper: Flex-wrap ke zariye mobile aur laptop par responsive -->
    <div style="max-width:1200px;margin:0 auto;display:flex;flex-wrap:wrap;gap:26px;justify-content:space-between;">

        <!-- Column 1: Brand Identity & Animated Mini Emblem -->
        <div style="flex:1 1 260px;min-width:220px;">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                <!-- Chota Animated SVG Emblem Footer ke liye -->
                <svg width="38" height="38" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" style="display:block;flex-shrink:0;">
                    <circle cx="32" cy="32" r="28" fill="#6B1426" stroke="#FDE68A" stroke-width="2.5" />
                    <text x="32" y="39" text-anchor="middle" fill="#FFF6D1" font-family="Georgia,serif" font-size="20" font-weight="bold">
                        SS
                        <animate attributeName="opacity" values="0.75;1;0.75" dur="2.5s" repeatCount="indefinite" />
                    </text>
                </svg>
                <div>
                    <h3 style="margin:0;color:#FDE68A;font-size:18px;">SS E-Commerce</h3>
                    <span style="font-size:12px;color:#FFF6D1;letter-spacing:1px;">LIBAAS LANE</span>
                </div>
            </div>
            <p style="margin:0;font-size:14px;color:#F5EAD8;line-height:1.6;">
                Women's (Girls') aur Men's (Boys') ke liye behtareen Pakistani festive, formal aur casual kapre.
                Quality fabric, munasib qeemat aur poore Pakistan mein Cash on Delivery.
            </p>
        </div>

        <!-- Column 2: Quick Shopping Links -->
        <div style="flex:1 1 180px;min-width:170px;">
            <h4 style="margin:0 0 12px 0;color:#FDE68A;font-size:16px;border-bottom:1px solid #8C2D42;padding-bottom:6px;">
                Shop Categories
            </h4>
            <div style="display:flex;flex-direction:column;gap:7px;font-size:14px;">
                <a href="index.php" style="color:#FFF6D1;text-decoration:none;">&#8250; Home</a>
                <a href="ladies.php" style="color:#FFF6D1;text-decoration:none;">&#8250; Ladies Collection</a>
                <a href="men.php" style="color:#FFF6D1;text-decoration:none;">&#8250; Men's Collection</a>
                <a href="sale.php" style="color:#FDE68A;text-decoration:none;font-weight:bold;">&#8250; Festive Sale</a>
                <a href="price-list.php" style="color:#FFF6D1;text-decoration:none;">&#8250; Full Price List</a>
                <a href="search.php" style="color:#FFF6D1;text-decoration:none;">&#8250; Search Dresses</a>
                <a href="cart.php" style="color:#FFF6D1;text-decoration:none;">&#8250; Shopping Cart</a>
            </div>
        </div>

        <!-- Column 3: Information & Project Report -->
        <div style="flex:1 1 180px;min-width:170px;">
            <h4 style="margin:0 0 12px 0;color:#FDE68A;font-size:16px;border-bottom:1px solid #8C2D42;padding-bottom:6px;">
                Information
            </h4>
            <div style="display:flex;flex-direction:column;gap:7px;font-size:14px;">
                <a href="track-order.php" style="color:#FFF6D1;text-decoration:none;">&#8250; Track Your Order</a>
                <a href="size-guide.php" style="color:#FFF6D1;text-decoration:none;">&#8250; Size Guide &amp; Care</a>
                <a href="about.php" style="color:#FFF6D1;text-decoration:none;">&#8250; About Brand</a>
                <a href="contact.php" style="color:#FFF6D1;text-decoration:none;">&#8250; Contact Us</a>
                <a href="checkout.php" style="color:#FFF6D1;text-decoration:none;">&#8250; Checkout (COD)</a>
                <a href="report.php" style="color:#FDE68A;text-decoration:none;font-weight:bold;">&#8250; Project Report</a>
            </div>
        </div>

        <!-- Column 4: Store Contact Summary -->
        <div style="flex:1 1 220px;min-width:200px;">
            <h4 style="margin:0 0 12px 0;color:#FDE68A;font-size:16px;border-bottom:1px solid #8C2D42;padding-bottom:6px;">
                Customer Support
            </h4>
            <p style="margin:0 0 6px 0;font-size:14px;color:#FFF6D1;">
                <strong>Payment:</strong> Cash on Delivery (COD)
            </p>
            <p style="margin:0 0 6px 0;font-size:14px;color:#FFF6D1;">
                <strong>Delivery:</strong> 3 - 5 Working Days
            </p>
            <p style="margin:0 0 8px 0;font-size:14px;color:#FFF6D1;">
                <strong>Location:</strong> Lahore, Pakistan
            </p>
            <div style="background-color:#6B1426;border:1px solid #D4AF37;border-radius:8px;padding:8px 10px;font-size:13px;">
                <strong style="color:#FDE68A;display:block;margin-bottom:4px;">WhatsApp Order &amp; Support:</strong>
                <a href="<?php echo e(whatsapp_url(WHATSAPP_1_DIGITS, 'Assalam o Alaikum! Mujhe Libaas Lane se dress order karni hai.')); ?>" target="_blank" style="color:#FFF6D1;text-decoration:underline;display:block;margin-bottom:3px;font-weight:bold;">
                    &#128241; <?php echo e(WHATSAPP_1_DISPLAY); ?>
                </a>
                <a href="<?php echo e(whatsapp_url(WHATSAPP_2_DIGITS, 'Assalam o Alaikum! Mujhe Libaas Lane se dress order karni hai.')); ?>" target="_blank" style="color:#FFF6D1;text-decoration:underline;display:block;font-weight:bold;">
                    &#128241; <?php echo e(WHATSAPP_2_DISPLAY); ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Bottom Copyright Strip -->
    <div style="max-width:1200px;margin:24px auto 0 auto;padding-top:14px;border-top:1px solid #7A2337;text-align:center;font-size:13px;color:#FDE68A;">
        &copy; <?php echo date('Y'); ?> SS E-Commerce (Libaas Lane) — Student E-Commerce Project built with PHP, MySQL, HTML, Inline CSS &amp; JavaScript.
    </div>
</footer>
</body>
</html>
