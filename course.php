<?php
require_once __DIR__ . '/config.php';

$slug = isset($_GET['slug']) ? clean($_GET['slug']) : '';
$course = null;
if ($slug !== '') {
    $course = fetch_one(
        'SELECT c.*, cc.category_name, cc.category_slug, f.name AS faculty_name, f.subject AS faculty_subject,
                f.photo AS faculty_photo, f.qualification AS faculty_qual, f.experience AS faculty_exp
         FROM courses c
         LEFT JOIN course_categories cc ON cc.id = c.category_id
         LEFT JOIN faculty f ON f.id = c.faculty_id
         WHERE c.course_slug = ? AND c.is_active = 1 LIMIT 1',
        [$slug]
    );
}

if (!$course) {
    http_response_code(404);
    $page_key = 'courses';
    $active = 'courses';
    include __DIR__ . '/header.php';
    echo '<section class="section"><div class="container text-center" style="padding:60px 0"><h1>Course Not Found</h1><p>The course you are looking for is not available.</p><a href="' . e(url('courses.php')) . '" class="btn btn-blue" style="margin-top:18px">Browse Courses</a></div></section>';
    include __DIR__ . '/footer.php';
    exit;
}

$page_key = 'courses';
$active   = 'courses';

// Course schema
$courseSchema = json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'Course',
    'name'     => $course['course_name'],
    'description' => $course['short_description'] ?: strip_tags($course['full_description'] ?? ''),
    'provider' => [
        '@type' => 'EducationalOrganization',
        'name'  => setting('institute_name'),
        'sameAs' => BASE_URL,
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$seo_overrides = [
    'meta_title'       => $course['meta_title'] ?: ($course['course_name'] . ' | ' . setting('institute_name')),
    'meta_description' => $course['meta_description'] ?: $course['short_description'],
    'meta_keywords'    => $course['meta_keywords'] ?: '',
    'schema_json'      => $course['schema_json'] ?: $courseSchema,
];

// Related courses
$related = fetch_all(
    'SELECT c.*, cc.category_name, cc.category_slug FROM courses c
     LEFT JOIN course_categories cc ON cc.id = c.category_id
     WHERE c.is_active = 1 AND c.id <> ? AND (c.category_id = ? OR ? IS NULL)
     ORDER BY RAND() LIMIT 3',
    [$course['id'], $course['category_id'], $course['category_id']]
);

$banner = asset_url($course['course_image'], 'assets/images/course-default.svg');
$wa = whatsapp_link('Hi, I am interested in the ' . $course['course_name'] . ' course. Please share fees and batch details.');
$faqs = default_faqs();
include __DIR__ . '/header.php';
?>
<section class="page-hero" style="background-image:linear-gradient(120deg,rgba(10,31,68,.92),rgba(11,21,48,.80)),url('<?= e($banner) ?>');background-size:cover;background-position:center">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span>
      <a href="<?= e(url('courses.php')) ?>">Courses</a><span class="sep">/</span>
      <span><?= e($course['course_name']) ?></span>
    </div>
    <?php if ($course['category_name']): ?><span class="hero-badge"><?= e($course['category_name']) ?></span><?php endif; ?>
    <h1><?= e($course['course_name']) ?></h1>
    <p><?= e($course['short_description']) ?></p>
    <div class="hero-actions" style="margin-top:18px">
      <a href="<?= e(url('demo-booking.php?course=' . $course['id'])) ?>" class="btn btn-primary">Book Free Demo</a>
      <a href="<?= e($wa) ?>" target="_blank" rel="noopener" class="btn btn-wa">Enquire on WhatsApp</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid" style="grid-template-columns:1.7fr 1fr;gap:30px;align-items:start">
      <!-- Main -->
      <div class="reveal">
        <?php if ($course['full_description']): ?>
          <h2 style="margin-bottom:12px">Course Overview</h2>
          <div class="post-content" style="margin-bottom:26px"><?= $course['full_description'] ?></div>
        <?php endif; ?>

        <div class="grid g-2" style="margin-bottom:26px">
          <?php if ($course['eligibility']): ?>
          <div class="card" style="padding:20px"><h3 style="font-size:1.05rem;margin-bottom:8px">Eligibility</h3><p style="font-size:.92rem"><?= nl2br(e($course['eligibility'])) ?></p></div>
          <?php endif; ?>
          <?php if ($course['duration']): ?>
          <div class="card" style="padding:20px"><h3 style="font-size:1.05rem;margin-bottom:8px">Duration & Batch</h3><p style="font-size:.92rem"><?= e($course['duration']) ?> · <?= e($course['batch_type']) ?> · <?= e($course['course_mode']) ?></p></div>
          <?php endif; ?>
        </div>

        <?php if ($course['syllabus']): ?>
          <h2 style="margin-bottom:12px">Syllabus Covered</h2>
          <div class="card" style="padding:20px;margin-bottom:26px"><p style="font-size:.95rem"><?= nl2br(e($course['syllabus'])) ?></p></div>
        <?php endif; ?>

        <div class="grid g-2" style="margin-bottom:26px">
          <?php if ($course['study_material_info']): ?>
          <div class="card" style="padding:20px"><h3 style="font-size:1.05rem;margin-bottom:8px">Study Material</h3><p style="font-size:.92rem"><?= nl2br(e($course['study_material_info'])) ?></p></div>
          <?php endif; ?>
          <?php if ($course['mock_test_info']): ?>
          <div class="card" style="padding:20px"><h3 style="font-size:1.05rem;margin-bottom:8px">Mock Tests</h3><p style="font-size:.92rem"><?= nl2br(e($course['mock_test_info'])) ?></p></div>
          <?php endif; ?>
        </div>

        <?php if ($course['faculty_name']): ?>
        <h2 style="margin-bottom:12px">Faculty</h2>
        <div class="card" style="padding:20px;display:flex;gap:16px;align-items:center;margin-bottom:26px">
          <div class="avatar" style="width:64px;height:64px;margin:0;flex-shrink:0"><?= $course['faculty_photo'] ? '<img src="' . e(asset_url($course['faculty_photo'])) . '" alt="' . e($course['faculty_name']) . '">' : e(avatar_initials($course['faculty_name'])) ?></div>
          <div><strong style="color:var(--c-primary);font-size:1.05rem"><?= e($course['faculty_name']) ?></strong><br><span class="muted" style="font-size:.9rem"><?= e($course['faculty_subject']) ?> · <?= e($course['faculty_qual']) ?> · <?= e($course['faculty_exp']) ?></span></div>
        </div>
        <?php endif; ?>

        <h2 style="margin-bottom:12px">Frequently Asked Questions</h2>
        <div class="faq-list"><?= render_faqs(array_slice($faqs, 0, 5)) ?></div>
      </div>

      <!-- Sidebar -->
      <aside class="reveal" style="position:sticky;top:90px">
        <div class="form-card">
          <h3 style="margin-bottom:6px">Course Fees</h3>
          <?php if ($course['offer_fee']): ?>
            <div style="display:flex;align-items:baseline;gap:10px;margin-bottom:6px">
              <span style="font-size:2rem;font-weight:800;color:var(--c-primary)"><?= money($course['offer_fee']) ?></span>
              <?php if ($course['regular_fee']): ?><span style="text-decoration:line-through;color:var(--c-muted)"><?= money($course['regular_fee']) ?></span><?php endif; ?>
            </div>
            <?php if ($course['regular_fee']): ?><span class="badge orange">Save <?= money($course['regular_fee'] - $course['offer_fee']) ?></span><?php endif; ?>
          <?php elseif ($course['regular_fee']): ?>
            <div style="font-size:2rem;font-weight:800;color:var(--c-primary);margin-bottom:6px"><?= money($course['regular_fee']) ?></div>
          <?php else: ?>
            <div style="font-size:1.2rem;font-weight:700;color:var(--c-primary);margin-bottom:6px">Contact for fees</div>
          <?php endif; ?>

          <ul style="margin:18px 0;display:grid;gap:10px">
            <?php foreach ([['Duration', $course['duration']], ['Mode', $course['course_mode']], ['Batch', $course['batch_type']]] as $row): if (!$row[1]) continue; ?>
              <li style="display:flex;justify-content:space-between;font-size:.9rem;border-bottom:1px solid var(--c-line);padding-bottom:8px"><span class="muted"><?= e($row[0]) ?></span><strong style="color:var(--c-ink)"><?= e($row[1]) ?></strong></li>
            <?php endforeach; ?>
          </ul>

          <a href="<?= e(url('demo-booking.php?course=' . $course['id'])) ?>" class="btn btn-primary btn-block" style="margin-bottom:10px">Book Free Demo Class</a>
          <a href="<?= e(url('contact.php?course=' . $course['id'])) ?>" class="btn btn-blue btn-block" style="margin-bottom:10px">Enquire for Admission</a>
          <a href="<?= e($wa) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-block">WhatsApp Now</a>
        </div>
      </aside>
    </div>
  </div>
</section>

<?php if ($related): ?>
<section class="section" style="background:#fff">
  <div class="container">
    <div class="section-head text-center"><span class="eyebrow">Keep Exploring</span><h2>Related Courses</h2></div>
    <div class="grid g-3"><?php foreach ($related as $c) echo render_course_card($c); ?></div>
  </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>
