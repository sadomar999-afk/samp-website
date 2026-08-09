<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
$user = current_web_user();
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user && $id > 0) {
    $body = trim($_POST['body'] ?? '');
    if ($body !== '') {
        $now = time();
        db()->prepare('INSERT INTO web_forum_posts (topic_id, web_user_id, username, body, created_at) VALUES (?,?,?,?,?)')
            ->execute([$id, (int)$user['id'], $user['username'], $body, $now]);
        db()->prepare('UPDATE web_forum_topics SET replies = replies + 1, updated_at = ? WHERE id = ?')->execute([$now, $id]);
        header('Location: topic.php?id=' . $id);
        exit;
    }
}

$topic = null;
$posts = [];
try {
    $st = db()->prepare('SELECT * FROM web_forum_topics WHERE id = ?');
    $st->execute([$id]);
    $topic = $st->fetch();
    $st = db()->prepare('SELECT * FROM web_forum_posts WHERE topic_id = ? ORDER BY id ASC');
    $st->execute([$id]);
    $posts = $st->fetchAll();
} catch (Throwable $e) {}

render_header(($topic['title'] ?? 'Topic') . ' — WTLS Clone Beta v0.1', 'forums');
?>
<div class="wrap">
  <div class="breadcrumbs"><a href="<?= h(url('forums/index.php')) ?>">Forums</a> / Topic</div>
  <h1><?= h($topic['title'] ?? 'Topic') ?></h1>
  <?php foreach ($posts as $p): ?>
    <div class="post-box">
      <div class="meta muted"><strong style="color:#fff"><?= h($p['username']) ?></strong> · <?= h(time_ago((int)$p['created_at'])) ?></div>
      <div style="margin-top:8px;white-space:pre-wrap"><?= h($p['body']) ?></div>
    </div>
  <?php endforeach; ?>
  <?php if ($user && $topic): ?>
    <div class="panel" style="max-width:720px">
      <h2>Reply</h2>
      <form method="post">
        <textarea name="body" required></textarea>
        <button class="btn-pink" type="submit" style="margin-top:10px">Post reply</button>
      </form>
    </div>
  <?php elseif (!$user): ?>
    <p class="muted"><a href="<?= h(url('login.php')) ?>">Login</a> to reply.</p>
  <?php endif; ?>
</div>
<?php render_footer(); ?>
