<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'settings';
$admin_title = 'Site Settings';

$textKeys = [
    'institute_name','tagline','currency_symbol','hero_heading','hero_subheading','about_content',
    'whatsapp_number','phone_number','email','address','map_embed','business_hours',
    'instagram_link','facebook_link','youtube_link','footer_text',
    'primary_color','secondary_color','accent_color',
    'google_analytics','gsc_verification','facebook_pixel',
    'default_meta_title','default_meta_description','default_meta_keywords',
];
$imageKeys = ['logo','favicon','hero_bg_image','hero_student_image'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    foreach ($textKeys as $k) {
        if (array_key_exists($k, $_POST)) {
            save_setting($k, trim((string)$_POST[$k]));
        }
    }
    // Image uploads + removals
    foreach ($imageKeys as $k) {
        if (!empty($_POST['remove_' . $k])) {
            save_setting($k, '');
            continue;
        }
        if (!empty($_FILES[$k]['name'])) {
            $res = handle_upload($k, 'image');
            if ($res['ok']) {
                save_setting($k, $res['file']);
            } else {
                flash('Could not upload ' . $k . ' (' . $res['error'] . ').', 'error');
            }
        }
    }
    flash('Settings saved successfully.');
    header('Location: ' . url('admin/settings.php'));
    exit;
}

$s = all_settings();
function sval($s, $k, $d = '') { return $s[$k] ?? $d; }

include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Site Settings</h1><p>Rebrand your entire website from here. Changes apply instantly across all pages.</p></div>

<form method="post" action="<?= e(url('admin/settings.php')) ?>" enctype="multipart/form-data" data-lock>
  <?= csrf_field() ?>

  <!-- Branding -->
  <div class="card">
    <div class="card-head"><h3>Branding</h3></div>
    <div class="card-body">
      <div class="form-row">
        <div class="fg"><label>Institute Name</label><input class="inp" name="institute_name" value="<?= e(sval($s,'institute_name')) ?>"></div>
        <div class="fg"><label>Tagline</label><input class="inp" name="tagline" value="<?= e(sval($s,'tagline')) ?>"></div>
      </div>
      <div class="form-row">
        <div class="fg"><label>Logo</label><input class="inp" type="file" name="logo" accept="image/*">
          <?php if (sval($s,'logo')): ?><img class="img-preview" src="<?= e(asset_url(sval($s,'logo'))) ?>" alt="logo"><label class="hint"><input type="checkbox" name="remove_logo" value="1"> Remove logo</label><?php endif; ?>
          <span class="hint">JPG, PNG, WEBP. Leave blank to use text logo.</span>
        </div>
        <div class="fg"><label>Favicon</label><input class="inp" type="file" name="favicon" accept="image/*">
          <?php if (sval($s,'favicon')): ?><img class="img-preview" src="<?= e(asset_url(sval($s,'favicon'))) ?>" alt="favicon" style="width:48px;height:48px"><label class="hint"><input type="checkbox" name="remove_favicon" value="1"> Remove favicon</label><?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Theme colors -->
  <div class="card">
    <div class="card-head"><h3>Theme Colors</h3></div>
    <div class="card-body">
      <div class="form-row">
        <div class="fg"><label>Primary (Navy)</label><div class="color-inp"><input type="color" data-sync="pc" value="<?= e(sval($s,'primary_color','#0a1f44')) ?>"><input class="inp" id="pc" name="primary_color" value="<?= e(sval($s,'primary_color','#0a1f44')) ?>"></div></div>
        <div class="fg"><label>Secondary (Blue)</label><div class="color-inp"><input type="color" data-sync="sc" value="<?= e(sval($s,'secondary_color','#1e6fff')) ?>"><input class="inp" id="sc" name="secondary_color" value="<?= e(sval($s,'secondary_color','#1e6fff')) ?>"></div></div>
        <div class="fg"><label>Accent (Saffron)</label><div class="color-inp"><input type="color" data-sync="ac" value="<?= e(sval($s,'accent_color','#ff7a00')) ?>"><input class="inp" id="ac" name="accent_color" value="<?= e(sval($s,'accent_color','#ff7a00')) ?>"></div></div>
      </div>
      <span class="hint">Currency symbol used on fees: <input class="inp" name="currency_symbol" value="<?= e(sval($s,'currency_symbol','₹')) ?>" style="width:80px;display:inline-block"></span>
    </div>
  </div>

  <!-- Hero -->
  <div class="card">
    <div class="card-head"><h3>Hero Section</h3></div>
    <div class="card-body">
      <div class="fg"><label>Hero Heading</label><input class="inp" name="hero_heading" value="<?= e(sval($s,'hero_heading')) ?>"></div>
      <div class="fg"><label>Hero Subheading</label><textarea class="inp" name="hero_subheading"><?= e(sval($s,'hero_subheading')) ?></textarea></div>
      <div class="form-row">
        <div class="fg"><label>Hero Background Image</label><input class="inp" type="file" name="hero_bg_image" accept="image/*">
          <?php if (sval($s,'hero_bg_image')): ?><img class="img-preview" src="<?= e(asset_url(sval($s,'hero_bg_image'))) ?>"><label class="hint"><input type="checkbox" name="remove_hero_bg_image" value="1"> Remove</label><?php endif; ?>
        </div>
        <div class="fg"><label>Hero Student Image</label><input class="inp" type="file" name="hero_student_image" accept="image/*">
          <?php if (sval($s,'hero_student_image')): ?><img class="img-preview" src="<?= e(asset_url(sval($s,'hero_student_image'))) ?>"><label class="hint"><input type="checkbox" name="remove_hero_student_image" value="1"> Remove</label><?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- About -->
  <div class="card">
    <div class="card-head"><h3>About Content</h3></div>
    <div class="card-body">
      <div class="fg"><label>About / Institute Story</label><textarea class="inp" name="about_content" rows="5"><?= e(sval($s,'about_content')) ?></textarea></div>
    </div>
  </div>

  <!-- Contact -->
  <div class="card">
    <div class="card-head"><h3>Contact &amp; Social</h3></div>
    <div class="card-body">
      <div class="form-row">
        <div class="fg"><label>WhatsApp Number</label><input class="inp" name="whatsapp_number" value="<?= e(sval($s,'whatsapp_number')) ?>"><span class="hint">With country code, digits only e.g. 919999999999</span></div>
        <div class="fg"><label>Phone Number</label><input class="inp" name="phone_number" value="<?= e(sval($s,'phone_number')) ?>"></div>
        <div class="fg"><label>Email</label><input class="inp" type="email" name="email" value="<?= e(sval($s,'email')) ?>"></div>
        <div class="fg"><label>Business Hours</label><input class="inp" name="business_hours" value="<?= e(sval($s,'business_hours')) ?>"></div>
        <div class="fg full"><label>Address</label><input class="inp" name="address" value="<?= e(sval($s,'address')) ?>"></div>
        <div class="fg"><label>Instagram Link</label><input class="inp" name="instagram_link" value="<?= e(sval($s,'instagram_link')) ?>"></div>
        <div class="fg"><label>Facebook Link</label><input class="inp" name="facebook_link" value="<?= e(sval($s,'facebook_link')) ?>"></div>
        <div class="fg"><label>YouTube Link</label><input class="inp" name="youtube_link" value="<?= e(sval($s,'youtube_link')) ?>"></div>
        <div class="fg full"><label>Google Map Embed Code</label><textarea class="inp" name="map_embed"><?= e(sval($s,'map_embed')) ?></textarea><span class="hint">Paste the full &lt;iframe&gt; embed code from Google Maps.</span></div>
        <div class="fg full"><label>Footer Text</label><textarea class="inp" name="footer_text"><?= e(sval($s,'footer_text')) ?></textarea></div>
      </div>
    </div>
  </div>

  <!-- Tracking + default SEO -->
  <div class="card">
    <div class="card-head"><h3>Analytics &amp; Default SEO</h3></div>
    <div class="card-body">
      <div class="form-row">
        <div class="fg"><label>Google Analytics ID / Code</label><input class="inp" name="google_analytics" value="<?= e(sval($s,'google_analytics')) ?>"><span class="hint">G-XXXX, UA-XXXX, GTM-XXXX or full snippet.</span></div>
        <div class="fg"><label>Search Console Verification</label><input class="inp" name="gsc_verification" value="<?= e(sval($s,'gsc_verification')) ?>"><span class="hint">Content value of the meta verification tag.</span></div>
        <div class="fg full"><label>Facebook Pixel ID / Code</label><input class="inp" name="facebook_pixel" value="<?= e(sval($s,'facebook_pixel')) ?>"><span class="hint">Pixel ID (digits) or full snippet.</span></div>
        <div class="fg full"><label>Default Meta Title</label><input class="inp" name="default_meta_title" value="<?= e(sval($s,'default_meta_title')) ?>"></div>
        <div class="fg full"><label>Default Meta Description</label><textarea class="inp" name="default_meta_description"><?= e(sval($s,'default_meta_description')) ?></textarea></div>
        <div class="fg full"><label>Default Meta Keywords</label><textarea class="inp" name="default_meta_keywords"><?= e(sval($s,'default_meta_keywords')) ?></textarea></div>
      </div>
    </div>
  </div>

  <button type="submit" class="btn btn-primary">Save All Settings</button>
</form>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
