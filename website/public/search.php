<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$q = trim($_GET['q'] ?? '');
render_header(($q !== '' ? 'Search: ' . $q : 'Search') . ' — ' . site_brand());
?>
<div class="wrap">
  <h1>Search</h1>
  <form class="toolbar" method="get" action="">
    <input type="search" name="q" value="<?= h($q) ?>" placeholder="Search the portal…" style="flex:1;min-width:220px">
    <button class="btn-pink" type="submit">Search</button>
  </form>
  <div class="panel">
    <?php if ($q === ''): ?>
      <p class="muted">Type a query in the header search or above.</p>
    <?php else: ?>
      <p class="muted">Showing quick links for “<?= h($q) ?>” (full-text search can be expanded later).</p>
      <ul>
        <li><a href="<?= h(url('shop.php')) ?>">Game shop</a></li>
        <li><a href="<?= h(url('servers/lottery.php')) ?>">Lottery</a></li>
        <li><a href="<?= h(url('servers/playing.php')) ?>">Playing now</a></li>
        <li><a href="<?= h(url('forums/index.php')) ?>">Forums</a></li>
        <li><a href="<?= h(url('credits.php')) ?>">Tokens wallet</a></li>
      </ul>
    <?php endif; ?>
  </div>
</div>
<?php render_footer(); ?>
