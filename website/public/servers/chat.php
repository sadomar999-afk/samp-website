<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Chat — WTLS Clone Beta v0.1', 'servers');
header('Location: ' . url('index.php') . '#shoutbox');
// fallback content if redirect ignored
?>
<div class="wrap"><h1>Chat</h1><p>Use the <a href="<?= h(url('index.php')) ?>">home shoutbox</a>.</p></div>
<?php render_footer(); ?>
