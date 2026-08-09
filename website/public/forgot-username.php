<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
render_header('Forgotten user name — ' . site_brand());
?>
<div class="auth-page">
  <div class="auth-modal">
    <h1 class="auth-title">Forgotten your user name?</h1>
    <p class="auth-note">If you remember the e-mail used at registration, contact support and we can look up your account name.</p>
    <p class="auth-links" style="margin-top:18px">
      <a href="<?= h(url('help/support.php')) ?>">Contact support</a>
      <a href="<?= h(url('login.php')) ?>">Back to login</a>
    </p>
  </div>
</div>
<?php render_footer(); ?>
