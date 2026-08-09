<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
render_header('Premium benefits — WTLS Clone Beta v0.1');
?>
<div class="wrap">
  <h1>Benefits of premium account</h1>
  <div class="panel" style="max-width:720px">
    <p>You can purchase a premium account in the game shop (<code>/shop</code>) or on this website and get a lot of benefits.</p>
    <h2 style="text-transform:none;font-size:1.1rem;margin-top:1.25rem">Benefits of premium account</h2>
    <ul class="muted" style="line-height:1.7">
      <li>Bonus titles (<code>/title</code>)</li>
      <li>Ability to set a tag (<code>/tag</code>)</li>
      <li>Ability to change name color (<code>/color</code>)</li>
      <li>Color text in chat (<code>/textcolor</code>)</li>
      <li>Ability to change pickup labels color (<code>/labelcolor</code>)</li>
      <li>Hide on radar (<code>/hide</code>)</li>
      <li>Highlighting players on radar (<code>/highlight</code>)</li>
      <li>Ability to start vote (<code>/voting</code>)</li>
      <li>Ability to start auction (<code>/auction</code>)</li>
      <li>Ability to use timer (<code>/timer</code>)</li>
      <li>Ability to vote for next event (<code>/eventvote</code>)</li>
      <li>Ability to flip vehicle (<code>/flip</code>)</li>
      <li>Reserved slot when server is full</li>
      <li>Ability to sell houses (<code>/sellhouse</code>)</li>
      <li>Reduced fee when selling house on Dynasty 8</li>
      <li>Ability to change vehicle number plate (<code>/numberplate</code>)</li>
      <li>Ability to change vehicle police number (<code>/policenumber</code>)</li>
      <li>Wager in dices up to $250,000</li>
      <li>Add up to 100 players as friends</li>
      <li>Premium chat (<code>/p</code>) and attachments (<code>/att</code>)</li>
      <li>Access to premium items in <code>/shop</code></li>
    </ul>
    <p style="margin-top:1.25rem">
      <a class="btn-pink" href="<?= h(url('shop.php?cat=premium')) ?>">Buy premium</a>
    </p>
  </div>
</div>
<?php render_footer(); ?>
