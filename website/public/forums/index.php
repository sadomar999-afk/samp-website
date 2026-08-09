<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Forums — WTLS Clone Beta v0.1', 'forums');
$cats = [];
try { $cats = db()->query('SELECT * FROM web_forum_cats ORDER BY sort ASC')->fetchAll(); } catch (Throwable $e) {}
?>
<div class="wrap">
  <div class="breadcrumbs"><a href="<?= h(url('index.php')) ?>">Home</a> / Forums</div>
  <h1>Forums</h1>
  <div class="panel">
    <table class="forum-table">
      <tr><th>Category</th><th>Description</th></tr>
      <?php foreach ($cats as $c): ?>
        <tr>
          <td><a href="<?= h(url('forums/forum.php?id='.$c['id'])) ?>"><strong><?= h($c['name']) ?></strong></a></td>
          <td class="muted"><?= h($c['description']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$cats): ?><tr><td colspan="2" class="muted">Import sql/portal.sql to create forum categories.</td></tr><?php endif; ?>
    </table>
  </div>
</div>
<?php render_footer(); ?>
