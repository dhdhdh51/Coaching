<?php
/** Shared result form fields. Expects $result (may be empty), $courses. */
$r = $result ?? [];
function rf($r, $k, $d = '') { return $r[$k] ?? $d; }
?>
<div class="card"><div class="card-body">
  <div class="form-row">
    <div class="fg"><label>Student Name</label><input class="inp" name="student_name" value="<?= e(rf($r,'student_name')) ?>" required></div>
    <div class="fg"><label>Exam Name</label><input class="inp" name="exam_name" value="<?= e(rf($r,'exam_name')) ?>"></div>
    <div class="fg"><label>Rank / Achievement</label><input class="inp" name="achievement" value="<?= e(rf($r,'achievement')) ?>" placeholder="e.g. Selected - SI / Rank 142"></div>
    <div class="fg"><label>Year</label><input class="inp" name="result_year" value="<?= e(rf($r,'result_year')) ?>" placeholder="e.g. 2025"></div>
    <div class="fg"><label>Course</label><select class="inp" name="course_id"><option value="">None</option>
      <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)rf($r,'course_id')===(int)$c['id']?'selected':'' ?>><?= e($c['course_name']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="fg"><label>Student Photo</label><input class="inp" type="file" name="student_photo" accept="image/*">
      <?php if (rf($r,'student_photo')): ?><img class="img-preview" style="border-radius:50%" src="<?= e(asset_url(rf($r,'student_photo'))) ?>"><?php endif; ?>
    </div>
    <div class="fg full"><label>Achievement Description / Quote</label><textarea class="inp" name="description"><?= e(rf($r,'description')) ?></textarea></div>
    <div class="fg"><label>Status</label><label class="hint"><input type="checkbox" name="is_active" value="1" <?= (!$r || rf($r,'is_active'))?'checked':'' ?>> Active / visible</label></div>
  </div>
</div></div>
