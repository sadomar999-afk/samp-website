<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Leaderboards — WTLS Clone Beta v0.1', 'servers');
$rows = [];
try {
    $rows = db()->query('SELECT PlayerName, Kills, Deaths, Level, Hours, Money, UGC FROM playersdata ORDER BY Kills DESC LIMIT 50')->fetchAll();
} catch (Throwable $e) {}
?>
<div class="wrap">
  <h1>Leaderboards</h1>
  <div class="panel">
    <table class="forum-table">
      <tr><th>#</th><th>Player</th><th>Kills</th><th>Deaths</th><th>Level</th><th>Hours</th><th>Money</th><th>Tokens</th></tr>
      <?php $i=1; foreach ($rows as $r): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= h($r['PlayerName']) ?></td>
          <td><?= (int)$r['Kills'] ?></td>
          <td><?= (int)$r['Deaths'] ?></td>
          <td><?= (int)$r['Level'] ?></td>
          <td><?= (int)$r['Hours'] ?></td>
          <td>$<?= number_format((int)$r['Money']) ?></td>
          <td><?= number_format(((int)$r['UGC'])/100, 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php render_footer(); ?>
