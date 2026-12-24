<?php
/**
 * ============================================================================
 * File Name: size-guide.php
 * Ye Size Chart & Fabric Care Page hai.
 * Is mein Ladies aur Men's dresses ke S, M, L, XL measurements (inches mein),
 * kapron ki dhulai/care instructions aur aksar puche jane wale sawalat (FAQs) shamil hain.
 * Ye file db.php, header.php, footer.php, ladies.php aur men.php se connect hai.
 * ============================================================================
 */

// Database connection aur header load karein
require_once __DIR__ . '/db.php';
$page_title = 'Size Guide & Care — SS E-Commerce | Libaas Lane';
require_once __DIR__ . '/header.php';
?>

<!-- ========================================================================
     SECTION 1: Page Header
     ======================================================================== -->
<section style="background-color:#FFF6D1;border:2px solid #D4AF37;border-radius:16px;padding:24px;margin-bottom:26px;">
    <h1 style="margin:0 0 6px 0;color:#6B1426;font-size:28px;">Size Guide, Fabric Care &amp; FAQs</h1>
    <p style="margin:0;color:#5A382E;font-size:14px;">
        Order karne se pehle Ladies aur Men's ke S, M, L, XL measurements aur kapron ki hifazat ka tareeqa dekhein.
    </p>
</section>

<!-- ========================================================================
     SECTION 2: Ladies & Men Size Charts (Inches)
     ======================================================================== -->
<div style="display:flex;flex-wrap:wrap;gap:22px;margin-bottom:28px;">

    <!-- Ladies Size Chart -->
    <div style="flex:1 1 360px;min-width:260px;background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:20px;overflow-x:auto;box-sizing:border-box;">
        <h2 style="margin:0 0 12px 0;color:#6B1426;font-size:20px;border-left:4px solid #6B1426;padding-left:10px;">
            Ladies Size Chart (Inches)
        </h2>
        <table style="width:100%;border-collapse:collapse;font-size:14px;">
            <thead>
                <tr style="background-color:#6B1426;color:#FFF6D1;text-align:left;">
                    <th style="padding:10px;">Size</th>
                    <th style="padding:10px;">Chest</th>
                    <th style="padding:10px;">Shoulder</th>
                    <th style="padding:10px;">Shirt Length</th>
                    <th style="padding:10px;">Trouser</th>
                </tr>
            </thead>
            <tbody>
                <tr style="background-color:#FFF9E2;border-bottom:1px solid #E5C87B;">
                    <td style="padding:9px;font-weight:bold;color:#6B1426;">S (Small)</td>
                    <td style="padding:9px;">19"</td>
                    <td style="padding:9px;">14"</td>
                    <td style="padding:9px;">37"</td>
                    <td style="padding:9px;">37"</td>
                </tr>
                <tr style="border-bottom:1px solid #E5C87B;">
                    <td style="padding:9px;font-weight:bold;color:#6B1426;">M (Medium)</td>
                    <td style="padding:9px;">20.5"</td>
                    <td style="padding:9px;">14.5"</td>
                    <td style="padding:9px;">38"</td>
                    <td style="padding:9px;">38"</td>
                </tr>
                <tr style="background-color:#FFF9E2;border-bottom:1px solid #E5C87B;">
                    <td style="padding:9px;font-weight:bold;color:#6B1426;">L (Large)</td>
                    <td style="padding:9px;">22"</td>
                    <td style="padding:9px;">15.5"</td>
                    <td style="padding:9px;">39"</td>
                    <td style="padding:9px;">39"</td>
                </tr>
                <tr>
                    <td style="padding:9px;font-weight:bold;color:#6B1426;">XL (Extra Large)</td>
                    <td style="padding:9px;">24"</td>
                    <td style="padding:9px;">16.5"</td>
                    <td style="padding:9px;">40"</td>
                    <td style="padding:9px;">40"</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Men Size Chart -->
    <div style="flex:1 1 360px;min-width:260px;background-color:#FFFDF7;border:2px solid #E5C87B;border-radius:14px;padding:20px;overflow-x:auto;box-sizing:border-box;">
        <h2 style="margin:0 0 12px 0;color:#6B1426;font-size:20px;border-left:4px solid #C89B3C;padding-left:10px;">
            Men's Size Chart (Inches)
        </h2>
        <table style="width:100%;border-collapse:collapse;font-size:14px;">
            <thead>
                <tr style="background-color:#6B1426;color:#FFF6D1;text-align:left;">
                    <th style="padding:10px;">Size</th>
                    <th style="padding:10px;">Chest</th>
                    <th style="padding:10px;">Shoulder</th>
                    <th style="padding:10px;">Kurta Length</th>
                    <th style="padding:10px;">Sleeve</th>
                </tr>
            </thead>
            <tbody>
                <tr style="background-color:#FFF9E2;border-bottom:1px solid #E5C87B;">
                    <td style="padding:9px;font-weight:bold;color:#6B1426;">S (Small)</td>
                    <td style="padding:9px;">20.5"</td>
                    <td style="padding:9px;">17"</td>
                    <td style="padding:9px;">39"</td>
                    <td style="padding:9px;">23.5"</td>
                </tr>
                <tr style="border-bottom:1px solid #E5C87B;">
                    <td style="padding:9px;font-weight:bold;color:#6B1426;">M (Medium)</td>
                    <td style="padding:9px;">22"</td>
                    <td style="padding:9px;">18"</td>
                    <td style="padding:9px;">40"</td>
                    <td style="padding:9px;">24.5"</td>
                </tr>
                <tr style="background-color:#FFF9E2;border-bottom:1px solid #E5C87B;">
                    <td style="padding:9px;font-weight:bold;color:#6B1426;">L (Large)</td>
                    <td style="padding:9px;">23.5"</td>
                    <td style="padding:9px;">19"</td>
                    <td style="padding:9px;">41.5"</td>
                    <td style="padding:9px;">25"</td>
                </tr>
                <tr>
                    <td style="padding:9px;font-weight:bold;color:#6B1426;">XL (Extra Large)</td>
                    <td style="padding:9px;">25"</td>
                    <td style="padding:9px;">20"</td>
                    <td style="padding:9px;">43"</td>
                    <td style="padding:9px;">26"</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- ========================================================================
     SECTION 3: Fabric Care & Common FAQs
     ======================================================================== -->
<section style="background-color:#FFF9E2;border:2px solid #D4AF37;border-radius:14px;padding:22px;">
    <h2 style="margin:0 0 14px 0;color:#6B1426;font-size:21px;">Fabric Care &amp; Quick FAQs</h2>
    <div style="display:flex;flex-wrap:wrap;gap:16px;">
        <div style="flex:1 1 260px;background-color:#FFFDF7;border:1px solid #E5C87B;border-radius:10px;padding:14px;">
            <strong style="color:#6B1426;">Lawn &amp; Cotton Care:</strong>
            <p style="margin:6px 0 0 0;font-size:13px;color:#5A382E;">Thande pani mein mild detergent se dhoyein aur tez dhoop ke bajaye chhaon mein sukhayein.</p>
        </div>
        <div style="flex:1 1 260px;background-color:#FFFDF7;border:1px solid #E5C87B;border-radius:10px;padding:14px;">
            <strong style="color:#6B1426;">Chiffon, Organza &amp; Sherwani:</strong>
            <p style="margin:6px 0 0 0;font-size:13px;color:#5A382E;">Embroidery aur zari work wale heavy libaas ke liye sirf Dry Clean behtareen rehta hai.</p>
        </div>
        <div style="flex:1 1 260px;background-color:#FFFDF7;border:1px solid #E5C87B;border-radius:10px;padding:14px;">
            <strong style="color:#6B1426;">Delivery &amp; Exchange:</strong>
            <p style="margin:6px 0 0 0;font-size:13px;color:#5A382E;">Poore Pakistan mein 3-5 din mein COD delivery hoti hai. Size masle par 7 din mein exchange mumkin hai.</p>
        </div>
    </div>
</section>

<?php
// Shared footer include karein
require_once __DIR__ . '/footer.php';
?>
