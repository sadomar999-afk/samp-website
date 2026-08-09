<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Map — WTLS Clone Beta v0.1', 'servers');
?>
<div class="wrap">
  <h1>Map</h1>
  <div class="panel">
    <p class="muted">Interactive live map can be wired to a SA-MP map API later.</p>
    <div style="height:420px;border-radius:10px;background:linear-gradient(160deg,#1a3040,#0d1018);display:grid;place-items:center;border:1px solid var(--border)">
      <span class="muted">San Andreas map placeholder</span>
    </div>
  </div>
</div>
<?php render_footer(); ?>
