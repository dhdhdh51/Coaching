<?php
/** Shared blog form fields. Expects $post (may be empty). */
$p = $post ?? [];
function pf($p, $k, $d = '') { return $p[$k] ?? $d; }
?>
<div class="card">
  <div class="card-head"><h3>Post Content</h3></div>
  <div class="card-body">
    <div class="form-row">
      <div class="fg full"><label>Title</label><input class="inp" name="title" value="<?= e(pf($p,'title')) ?>" required></div>
      <div class="fg"><label>Slug</label><input class="inp" name="slug" value="<?= e(pf($p,'slug')) ?>"><span class="hint">Leave blank to auto-generate.</span></div>
      <div class="fg"><label>Category</label><input class="inp" name="category" value="<?= e(pf($p,'category')) ?>"></div>
      <div class="fg"><label>Author</label><input class="inp" name="author" value="<?= e(pf($p,'author','Admin')) ?>"></div>
      <div class="fg"><label>Featured Image</label><input class="inp" type="file" name="featured_image" accept="image/*">
        <?php if (pf($p,'featured_image')): ?><img class="img-preview" src="<?= e(asset_url(pf($p,'featured_image'))) ?>"><?php endif; ?>
      </div>
      <div class="fg full"><label>Content (HTML allowed)</label><textarea class="inp" name="content" rows="12"><?= e(pf($p,'content')) ?></textarea></div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-head"><h3>Publishing &amp; SEO</h3></div>
  <div class="card-body">
    <div class="form-row">
      <div class="fg"><label>Status</label><select class="inp" name="status">
        <option value="draft" <?= pf($p,'status')==='draft'?'selected':'' ?>>Draft</option>
        <option value="published" <?= pf($p,'status')==='published'?'selected':'' ?>>Published</option>
      </select></div>
      <div class="fg"><label>Publish Date</label><input class="inp" type="datetime-local" name="published_at" value="<?= e(pf($p,'published_at') ? date('Y-m-d\TH:i', strtotime(pf($p,'published_at'))) : date('Y-m-d\TH:i')) ?>"></div>
      <div class="fg full"><label>Meta Title</label><input class="inp" name="meta_title" value="<?= e(pf($p,'meta_title')) ?>"></div>
      <div class="fg full"><label>Meta Description</label><textarea class="inp" name="meta_description"><?= e(pf($p,'meta_description')) ?></textarea></div>
      <div class="fg"><label>Meta Keywords</label><input class="inp" name="meta_keywords" value="<?= e(pf($p,'meta_keywords')) ?>"></div>
      <div class="fg"><label>Canonical URL</label><input class="inp" name="canonical_url" value="<?= e(pf($p,'canonical_url')) ?>"></div>
      <div class="fg full"><label>Schema JSON-LD</label><textarea class="inp" name="schema_json" style="font-family:monospace"><?= e(pf($p,'schema_json')) ?></textarea></div>
    </div>
  </div>
</div>
