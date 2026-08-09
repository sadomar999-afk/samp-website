<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Screenshots — WTLS Clone Beta v0.1', 'content');
$items = [];
try { $items = db()->query("SELECT * FROM web_media WHERE type='screenshot' ORDER BY id DESC LIMIT 40")->fetchAll(); } catch (Throwable $e) {}
?>
<div class="wrap">
  <div class="breadcrumbs"><a href="<?= h(url('index.php')) ?>">Home</a> / Content / Screenshots</div>
  <h1>Screenshots</h1>
  <div class="panel">
    <?php if (!$items): ?>
      <p class="muted">No screenshots published yet.</p>
    <?php else: foreach ($items as $v): ?>
      <div class="list-row">
        <div class="thumb-sm"></div>
        <div>
          <strong><?= h($v['title']) ?></strong>
          <div class="meta"><?= h($v['author']) ?> · <?= (int)$v['likes'] ?> likes</div>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>
<?php render_footer(); ?>
