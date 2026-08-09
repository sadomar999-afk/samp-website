<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Help — WTLS Clone Beta v0.1');
?>
<div class="wrap">
  <h1>Help</h1>
  <div class="why-grid">
    <a class="why-card" href="<?= h(url('help/linking.php')) ?>"><strong>Linking account</strong><br><span class="muted">Connect web ↔ game</span></a>
    <a class="why-card" href="<?= h(url('help/premium.php')) ?>"><strong>Premium benefits</strong><br><span class="muted">What premium gives you</span></a>
    <a class="why-card" href="<?= h(url('help/faq.php')) ?>"><strong>FAQ</strong><br><span class="muted">Common questions</span></a>
    <a class="why-card" href="<?= h(url('help/support.php')) ?>"><strong>Support</strong><br><span class="muted">Get help</span></a>
    <a class="why-card" href="<?= h(url('help/about.php')) ?>"><strong>About</strong><br><span class="muted">About the project</span></a>
    <a class="why-card" href="<?= h(url('servers/guide.php')) ?>"><strong>Server guide</strong><br><span class="muted">How to play</span></a>
  </div>
</div>
<?php render_footer(); ?>
