<?php
/** Shared faculty form fields. Expects $f (may be empty). */
$f = $facrow ?? [];
function ff($f, $k, $d = '') { return $f[$k] ?? $d; }
?>
<div class="card">
  <div class="card-body">
    <div class="form-row">
      <div class="fg"><label>Full Name</label><input class="inp" name="name" value="<?= e(ff($f,'name')) ?>" required></div>
      <div class="fg"><label>Subject</label><input class="inp" name="subject" value="<?= e(ff($f,'subject')) ?>"></div>
      <div class="fg"><label>Qualification</label><input class="inp" name="qualification" value="<?= e(ff($f,'qualification')) ?>"></div>
      <div class="fg"><label>Experience</label><input class="inp" name="experience" value="<?= e(ff($f,'experience')) ?>" placeholder="e.g. 10+ Years"></div>
      <div class="fg"><label>Specialization</label><input class="inp" name="specialization" value="<?= e(ff($f,'specialization')) ?>"></div>
      <div class="fg"><label>Social / Profile Link</label><input class="inp" name="social_link" value="<?= e(ff($f,'social_link')) ?>"></div>
      <div class="fg full"><label>Short Bio</label><textarea class="inp" name="bio"><?= e(ff($f,'bio')) ?></textarea></div>
      <div class="fg"><label>Photo</label><input class="inp" type="file" name="photo" accept="image/*">
        <?php if (ff($f,'photo')): ?><img class="img-preview" src="<?= e(asset_url(ff($f,'photo'))) ?>"><?php endif; ?>
      </div>
      <div class="fg"><label>Status</label><label class="hint"><input type="checkbox" name="is_active" value="1" <?= (!$f || ff($f,'is_active'))?'checked':'' ?>> Active / visible</label></div>
    </div>
  </div>
</div>
