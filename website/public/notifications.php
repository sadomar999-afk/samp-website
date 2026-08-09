<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/nav_icons.php';

$user = current_web_user();
if (!$user) { header('Location: ' . url('login.php')); exit; }

if (isset($_GET['mark']) && $_GET['mark'] === 'all') {
    if (!isset($_SESSION['notif_read']) || !is_array($_SESSION['notif_read'])) {
        $_SESSION['notif_read'] = [];
    }
    $link = linked_character((int)$user['id']);
    foreach (nav_notifications($user, $link) as $n) {
        $_SESSION['notif_read'][$n['id']] = 1;
    }
    header('Location: ' . url('notifications.php'));
    exit;
}

$link = linked_character((int)$user['id']);
$items = nav_notifications($user, $link);
render_header('Notifications — ' . site_brand());
?>
<div class="wrap">
  <h1>Notifications</h1>
  <div class="panel NotifyPage">
    <?php if (!$items): ?>
      <p class="muted">No notifications yet.</p>
    <?php else: foreach ($items as $n): ?>
      <div class="NotifyItem<?= !empty($n['unread']) ? ' is-new' : '' ?>">
        <?php if (!empty($n['unread'])): ?><span class="New"><?= icon_sparkle() ?></span><?php endif; ?>
        <div class="NotifyBody">
          <p><?= $n['html'] ?></p>
          <span class="Stats"><span><?= icon_clock() ?><?= h(time_ago((int)$n['time'])) ?></span></span>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>
<?php render_footer(); ?>
