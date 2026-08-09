<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
$user = current_web_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    if ($title && $body) {
        db()->prepare('INSERT INTO web_blogs (web_user_id, username, title, body, created_at) VALUES (?,?,?,?,?)')
            ->execute([(int)$user['id'], $user['username'], $title, $body, time()]);
        flash_set('ok', 'Blog post published.');
        header('Location: blogs.php');
        exit;
    }
}

$blogs = [];
try { $blogs = db()->query('SELECT * FROM web_blogs ORDER BY id DESC LIMIT 50')->fetchAll(); } catch (Throwable $e) {}
render_header('Blogs — WTLS Clone Beta v0.1', 'community');
?>
<div class="wrap">
  <h1>Blogs</h1>
  <?php if ($user): ?>
    <div class="panel" style="max-width:720px">
      <h2>Write a blog</h2>
      <form method="post">
        <input type="text" name="title" placeholder="Title" required style="width:100%;margin-bottom:8px">
        <textarea name="body" required placeholder="Your post..."></textarea>
        <button class="btn-pink" type="submit" style="margin-top:10px">Publish</button>
      </form>
    </div>
  <?php endif; ?>
  <div class="panel">
    <?php foreach ($blogs as $b): ?>
      <div class="list-row">
        <div>
          <strong><?= h($b['title']) ?></strong>
          <div class="meta">by <?= h($b['username']) ?> · <?= h(time_ago((int)$b['created_at'])) ?></div>
          <p style="margin:8px 0 0;white-space:pre-wrap"><?= h($b['body']) ?></p>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (!$blogs): ?><p class="muted">No blogs yet.</p><?php endif; ?>
  </div>
</div>
<?php render_footer(); ?>
