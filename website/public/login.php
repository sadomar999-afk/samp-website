<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

if (current_web_user()) {
    header('Location: ' . url('index.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $st = db()->prepare('SELECT * FROM web_users WHERE username = ? LIMIT 1');
    $st->execute([$username]);
    $u = $st->fetch();
    if ($u && password_verify($password, $u['password_hash'])) {
        $_SESSION['web_user_id'] = (int)$u['id'];
        header('Location: ' . url('index.php'));
        exit;
    }
    flash_set('err', 'Wrong username or password.');
    header('Location: ' . url('login.php'));
    exit;
}

render_header('Login — ' . site_brand());
?>
<div class="auth-page">
  <div class="auth-modal">
    <h1 class="auth-title">Login</h1>
    <form method="post" class="auth-form" autocomplete="on">
      <label for="login_user">User name</label>
      <input id="login_user" type="text" name="username" required maxlength="32" autocomplete="username">

      <label for="login_pass">Password</label>
      <div class="pw-field">
        <input id="login_pass" type="password" name="password" required autocomplete="current-password">
        <button type="button" class="pw-toggle" aria-label="Show password" data-target="login_pass">
          <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 4c4.5 0 8.2 3.1 9.5 6-1.3 2.9-5 6-9.5 6S1.8 12.9.5 10C1.8 7.1 5.5 4 10 4zm0 2C6.9 6 4.3 7.9 3.1 10 4.3 12.1 6.9 14 10 14s5.7-1.9 6.9-4C15.7 7.9 13.1 6 10 6zm0 1.5A2.5 2.5 0 1 1 7.5 10 2.5 2.5 0 0 1 10 7.5z"></path></svg>
        </button>
      </div>

      <div class="auth-links">
        <a href="<?= h(url('forgot-password.php')) ?>">Lost your password?</a>
        <a href="<?= h(url('forgot-username.php')) ?>">Forgotten your user name?</a>
      </div>

      <button class="PinkButton auth-ok" type="submit">OK</button>
    </form>
  </div>
</div>
<script>
document.querySelectorAll('.pw-toggle').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var input = document.getElementById(btn.getAttribute('data-target'));
    if (!input) return;
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    btn.classList.toggle('is-on', show);
  });
});
</script>
<?php render_footer(); ?>
