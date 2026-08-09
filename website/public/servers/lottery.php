<?php
require dirname(__DIR__) . '/../includes/bootstrap.php';
require dirname(__DIR__) . '/../includes/lottery.php';

$user = current_web_user();
$link = $user ? linked_character((int)$user['id']) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy'])) {
    $ticketNum = (int)($_POST['ticket'] ?? 0);
    if (!$user) {
        flash_set('err', 'Login required to buy lottery tickets.');
        header('Location: ' . url('login.php'));
        exit;
    }
    if (!$link) {
        flash_set('err', 'Link your game account first to spend Tokens.');
        header('Location: ' . url('link.php'));
        exit;
    }
    try {
        $msg = lottery_buy_ticket($ticketNum, $user, $link);
        flash_set('ok', $msg);
    } catch (Throwable $e) {
        flash_set('err', $e->getMessage());
    }
    header('Location: ' . url('servers/lottery.php'));
    exit;
}

$round = lottery_bootstrap();
$tickets = lottery_tickets((int)$round['id']);
$sold = lottery_sold_count((int)$round['id']);
$price = (int)$round['ticket_price_cents'];
$left = LOTTERY_TICKET_COUNT - $sold;

render_header('Lottery — WTLS Clone Beta v0.1', 'servers');
?>
<div class="wrap">
  <div class="breadcrumbs">
    <a href="<?= h(url('index.php')) ?>">Home</a> /
    <a href="<?= h(url('servers/index.php')) ?>">Game servers</a> /
    Lottery
  </div>

  <h1>Lottery</h1>

  <div class="lottery-layout">
    <div class="lottery-main">
      <div class="lottery-grid">
        <?php foreach ($tickets as $t):
            $owned = !empty($t['owner_player_name']);
            $num = (int)$t['ticket_num'];
        ?>
          <div class="lottery-ticket <?= $owned ? 'sold' : 'free' ?>">
            <div class="lt-num">#<?= $num ?></div>
            <?php if ($owned): ?>
              <div class="lt-owner" title="<?= h($t['owner_player_name']) ?>"><?= h($t['owner_player_name']) ?></div>
            <?php else: ?>
              <?php if ($user && $link): ?>
                <form method="post">
                  <input type="hidden" name="ticket" value="<?= $num ?>">
                  <button class="btn-pink lt-buy" type="submit" name="buy" value="1">Buy</button>
                </form>
              <?php else: ?>
                <a class="btn-pink lt-buy" href="<?= h(url($user ? 'link.php' : 'login.php')) ?>">Buy</a>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <aside class="lottery-side">
      <div class="panel">
        <h2>Prizes</h2>
        <p>Each ticket is a winner! You win <strong><?= LOTTERY_PRIZE_XP ?> XP</strong> or <strong><?= format_tokens(LOTTERY_PRIZE_UGC_CENTS) ?></strong>.</p>
      </div>
      <div class="panel">
        <h2>Draw</h2>
        <p>Lottery is drawn each 30 minutes, when all tickets are purchased.</p>
        <p class="muted small" style="margin-top:10px">
          Round #<?= (int)$round['id'] ?> ·
          <?= $sold ?> / <?= LOTTERY_TICKET_COUNT ?> sold ·
          <?= $left ?> left ·
          Ticket price <span class="price"><?= format_tokens($price) ?></span>
        </p>
        <?php if ($link): ?>
          <p class="muted small">Paying from linked character <strong><?= h($link['player_name']) ?></strong>
            (<?= format_tokens(player_ugc_cents($link['player_name'])) ?>).</p>
        <?php elseif ($user): ?>
          <p class="muted small"><a href="<?= h(url('link.php')) ?>">Link your game account</a> to buy tickets with Tokens.</p>
        <?php else: ?>
          <p class="muted small"><a href="<?= h(url('login.php')) ?>">Login</a> and link a character to buy tickets.</p>
        <?php endif; ?>
      </div>
    </aside>
  </div>
</div>
<?php render_footer(); ?>
