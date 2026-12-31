<?php
/**
 * ============================================================================
 * File Name: index.php
 * Ye website ka Home Page hai.
 * Is mein sab se upar 5 badi shopping images ka Left/Right slider hai,
 * aur us ke neeche hero banner, Categories section (Ladies & Men), Featured Products
 * (database se load hote hain), aur Festive Sale Products shamil hain.
 * Ye file db.php, header.php aur footer.php se connect hoti hai aur har product card
 * product.php?id=... par link karta hai.
 * ============================================================================
 */

// Database connection aur helper functions load karein
require_once __DIR__ . '/db.php';

// Page ka title set karein
$page_title = 'SS E-Commerce | Libaas Lane — Home';

// Shared header (logo, navbar, cart counter) include karein
require_once __DIR__ . '/header.php';

// ============================================================================
// SQL QUERY 1: Featured Products (is_featured = 1) database se fetch karna
// Prepared statement use kar rahe hain taake query clean aur safe rahe
// ============================================================================
$featured_products = array();
$stmt_featured = $conn->prepare("SELECT * FROM products WHERE is_featured = 1 ORDER BY id ASC LIMIT 8");
if ($stmt_featured) {
    $stmt_featured->execute();
    $res_featured = $stmt_featured->get_result();
    while ($row = $res_featured->fetch_assoc()) {
        $featured_products[] = $row;
    }
    $stmt_featured->close();
}

// ============================================================================
// SQL QUERY 2: Sale Products (is_sale = 1 aur discount_percent > 0) fetch karna
// ============================================================================
$sale_products = array();
$stmt_sale = $conn->prepare("SELECT * FROM products WHERE is_sale = 1 AND discount_percent > 0 ORDER BY discount_percent DESC, id ASC LIMIT 8");
if ($stmt_sale) {
    $stmt_sale->execute();
    $res_sale = $stmt_sale->get_result();
    while ($row = $res_sale->fetch_assoc()) {
        $sale_products[] = $row;
    }
    $stmt_sale->close();
}
?>

<!-- ========================================================================
     SECTION 0: Front Shopping Image Slider (5 Badi Shopping Images — Left / Right)
     Ye slider page ke bilkul shuru mein 5 badi shopping tasveerein left/right slide karta hai.
     Is mein sirf simple HTML, inline CSS aur basic JavaScript istemal hui hai.
     ======================================================================== -->
<section style="position:relative;width:100%;overflow:hidden;border:2px solid #D4AF37;border-radius:18px;background-color:#FFF6D1;margin-bottom:28px;box-shadow:0 6px 20px rgba(107,20,38,0.12);box-sizing:border-box;">

    <!-- Slider Track: 5 slides ke liye width 500% aur har slide 20% hai, margin-left se left/right slide hota hai -->
    <div id="bannerTrack" style="display:flex;width:500%;margin-left:0%;transition:margin-left 0.45s ease;">

        <!-- Slide 1: Ladies New Collection Banner -->
        <div style="width:20%;position:relative;flex-shrink:0;">
            <!-- Bari Shopping Image 1 -->
            <img src="images/banner-1.png" alt="SS E-Commerce Ladies Collection" style="width:100%;height:410px;object-fit:cover;object-position:center 20%;display:block;">
            <!-- Image ke neeche maroon aur gold caption patti -->
            <div style="position:absolute;bottom:0;left:0;right:0;background-color:rgba(78,13,27,0.82);color:#FFF6D1;padding:14px 20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;border-top:2px solid #D4AF37;">
                <div>
                    <div style="font-size:12px;color:#FDE68A;font-weight:bold;letter-spacing:1px;">SS E-Commerce — LIBAAS LANE</div>
                    <div style="font-size:20px;font-weight:bold;">Ladies Festive &amp; Embroidered Collection</div>
                </div>
                <a href="ladies.php" style="background-color:#FDE68A;color:#4E0D1B;text-decoration:none;padding:9px 18px;border-radius:8px;font-weight:bold;font-size:13px;border:1px solid #D4AF37;">
                    Shop Ladies &rarr;
                </a>
            </div>
        </div>

        <!-- Slide 2: Men's Collection Banner -->
        <div style="width:20%;position:relative;flex-shrink:0;">
            <!-- Bari Shopping Image 2 -->
            <img src="images/banner-2.png" alt="SS E-Commerce Men Collection" style="width:100%;height:410px;object-fit:cover;object-position:center 20%;display:block;">
            <div style="position:absolute;bottom:0;left:0;right:0;background-color:rgba(78,13,27,0.82);color:#FFF6D1;padding:14px 20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;border-top:2px solid #D4AF37;">
                <div>
                    <div style="font-size:12px;color:#FDE68A;font-weight:bold;letter-spacing:1px;">CLASSIC MENSWEAR</div>
                    <div style="font-size:20px;font-weight:bold;">Men's Prince Coat, Sherwani &amp; Kurta</div>
                </div>
                <a href="men.php" style="background-color:#FDE68A;color:#4E0D1B;text-decoration:none;padding:9px 18px;border-radius:8px;font-weight:bold;font-size:13px;border:1px solid #D4AF37;">
                    Shop Men &rarr;
                </a>
            </div>
        </div>

        <!-- Slide 3: Festive & Wedding Zari Wear Banner -->
        <div style="width:20%;position:relative;flex-shrink:0;">
            <!-- Bari Shopping Image 3 -->
            <img src="images/banner-3.png" alt="Festive Zari & Wedding Wear" style="width:100%;height:410px;object-fit:cover;object-position:center 15%;display:block;">
            <div style="position:absolute;bottom:0;left:0;right:0;background-color:rgba(78,13,27,0.82);color:#FFF6D1;padding:14px 20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;border-top:2px solid #D4AF37;">
                <div>
                    <div style="font-size:12px;color:#FDE68A;font-weight:bold;letter-spacing:1px;">SHADI &amp; EID SPECIAL</div>
                    <div style="font-size:20px;font-weight:bold;">Royal Bridal &amp; Groom Festive Wear</div>
                </div>
                <a href="sale.php" style="background-color:#FDE68A;color:#4E0D1B;text-decoration:none;padding:9px 18px;border-radius:8px;font-weight:bold;font-size:13px;border:1px solid #D4AF37;">
                    View Sale &rarr;
                </a>
            </div>
        </div>

        <!-- Slide 4: Pure Fabrics & Traditional Prints Banner -->
        <div style="width:20%;position:relative;flex-shrink:0;">
            <!-- Bari Shopping Image 4 -->
            <img src="images/banner-4.png" alt="Pure Pakistani Fabrics" style="width:100%;height:410px;object-fit:cover;object-position:center;display:block;">
            <div style="position:absolute;bottom:0;left:0;right:0;background-color:rgba(78,13,27,0.82);color:#FFF6D1;padding:14px 20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;border-top:2px solid #D4AF37;">
                <div>
                    <div style="font-size:12px;color:#FDE68A;font-weight:bold;letter-spacing:1px;">LUXURY BOUTIQUE DISPLAY</div>
                    <div style="font-size:20px;font-weight:bold;">Swiss Lawn, Boski, Chiffon &amp; Velvet</div>
                </div>
                <a href="search.php" style="background-color:#FDE68A;color:#4E0D1B;text-decoration:none;padding:9px 18px;border-radius:8px;font-weight:bold;font-size:13px;border:1px solid #D4AF37;">
                    Search Fabrics &rarr;
                </a>
            </div>
        </div>

        <!-- Slide 5: Festive Discount & Price List Banner -->
        <div style="width:20%;position:relative;flex-shrink:0;">
            <!-- Bari Shopping Image 5 -->
            <img src="images/banner-5.png" alt="Up to 25% Off Sale" style="width:100%;height:410px;object-fit:cover;object-position:center;display:block;">
            <div style="position:absolute;bottom:0;left:0;right:0;background-color:rgba(78,13,27,0.82);color:#FFF6D1;padding:14px 20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;border-top:2px solid #D4AF37;">
                <div>
                    <div style="font-size:12px;color:#FDE68A;font-weight:bold;letter-spacing:1px;">UP TO 25% OFF</div>
                    <div style="font-size:20px;font-weight:bold;">Cash on Delivery &amp; WhatsApp Ordering</div>
                </div>
                <a href="price-list.php" style="background-color:#FDE68A;color:#4E0D1B;text-decoration:none;padding:9px 18px;border-radius:8px;font-weight:bold;font-size:13px;border:1px solid #D4AF37;">
                    Full Price List &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Left Arrow Button: Pichli tasveer par jane ke liye -->
    <button type="button" onclick="prevSlide()" aria-label="Previous Image"
            style="position:absolute;top:42%;left:12px;background-color:rgba(107,20,38,0.85);color:#FFF6D1;border:2px solid #D4AF37;border-radius:50%;width:42px;height:42px;font-size:20px;font-weight:bold;cursor:pointer;">
        &#10094;
    </button>

    <!-- Right Arrow Button: Agli tasveer par jane ke liye -->
    <button type="button" onclick="nextSlide()" aria-label="Next Image"
            style="position:absolute;top:42%;right:12px;background-color:rgba(107,20,38,0.85);color:#FFF6D1;border:2px solid #D4AF37;border-radius:50%;width:42px;height:42px;font-size:20px;font-weight:bold;cursor:pointer;">
        &#10095;
    </button>

    <!-- Bottom Dots Bar: User kisi bhi dot par click karke seedha us image par ja sakta hai -->
    <div style="background-color:#FFF9E2;padding:9px 12px;display:flex;justify-content:center;align-items:center;gap:8px;border-top:1px solid #E5C87B;">
        <button type="button" onclick="goToSlide(0)" class="banner-dot" style="width:26px;height:10px;border-radius:10px;border:1px solid #6B1426;background-color:#6B1426;cursor:pointer;"></button>
        <button type="button" onclick="goToSlide(1)" class="banner-dot" style="width:12px;height:10px;border-radius:10px;border:1px solid #C89B3C;background-color:#FDE68A;cursor:pointer;"></button>
        <button type="button" onclick="goToSlide(2)" class="banner-dot" style="width:12px;height:10px;border-radius:10px;border:1px solid #C89B3C;background-color:#FDE68A;cursor:pointer;"></button>
        <button type="button" onclick="goToSlide(3)" class="banner-dot" style="width:12px;height:10px;border-radius:10px;border:1px solid #C89B3C;background-color:#FDE68A;cursor:pointer;"></button>
        <button type="button" onclick="goToSlide(4)" class="banner-dot" style="width:12px;height:10px;border-radius:10px;border:1px solid #C89B3C;background-color:#FDE68A;cursor:pointer;"></button>
    </div>
</section>

<script>
// Current active slide ka number (0 se 4 tak, kul 5 images)
var currentSlide = 0;
var totalSlides = 5;

/**
 * JavaScript Function: showSlide(index)
 * Kaam: Diye gaye slide number par slider ko left/right move karta hai
 * aur neeche dots ka color update karta hai.
 */
function showSlide(index) {
    if (index < 0) {
        currentSlide = totalSlides - 1;
    } else if (index >= totalSlides) {
        currentSlide = 0;
    } else {
        currentSlide = index;
    }

    var track = document.getElementById('bannerTrack');
    if (track) {
        // Har slide 100% jagah leti hai, is liye -100%, -200% wagaira se slide move hoti hai
        track.style.marginLeft = '-' + (currentSlide * 100) + '%';
    }

    var dots = document.getElementsByClassName('banner-dot');
    for (var i = 0; i < dots.length; i++) {
        if (i === currentSlide) {
            dots[i].style.backgroundColor = '#6B1426';
            dots[i].style.borderColor = '#6B1426';
            dots[i].style.width = '26px';
        } else {
            dots[i].style.backgroundColor = '#FDE68A';
            dots[i].style.borderColor = '#C89B3C';
            dots[i].style.width = '12px';
        }
    }
}

/**
 * JavaScript Function: nextSlide()
 * Kaam: Right arrow dabane par agli tasveer dikhata hai.
 */
function nextSlide() {
    showSlide(currentSlide + 1);
}

/**
 * JavaScript Function: prevSlide()
 * Kaam: Left arrow dabane par pichli tasveer dikhata hai.
 */
function prevSlide() {
    showSlide(currentSlide - 1);
}

/**
 * JavaScript Function: goToSlide(num)
 * Kaam: Dot par click karne se us number wali tasveer dikhata hai.
 */
function goToSlide(num) {
    showSlide(num);
}

// Har 4 second baad khud agli tasveer par slide karein
setInterval(nextSlide, 4000);
</script>

<!-- ========================================================================
     SECTION 1: Hero Banner
     Off-white aur light yellow gradient-look box deep maroon border aur CTA buttons ke sath
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:18px;padding:34px 26px;margin-bottom:32px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:24px;box-shadow:0 6px 20px rgba(107,20,38,0.09);">
    <!-- Left Text Portion: Welcome title, brand message aur action buttons -->
    <div style="flex:1 1 320px;min-width:250px;">
        <span style="display:inline-block;background-color:#6B1426;color:#FFF6D1;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:bold;letter-spacing:1px;border:1px solid #D4AF37;margin-bottom:12px;">
            NEW FESTIVE &amp; SEASONAL COLLECTION
        </span>
        <h1 style="margin:0 0 12px 0;font-size:34px;line-height:1.2;color:#6B1426;">
            Welcome to <span style="color:#9A6700;">SS E-Commerce</span><br>
            <span style="font-size:24px;font-weight:normal;color:#4E0D1B;">Libaas Lane — Ladies &amp; Men's Clothing</span>
        </h1>
        <p style="margin:0 0 20px 0;font-size:15px;color:#5A382E;max-width:560px;line-height:1.65;">
            Khaas Pakistani riwayati aur modern libaas — Khawateen ke liye embroidered lawn, chiffon aur velvet suits,
            aur Mardon ke liye sherwani, cotton kurta aur waistcoat sets. Ab poore Pakistan mein Cash on Delivery ke sath!
        </p>

        <!-- Hero Action Buttons: Ladies, Men aur Price List pages par jane ke liye -->
        <div style="display:flex;flex-wrap:wrap;gap:12px;">
            <a href="ladies.php"
               style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:12px 22px;border-radius:10px;font-weight:bold;font-size:14px;border:2px solid #D4AF37;display:inline-block;">
                Shop Ladies Collection
            </a>
            <a href="men.php"
               style="background-color:#FFFDF7;color:#6B1426;text-decoration:none;padding:12px 22px;border-radius:10px;font-weight:bold;font-size:14px;border:2px solid #6B1426;display:inline-block;">
                Shop Men's Collection
            </a>
            <a href="price-list.php"
               style="background-color:#FDE68A;color:#4E0D1B;text-decoration:none;padding:12px 18px;border-radius:10px;font-weight:bold;font-size:14px;border:1px solid #C89B3C;display:inline-block;">
                View Price List
            </a>
        </div>
    </div>

    <!-- Right Highlight Card: Store Highlights aur Quick Offer Summary -->
    <div style="flex:1 1 260px;max-width:360px;min-width:230px;background-color:#FFFDF7;border:2px solid #C89B3C;border-radius:14px;padding:20px;box-sizing:border-box;">
        <h3 style="margin:0 0 12px 0;color:#6B1426;font-size:18px;border-bottom:2px solid #FFF6D1;padding-bottom:8px;">
            Why Shop With Us?
        </h3>
        <div style="display:flex;flex-direction:column;gap:10px;font-size:14px;color:#4E0D1B;">
            <div style="background-color:#FFF9E2;padding:9px 12px;border-radius:8px;border-left:4px solid #6B1426;">
                <strong>Up to 25% OFF</strong> Festive &amp; Seasonal Sale
            </div>
            <div style="background-color:#FFF9E2;padding:9px 12px;border-radius:8px;border-left:4px solid #C89B3C;">
                <strong>100% Pure Fabrics</strong> — Lawn, Boski, Chiffon &amp; Velvet
            </div>
            <div style="background-color:#FFF9E2;padding:9px 12px;border-radius:8px;border-left:4px solid #6B1426;">
                <strong>Cash on Delivery</strong> — Ghar Baithe Asaan Order
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     SECTION 2: Shop by Category (Ladies & Men Cards)
     Dono categories ke bade clickable cards taake customer asani se category choose kare
     ======================================================================== -->
<section style="margin-bottom:36px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
        <h2 style="margin:0;color:#6B1426;font-size:24px;border-left:5px solid #C89B3C;padding-left:12px;">
            Browse Categories
        </h2>
        <span style="font-size:13px;color:#7A5A4F;">Apni pasandida category muntakhib karein</span>
    </div>

    <div style="display:flex;flex-wrap:wrap;gap:20px;">
        <!-- Ladies Category Card -->
        <a href="ladies.php"
           style="flex:1 1 300px;min-width:250px;text-decoration:none;background-color:#FFFDF7;border:2px solid #D4AF37;border-radius:16px;padding:18px;display:flex;align-items:center;gap:18px;box-shadow:0 4px 12px rgba(107,20,38,0.07);box-sizing:border-box;">
            <img src="images/ladies-1.png" alt="Ladies Dresses" style="width:105px;height:130px;object-fit:cover;object-position:top center;border-radius:12px;border:2px solid #C89B3C;flex-shrink:0;">
            <div>
                <span style="display:inline-block;background-color:#FFF6D1;color:#6B1426;font-size:11px;font-weight:bold;padding:3px 9px;border-radius:12px;border:1px solid #C89B3C;margin-bottom:6px;">
                    8+ DESIGNS
                </span>
                <h3 style="margin:0 0 6px 0;color:#6B1426;font-size:20px;">Ladies (Girls') Dresses</h3>
                <p style="margin:0 0 10px 0;font-size:13px;color:#5E4239;">
                    Embroidered Lawn, Chiffon Festive, Organza Maxi, Velvet &amp; Winter Suits.
                </p>
                <span style="color:#6B1426;font-weight:bold;font-size:13px;text-decoration:underline;">
                    Explore Ladies &rarr;
                </span>
            </div>
        </a>

        <!-- Men Category Card -->
        <a href="men.php"
           style="flex:1 1 300px;min-width:250px;text-decoration:none;background-color:#FFFDF7;border:2px solid #D4AF37;border-radius:16px;padding:18px;display:flex;align-items:center;gap:18px;box-shadow:0 4px 12px rgba(107,20,38,0.07);box-sizing:border-box;">
            <img src="images/men-1.png" alt="Men Dresses" style="width:105px;height:130px;object-fit:cover;object-position:top center;border-radius:12px;border:2px solid #C89B3C;flex-shrink:0;">
            <div>
                <span style="display:inline-block;background-color:#FFF6D1;color:#6B1426;font-size:11px;font-weight:bold;padding:3px 9px;border-radius:12px;border:1px solid #C89B3C;margin-bottom:6px;">
                    8+ DESIGNS
                </span>
                <h3 style="margin:0 0 6px 0;color:#6B1426;font-size:20px;">Men's (Boys') Dresses</h3>
                <p style="margin:0 0 10px 0;font-size:13px;color:#5E4239;">
                    Embroidered Sherwani, Egyptian Cotton Kurta, Boski Shalwar Kameez &amp; Waistcoats.
                </p>
                <span style="color:#6B1426;font-weight:bold;font-size:13px;text-decoration:underline;">
                    Explore Men &rarr;
                </span>
            </div>
        </a>
    </div>
</section>

<!-- ========================================================================
     SECTION 3: Featured Products
     Database mein se is_featured = 1 wale kapre yahan grid mein show hote hain
     ======================================================================== -->
<section style="margin-bottom:40px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
        <h2 style="margin:0;color:#6B1426;font-size:24px;border-left:5px solid #6B1426;padding-left:12px;">
            Featured Collection
        </h2>
        <div style="display:flex;gap:10px;">
            <a href="ladies.php" style="color:#6B1426;font-size:13px;font-weight:bold;text-decoration:none;background-color:#FFF6D1;padding:6px 12px;border-radius:8px;border:1px solid #C89B3C;">All Ladies</a>
            <a href="men.php" style="color:#6B1426;font-size:13px;font-weight:bold;text-decoration:none;background-color:#FFF6D1;padding:6px 12px;border-radius:8px;border:1px solid #C89B3C;">All Men</a>
        </div>
    </div>

    <!-- Flex-wrap Product Grid: Mobile par 1-2 cards, laptop par 3-4 cards per row -->
    <div style="display:flex;flex-wrap:wrap;gap:20px;justify-content:center;">
        <?php
        if (count($featured_products) > 0) {
            foreach ($featured_products as $product) {
                render_product_card($product);
            }
        } else {
            echo '<p style="background-color:#FFF6D1;padding:16px;border-radius:10px;border:1px solid #C89B3C;">Koi featured product abhi mojood nahi hai.</p>';
        }
        ?>
    </div>
</section>

<!-- ========================================================================
     SECTION 4: Special Sale Products
     Light yellow highlight box mein wo kapre jin par special discount chal raha hai
     ======================================================================== -->
<section style="background-color:#FFF9E2;border:2px solid #E5C87B;border-radius:18px;padding:24px 18px;margin-bottom:20px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
        <div>
            <span style="display:inline-block;background-color:#6B1426;color:#FDE68A;padding:4px 12px;border-radius:16px;font-size:11px;font-weight:bold;margin-bottom:6px;">
                LIMITED TIME OFFER
            </span>
            <h2 style="margin:0;color:#6B1426;font-size:24px;">
                Festive Sale Products
            </h2>
        </div>
        <a href="price-list.php" style="background-color:#6B1426;color:#FFF6D1;text-decoration:none;padding:9px 16px;border-radius:8px;font-size:13px;font-weight:bold;border:1px solid #D4AF37;">
            Full Discount Price List &rarr;
        </a>
    </div>

    <div style="display:flex;flex-wrap:wrap;gap:20px;justify-content:center;">
        <?php
        if (count($sale_products) > 0) {
            foreach ($sale_products as $product) {
                render_product_card($product);
            }
        } else {
            echo '<p style="background-color:#FFFDF7;padding:16px;border-radius:10px;">Abhi koi sale product mojood nahi hai.</p>';
        }
        ?>
    </div>
</section>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
