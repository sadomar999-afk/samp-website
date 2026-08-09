<footer class="site-footer">
  <div class="footer-grid">
    <div>
      <h4>Follow us</h4>
      <a href="#">Discord</a>
      <a href="#">YouTube</a>
      <a href="#">TikTok</a>
      <a href="#">Twitch</a>
    </div>
    <div>
      <h4>TeamSpeak server</h4>
      <span>ts.gta-mp.cz</span>
    </div>
    <div>
      <h4>Contact and help</h4>
      <a href="<?= h(url('help/support.php')) ?>">Support</a>
      <a href="<?= h(url('help/admin-apply.php')) ?>">Apply for admin position</a>
      <a href="<?= h(url('help/about.php')) ?>">About</a>
      <a href="<?= h(url('help/index.php')) ?>">Help</a>
      <a href="<?= h(url('help/linking.php')) ?>">Linking account</a>
      <a href="<?= h(url('help/premium.php')) ?>">Benefits of premium account</a>
      <a href="<?= h(url('help/faq.php')) ?>">FAQ</a>
    </div>
    <div>
      <h4>Terms and policy</h4>
      <a href="<?= h(url('help/terms.php')) ?>">Terms of Use</a>
      <a href="<?= h(url('help/privacy.php')) ?>">Privacy Policy</a>
      <a href="<?= h(url('help/claims.php')) ?>">Claims</a>
    </div>
    <div>
      <h4>Game servers</h4>
      <a href="<?= h(url('servers/index.php')) ?>">SA-MP Freeroam</a>
      <a href="<?= h(url('servers/playing.php')) ?>">Playing now</a>
      <a href="<?= h(url('servers/lottery.php')) ?>">Lottery</a>
      <a href="<?= h(url('credits.php')) ?>">Tokens wallet</a>
      <a href="<?= h(url('shop.php')) ?>">Game shop</a>
    </div>
  </div>
  <p class="copy">© <?= date('Y') ?> <?= h(site_brand()) ?>. Freeroam community portal. All rights reserved.</p>
</footer>
</body>
</html>
