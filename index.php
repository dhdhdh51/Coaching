<?php
require_once __DIR__ . '/config.php';

$page_key = 'home';
$active    = 'home';

// Data
$featured = fetch_all(
    'SELECT c.*, cc.category_name, cc.category_slug FROM courses c
     LEFT JOIN course_categories cc ON cc.id = c.category_id
     WHERE c.is_active = 1 ORDER BY c.is_featured DESC, c.id ASC LIMIT 9'
);
$results = fetch_all('SELECT * FROM results WHERE is_active = 1 ORDER BY id DESC LIMIT 6');
$faculty = fetch_all('SELECT * FROM faculty WHERE is_active = 1 ORDER BY id ASC LIMIT 4');
$batches = fetch_all(
    'SELECT b.*, c.course_name, f.name AS faculty_name FROM batches b
     LEFT JOIN courses c ON c.id = b.course_id
     LEFT JOIN faculty f ON f.id = b.faculty_id
     WHERE b.is_active = 1 ORDER BY b.start_date ASC LIMIT 6'
);
$materials = fetch_all('SELECT * FROM study_materials WHERE is_active = 1 ORDER BY id DESC LIMIT 6');
$testimonials = fetch_all('SELECT * FROM testimonials WHERE is_active = 1 ORDER BY id DESC LIMIT 6');

$heroBg = asset_url(setting('hero_bg_image'));
$heroStudent = asset_url(setting('hero_student_image'), 'assets/images/hero-default.svg');

$faqs = default_faqs();
$seo_overrides = ['schema_json' => organization_schema()];

include __DIR__ . '/header.php';
?>

<!-- ============ HERO ============ -->
<section class="hero <?= $heroBg ? 'has-bg' : '' ?>" <?= $heroBg ? 'style="background-image:linear-gradient(120deg,rgba(10,31,68,.92),rgba(11,21,48,.78)),url(\'' . e($heroBg) . '\')"' : '' ?>>
  <div class="container">
    <div class="hero-copy">
      <span class="hero-badge"><span class="dot"></span> Admissions Open &mdash; New Batches Starting Soon</span>
      <h1><?= e(setting('hero_heading', 'Build Your Future With The Right Guidance')) ?></h1>
      <p class="sub"><?= e(setting('hero_subheading')) ?></p>
      <div class="hero-actions">
        <a href="<?= e(url('demo-booking.php')) ?>" class="btn btn-primary">Book Free Demo Class</a>
        <a href="<?= e(url('courses.php')) ?>" class="btn btn-ghost">Explore Courses</a>
        <a href="<?= e(whatsapp_link('Hi, I want to know about your courses and free demo class.')) ?>" target="_blank" rel="noopener" class="btn btn-wa">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.8 4.9-1.3A10 10 0 1 0 12 2zm4.4 12c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.2.2-.3.2-.5.1a6.6 6.6 0 0 1-3.2-2.8c-.2-.4.2-.4.6-1.2.1-.2 0-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.7.7-1 1.6-1 2.6.1 1.5 1 2.8 1.2 3 .1.2 2 3.1 4.9 4.3 1.8.7 2.5.8 3.3.7.5-.1 1.4-.6 1.6-1.2.2-.6.2-1 .1-1.2 0-.1-.2-.2-.4-.3z"/></svg>
          WhatsApp Now
        </a>
      </div>
      <div class="hero-stats">
        <div class="hs"><b><span data-count="500" data-suffix="+">0</span></b><span>Selections</span></div>
        <div class="hs"><b><span data-count="15" data-suffix="+">0</span></b><span>Years Experience</span></div>
        <div class="hs"><b><span data-count="10000" data-suffix="+">0</span></b><span>Students Trained</span></div>
      </div>
    </div>

    <div class="hero-visual">
      <div class="photo"><img src="<?= e($heroStudent) ?>" alt="Successful students"></div>
      <div class="float-card fc1">
        <div class="fi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg></div>
        <div><b>500+</b><span>Selections</span></div>
      </div>
      <div class="float-card fc2">
        <div class="fi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/></svg></div>
        <div><b>Expert</b><span>Faculty</span></div>
      </div>
      <div class="float-card fc3">
        <div class="fi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
        <div><b>Daily</b><span>Mock Tests</span></div>
      </div>
      <div class="float-card fc4">
        <div class="fi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        <div><b>Affordable</b><span>Fees</span></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ TRUST STRIP ============ -->
<section class="trust-strip">
  <div class="container">
    <div class="trust-grid">
      <?php
      $trust = [
        ['Expert Faculty','M12 14l9-5-9-5-9 5 9 5zM12 14v7'],
        ['Regular Mock Tests','M9 11l3 3L22 4'],
        ['Personal Guidance','M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2'],
        ['Updated Material','M4 19.5A2.5 2.5 0 0 1 6.5 17H20'],
        ['Affordable Fees','M12 1v22'],
        ['Demo Class Available','M8 2v4M16 2v4M3 10h18'],
      ];
      foreach ($trust as $t): ?>
        <div class="trust-item">
          <span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="<?= $t[1] ?>"/></svg></span>
          <?= e($t[0]) ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ COURSES ============ -->
<section class="section" id="courses">
  <div class="container">
    <div class="section-head text-center">
      <span class="eyebrow">Our Programs</span>
      <h2>Popular Courses Built For Selection</h2>
      <p>Structured, exam-focused courses with concept building, daily practice and regular mock tests.</p>
    </div>
    <div class="grid g-3">
      <?php foreach ($featured as $c) echo render_course_card($c); ?>
    </div>
    <div class="text-center" style="margin-top:36px">
      <a href="<?= e(url('courses.php')) ?>" class="btn btn-blue">View All Courses</a>
    </div>
  </div>
</section>

<!-- ============ WHY CHOOSE US (BENTO) ============ -->
<section class="section" style="background:#fff">
  <div class="container">
    <div class="section-head text-center">
      <span class="eyebrow">Why Choose Us</span>
      <h2>Everything You Need To Crack Your Exam</h2>
      <p>A complete preparation ecosystem designed around your success.</p>
    </div>
    <div class="bento">
      <?php
      $why = [
        ['Experienced Faculty','Learn from mentors with years of result-oriented teaching experience.','M12 14l9-5-9-5-9 5 9 5z',true],
        ['Structured Study Plan','Day-wise, topic-wise plans so you always know what to study next.','M9 11l3 3L22 4',false],
        ['Daily Practice Sets','Sharpen accuracy and speed with fresh practice questions every day.','M4 19.5A2.5 2.5 0 0 1 6.5 17H20',false],
        ['Weekly Mock Tests','Real exam-pattern mocks with detailed performance analysis.','M9 11l3 3L22 4',false],
        ['Doubt Support','Regular doubt-clearing sessions and one-on-one mentor guidance.','M21 11.5a8.38 8.38 0 0 1-9 8.5 8.5 8.5 0 0 1-9-8.5',false],
        ['Performance Tracking','Track your rank, accuracy and weak areas after every test.','M3 3v18h18',false],
        ['Updated Current Affairs','Daily and monthly current affairs capsules tailored to your exam.','M4 4h16v16H4z',false],
        ['Career Guidance','Right course selection, exam strategy and post-result counselling.','M2 3h20',false],
      ];
      foreach ($why as $w): ?>
        <div class="b-card <?= $w[3] ? 'feature span2' : '' ?> reveal">
          <span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="<?= $w[2] ?>"/></svg></span>
          <h3><?= e($w[0]) ?></h3>
          <p><?= e($w[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ COUNTERS ============ -->
<section class="section counters">
  <div class="container">
    <div class="counter-grid">
      <div class="counter reveal"><div class="num"><span data-count="10000">0</span><span class="accent">+</span></div><div class="lbl">Students Trained</div></div>
      <div class="counter reveal"><div class="num"><span data-count="500">0</span><span class="accent">+</span></div><div class="lbl">Selections Achieved</div></div>
      <div class="counter reveal"><div class="num"><span data-count="15">0</span><span class="accent">+</span></div><div class="lbl">Years of Experience</div></div>
      <div class="counter reveal"><div class="num"><span data-count="<?= max(1, count_rows('batches','is_active=1')) ?>">0</span><span class="accent">+</span></div><div class="lbl">Active Batches</div></div>
    </div>
  </div>
</section>

<!-- ============ RESULTS ============ -->
<?php if ($results): ?>
<section class="section" id="results">
  <div class="container">
    <div class="section-head text-center">
      <span class="eyebrow">Our Results</span>
      <h2>Success Stories That Inspire</h2>
      <p>Real students, real selections. Your name could be next on this wall of achievers.</p>
    </div>
    <div class="grid g-3">
      <?php foreach ($results as $r) echo render_result_card($r); ?>
    </div>
    <div class="text-center" style="margin-top:36px">
      <a href="<?= e(url('results.php')) ?>" class="btn btn-blue">View All Results</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ FACULTY ============ -->
<?php if ($faculty): ?>
<section class="section" style="background:#fff">
  <div class="container">
    <div class="section-head text-center">
      <span class="eyebrow">Meet The Mentors</span>
      <h2>Learn From Expert Faculty</h2>
      <p>Experienced teachers who simplify tough concepts and keep you exam-ready.</p>
    </div>
    <div class="grid g-4">
      <?php foreach ($faculty as $f) echo render_faculty_card($f); ?>
    </div>
    <div class="text-center" style="margin-top:36px">
      <a href="<?= e(url('faculty.php')) ?>" class="btn btn-outline">See All Faculty</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ BATCHES ============ -->
<?php if ($batches): ?>
<section class="section">
  <div class="container">
    <div class="section-head text-center">
      <span class="eyebrow">Class Schedule</span>
      <h2>Upcoming Batches &amp; Timetable</h2>
      <p>Pick a batch that fits your routine. Limited seats &mdash; reserve early.</p>
    </div>
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>Course</th><th>Batch</th><th>Days</th><th>Timing</th><th>Faculty</th><th>Mode</th><th>Seats</th></tr></thead>
        <tbody>
        <?php foreach ($batches as $b): ?>
          <tr>
            <td><strong><?= e($b['course_name'] ?? '-') ?></strong></td>
            <td><?= e($b['batch_name']) ?></td>
            <td><?= e($b['class_days']) ?></td>
            <td><?= e(fmt_date($b['start_time'] ? '2000-01-01 ' . $b['start_time'] : null, 'g:i A')) ?> &ndash; <?= e(fmt_date($b['end_time'] ? '2000-01-01 ' . $b['end_time'] : null, 'g:i A')) ?></td>
            <td><?= e($b['faculty_name'] ?? '-') ?></td>
            <td><span class="badge blue"><?= e($b['course_mode']) ?></span></td>
            <td><span class="badge <?= ((int)$b['available_seats'] > 0) ? 'green' : 'red' ?>"><?= (int)$b['available_seats'] > 0 ? (int)$b['available_seats'] . ' left' : 'Full' ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="text-center" style="margin-top:30px">
      <a href="<?= e(url('demo-booking.php')) ?>" class="btn btn-primary">Reserve Your Seat Now</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ STUDY MATERIAL ============ -->
<?php if ($materials): ?>
<section class="section" style="background:#fff">
  <div class="container">
    <div class="section-head text-center">
      <span class="eyebrow">Free Resources</span>
      <h2>Download Study Material</h2>
      <p>Notes, previous year papers, mock tests and current affairs &mdash; all in one place.</p>
    </div>
    <div class="grid g-3">
      <?php foreach ($materials as $m): ?>
        <div class="material-card reveal">
          <div class="mtop">
            <span class="micon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></span>
            <div><h3><?= e($m['title']) ?></h3><span class="chip"><?= e($m['category']) ?></span></div>
          </div>
          <p><?= e($m['description']) ?></p>
          <a href="<?= e(url('study-material.php')) ?>" class="btn btn-outline btn-sm"><?= $m['access_type'] === 'enquiry' ? 'Get Access' : 'Download' ?></a>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center" style="margin-top:36px">
      <a href="<?= e(url('study-material.php')) ?>" class="btn btn-blue">Browse All Material</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ TESTIMONIALS ============ -->
<?php if ($testimonials): ?>
<section class="section">
  <div class="container">
    <div class="section-head text-center">
      <span class="eyebrow">Student Reviews</span>
      <h2>What Our Students Say</h2>
      <p>Genuine feedback from students who prepared with us.</p>
    </div>
    <div class="grid g-3">
      <?php foreach ($testimonials as $t) echo render_testimonial_card($t); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ FREE DEMO CTA ============ -->
<section class="section-sm">
  <div class="container">
    <div class="cta-band reveal">
      <h2>Start Your Preparation With A Free Demo Class</h2>
      <p>Meet our faculty, understand the teaching method and choose the right course before admission.</p>
      <div class="hero-actions">
        <a href="<?= e(url('demo-booking.php')) ?>" class="btn btn-light">Book Free Demo</a>
        <a href="<?= e(tel_link()) ?>" class="btn btn-ghost">Call Now</a>
        <a href="<?= e(whatsapp_link('Hi, I would like to book a free demo class.')) ?>" target="_blank" rel="noopener" class="btn btn-wa">WhatsApp Now</a>
      </div>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="section" style="background:#fff">
  <div class="container" style="max-width:840px">
    <div class="section-head text-center">
      <span class="eyebrow">FAQ</span>
      <h2>Frequently Asked Questions</h2>
      <p>Everything you need to know before you enroll.</p>
    </div>
    <div class="faq-list">
      <?= render_faqs($faqs) ?>
    </div>
  </div>
</section>
<script type="application/ld+json"><?= faq_schema($faqs) ?></script>

<?php include __DIR__ . '/footer.php'; ?>
