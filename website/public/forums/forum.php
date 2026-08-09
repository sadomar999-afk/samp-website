<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
$id = (int)($_GET['id'] ?? 0);
$cat = null;
$topics = [];
try {
    $st = db()->prepare('SELECT * FROM web_forum_cats WHERE id = ?');
    $st->execute([$id]);
    $cat = $st->fetch();
    $st = db()->prepare('SELECT * FROM web_forum_topics WHERE cat_id = ? ORDER BY updated_at DESC LIMIT 100');
    $st->execute([$id]);
    $topics = $st->fetchAll();
} catch (Throwable $e) {}
render_header(($cat['name'] ?? 'Forum') . ' — WTLS Clone Beta v0.1', 'forums');
?>
<div class="wrap">
  <div class="breadcrumbs"><a href="<?= h(url('forums/index.php')) ?>">Forums</a> / <?= h($cat['name'] ?? '') ?></div>
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
    <h1><?= h($cat['name'] ?? 'Forum') ?></h1>
    <?php if (current_web_user() && $cat): ?>
      <a class="btn-pink" href="<?= h(url('forums/new.php?cat='.$id)) ?>">New topic</a>
    <?php endif; ?>
  </div>
  <div class="panel">
    <table class="forum-table">
      <tr><th>Topic</th><th>Author</th><th>Replies</th><th>Updated</th></tr>
      <?php foreach ($topics as $t): ?>
        <tr>
          <td><a href="<?= h(url('forums/topic.php?id='.$t['id'])) ?>"><?= h($t['title']) ?></a></td>
          <td><?= h($t['username']) ?></td>
          <td><?= (int)$t['replies'] ?></td>
          <td class="muted"><?= h(time_ago((int)$t['updated_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$topics): ?><tr><td colspan="4" class="muted">No topics yet.</td></tr><?php endif; ?>
    </table>
  </div>
</div>
<?php render_footer(); ?>
