<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Videos — WTLS Clone Beta v0.1', 'content');
$items = [];
try { $items = db()->query("SELECT * FROM web_media WHERE type='video' ORDER BY id DESC LIMIT 40")->fetchAll(); } catch (Throwable $e) {}
?>
<div class="wrap">
  <div class="breadcrumbs"><a href="<?= h(url('index.php')) ?>">Home</a> / Content / Videos</div>
  <h1>Videos</h1>
  <div class="panel">
    <?php if (!$items): ?>
      <p class="muted">No videos yet. Players can request uploads via forums.</p>
    <?php else: foreach ($items as $v): ?>
      <div class="list-row">
        <div class="thumb-sm"></div>
        <div>
          <strong><?= h($v['title']) ?></strong>
          <div class="meta"><?= h($v['author']) ?> · <?= (int)$v['likes'] ?> likes · <?= h(time_ago((int)$v['created_at'])) ?></div>
          <?php if ($v['url']): ?><a href="<?= h($v['url']) ?>" target="_blank">Watch</a><?php endif; ?>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>
<?php render_footer(); ?>
