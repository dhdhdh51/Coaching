<?php
require_once __DIR__ . '/config.php';
$page_key = 'about';
$active   = 'about';

$faculty = fetch_all('SELECT * FROM faculty WHERE is_active = 1 ORDER BY id ASC LIMIT 4');
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>About Us</span></div>
    <h1>About <?= e(setting('institute_name')) ?></h1>
    <p><?= e(setting('tagline')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid g-2" style="align-items:center">
      <div class="reveal">
        <span class="eyebrow">Our Story</span>
        <h2 style="margin-bottom:14px">Guiding Aspirants Toward Government Jobs</h2>
        <p style="margin-bottom:14px"><?= nl2br(e(setting('about_content'))) ?></p>
        <div class="hero-actions" style="margin-top:8px">
          <a href="<?= e(url('demo-booking.php')) ?>" class="btn btn-primary">Book Free Demo</a>
          <a href="<?= e(url('courses.php')) ?>" class="btn btn-outline">View Courses</a>
        </div>
      </div>
      <div class="reveal">
        <div class="hero-visual" style="max-width:none">
          <div class="photo" style="aspect-ratio:4/3;border-radius:22px"><img src="<?= e(asset_url(setting('hero_student_image'),'assets/images/hero-default.svg')) ?>" alt="Our institute"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" style="background:#fff">
  <div class="container">
    <div class="grid g-3">
      <div class="why-card reveal">
        <span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></span>
        <h3>Our Mission</h3>
        <p>To make high-quality, affordable competitive exam coaching accessible to every aspirant and turn their government job dream into reality.</p>
      </div>
      <div class="why-card reveal">
        <span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span>
        <h3>Our Vision</h3>
        <p>To become the most trusted coaching institute in the region, known for results, integrity and student-first mentorship.</p>
      </div>
      <div class="why-card reveal">
        <span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4 2 7L12 16l-6.5 4 2-7L2 9h7z"/></svg></span>
        <h3>Our Values</h3>
        <p>Discipline, honesty and consistency. We believe genuine guidance and hard work always lead to success.</p>
      </div>
    </div>
  </div>
</section>

<!-- Director message -->
<section class="section">
  <div class="container">
    <div class="card reveal" style="padding:34px">
      <span class="eyebrow">Director's Message</span>
      <h2 style="margin-bottom:14px">A Word From Our Founder</h2>
      <p style="font-style:italic;font-size:1.05rem;color:var(--c-ink)">"When I started this institute, my goal was simple &mdash; to give sincere aspirants the structured guidance and honest mentorship I wished I had during my own preparation. Today, every selection by our students reaffirms that mission. If you are willing to work hard, we promise to walk this journey with you, every single day."</p>
      <p style="margin-top:14px"><strong style="color:var(--c-primary)">&mdash; Founder &amp; Director, <?= e(setting('institute_name')) ?></strong></p>
    </div>
  </div>
</section>

<!-- Achievement timeline -->
<section class="section" style="background:#fff">
  <div class="container" style="max-width:820px">
    <div class="section-head text-center"><span class="eyebrow">Our Journey</span><h2>Achievement Timeline</h2></div>
    <?php
    $timeline = [
      ['Foundation','Started with a single classroom and a vision to transform exam preparation.'],
      ['First 100 Selections','Crossed our first major milestone of 100 student selections.'],
      ['Digital Expansion','Launched online and hybrid batches to reach students everywhere.'],
      ['500+ Selections','Built a strong wall of achievers across SSC, Railway and Banking exams.'],
    ];
    foreach ($timeline as $i => $tl): ?>
      <div class="card reveal" style="padding:20px 24px;margin-bottom:14px;display:flex;gap:18px;align-items:flex-start">
        <span class="brand-logo-fallback" style="flex-shrink:0"><?= $i + 1 ?></span>
        <div><h3 style="font-size:1.1rem;margin-bottom:4px"><?= e($tl[0]) ?></h3><p style="font-size:.92rem"><?= e($tl[1]) ?></p></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php if ($faculty): ?>
<section class="section">
  <div class="container">
    <div class="section-head text-center"><span class="eyebrow">Our Team</span><h2>Faculty &amp; Mentors</h2></div>
    <div class="grid g-4"><?php foreach ($faculty as $f) echo render_faculty_card($f); ?></div>
  </div>
</section>
<?php endif; ?>

<!-- Facilities + Map -->
<section class="section" style="background:#fff">
  <div class="container">
    <div class="grid g-2" style="align-items:center">
      <div class="reveal">
        <span class="eyebrow">Centre Facilities</span>
        <h2 style="margin-bottom:16px">A Learning Environment Built For Focus</h2>
        <ul style="display:grid;gap:12px">
          <?php foreach (['Spacious, well-lit classrooms','Digital smart-board teaching','Dedicated doubt-clearing zones','Library & study material access','Regular mock test infrastructure','Friendly, supportive staff'] as $fac): ?>
            <li style="display:flex;gap:10px;align-items:center;font-weight:600;color:var(--c-ink)">
              <span style="width:24px;height:24px;border-radius:50%;background:rgba(16,185,129,.15);color:#0a8a5f;display:grid;place-items:center;flex-shrink:0">✓</span><?= e($fac) ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="reveal">
        <div class="table-wrap" style="padding:8px"><?= setting('map_embed') ?></div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
