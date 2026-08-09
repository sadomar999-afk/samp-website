<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Download — WTLS Clone Beta v0.1', 'servers');
?>
<div class="wrap">
  <h1>Download game client</h1>
  <div class="panel">
    <p>Install <strong>GTA San Andreas</strong> + <strong>SA-MP 0.3.7</strong> client.</p>
    <ul>
      <li><a href="https://sa-mp.mp/" target="_blank">SA-MP official downloads</a></li>
      <li>Add your server IP in SA-MP → Favorites</li>
      <li>Register in-game, then <a href="<?= h(url('link.php')) ?>">link account</a> on the website</li>
    </ul>
  </div>
</div>
<?php render_footer(); ?>
