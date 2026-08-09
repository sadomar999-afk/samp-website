<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Game servers — WTLS Clone Beta v0.1', 'servers');
?>
<div class="wrap">
  <div class="breadcrumbs"><a href="<?= h(url('index.php')) ?>">Home</a> / Game servers</div>
  <h1>Game servers</h1>
  <div class="panel">
    <div class="server-card">
      <div>
        <strong>San Andreas Multiplayer — Freeroam</strong>
        <div class="meta">Jobs · Gangs · Houses · Poker · Game shop (Tokens)</div>
      </div>
      <span class="badge-online">ONLINE</span>
    </div>
    <p class="muted">Connect with SA-MP 0.3.7 using your server IP from hosting / server.cfg.</p>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:12px">
      <a class="btn-dark" href="<?= h(url('servers/download.php')) ?>">Download client</a>
      <a class="btn-dark" href="<?= h(url('servers/guide.php')) ?>">Server guide</a>
      <a class="btn-pink" href="<?= h(url('shop.php')) ?>">Game shop</a>
      <a class="btn-dark" href="<?= h(url('servers/playing.php')) ?>">Playing now</a>
      <a class="btn-dark" href="<?= h(url('servers/lottery.php')) ?>">Lottery</a>
      <a class="btn-dark" href="<?= h(url('servers/leaderboards.php')) ?>">Leaderboards</a>
    </div>
  </div>
</div>
<?php render_footer(); ?>
