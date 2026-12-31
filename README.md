# SS E-Commerce — Libaas Lane (Ladies & Men's Clothing Website)

Ye ek complete, beginner-friendly Clothing E-Commerce Website hai jo **Ladies (Girls')** aur **Men's (Boys')** ke kapron ke liye banayi gayi hai.
Is project mein sirf **HTML, Inline CSS (`style="..."`), basic JavaScript, PHP aur MySQL (`mysqli` prepared statements)** use kiye gaye hain — koi framework (React, Bootstrap, Tailwind) use nahi hua.

---

## 1. InfinityFree (Live Hosting) par Website Chalane ka Mukammal Tareeqa

### Step 1: InfinityFree Account & Website Banayein
1. `https://www.infinityfree.com` par free account banayein aur **Create Account** par click karke apna subdomain choose karein (maslan `libaaslane.rf.gd`).
2. **Control Panel** open karein.

### Step 2: MySQL Database Banayein
1. Control Panel mein **MySQL Databases** kholein.
2. Naya database banayein (maslan `libaas`) aur ye 4 details note karein:
   - `MySQL Host Name` (maslan `sql123.infinityfree.com`)
   - `MySQL User Name` (maslan `if0_38xxxxxx`)
   - `MySQL Password` (Client Area -> MySQL Details mein milta hai)
   - `MySQL Database Name` (maslan `if0_38xxxxxx_libaas`)

### Step 3: `database.sql` Import Karein
1. Usi database ke samne **phpMyAdmin** par click karein.
2. **Import** tab mein ja kar **`database.sql`** upload aur import karein.
3. 4 tables (`products`, `orders`, `order_items`, `messages`) aur 16 sample products khud insert ho jayenge.

### Step 4: `config.php` Update Karein
`config.php` mein InfinityFree ki database details lagayein:
```php
define('DB_HOST', 'sql123.infinityfree.com');
define('DB_USER', 'if0_38xxxxxx');
define('DB_PASS', 'aapka_mysql_password');
define('DB_NAME', 'if0_38xxxxxx_libaas');
```

### Step 5: Files Upload Karein
1. InfinityFree **File Manager** mein **`htdocs`** folder kholein.
2. Is project ki tamam `.php` files (19 files), **`images/`** folder aur **`phpmailer/`** folder seedhe `htdocs/` ke andar upload kar dein.
3. Apna live domain khol kar website test karein!

---

## 2. Gmail Email Notification (PHPMailer) Setup

`phpmailer/src/` pehle se shamil hai. Agar aap naye order ki email chahte hain to `config.php` mein:
1. Google Account Security mein **2-Step Verification** ON karke **App Password** (16 characters) banayein.
2. `config.php` mein `SMTP_USERNAME`, `SMTP_APP_PASSWORD`, aur `ADMIN_ORDER_EMAIL` update karein.
3. **Note:** Agar email setup na bhi ho ya free hosting port block kare, tab bhi order **100% database mein save hota hai**.

---

## 3. Apni Tasveerein (`images/` folder) Badalne ka Tareeqa

Tamam 16 products ki tasveerein `images/` folder mein hain (`ladies-1.png`–`ladies-8.png` aur `men-1.png`–`men-8.png`), aur Home Page slider ki 5 badi banner images (`banner-1.png`–`banner-5.png`) bhi isi folder mein mojood hain.
Apni tasveer lagane ke liye usi naam se `images/` mein replace kar dein, ya nayi image upload karke phpMyAdmin -> `products` table mein `image` column update kar dein.

---

## 4. Har File ka Kaam

| File Name | Kaam (Roman Urdu) |
|---|---|
| `index.php` | Home page: Hero banner, Ladies & Men categories, Featured products aur Sale products. |
| `ladies.php` | Tamam Ladies dresses search aur sale filter ke sath. |
| `men.php` | Tamam Men's dresses search aur sale filter ke sath. |
| `sale.php` | Sirf discount wale Ladies aur Men's dresses (Festive Sale page). |
| `search.php` | Global Search: Naam, fabric ya maximum price ke mutabiq dresses dhoondein. |
| `product.php` | Dress ki badi tasveer, fabric, old/new price, size selection (S/M/L/XL), quantity, Add to Cart, Order Now aur Similar Dresses. |
| `price-list.php` | Tamam products ki qeemat aur discount ki mukammal table. |
| `size-guide.php` | Ladies aur Men's ke S/M/L/XL size measurements (inches mein), fabric care aur FAQs. |
| `cart.php` | Shopping Cart: Quantity change, item remove, aur grand total calculation. |
| `checkout.php` | Delivery form (Name, Phone, Email, Address, City, COD), JS + PHP validation, DB order save aur PHPMailer email. |
| `order-success.php` | Order number aur customer ke order ki poori details database se dikhata hai. |
| `track-order.php` | Order Number aur Phone Number darj karke live order status check karne ka page. |
| `about.php` | Brand ke bare mein maloomat. |
| `contact.php` | Contact form jo customer ka paigham `messages` table mein save karta hai. |
| `report.php` | Project report page jo technologies, files aur live database statistics dikhata hai. |
| `config.php` | Database aur Gmail SMTP (PHPMailer) ki settings rakhta hai. |
| `db.php` | MySQL `mysqli` connection, PHP session start aur helper functions (`render_product_card`, `calculate_final_price`, `format_pkr`). |
| `header.php` | Shared top bar, animated SVG logo (`SS E-Commerce / Libaas Lane`), responsive navbar aur live Cart counter. |
| `footer.php` | Shared footer quick links aur brand summary ke sath. |
| `database.sql` | 4 MySQL tables aur 16 sample products import karne ke liye SQL file. |
