<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
$pages = [
  'faq' => ['FAQ', "Q: How do I buy Tokens?\nA: Link your account and open the Game shop.\n\nQ: Purchases not showing?\nA: Stay online on the linked character; delivery runs every few seconds.\n\nQ: Forgot password?\nA: Use in-game /changepassword or ask an admin."],
  'about' => ['About', "WTLS Clone Beta v0.1 Freeroam community portal for SA-MP — shop, forums, contests and more."],
  'support' => ['Support', "Need help? Post in the Support forum or contact an admin in-game."],
  'terms' => ['Terms of Use', "Be respectful. No cheats, scams, or abuse of the shop/payment systems. Admins may remove content or ban accounts that break the rules."],
  'privacy' => ['Privacy Policy', "We store account credentials (hashed), linked character names, and shop orders needed to run the community. Do not share passwords."],
  'claims' => ['Claims', "For purchase issues, open a Support forum topic with your username, character name, and order time."],
  'admin-apply' => ['Apply for admin', "Create a forum topic in Support titled Admin Application with your age, timezone, experience, and why you want to help."],
];
$key = basename($_SERVER['SCRIPT_NAME'], '.php');
if (!isset($pages[$key])) $key = 'faq';
[$title, $body] = $pages[$key];
render_header($title . ' — WTLS Clone Beta v0.1');
?>
<div class="wrap">
  <h1><?= h($title) ?></h1>
  <div class="panel" style="max-width:760px;white-space:pre-wrap"><?= h($body) ?></div>
</div>
<?php render_footer(); ?>
