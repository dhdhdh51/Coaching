# Premium Rebrandable Coaching Centre Website

A complete, premium, fully rebrandable coaching centre / education institute website with a powerful admin panel. Built with **PHP 8+, MySQL, HTML5, CSS3 and vanilla JavaScript** — no Node.js and no frameworks. Ready to upload to shared hosting or a VPS.

It can be rebranded from the admin panel for any institute: SSC, Railway, Banking, Police, Defence, NEET/JEE, school tuition, spoken English, computer training and more.

---

## ✨ Features

- **Premium modern edtech UI** — navy / electric-blue / saffron theme, glassmorphism touches, gradients, bento cards, animated counters, smooth hover effects, fully mobile-first.
- **Fully rebrandable** from Site Settings — name, logo, favicon, colors, hero, contact details, social links, analytics codes and default SEO.
- **High-conversion CTAs** — sticky WhatsApp & Call buttons, floating "Book Free Demo Class" button, sticky mobile action bar.
- **Lead capture** — Free Demo bookings, admission enquiries, course enquiries, brochure/study-material lead gating.
- **Powerful admin panel** — dashboard, courses, categories, faculty, batches, results, testimonials, gallery, study material, blog, demo bookings, admission enquiries, SEO manager and site settings.
- **SEO built-in** — per-page meta, Open Graph, Twitter cards, JSON-LD schema (Organization, Course, FAQ, BlogPosting), dynamic `sitemap.xml` and `robots.txt`, analytics/pixel/verification injection.
- **Secure** — PDO prepared statements, `password_hash`/`password_verify`, CSRF tokens, session hardening, upload validation, forced password change on first login.

---

## 🚀 Installation

### 1. Requirements
- PHP 8.0 or higher (tested on PHP 8.4) with PDO MySQL extension
- MySQL 5.7+ / MariaDB 10.3+
- Apache (recommended, for `.htaccess`) or Nginx

### 2. Upload files
Upload all files to your web root (e.g. `public_html`) or a subfolder. The app auto-detects its base URL, so subfolders work too.

### 3. Create the database
1. Create a MySQL database (e.g. `coaching_centre`).
2. Import `database.sql` using phpMyAdmin **or** the command line:
   ```bash
   mysql -u YOUR_USER -p coaching_centre < database.sql
   ```
   This creates all 14 tables and seeds demo content.

### 4. Configure the connection
Edit `config.php` and set your database credentials:
```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'coaching_centre');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
```

### 5. File permissions
Make the uploads directory writable:
```bash
chmod -R 755 uploads
```

### 6. Done
- Public site: `https://your-domain.com/`
- Admin panel: `https://your-domain.com/admin/login.php`

---

## 🔐 Default Admin Login

| Field    | Value      |
|----------|------------|
| Username | `admin`    |
| Password | `admin123` |

> For security, you are **forced to change the password** immediately after the first login.

---

## 🎨 Rebranding (no code needed)

Log in to the admin panel → **Site Settings**. From there you can change:
the institute name, logo, favicon, tagline, theme colours, hero heading/subheading/images,
about content, WhatsApp/phone/email/address, Google Map embed, business hours, social links,
footer text, Google Analytics, Search Console verification, Facebook Pixel and default SEO.

Per-page SEO (meta, Open Graph, Twitter, schema, custom scripts) is managed under **SEO Manager**.

---

## 📁 Project Structure

```
/                     Public pages (index, about, courses, course, faculty, results,
                      batches, study-material, gallery, testimonials, demo-booking,
                      blog, post, contact, thank-you, privacy-policy, terms)
config.php            DB connection + bootstrap
functions.php         Shared helpers (SEO, settings, CSRF, uploads, render helpers)
header.php/footer.php Shared layout
database.sql          Full schema + seed data
sitemap.php/robots.php Dynamic SEO files (mapped to /sitemap.xml & /robots.txt via .htaccess)
assets/css            style.css (public), admin.css (admin)
assets/js/main.js     Hamburger menu, counters, FAQ, filters
assets/images         Default placeholder graphics
uploads/              User-uploaded images (images/) and files (files/)
admin/                Admin panel (login, dashboard, managers, includes/)
tests/                Test-only SQLite smoke-test bootstrap (not used in production)
```

---

## 🔎 Notes

- `sitemap.xml` and `robots.txt` are generated dynamically (rewrite rules in `.htaccess`). On Nginx, point those paths to `sitemap.php` / `robots.php`.
- Allowed uploads: `jpg, jpeg, png, webp` (images) and `pdf` (documents), max 5 MB. Adjust limits in `config.php`.
- All public content is editable from the admin panel.
- The `tests/` folder and the test hook in `db()` are inert in production (only active when a test PDO is injected).

---

## 🛡️ Security Highlights

- PDO prepared statements everywhere (no SQL injection).
- `password_hash` / `password_verify` with automatic rehashing.
- CSRF tokens on all admin and lead forms.
- Hardened sessions (HttpOnly, SameSite, Secure on HTTPS) with ID regeneration on login.
- Upload validation by extension **and** MIME type; script execution disabled in `uploads/`.
- Sensitive files (`config.php`, `functions.php`, `*.sql`) blocked via `.htaccess`.
