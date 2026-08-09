<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Games — WTLS Clone Beta v0.1', 'content');
?>
<div class="wrap">
  <div class="breadcrumbs"><a href="<?= h(url('index.php')) ?>">Home</a> / Content / Games</div>
  <h1>Games</h1>
  <div class="why-grid">
    <div class="why-card"><strong>GTA: San Andreas</strong><br><span class="muted">SA-MP Freeroam</span></div>
    <div class="why-card"><strong>GTA V</strong><br><span class="muted">FiveM (coming)</span></div>
    <div class="why-card"><strong>GTA: Vice City</strong><br><span class="muted">VC-MP (coming)</span></div>
    <div class="why-card"><strong>Liberty Unleashed</strong><br><span class="muted">Coming</span></div>
  </div>
</div>
<?php render_footer(); ?>
