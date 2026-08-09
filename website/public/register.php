<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

if (current_web_user()) {
    header('Location: ' . url('index.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $agreeTerms = !empty($_POST['agree_terms']);
    $agreePrivacy = !empty($_POST['agree_privacy']);
    $newsletter = !empty($_POST['agree_newsletter']) ? 1 : 0;

    if (!$agreeTerms || !$agreePrivacy) {
        flash_set('err', 'You must agree to the terms of use and privacy policy.');
        header('Location: ' . url('register.php'));
        exit;
    }
    if ($username === '' || strlen($password) < 4) {
        flash_set('err', 'Invalid username or password (min 4 chars).');
        header('Location: ' . url('register.php'));
        exit;
    }
    try {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        db()->prepare('INSERT INTO web_users (username, email, password_hash, created_at) VALUES (?,?,?,?)')
            ->execute([$username, $email, $hash, time()]);
        $_SESSION['web_user_id'] = (int)db()->lastInsertId();
        // newsletter flag reserved for future mailing; stored preference not required yet
        unset($newsletter);
        flash_set('ok', 'Account created. Link your game character next.');
        header('Location: ' . url('link.php'));
        exit;
    } catch (Throwable $e) {
        flash_set('err', 'Username already taken or database error.');
        header('Location: ' . url('register.php'));
        exit;
    }
}

render_header('Register — ' . site_brand());
?>
<div class="auth-page">
  <div class="auth-modal">
    <h1 class="auth-title">Register</h1>
    <form method="post" class="auth-form" autocomplete="on">
      <label for="reg_user">User name</label>
      <input id="reg_user" type="text" name="username" required maxlength="32" autocomplete="username">

      <label for="reg_pass">Password</label>
      <div class="pw-field">
        <input id="reg_pass" type="password" name="password" required minlength="4" autocomplete="new-password">
        <button type="button" class="pw-toggle" aria-label="Show password" data-target="reg_pass">
          <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 4c4.5 0 8.2 3.1 9.5 6-1.3 2.9-5 6-9.5 6S1.8 12.9.5 10C1.8 7.1 5.5 4 10 4zm0 2C6.9 6 4.3 7.9 3.1 10 4.3 12.1 6.9 14 10 14s5.7-1.9 6.9-4C15.7 7.9 13.1 6 10 6zm0 1.5A2.5 2.5 0 1 1 7.5 10 2.5 2.5 0 0 1 10 7.5z"></path></svg>
        </button>
      </div>

      <label for="reg_email">E-mail address</label>
      <input id="reg_email" type="email" name="email" autocomplete="email">

      <div class="auth-checks">
        <label class="check-row">
          <input type="checkbox" name="agree_terms" value="1" required>
          <span>I agree to terms of use (<a href="<?= h(url('help/terms.php')) ?>" target="_blank" rel="noopener">Read <span class="ext" aria-hidden="true">↗</span></a>)</span>
        </label>
        <label class="check-row">
          <input type="checkbox" name="agree_privacy" value="1" required>
          <span>I agree to privacy policy (<a href="<?= h(url('help/privacy.php')) ?>" target="_blank" rel="noopener">Read <span class="ext" aria-hidden="true">↗</span></a>)</span>
        </label>
        <label class="check-row">
          <input type="checkbox" name="agree_newsletter" value="1">
          <span>I agree to receive newsletters and offers to E-mail</span>
        </label>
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
