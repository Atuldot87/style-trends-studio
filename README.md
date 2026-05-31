# Style Trends Studio — Complete Website

## 🚀 Quick Installation (5 Steps)

### 1. Requirements
- PHP 7.4+  (PHP 8.x recommended)
- MySQL 5.7+ / MariaDB 10.3+
- Apache with `mod_rewrite` enabled
- XAMPP / WAMP (local) or any cPanel hosting

### 2. Upload Files
Upload the entire `style-trend-studio/` folder to your server's `public_html` (or `www` / `htdocs`) directory.

### 3. Configure Database
Edit **`includes/db.php`** — change these 4 lines:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_mysql_username');
define('DB_PASS', 'your_mysql_password');
define('DB_NAME', 'style_trend_studio');
```
Also update `OWNER_EMAIL`, `OWNER_PHONE`, and `SITE_URL`.

### 4. Install Database
Open in your browser:
```
http://yourdomain.com/setup.php
```
Click **"Install Database Now"**. All tables + seed data will be created automatically.
**Delete `setup.php` after installation!**

### 5. Admin Login
```
URL:      http://yourdomain.com/admin/login.php
Username: admin
Password: Admin@123
```
Change the password immediately after first login.

---

## 📁 File Structure
```
style-trend-studio/
├── index.php              ← Main website (homepage)
├── setup.php              ← One-click DB installer (delete after use)
├── .htaccess              ← URL rewrite + security rules
│
├── includes/
│   ├── db.php             ← Database config ← EDIT THIS
│   ├── functions.php      ← Core helpers
│   ├── email.php          ← Email templates
│   └── install.sql        ← Full database schema + seed data
│
├── api/
│   ├── slots.php          ← GET: available time slots
│   ├── book.php           ← POST: create booking
│   ├── cancel.php         ← POST: cancel booking
│   └── review.php         ← POST: submit review
│
├── admin/
│   ├── login.php          ← Admin login
│   ├── dashboard.php      ← Overview + today's schedule
│   ├── bookings.php       ← Manage all bookings
│   ├── billing.php        ← Create bills
│   ├── bill_print.php     ← Print A4 / A6 bill
│   ├── bills.php          ← All bills list
│   ├── reports.php        ← Revenue reports (daily/weekly/monthly)
│   ├── employees.php      ← Staff management
│   ├── services.php       ← Services & pricing editor
│   ├── reviews.php        ← Approve/reject reviews
│   └── change_password.php
│
└── assets/
    ├── css/
    │   ├── style.css      ← Main gold/black luxury theme
    │   └── admin.css      ← Admin panel styles
    ├── js/
    │   └── main.js        ← Frontend JavaScript
    └── images/            ← Logo + all salon photos
```

---

## 💡 Features
| Feature | Details |
|---------|---------|
| **Online Booking** | Real-time slot availability, booked slots shown in red |
| **SMS Notifications** | Plug-in Fast2SMS / MSG91 API key in `functions.php` |
| **Email Notifications** | Customer + owner emails on booking/cancellation |
| **Billing System** | Create bills with multiple services, employee code, discounts |
| **Print Bills** | A4 and A6 print sizes with professional layout |
| **Revenue Reports** | Daily, weekly, monthly, yearly + custom date range |
| **Employee Management** | Add staff with unique codes, track performance |
| **Service Editor** | Add/edit/disable services and prices from admin panel |
| **Review System** | Customer reviews with admin approval before display |
| **Google SEO** | Schema.org structured data, meta tags, sitemap-ready |
| **Responsive Design** | Fully mobile-friendly, works on all screen sizes |
| **Gallery Lightbox** | Click any gallery photo to view full-size |
| **Google Maps** | Embedded map with directions link |
| **Payment Modes** | Cash, UPI, Card, Net Banking, Wallet, Cheque, Mixed |

---

## 📱 SMS Integration (Optional)
In `includes/functions.php`, uncomment the Fast2SMS block and add your API key:
```php
$apiKey = 'YOUR_FAST2SMS_API_KEY'; // Get from fast2sms.com
```

## 🔒 Security Notes
- Change default admin password immediately after setup
- Delete `setup.php` after database installation
- The `.htaccess` blocks direct access to `includes/` folder
- All user inputs are sanitized with `htmlspecialchars` + `strip_tags`
- SQL queries use prepared statements throughout

## 📞 Support
**Style Trends Studio** — Hatiya Gachhi, Above Killer Showroom, Saharsa, Bihar – 852201  
📞 9709864233
