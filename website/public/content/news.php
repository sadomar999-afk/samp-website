<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('News — WTLS Clone Beta v0.1', 'content');

$id = (int)($_GET['id'] ?? 0);
try {
    if ($id > 0) {
        $st = db()->prepare('SELECT * FROM web_news WHERE id = ?');
        $st->execute([$id]);
        $item = $st->fetch();
    } else {
        $items = db()->query('SELECT * FROM web_news ORDER BY id DESC LIMIT 50')->fetchAll();
    }
} catch (Throwable $e) {
    $item = null;
    $items = [];
}
?>
<div class="wrap">
  <div class="breadcrumbs"><a href="<?= h(url('index.php')) ?>">Home</a> / Content / News</div>
  <h1>News</h1>
  <?php if ($id > 0): ?>
    <?php if (!$item): ?><p class="muted">Not found.</p>
    <?php else: ?>
      <div class="panel">
        <h2 style="text-transform:none;font-size:1.4rem;color:#fff"><?= h($item['title']) ?></h2>
        <p class="meta muted"><?= h($item['author']) ?> · <?= h(time_ago((int)$item['created_at'])) ?></p>
        <div style="margin-top:14px;white-space:pre-wrap"><?= h($item['body']) ?></div>
      </div>
    <?php endif; ?>
  <?php else: ?>
    <div class="panel">
      <?php foreach ($items as $n): ?>
        <div class="list-row">
          <div class="thumb-sm"></div>
          <div>
            <a href="?id=<?= (int)$n['id'] ?>"><strong><?= h($n['title']) ?></strong></a>
            <div class="meta"><?= h($n['category']) ?> · <?= h(time_ago((int)$n['created_at'])) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($items)): ?><p class="muted">No news posts.</p><?php endif; ?>
    </div>
  <?php endif; ?>
</div>
<?php render_footer(); ?>
