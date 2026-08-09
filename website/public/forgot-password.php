<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
render_header('Lost password — ' . site_brand());
?>
<div class="auth-page">
  <div class="auth-modal">
    <h1 class="auth-title">Lost your password?</h1>
    <p class="auth-note">Password reset by e-mail is not enabled yet. Change it in-game with <strong>/changepassword</strong>, or contact support.</p>
    <p class="auth-links" style="margin-top:18px">
      <a href="<?= h(url('help/support.php')) ?>">Contact support</a>
      <a href="<?= h(url('login.php')) ?>">Back to login</a>
    </p>
  </div>
</div>
<?php render_footer(); ?>
