<?php
/** Shared batch form fields. Expects $b (may be empty), $courses, $facultyList. */
$b = $batch ?? [];
function bf($b, $k, $d = '') { return $b[$k] ?? $d; }
?>
<div class="card"><div class="card-body">
  <div class="form-row">
    <div class="fg"><label>Batch Name</label><input class="inp" name="batch_name" value="<?= e(bf($b,'batch_name')) ?>" required></div>
    <div class="fg"><label>Course</label><select class="inp" name="course_id"><option value="">Select course</option>
      <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)bf($b,'course_id')===(int)$c['id']?'selected':'' ?>><?= e($c['course_name']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="fg"><label>Faculty</label><select class="inp" name="faculty_id"><option value="">None</option>
      <?php foreach ($facultyList as $f): ?><option value="<?= (int)$f['id'] ?>" <?= (int)bf($b,'faculty_id')===(int)$f['id']?'selected':'' ?>><?= e($f['name']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="fg"><label>Class Days</label><input class="inp" name="class_days" value="<?= e(bf($b,'class_days')) ?>" placeholder="e.g. Mon, Wed, Fri"></div>
    <div class="fg"><label>Start Date</label><input class="inp" type="date" name="start_date" value="<?= e(bf($b,'start_date')) ?>"></div>
    <div class="fg"><label>End Date</label><input class="inp" type="date" name="end_date" value="<?= e(bf($b,'end_date')) ?>"></div>
    <div class="fg"><label>Start Time</label><input class="inp" type="time" name="start_time" value="<?= e(bf($b,'start_time')) ?>"></div>
    <div class="fg"><label>End Time</label><input class="inp" type="time" name="end_time" value="<?= e(bf($b,'end_time')) ?>"></div>
    <div class="fg"><label>Available Seats</label><input class="inp" type="number" name="available_seats" value="<?= e(bf($b,'available_seats','0')) ?>"></div>
    <div class="fg"><label>Mode</label><select class="inp" name="course_mode">
      <?php foreach (['Offline','Online','Hybrid'] as $m): ?><option <?= bf($b,'course_mode','Offline')===$m?'selected':'' ?>><?= $m ?></option><?php endforeach; ?>
    </select></div>
    <div class="fg"><label>Status</label><label class="hint"><input type="checkbox" name="is_active" value="1" <?= (!$b || bf($b,'is_active'))?'checked':'' ?>> Active</label></div>
  </div>
</div></div>
