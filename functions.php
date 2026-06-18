<?php
/**
 * functions.php
 * Shared helper library: settings, SEO, sanitisation, CSRF, uploads, auth.
 */

if (!defined('APP_BOOTSTRAPPED')) {
    require_once __DIR__ . '/config.php';
}

/* ============================================================
 *  OUTPUT / SANITISATION
 * ============================================================ */

/** HTML-escape a value for safe output. */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Trim + strip tags for plain text input. */
function clean(string $value): string
{
    return trim(strip_tags($value));
}

/** Build a URL-safe slug. */
function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = strtolower(trim($text, '-'));
    $text = preg_replace('~-+~', '-', $text);
    return $text !== '' ? $text : 'item';
}

/** Build an absolute URL from a relative path. */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Resolve a stored upload (image/file) to a usable URL with fallback. */
function asset_url(?string $stored, string $fallback = ''): string
{
    if ($stored && trim($stored) !== '') {
        if (preg_match('#^https?://#i', $stored)) {
            return $stored;
        }
        return UPLOAD_URL . '/' . ltrim($stored, '/');
    }
    return $fallback ? url($fallback) : '';
}

/* ============================================================
 *  VALIDATION
 * ============================================================ */

function is_valid_email(string $email): bool
{
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

function is_valid_phone(string $phone): bool
{
    $p = preg_replace('/[\s\-()]/', '', $phone);
    return (bool)preg_match('/^\+?\d{7,15}$/', $p);
}

function is_valid_url(string $u): bool
{
    return (bool)filter_var($u, FILTER_VALIDATE_URL);
}

/* ============================================================
 *  CSRF PROTECTION
 * ============================================================ */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** Require a valid CSRF token on POST or abort. */
function require_csrf(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !csrf_verify()) {
        http_response_code(419);
        die('Invalid or expired form token. Please go back and try again.');
    }
}

/* ============================================================
 *  SITE SETTINGS (key/value store, cached)
 * ============================================================ */

function all_settings(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = [];
    try {
        $rows = db()->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
        foreach ($rows as $r) {
            $cache[$r['setting_key']] = $r['setting_value'];
        }
    } catch (Throwable $e) {
        $cache = [];
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $all = all_settings();
    return isset($all[$key]) && $all[$key] !== '' ? $all[$key] : $default;
}

function save_setting(string $key, string $value): void
{
    $stmt = db()->prepare(
        'INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    $stmt->execute([$key, $value]);
}

/* ============================================================
 *  THEME COLORS
 * ============================================================ */

function theme_css_vars(): string
{
    $primary   = setting('primary_color', '#0a1f44');   // navy
    $secondary = setting('secondary_color', '#1e6fff');  // electric blue
    $accent    = setting('accent_color', '#ff7a00');     // saffron/orange
    return ":root{--c-primary:{$primary};--c-secondary:{$secondary};--c-accent:{$accent};}";
}

/* ============================================================
 *  SEO
 * ============================================================ */

function get_seo(string $pageKey): array
{
    static $cache = [];
    if (isset($cache[$pageKey])) {
        return $cache[$pageKey];
    }
    $row = [];
    try {
        $stmt = db()->prepare('SELECT * FROM seo_settings WHERE page_key = ? LIMIT 1');
        $stmt->execute([$pageKey]);
        $row = $stmt->fetch() ?: [];
    } catch (Throwable $e) {
        $row = [];
    }
    $cache[$pageKey] = $row;
    return $row;
}

/**
 * Render <head> SEO block. Accepts overrides for dynamic pages
 * (course detail, blog post) that are not stored in seo_settings.
 */
function render_seo(string $pageKey, array $overrides = []): string
{
    $seo = get_seo($pageKey);

    $defaultTitle = setting('default_meta_title',
        'Best Coaching Institute | SSC, Railway, Banking, Police & Competitive Exam Preparation');
    $defaultDesc  = setting('default_meta_description',
        'Join our expert-led coaching programs for SSC, Railway, Banking, Police, Defence and competitive exams. Get free demo classes, mock tests, study material and admission guidance.');
    $defaultKeys  = setting('default_meta_keywords',
        'best coaching institute, SSC coaching, railway coaching, banking coaching, police coaching, competitive exam preparation, demo class, coaching centre near me, mock test, study material');

    $title = $overrides['meta_title'] ?? ($seo['meta_title'] ?? '') ?: $defaultTitle;
    $desc  = $overrides['meta_description'] ?? ($seo['meta_description'] ?? '') ?: $defaultDesc;
    $keys  = $overrides['meta_keywords'] ?? ($seo['meta_keywords'] ?? '') ?: $defaultKeys;
    $robots = $overrides['robots_meta'] ?? ($seo['robots_meta'] ?? '') ?: 'index, follow';
    $canonical = $overrides['canonical_url'] ?? ($seo['canonical_url'] ?? '');
    if (!$canonical) {
        $canonical = (isset($_SERVER['REQUEST_URI']))
            ? rtrim(BASE_URL, '/') . strtok($_SERVER['REQUEST_URI'], '?')
            : BASE_URL;
    }

    $ogTitle = $overrides['og_title'] ?? ($seo['og_title'] ?? '') ?: $title;
    $ogDesc  = $overrides['og_description'] ?? ($seo['og_description'] ?? '') ?: $desc;
    $ogImage = $overrides['og_image'] ?? ($seo['og_image'] ?? '');
    if ($ogImage && !preg_match('#^https?://#i', $ogImage)) {
        $ogImage = asset_url($ogImage);
    }
    if (!$ogImage) {
        $ogImage = asset_url(setting('hero_bg_image'), 'assets/images/hero-default.svg');
    }

    $twTitle = $overrides['twitter_title'] ?? ($seo['twitter_title'] ?? '') ?: $ogTitle;
    $twDesc  = $overrides['twitter_description'] ?? ($seo['twitter_description'] ?? '') ?: $ogDesc;
    $twImage = $overrides['twitter_image'] ?? ($seo['twitter_image'] ?? '') ?: $ogImage;
    if ($twImage && !preg_match('#^https?://#i', $twImage)) {
        $twImage = asset_url($twImage);
    }

    $schema = $overrides['schema_json'] ?? ($seo['schema_json'] ?? '');
    $headerScripts = $seo['custom_header_scripts'] ?? '';
    $siteName = setting('institute_name', 'Premium Coaching Centre');

    $out  = "<title>" . e($title) . "</title>\n";
    $out .= '<meta name="description" content="' . e($desc) . "\">\n";
    $out .= '<meta name="keywords" content="' . e($keys) . "\">\n";
    $out .= '<meta name="robots" content="' . e($robots) . "\">\n";
    $out .= '<link rel="canonical" href="' . e($canonical) . "\">\n";

    // Open Graph
    $out .= '<meta property="og:type" content="website">' . "\n";
    $out .= '<meta property="og:site_name" content="' . e($siteName) . "\">\n";
    $out .= '<meta property="og:title" content="' . e($ogTitle) . "\">\n";
    $out .= '<meta property="og:description" content="' . e($ogDesc) . "\">\n";
    $out .= '<meta property="og:url" content="' . e($canonical) . "\">\n";
    if ($ogImage) {
        $out .= '<meta property="og:image" content="' . e($ogImage) . "\">\n";
    }

    // Twitter
    $out .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
    $out .= '<meta name="twitter:title" content="' . e($twTitle) . "\">\n";
    $out .= '<meta name="twitter:description" content="' . e($twDesc) . "\">\n";
    if ($twImage) {
        $out .= '<meta name="twitter:image" content="' . e($twImage) . "\">\n";
    }

    // Analytics / verification / pixel
    $gsc = setting('gsc_verification');
    if ($gsc) {
        $out .= '<meta name="google-site-verification" content="' . e($gsc) . "\">\n";
    }

    // JSON-LD schema
    if ($schema) {
        $out .= '<script type="application/ld+json">' . $schema . "</script>\n";
    }

    // Custom header scripts (raw)
    if ($headerScripts) {
        $out .= $headerScripts . "\n";
    }

    return $out;
}

/** Google Analytics + Facebook Pixel snippet for <head>. */
function render_analytics(): string
{
    $out = '';
    $ga = trim(setting('google_analytics'));
    if ($ga) {
        if (preg_match('/^(G-|UA-|GTM-)/i', $ga)) {
            $id = e($ga);
            $out .= "<script async src=\"https://www.googletagmanager.com/gtag/js?id={$id}\"></script>\n";
            $out .= "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{$id}');</script>\n";
        } else {
            $out .= $ga . "\n"; // assume raw snippet
        }
    }
    $pixel = trim(setting('facebook_pixel'));
    if ($pixel) {
        if (preg_match('/^\d{6,}$/', $pixel)) {
            $out .= "<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','" . e($pixel) . "');fbq('track','PageView');</script>\n";
        } else {
            $out .= $pixel . "\n";
        }
    }
    return $out;
}

/* ============================================================
 *  CONTACT / CTA HELPERS
 * ============================================================ */

function whatsapp_link(string $message = ''): string
{
    $num = preg_replace('/\D/', '', setting('whatsapp_number', ''));
    $base = 'https://wa.me/' . $num;
    if ($message !== '') {
        $base .= '?text=' . rawurlencode($message);
    }
    return $base;
}

function tel_link(): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', setting('phone_number', ''));
}

/* ============================================================
 *  FILE UPLOAD
 * ============================================================ */

/**
 * Handle a single file upload.
 * @param string $field   $_FILES key
 * @param string $type    'image' or 'doc'
 * @return array [ok=>bool, file=>relativePath, error=>string]
 */
function handle_upload(string $field, string $type = 'image'): array
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => false, 'file' => '', 'error' => 'no_file'];
    }
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'file' => '', 'error' => 'upload_error'];
    }
    if ($f['size'] > MAX_UPLOAD_SIZE) {
        return ['ok' => false, 'file' => '', 'error' => 'too_large'];
    }

    $allowed = $type === 'doc'
        ? explode(',', ALLOWED_DOC_EXT)
        : explode(',', ALLOWED_IMAGE_EXT);

    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        return ['ok' => false, 'file' => '', 'error' => 'bad_ext'];
    }

    // MIME verification
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($f['tmp_name']);
    $okMimes = [
        'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'],
        'png' => ['image/png'], 'webp' => ['image/webp'],
        'pdf' => ['application/pdf'],
    ];
    if (isset($okMimes[$ext]) && !in_array($mime, $okMimes[$ext], true)) {
        return ['ok' => false, 'file' => '', 'error' => 'bad_mime'];
    }

    $sub = $type === 'doc' ? 'files' : 'images';
    $dir = UPLOAD_PATH . '/' . $sub;
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $name = $sub . '/' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = UPLOAD_PATH . '/' . $name;

    if (!move_uploaded_file($f['tmp_name'], $dest)) {
        return ['ok' => false, 'file' => '', 'error' => 'move_failed'];
    }
    return ['ok' => true, 'file' => $name, 'error' => ''];
}

/* ============================================================
 *  ADMIN AUTH
 * ============================================================ */

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

/** Guard for admin pages. Place at top of every admin file. */
function require_admin(): void
{
    if (!is_admin_logged_in()) {
        header('Location: ' . url('admin/login.php'));
        exit;
    }
    // Force password change after first login
    if (!empty($_SESSION['must_change_password'])) {
        $self = basename($_SERVER['SCRIPT_NAME'] ?? '');
        if (!in_array($self, ['change-password.php', 'logout.php'], true)) {
            header('Location: ' . url('admin/change-password.php'));
            exit;
        }
    }
}

/* ============================================================
 *  FLASH MESSAGES
 * ============================================================ */

function flash(string $msg, string $type = 'success'): void
{
    $_SESSION['flash'][] = ['msg' => $msg, 'type' => $type];
}

function get_flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

/* ============================================================
 *  SMALL QUERY HELPERS
 * ============================================================ */

function fetch_all(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function fetch_one(string $sql, array $params = []): ?array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ?: null;
}

function count_rows(string $table, string $where = '', array $params = []): int
{
    $sql = "SELECT COUNT(*) AS c FROM `$table`" . ($where ? " WHERE $where" : '');
    $r = fetch_one($sql, $params);
    return (int)($r['c'] ?? 0);
}

/** Short date for display. */
function fmt_date(?string $d, string $format = 'd M Y'): string
{
    if (!$d || $d === '0000-00-00' || $d === '0000-00-00 00:00:00') {
        return '';
    }
    $ts = strtotime($d);
    return $ts ? date($format, $ts) : '';
}

/** Currency display using settings symbol. */
function money($amount): string
{
    $sym = setting('currency_symbol', '₹');
    if ($amount === null || $amount === '' ) {
        return '';
    }
    return $sym . number_format((float)$amount);
}


/* ============================================================
 *  URL BUILDERS FOR DYNAMIC CONTENT
 * ============================================================ */

function course_url(array $c): string
{
    return url('course.php?slug=' . urlencode($c['course_slug'] ?? $c['id']));
}

function post_url(array $p): string
{
    return url('post.php?slug=' . urlencode($p['slug'] ?? $p['id']));
}

/* ============================================================
 *  REUSABLE UI FRAGMENTS
 * ============================================================ */

function star_rating(int $rating): string
{
    $rating = max(0, min(5, $rating));
    return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
}

function avatar_initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    $i = strtoupper(substr($parts[0] ?? '', 0, 1));
    if (count($parts) > 1) {
        $i .= strtoupper(substr(end($parts), 0, 1));
    }
    return $i ?: '?';
}

/** Premium course card markup. */
function render_course_card(array $c): string
{
    $img  = asset_url($c['course_image'] ?? '', 'assets/images/course-default.svg');
    $name = e($c['course_name']);
    $desc = e($c['short_description'] ?? '');
    $mode = e($c['course_mode'] ?? 'Offline');
    $dur  = e($c['duration'] ?? '');
    $batch = e($c['batch_type'] ?? '');
    $fee  = ($c['offer_fee'] ?? null) ? money($c['offer_fee']) : (($c['regular_fee'] ?? null) ? money($c['regular_fee']) : '');
    $link = course_url($c);
    $wa   = whatsapp_link('Hi, I am interested in the ' . ($c['course_name'] ?? '') . ' course. Please share details.');

    $h  = '<article class="card course-card reveal" data-filter-item data-mode="' . $mode . '" data-category="' . e($c['category_slug'] ?? '') . '" data-search="' . e(($c['course_name'] ?? '') . ' ' . ($c['short_description'] ?? '') . ' ' . ($c['category_name'] ?? '')) . '">';
    $h .= '<div class="cc-media"><img src="' . e($img) . '" alt="' . $name . '" loading="lazy">';
    if (!empty($c['category_name'])) {
        $h .= '<span class="cc-tag">' . e($c['category_name']) . '</span>';
    }
    if ($fee) {
        $h .= '<span class="cc-fee">From ' . $fee . '</span>';
    }
    $h .= '</div><div class="cc-body"><h3>' . $name . '</h3>';
    if ($desc) {
        $h .= '<p class="cc-desc">' . $desc . '</p>';
    }
    $h .= '<div class="cc-meta">';
    if ($dur)   $h .= '<span class="chip">⏱ ' . $dur . '</span>';
    if ($mode)  $h .= '<span class="chip alt">' . $mode . '</span>';
    if ($batch) $h .= '<span class="chip">' . $batch . '</span>';
    $h .= '</div><div class="cc-actions">';
    $h .= '<a href="' . e($link) . '" class="btn btn-blue btn-sm">View Details</a>';
    $h .= '<a href="' . e($wa) . '" target="_blank" rel="noopener" class="btn btn-wa btn-sm">WhatsApp</a>';
    $h .= '</div></div></article>';
    return $h;
}

/** Result card markup. */
function render_result_card(array $r): string
{
    $photo = asset_url($r['student_photo'] ?? '');
    $name  = e($r['student_name']);
    $h  = '<article class="result-card reveal" data-filter-item data-year="' . e($r['result_year'] ?? '') . '" data-exam="' . e($r['exam_name'] ?? '') . '" data-search="' . e(($r['student_name'] ?? '') . ' ' . ($r['exam_name'] ?? '') . ' ' . ($r['achievement'] ?? '')) . '">';
    $h .= '<div class="avatar">' . ($photo ? '<img src="' . e($photo) . '" alt="' . $name . '" loading="lazy">' : e(avatar_initials($r['student_name']))) . '</div>';
    $h .= '<h3>' . $name . '</h3>';
    if (!empty($r['exam_name'])) $h .= '<div class="exam">' . e($r['exam_name']) . '</div>';
    if (!empty($r['achievement'])) $h .= '<div class="ach">' . e($r['achievement']) . '</div>';
    if (!empty($r['description'])) $h .= '<p class="quote">"' . e($r['description']) . '"</p>';
    if (!empty($r['result_year'])) $h .= '<div class="yr">Year: ' . e($r['result_year']) . '</div>';
    $h .= '</article>';
    return $h;
}

/** Faculty card markup. */
function render_faculty_card(array $f): string
{
    $photo = asset_url($f['photo'] ?? '');
    $name  = e($f['name']);
    $h  = '<article class="faculty-card reveal" data-filter-item data-subject="' . e($f['subject'] ?? '') . '" data-search="' . e(($f['name'] ?? '') . ' ' . ($f['subject'] ?? '') . ' ' . ($f['specialization'] ?? '')) . '">';
    $h .= '<div class="fphoto">' . ($photo ? '<img src="' . e($photo) . '" alt="' . $name . '" loading="lazy">' : e(avatar_initials($f['name']))) . '</div>';
    $h .= '<div class="fbody"><h3>' . $name . '</h3>';
    if (!empty($f['subject'])) $h .= '<div class="subj">' . e($f['subject']) . '</div>';
    if (!empty($f['qualification'])) $h .= '<div class="meta">' . e($f['qualification']) . '</div>';
    if (!empty($f['experience'])) $h .= '<div class="meta">' . e($f['experience']) . ' Experience</div>';
    if (!empty($f['specialization'])) $h .= '<span class="spec">' . e($f['specialization']) . '</span>';
    $h .= '</div></article>';
    return $h;
}

/** Testimonial card markup. */
function render_testimonial_card(array $t): string
{
    $photo = asset_url($t['photo'] ?? '');
    $name  = e($t['student_name']);
    $h  = '<article class="testi-card reveal">';
    $h .= '<div class="stars">' . star_rating((int)($t['rating'] ?? 5)) . '</div>';
    $h .= '<p class="review">"' . e($t['review'] ?? '') . '"</p>';
    $h .= '<div class="who"><div class="av">' . ($photo ? '<img src="' . e($photo) . '" alt="' . $name . '" loading="lazy">' : e(avatar_initials($t['student_name']))) . '</div>';
    $h .= '<div><b>' . $name . '</b><span>' . e(trim(($t['course_name'] ?? '') . ($t['city'] ? ' · ' . $t['city'] : ''), ' ·')) . '</span></div></div>';
    if (!empty($t['video_url'])) {
        $h .= '<a href="' . e($t['video_url']) . '" target="_blank" rel="noopener" class="chip alt" style="margin-top:12px;display:inline-block">▶ Watch Video</a>';
    }
    $h .= '</article>';
    return $h;
}

/** Options list for a course <select>. */
function course_options(?int $selected = null): string
{
    $rows = fetch_all('SELECT id, course_name FROM courses WHERE is_active = 1 ORDER BY course_name');
    $out = '';
    foreach ($rows as $r) {
        $sel = ($selected !== null && (int)$r['id'] === $selected) ? ' selected' : '';
        $out .= '<option value="' . (int)$r['id'] . '"' . $sel . '>' . e($r['course_name']) . '</option>';
    }
    return $out;
}

/** Shared list of FAQs used on home + course pages. */
function default_faqs(): array
{
    return [
        ['Which exams do you provide coaching for?', 'We offer coaching for SSC, Railway, Banking, Police, Defence, Teaching exams and skill courses like Spoken English and Computer training.'],
        ['Is a free demo class available?', 'Yes. You can book a free demo class to meet our faculty and experience our teaching method before admission.'],
        ['Do you provide study material?', 'Yes, we provide updated printed and digital study material, practice sets and current affairs notes.'],
        ['Are mock tests included?', 'Absolutely. Regular sectional and full-length mock tests with detailed performance analysis are part of every course.'],
        ['Are online classes available?', 'Yes, we offer offline, online and hybrid modes for most courses so you can learn from anywhere.'],
        ['What are the batch timings?', 'We run morning, evening and weekend batches. Please check our Batches page or contact us for the latest schedule.'],
        ['Do you offer installment payment options?', 'Yes, flexible installment options are available for most courses. Contact our admission desk for details.'],
        ['Can I join after a batch has started?', 'In most cases yes, with access to recorded or missed sessions. Talk to our team to find the best option for you.'],
        ['Do you provide doubt support?', 'Yes, we conduct regular doubt-clearing sessions and provide personal guidance to every student.'],
    ];
}

/** Render an FAQ accordion block. */
function render_faqs(array $faqs): string
{
    $h = '';
    foreach ($faqs as $i => $f) {
        $open = $i === 0 ? ' open' : '';
        $style = $i === 0 ? ' style="max-height:400px"' : '';
        $h .= '<div class="faq-item' . $open . '"><div class="faq-q">' . e($f[0]) . '<span class="pm">+</span></div>';
        $h .= '<div class="faq-a"' . $style . '><p>' . e($f[1]) . '</p></div></div>';
    }
    return $h;
}

/** FAQ JSON-LD schema. */
function faq_schema(array $faqs): string
{
    $items = [];
    foreach ($faqs as $f) {
        $items[] = [
            '@type' => 'Question',
            'name'  => $f[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
        ];
    }
    return json_encode([
        '@context' => 'https://schema.org',
        '@type'    => 'FAQPage',
        'mainEntity' => $items,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

/** LocalBusiness / EducationalOrganization schema for the site. */
function organization_schema(): string
{
    return json_encode([
        '@context' => 'https://schema.org',
        '@type'    => 'EducationalOrganization',
        'name'     => setting('institute_name'),
        'description' => setting('default_meta_description'),
        'url'      => BASE_URL,
        'telephone' => setting('phone_number'),
        'email'    => setting('email'),
        'address'  => [
            '@type' => 'PostalAddress',
            'streetAddress' => setting('address'),
        ],
        'sameAs' => array_values(array_filter([
            setting('facebook_link'), setting('instagram_link'), setting('youtube_link'),
        ])),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}
