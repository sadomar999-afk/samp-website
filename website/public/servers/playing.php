<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Playing now — WTLS Clone Beta v0.1', 'servers');

$players = [];
$count = 0;
try {
    $pdo = db();
    $count = (int)$pdo->query('SELECT COUNT(*) FROM playersdata WHERE Online = 1')->fetchColumn();
    $players = $pdo->query(
        'SELECT PlayerName, Level, Money, Hours, XP
         FROM playersdata
         WHERE Online = 1
         ORDER BY Hours DESC, Level DESC
         LIMIT 200'
    )->fetchAll();
} catch (Throwable $e) {
    $players = [];
}

function format_hours(int $hours): string
{
    if ($hours <= 0) {
        return 'just joined';
    }
    if ($hours < 24) {
        return $hours . ' hour' . ($hours === 1 ? '' : 's');
    }
    $d = intdiv($hours, 24);
    $h = $hours % 24;
    $out = $d . ' day' . ($d === 1 ? '' : 's');
    if ($h > 0) {
        $out .= ' and ' . $h . ' hour' . ($h === 1 ? '' : 's');
    }
    return $out;
}
?>
<div class="wrap">
  <div class="breadcrumbs">
    <a href="<?= h(url('index.php')) ?>">Home</a> /
    <a href="<?= h(url('servers/index.php')) ?>">Game servers</a> /
    Playing now
  </div>

  <h1>Who is playing right now?</h1>
  <p class="playing-count">(<?= $count ?> player<?= $count === 1 ? '' : 's' ?>)</p>

  <div class="panel">
    <div class="toolbar">
      <label>Game server</label>
      <select disabled>
        <option>All players</option>
        <option selected>San Andreas Multiplayer — Freeroam</option>
      </select>
      <a class="btn-dark" href="<?= h(url('servers/playing.php')) ?>">Refresh</a>
      <a class="btn-pink" href="<?= h(url('servers/lottery.php')) ?>">Lottery</a>
    </div>

    <?php if (!$players): ?>
      <p class="muted">Nobody is online right now. Start the SA-MP server and join in-game — players appear here when <code>Online = 1</code>.</p>
    <?php else: ?>
      <table class="forum-table playing-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Player</th>
            <th>Game server</th>
            <th>Score</th>
            <th>Playtime</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($players as $i => $p): ?>
          <tr>
            <td class="muted"><?= $i + 1 ?></td>
            <td>
              <strong class="player-name"><?= h($p['PlayerName']) ?></strong>
              <div class="meta">Level <?= (int)$p['Level'] ?></div>
            </td>
            <td>San Andreas Multiplayer</td>
            <td><?= number_format((int)$p['Money']) ?></td>
            <td><?= h(format_hours((int)$p['Hours'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
<?php render_footer(); ?>
