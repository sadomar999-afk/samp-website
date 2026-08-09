<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$user = current_web_user();
if (!$user) { header('Location: login.php'); exit; }

function samp_password_hash(string $plain): string {
    return strtoupper(hash('whirlpool', $plain));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $playerName = trim($_POST['player_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $st = db()->prepare('SELECT ID, PlayerName, Password FROM playersdata WHERE PlayerName = ? LIMIT 1');
    $st->execute([$playerName]);
    $p = $st->fetch();
    if (!$p || strcasecmp($p['Password'], samp_password_hash($password)) !== 0) {
        flash_set('err', 'Could not link: wrong character name or password.');
        header('Location: link.php');
        exit;
    }
    db()->prepare('DELETE FROM web_links WHERE web_user_id = ? OR player_name = ?')->execute([(int)$user['id'], $p['PlayerName']]);
    db()->prepare('INSERT INTO web_links (web_user_id, player_name, player_id, linked_at) VALUES (?,?,?,?)')
        ->execute([(int)$user['id'], $p['PlayerName'], (int)$p['ID'], time()]);
    flash_set('ok', 'Linked to ' . $p['PlayerName'] . '.');
    header('Location: profile.php');
    exit;
}

$link = linked_character((int)$user['id']);
render_header('Linked accounts — WTLS Clone Beta v0.1');
?>
<div class="wrap">
  <h1>Linked accounts</h1>
  <div class="auth-card">
    <p class="muted small">Link your game account with the web.</p>
    <?php if ($link): ?>
      <p>Currently linked: <strong><?= h($link['player_name']) ?></strong></p>
    <?php endif; ?>
    <form method="post">
      <label>Game server</label>
      <input type="text" value="San Andreas Multiplayer — Freeroam" disabled>
      <label>In-game character name</label>
      <input type="text" name="player_name" required maxlength="24" value="<?= h($link['player_name'] ?? '') ?>">
      <label>In-game password</label>
      <input type="password" name="password" required>
      <button class="btn-pink" type="submit">Save</button>
    </form>
  </div>
</div>
<?php render_footer(); ?>
