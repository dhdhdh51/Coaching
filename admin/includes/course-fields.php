<?php
/** Shared course form fields. Expects $course array (may be empty) and $categories, $facultyList. */
$c = $course ?? [];
function cf($c, $k, $d = '') { return $c[$k] ?? $d; }
?>
<div class="card">
  <div class="card-head"><h3>Course Details</h3></div>
  <div class="card-body">
    <div class="form-row">
      <div class="fg"><label>Course Name</label><input class="inp" name="course_name" value="<?= e(cf($c,'course_name')) ?>" required></div>
      <div class="fg"><label>Slug</label><input class="inp" name="course_slug" value="<?= e(cf($c,'course_slug')) ?>"><span class="hint">Leave blank to auto-generate.</span></div>
      <div class="fg"><label>Category</label><select class="inp" name="category_id"><option value="">Uncategorised</option>
        <?php foreach ($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (int)cf($c,'category_id') === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['category_name']) ?></option><?php endforeach; ?>
      </select></div>
      <div class="fg"><label>Assigned Faculty</label><select class="inp" name="faculty_id"><option value="">None</option>
        <?php foreach ($facultyList as $f): ?><option value="<?= (int)$f['id'] ?>" <?= (int)cf($c,'faculty_id') === (int)$f['id'] ? 'selected' : '' ?>><?= e($f['name']) ?></option><?php endforeach; ?>
      </select></div>
      <div class="fg full"><label>Short Description</label><input class="inp" name="short_description" maxlength="300" value="<?= e(cf($c,'short_description')) ?>"></div>
      <div class="fg full"><label>Full Description (HTML allowed)</label><textarea class="inp" name="full_description" rows="5"><?= e(cf($c,'full_description')) ?></textarea></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-head"><h3>Pricing &amp; Format</h3></div>
  <div class="card-body">
    <div class="form-row">
      <div class="fg"><label>Duration</label><input class="inp" name="duration" value="<?= e(cf($c,'duration')) ?>" placeholder="e.g. 6 Months"></div>
      <div class="fg"><label>Batch Type</label><input class="inp" name="batch_type" value="<?= e(cf($c,'batch_type')) ?>" placeholder="e.g. Weekend"></div>
      <div class="fg"><label>Regular Fee</label><input class="inp" type="number" step="0.01" name="regular_fee" value="<?= e(cf($c,'regular_fee')) ?>"></div>
      <div class="fg"><label>Offer Fee</label><input class="inp" type="number" step="0.01" name="offer_fee" value="<?= e(cf($c,'offer_fee')) ?>"></div>
      <div class="fg"><label>Mode</label><select class="inp" name="course_mode">
        <?php foreach (['Offline','Online','Hybrid'] as $m): ?><option <?= cf($c,'course_mode','Offline')===$m?'selected':'' ?>><?= $m ?></option><?php endforeach; ?>
      </select></div>
      <div class="fg"><label>Course Image</label><input class="inp" type="file" name="course_image" accept="image/*">
        <?php if (cf($c,'course_image')): ?><img class="img-preview" src="<?= e(asset_url(cf($c,'course_image'))) ?>"><?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-head"><h3>Curriculum</h3></div>
  <div class="card-body">
    <div class="form-row">
      <div class="fg full"><label>Eligibility</label><textarea class="inp" name="eligibility"><?= e(cf($c,'eligibility')) ?></textarea></div>
      <div class="fg full"><label>Syllabus</label><textarea class="inp" name="syllabus"><?= e(cf($c,'syllabus')) ?></textarea></div>
      <div class="fg"><label>Study Material Info</label><textarea class="inp" name="study_material_info"><?= e(cf($c,'study_material_info')) ?></textarea></div>
      <div class="fg"><label>Mock Test Info</label><textarea class="inp" name="mock_test_info"><?= e(cf($c,'mock_test_info')) ?></textarea></div>
    </div>
    <div style="display:flex;gap:24px;flex-wrap:wrap;margin-top:8px">
      <label class="hint"><input type="checkbox" name="is_featured" value="1" <?= cf($c,'is_featured')?'checked':'' ?>> Featured course</label>
      <label class="hint"><input type="checkbox" name="is_active" value="1" <?= (!$c || cf($c,'is_active'))?'checked':'' ?>> Active / visible</label>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-head"><h3>Course SEO (optional)</h3></div>
  <div class="card-body">
    <div class="form-row">
      <div class="fg full"><label>Meta Title</label><input class="inp" name="meta_title" value="<?= e(cf($c,'meta_title')) ?>"></div>
      <div class="fg full"><label>Meta Description</label><textarea class="inp" name="meta_description"><?= e(cf($c,'meta_description')) ?></textarea></div>
      <div class="fg full"><label>Meta Keywords</label><input class="inp" name="meta_keywords" value="<?= e(cf($c,'meta_keywords')) ?>"></div>
      <div class="fg full"><label>Schema JSON-LD</label><textarea class="inp" name="schema_json" style="font-family:monospace"><?= e(cf($c,'schema_json')) ?></textarea></div>
    </div>
  </div>
</div>
