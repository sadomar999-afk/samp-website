<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Users — WTLS Clone Beta v0.1', 'community');
$users = [];
try { $users = db()->query('SELECT id, username, created_at FROM web_users ORDER BY id DESC LIMIT 100')->fetchAll(); } catch (Throwable $e) {}
?>
<div class="wrap">
  <h1>Users</h1>
  <div class="panel">
    <table class="forum-table">
      <tr><th>User</th><th>Joined</th></tr>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><a href="<?= h(url('profile.php?u='.urlencode($u['username']))) ?>"><?= h($u['username']) ?></a></td>
          <td class="muted"><?= h(time_ago((int)$u['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php render_footer(); ?>
