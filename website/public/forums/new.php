<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
$user = current_web_user();
$catId = (int)($_GET['cat'] ?? 0);
if (!$user) { header('Location: ' . url('login.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    if ($title !== '' && $body !== '' && $catId > 0) {
        $now = time();
        db()->prepare('INSERT INTO web_forum_topics (cat_id, web_user_id, username, title, created_at, updated_at, replies) VALUES (?,?,?,?,?,?,0)')
            ->execute([$catId, (int)$user['id'], $user['username'], $title, $now, $now]);
        $tid = (int)db()->lastInsertId();
        db()->prepare('INSERT INTO web_forum_posts (topic_id, web_user_id, username, body, created_at) VALUES (?,?,?,?,?)')
            ->execute([$tid, (int)$user['id'], $user['username'], $body, $now]);
        header('Location: ' . url('forums/topic.php?id=' . $tid));
        exit;
    }
}
render_header('New topic — WTLS Clone Beta v0.1', 'forums');
?>
<div class="wrap">
  <h1>New topic</h1>
  <div class="panel" style="max-width:720px">
    <form method="post">
      <label class="muted">Title</label>
      <input type="text" name="title" required maxlength="160" style="width:100%;margin:6px 0 12px">
      <label class="muted">Message</label>
      <textarea name="body" required></textarea>
      <button class="btn-pink" type="submit" style="margin-top:12px">Create topic</button>
    </form>
  </div>
</div>
<?php render_footer(); ?>
