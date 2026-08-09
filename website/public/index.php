<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/nav_icons.php';

$user = current_web_user();

// Shoutbox post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['shout']) && $user) {
    $msg = trim($_POST['shout'] ?? '');
    if ($msg !== '' && strlen($msg) <= 255) {
        db()->prepare('INSERT INTO web_shoutbox (web_user_id, username, message, created_at) VALUES (?,?,?,?)')
            ->execute([(int)$user['id'], $user['username'], $msg, time()]);
    }
    header('Location: index.php');
    exit;
}

$news = [];
$shouts = [];
$topics = [];
try {
    $news = db()->query('SELECT * FROM web_news ORDER BY id DESC LIMIT 8')->fetchAll();
    $shouts = db()->query('SELECT * FROM web_shoutbox ORDER BY id DESC LIMIT 20')->fetchAll();
    $topics = db()->query('SELECT * FROM web_forum_topics ORDER BY updated_at DESC LIMIT 8')->fetchAll();
} catch (Throwable $e) {
}

$scraped = url('assets/scraped/');
$heroImg = $scraped . 'news-full-3336.jpg';
$sideImgs = [$scraped . 'news-3336.jpg', $scraped . 'news-3328.jpg', $scraped . 'gta-san-andreas.jpg'];
$avatar = $scraped . 'blank-avatar.svg';

render_header(site_brand() . ' - Game servers for SA-MP, FiveM, VC-MP and Liberty Unleashed', 'home');
?>
<div class="wrap">
  <a class="promo-banner" href="<?= h(url('shop.php?cat=premium')) ?>">Premium account — Purchase premium and get a lot of benefits!</a>

  <div class="home-grid">
    <div>
      <section class="panel">
        <div class="featured-hero">
          <a class="featured-main" href="<?= h(url('content/news.php')) ?>">
            <img src="<?= h($heroImg) ?>" alt="Featured news">
          </a>
          <div class="featured-side">
            <?php foreach ($sideImgs as $i => $src): ?>
              <a href="<?= h(url('content/news.php')) ?>"><img src="<?= h($src) ?>" alt="News <?= $i+1 ?>"></a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="featured-copy">
          <h3><a href="<?= h(url('content/news.php')) ?>" style="color:#fff">Summer bonuses 2026</a></h3>
          <p>Bonuses and special offers for July and August on our freeroam servers — jobs, events, Tokens and more.</p>
          <div class="meta" style="margin-top:8px">Misc · Freeroam</div>
        </div>
      </section>

      <section class="panel">
        <h2>Ongoing contests</h2>
        <div class="list-row">
          <div class="thumb-sm"><img src="<?= h($scraped . 'gta-san-andreas.jpg') ?>" alt=""></div>
          <div>
            <a href="<?= h(url('servers/contests.php')) ?>"><strong>Summer bonuses 2026</strong></a>
            <div class="meta">Misc · Freeroam</div>
          </div>
        </div>
        <p class="muted small">Join in-game events and website contests for Tokens and prizes.</p>
      </section>

      <section class="panel">
        <h2>Promoted</h2>
        <?php if (!$news): ?>
          <div class="list-row">
            <div class="thumb-sm"><img src="<?= h($scraped . 'news-3336.jpg') ?>" alt=""></div>
            <div>
              <a href="<?= h(url('content/news.php')) ?>"><strong>Welcome to <?= h(site_brand()) ?> Freeroam</strong></a>
              <div class="meta">News · Staff</div>
            </div>
          </div>
        <?php else: foreach ($news as $i => $n): ?>
          <div class="list-row">
            <div class="thumb-sm"><img src="<?= h($sideImgs[$i % count($sideImgs)]) ?>" alt=""></div>
            <div>
              <a href="<?= h(url('content/news.php?id='.$n['id'])) ?>"><strong><?= h($n['title']) ?></strong></a>
              <div class="meta"><?= h($n['category']) ?> · <?= h($n['author']) ?> · <?= h(time_ago((int)$n['created_at'])) ?></div>
            </div>
          </div>
        <?php endforeach; endif; ?>
      </section>

      <section class="panel">
        <h2>Popular</h2>
        <div class="list-row">
          <div class="thumb-sm"><img src="<?= h($scraped . 'gta-san-andreas.jpg') ?>" alt=""></div>
          <div>
            <a href="<?= h(url('content/videos.php')) ?>"><strong>Community montages & videos</strong></a>
            <div class="meta">Videos · GTA: San Andreas</div>
          </div>
        </div>
        <div class="list-row">
          <div class="thumb-sm"><img src="<?= h($scraped . 'news-3328.jpg') ?>" alt=""></div>
          <div>
            <a href="<?= h(url('content/screenshots.php')) ?>"><strong>Player screenshots</strong></a>
            <div class="meta">Screenshots · Freeroam</div>
          </div>
        </div>
      </section>

      <section class="panel">
        <h2>Recent activity</h2>
        <?php if (!$topics): ?>
          <p class="muted">No forum activity yet. <a href="<?= h(url('forums/index.php')) ?>">Visit forums</a></p>
        <?php else: foreach ($topics as $t): ?>
          <div class="list-row">
            <div class="thumb-sm"><img src="<?= h($avatar) ?>" alt=""></div>
            <div>
              <a href="<?= h(url('forums/topic.php?id='.$t['id'])) ?>"><strong><?= h($t['title']) ?></strong></a>
              <div class="meta">by <?= h($t['username']) ?> · <?= h(time_ago((int)$t['updated_at'])) ?> · <?= (int)$t['replies'] ?> replies</div>
            </div>
          </div>
        <?php endforeach; endif; ?>
      </section>

      <section class="panel">
        <h2>Why play on our game servers?</h2>
        <div class="why-grid">
          <div class="why-card">Quality game servers with no lags — hosted on powerful hardware.</div>
          <div class="why-card">Professional, friendly and helpful admin team.</div>
          <div class="why-card">We fight against cheaters — anticheat + active staff.</div>
          <div class="why-card">Many features — jobs, gangs, houses, shop, poker, events.</div>
          <div class="why-card">Unique minigames — poker and more coming.</div>
          <div class="why-card">Great community — cooperate in jobs, missions and events.</div>
          <div class="why-card">Contests and challenges with amazing prizes.</div>
        </div>
      </section>
    </div>

    <aside>
      <section class="panel">
        <h2>Game servers</h2>
        <div class="server-card">
          <div class="server-avatar"><img src="<?= h($scraped . 'gta-san-andreas.jpg') ?>" alt=""></div>
          <div class="server-meta">
            <strong>San Andreas Multiplayer</strong>
            <div class="players"><?= icon_user() ?> Freeroam</div>
            <div class="server-tags">
              <span class="tag-yellow">Summer bonuses</span>
              <span class="tag-yellow">Tokens</span>
            </div>
          </div>
        </div>
        <a class="btn-dark" href="<?= h(url('servers/index.php')) ?>" style="margin-top:10px;display:inline-block">More</a>
      </section>

      <section class="panel">
        <h2>Shoutbox</h2>
        <div class="shout-list">
          <?php foreach ($shouts as $s): ?>
            <div class="shout-item">
              <strong><?= h($s['username']) ?></strong>
              <span class="meta"> · <?= h(time_ago((int)$s['created_at'])) ?></span><br>
              <?= h($s['message']) ?>
            </div>
          <?php endforeach; ?>
          <?php if (!$shouts): ?><p class="muted">No shouts yet.</p><?php endif; ?>
        </div>
        <?php if ($user): ?>
          <form method="post" style="margin-top:12px">
            <input type="text" name="shout" maxlength="255" placeholder="Write a shout..." required style="width:100%;margin-bottom:8px">
            <button class="btn-pink" type="submit">Post comment</button>
          </form>
        <?php else: ?>
          <p class="muted small" style="margin-top:10px"><a href="<?= h(url('login.php')) ?>">Login</a> to shout.</p>
        <?php endif; ?>
      </section>

      <section class="panel">
        <h2>Friends likes</h2>
        <p class="muted small">Link friends after registration to see likes here.</p>
      </section>

      <section class="panel">
        <h2>Added by friends</h2>
        <p class="muted small">Screenshots and videos from friends appear here.</p>
      </section>
    </aside>
  </div>
</div>
<?php render_footer(); ?>
