<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$user = current_web_user();
$who = trim($_GET['u'] ?? '');
$view = null;
$link = null;
$stats = null;

if ($who !== '') {
    $st = db()->prepare('SELECT * FROM web_users WHERE username = ? LIMIT 1');
    $st->execute([$who]);
    $view = $st->fetch() ?: null;
} elseif ($user) {
    $view = $user;
}

if ($view) {
    $link = linked_character((int)$view['id']);
    if ($link) {
        $st = db()->prepare('SELECT PlayerName, Level, Kills, Deaths, Hours, Money, UGC, Premium FROM playersdata WHERE PlayerName = ? LIMIT 1');
        $st->execute([$link['player_name']]);
        $stats = $st->fetch() ?: null;
    }
}

render_header(($view['username'] ?? 'Profile') . ' — WTLS Clone Beta v0.1');
?>
<div class="wrap">
  <h1>Profile</h1>
  <?php if (!$view): ?>
    <div class="panel"><p class="muted">User not found. <a href="<?= h(url('login.php')) ?>">Login</a></p></div>
  <?php else: ?>
    <div class="panel" style="max-width:640px">
      <h2 style="text-transform:none;color:#fff"><?= h($view['username']) ?></h2>
      <p class="muted">Joined <?= h(time_ago((int)$view['created_at'])) ?></p>
      <?php if ($link): ?>
        <p>Linked character: <strong><?= h($link['player_name']) ?></strong></p>
      <?php else: ?>
        <p class="muted">No linked game account.</p>
      <?php endif; ?>
      <?php if ($stats): ?>
        <table class="forum-table">
          <tr><th>Level</th><td><?= (int)$stats['Level'] ?></td></tr>
          <tr><th>Kills / Deaths</th><td><?= (int)$stats['Kills'] ?> / <?= (int)$stats['Deaths'] ?></td></tr>
          <tr><th>Hours</th><td><?= (int)$stats['Hours'] ?></td></tr>
          <tr><th>Money</th><td>$<?= number_format((int)$stats['Money']) ?></td></tr>
          <tr><th>Tokens</th><td><?= number_format(((int)$stats['UGC'])/100, 2) ?></td></tr>
          <tr><th>Premium</th><td><?= ((int)$stats['Premium']) ? 'Yes' : 'No' ?></td></tr>
        </table>
      <?php endif; ?>
      <?php if ($user && (int)$user['id'] === (int)$view['id']): ?>
        <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap">
          <a class="btn-dark" href="<?= h(url('link.php')) ?>">Linked accounts</a>
          <a class="btn-dark" href="<?= h(url('settings.php')) ?>">Settings</a>
          <a class="btn-pink" href="<?= h(url('shop.php')) ?>">Shop</a>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
<?php render_footer(); ?>
