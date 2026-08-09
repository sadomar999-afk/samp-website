<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Linking account — WTLS Clone Beta v0.1');
?>
<div class="wrap">
  <h1>Linking account</h1>
  <div class="panel" style="max-width:720px">
    <p>You can link your accounts on our game servers with the web.</p>
    <h2 style="text-transform:none;color:#fff">How to link account?</h2>
    <ol>
      <li>Click your username in the top bar</li>
      <li>Open <a href="<?= h(url('link.php')) ?>">Linked accounts</a></li>
      <li>Enter your in-game character name and password</li>
      <li>Save</li>
    </ol>
    <h2 style="text-transform:none;color:#fff">Benefits</h2>
    <ul>
      <li>Use the game shop on the website</li>
      <li>Track stats and leaderboards</li>
      <li>Receive web purchases in-game</li>
    </ul>
  </div>
</div>
<?php render_footer(); ?>
