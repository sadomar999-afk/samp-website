<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
$user = current_web_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user && isset($_POST['poll_id'], $_POST['option'])) {
    $pid = (int)$_POST['poll_id'];
    $opt = (int)$_POST['option'];
    $st = db()->prepare('SELECT * FROM web_polls WHERE id = ? AND active = 1');
    $st->execute([$pid]);
    $poll = $st->fetch();
    if ($poll) {
        $votes = json_decode($poll['votes_json'], true) ?: [];
        $votes[(string)$opt] = (int)($votes[(string)$opt] ?? 0) + 1;
        db()->prepare('UPDATE web_polls SET votes_json = ? WHERE id = ?')->execute([json_encode($votes), $pid]);
        flash_set('ok', 'Vote saved.');
    }
    header('Location: polls.php');
    exit;
}

$polls = [];
try { $polls = db()->query('SELECT * FROM web_polls WHERE active = 1 ORDER BY id DESC')->fetchAll(); } catch (Throwable $e) {}
render_header('Polls — WTLS Clone Beta v0.1', 'community');
?>
<div class="wrap">
  <h1>Polls</h1>
  <?php foreach ($polls as $p):
    $opts = json_decode($p['options_json'], true) ?: [];
    $votes = json_decode($p['votes_json'], true) ?: [];
    $total = array_sum(array_map('intval', $votes)) ?: 1;
  ?>
    <div class="panel" style="max-width:640px">
      <h2 style="text-transform:none;color:#fff"><?= h($p['question']) ?></h2>
      <?php foreach ($opts as $i => $label):
        $c = (int)($votes[(string)$i] ?? 0);
        $pct = round(100 * $c / $total);
      ?>
        <div style="margin:8px 0">
          <div style="display:flex;justify-content:space-between"><span><?= h($label) ?></span><span class="muted"><?= $pct ?>%</span></div>
          <div style="height:8px;background:#2a2433;border-radius:99px;overflow:hidden"><div style="height:100%;width:<?= $pct ?>%;background:var(--pink)"></div></div>
        </div>
      <?php endforeach; ?>
      <?php if ($user): ?>
        <form method="post" style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap">
          <input type="hidden" name="poll_id" value="<?= (int)$p['id'] ?>">
          <?php foreach ($opts as $i => $label): ?>
            <button class="btn-dark" name="option" value="<?= (int)$i ?>" type="submit"><?= h($label) ?></button>
          <?php endforeach; ?>
        </form>
      <?php else: ?>
        <p class="muted small"><a href="<?= h(url('login.php')) ?>">Login</a> to vote.</p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  <?php if (!$polls): ?><div class="panel"><p class="muted">No active polls.</p></div><?php endif; ?>
</div>
<?php render_footer(); ?>
