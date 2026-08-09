<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$user = current_web_user();
if (!$user) { header('Location: login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($email !== '') {
        db()->prepare('UPDATE web_users SET email = ? WHERE id = ?')->execute([$email, (int)$user['id']]);
    }
    if (strlen($pass) >= 4) {
        db()->prepare('UPDATE web_users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($pass, PASSWORD_DEFAULT), (int)$user['id']]);
    }
    flash_set('ok', 'Settings saved.');
    header('Location: settings.php');
    exit;
}

render_header('Settings — WTLS Clone Beta v0.1');
?>
<div class="wrap">
  <h1>Change account data</h1>
  <div class="auth-card">
    <form method="post">
      <label>Email</label>
      <input type="email" name="email" value="<?= h($user['email']) ?>">
      <label>New password (optional)</label>
      <input type="password" name="password" minlength="4">
      <button class="btn-pink" type="submit">Save</button>
    </form>
  </div>
</div>
<?php render_footer(); ?>
