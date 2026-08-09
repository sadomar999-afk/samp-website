<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($title) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= h(url('assets/style.css')) ?>">
</head>
<body>
<?php
require_once __DIR__ . '/nav_icons.php';
$brandName = $brand ?? site_brand();
$notifItems = $notifItems ?? [];
$notifUnread = (int)($notifUnread ?? 0);
$playerXp = $playerXp ?? ['level' => 1, 'xp' => 0, 'needed' => 2000, 'pct' => 0];
?>
<header class="topbar gtamp-bar">
  <div class="topbar-inner">
    <a class="logo HeaderLogo" href="<?= h(url('index.php')) ?>" title="<?= h($brandName) ?>">
      <span class="logo-mark">WTLS Clone Beta v0.1</span>
    </a>

    <nav class="main-nav">
      <div class="nav-drop NavItem NavExpand">
        <a class="NavLink <?= $activeNav==='content'?'active':'' ?>" href="<?= h(url('content/news.php')) ?>">Content<?= icon_chevron() ?></a>
        <div class="drop AllSizes">
          <a href="<?= h(url('content/news.php')) ?>"><?= icon_news() ?>News</a>
          <a href="<?= h(url('content/videos.php')) ?>"><?= icon_video() ?>Videos</a>
          <a href="<?= h(url('content/screenshots.php')) ?>">Screenshots</a>
          <a href="<?= h(url('content/games.php')) ?>">Games</a>
        </div>
      </div>
      <div class="nav-drop NavItem NavExpand">
        <a class="NavLink <?= $activeNav==='servers'?'active':'' ?>" href="<?= h(url('servers/index.php')) ?>">Game servers<?= icon_chevron() ?></a>
        <div class="drop AllSizes">
          <a href="<?= h(url('servers/index.php')) ?>">Game servers</a>
          <a href="<?= h(url('servers/download.php')) ?>">Download game client</a>
          <a href="<?= h(url('servers/contests.php')) ?>">Contests</a>
          <a href="<?= h(url('servers/playing.php')) ?>">Playing now</a>
          <a href="<?= h(url('servers/lottery.php')) ?>">Lottery</a>
          <a href="<?= h(url('servers/leaderboards.php')) ?>">Leaderboards</a>
          <a href="<?= h(url('servers/chat.php')) ?>">Chat</a>
          <a href="<?= h(url('servers/map.php')) ?>">Map</a>
          <a href="<?= h(url('servers/guide.php')) ?>">Server guide</a>
        </div>
      </div>
      <div class="NavItem">
        <a class="NavLink <?= $activeNav==='forums'?'active':'' ?>" href="<?= h(url('forums/index.php')) ?>">Forums</a>
      </div>
      <div class="nav-drop NavItem NavExpand">
        <a class="NavLink <?= $activeNav==='community'?'active':'' ?>" href="<?= h(url('community/users.php')) ?>">Community<?= icon_chevron() ?></a>
        <div class="drop AllSizes">
          <a href="<?= h(url('community/users.php')) ?>">Users</a>
          <a href="<?= h(url('community/blogs.php')) ?>">Blogs</a>
          <a href="<?= h(url('community/polls.php')) ?>">Polls</a>
        </div>
      </div>

      <div class="NavItem NavIcon">
        <a class="NavLink" href="<?= h(url('random.php')) ?>" title="Random page"><?= icon_shuffle() ?></a>
      </div>
      <div class="nav-drop NavItem NavIcon">
        <a class="NavLink" href="#" title="Search" onclick="document.getElementById('navSearch').classList.toggle('open'); return false;"><?= icon_search() ?></a>
        <div class="drop AllSizes search-drop" id="navSearch">
          <form action="<?= h(url('search.php')) ?>" method="get" class="nav-search-form">
            <input type="search" name="q" id="nav_search_input" placeholder="Search…" autocomplete="off">
            <button class="btn-pink-sm" type="submit">Search</button>
          </form>
        </div>
      </div>
    </nav>

    <div class="topbar-right HeaderRight">
      <?php if ($user): ?>
        <a class="ugc-pill" href="<?= h(url('credits.php')) ?>" title="Tokens wallet">
          <?= $link !== null ? format_tokens((int)($ugc ?? 0)) : currency_label() ?>
        </a>
        <a class="NavItem NavIcon NavLink" href="<?= h(url('shop.php')) ?>" title="Add / Shop"><?= icon_plus() ?></a>

        <div class="nav-drop NavItem NavIcon notif-drop">
          <a class="NavLink notif-bell<?= $notifUnread ? ' has-badge' : '' ?>" href="#" title="Notifications" id="notifBellBtn"
             onclick="var n=document.getElementById('navNotifications'); var p=document.getElementById('navProfile'); if(p)p.classList.remove('open'); n.classList.toggle('open'); return false;">
            <?= icon_bell() ?>
            <?php if ($notifUnread): ?><span class="notif-badge"><?= $notifUnread > 9 ? '9+' : (int)$notifUnread ?></span><?php endif; ?>
          </a>
          <div class="AllSizes NotifyContainer" id="navNotifications">
            <h3>
              <span>Notifications</span>
              <span class="notif-actions">
                <a class="NavLink" href="<?= h(url('notifications.php?mark=all')) ?>" title="Mark all as read"><?= icon_check() ?></a>
                <a class="NavLink" href="<?= h(url('notifications.php')) ?>" title="Open notifications"><?= icon_external() ?></a>
              </span>
            </h3>
            <div class="NotifyItems">
              <?php if (!$notifItems): ?>
                <div class="NotifyEmpty muted">No notifications yet.</div>
              <?php else: foreach ($notifItems as $n): ?>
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
        </div>

        <a class="NavItem NavIcon NavLink" href="<?= h(url('cart.php')) ?>" title="Messages / Cart<?= $cartN ? ' ('.$cartN.')' : '' ?>"><?= icon_mail() ?></a>
        <a class="NavItem NavIcon NavLink" href="<?= h(url('community/users.php')) ?>" title="Friends"><?= icon_friends() ?></a>

        <div class="nav-drop NavItem NavIcon profile-drop">
          <a class="NavLink profile-btn" href="#" title="<?= h($user['username']) ?>" id="profileBtn"
             onclick="var p=document.getElementById('navProfile'); var n=document.getElementById('navNotifications'); if(n)n.classList.remove('open'); p.classList.toggle('open'); return false;">
            <?= icon_user() ?><span class="online-dot" title="Online"></span>
          </a>
          <div class="AllSizes ProfileContainer" id="navProfile">
            <div class="HeaderProfileTitle">
              <a href="<?= h(url('profile.php')) ?>" class="AllSizesLink profile-head">
                <img src="<?= h(url('assets/scraped/blank-avatar.svg')) ?>" alt="<?= h($user['username']) ?>">
                <span class="profile-name"><?= h($user['username']) ?></span>
                <span class="HeaderProfileData"><?= icon_level() ?> Level <?= (int)$playerXp['level'] ?></span>
              </a>
            </div>
            <div class="ProgressContainer" title="<?= (int)$playerXp['xp'] ?> / <?= (int)$playerXp['needed'] ?> XP">
              <div class="Progress">
                <div class="Completed" style="width:<?= (int)$playerXp['pct'] ?>%"></div>
              </div>
            </div>
            <div class="AllSizesDivider"></div>
            <a href="<?= h(url('profile.php')) ?>" class="AllSizesLink"><?= icon_user() ?>View profile</a>
            <a href="<?= h(url('settings.php')) ?>" class="AllSizesLink"><?= icon_edit() ?>Edit profile</a>
            <a href="<?= h(url('link.php')) ?>" class="AllSizesLink"><?= icon_linked() ?>Linked accounts</a>
            <a href="<?= h(url('settings.php')) ?>" class="AllSizesLink"><?= icon_settings() ?>Settings</a>
            <div class="AllSizesDivider"></div>
            <a href="#" class="AllSizesLink" onclick="return false;"><?= icon_status() ?>Status<em>Online</em></a>
            <div class="AllSizesDivider"></div>
            <a href="#" class="AllSizesLink has-sub" onclick="return false;"><?= icon_globe() ?>Language<em><?= icon_chevron_right() ?></em></a>
            <a href="#" class="AllSizesLink has-sub" onclick="return false;"><?= icon_moon() ?>Mode<em><?= icon_chevron_right() ?></em></a>
            <div class="AllSizesDivider"></div>
            <a href="<?= h(url('logout.php')) ?>" class="AllSizesLink"><?= icon_logout() ?>Logout</a>
          </div>
        </div>
      <?php else: ?>
        <a class="PinkButton header-auth" href="<?= h(url('login.php')) ?>">Login</a>
        <a class="PinkButton header-auth" href="<?= h(url('register.php')) ?>">Register</a>
        <a class="NavItem NavIcon NavLink" href="<?= h(url('settings.php')) ?>" title="Settings"><?= icon_settings() ?></a>
      <?php endif; ?>
    </div>
  </div>
</header>

<script>
(function () {
  document.addEventListener('click', function (e) {
    var panel = document.getElementById('navNotifications');
    var profile = document.getElementById('navProfile');
    var search = document.getElementById('navSearch');
    if (panel && !e.target.closest('.notif-drop')) panel.classList.remove('open');
    if (profile && !e.target.closest('.profile-drop')) profile.classList.remove('open');
    if (search && !e.target.closest('#navSearch') && !e.target.closest('a[title="Search"]')) search.classList.remove('open');
  });
})();
</script>

<?php if ($flash): ?>
  <div class="flash-bar <?= h($flash['type']) ?>"><?= h($flash['msg']) ?></div>
<?php endif; ?>
