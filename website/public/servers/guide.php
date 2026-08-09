<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Server guide — WTLS Clone Beta v0.1', 'servers');
?>
<div class="wrap">
  <h1>Server guide</h1>
  <div class="panel">
    <h2 style="text-transform:none;color:#fff">Getting started</h2>
    <ol>
      <li>Download SA-MP and connect to the freeroam server</li>
      <li>Register your character in-game</li>
      <li><a href="<?= h(url('register.php')) ?>">Create a website account</a> and <a href="<?= h(url('link.php')) ?>">link</a> your character</li>
      <li>Open <code>/shop</code> in-game or use the <a href="<?= h(url('shop.php')) ?>">web shop</a></li>
      <li>Try <code>/jobs</code>, houses, gangs, poker</li>
    </ol>
  </div>
</div>
<?php render_footer(); ?>
