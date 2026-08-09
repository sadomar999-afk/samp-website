<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

$user = current_web_user();
if (!$user) {
    flash_set('err', 'Login required to view your Tokens balance.');
    header('Location: ' . url('login.php'));
    exit;
}

$link = linked_character((int)$user['id']);
$cur = currency_label();

// Add token pack to cart from this page
if (isset($_GET['add'])) {
    $id = preg_replace('/[^a-z0-9_]/i', '', $_GET['add']);
    $item = find_item($id);
    if ($item && in_array($item['cat'] ?? '', ['tokens', 'ugc'], true)) {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
        flash_set('ok', $item['name'] . ' added to shopping cart.');
    }
    header('Location: ' . url('credits.php'));
    exit;
}

$balance = $link ? player_ugc_cents($link['player_name']) : 0;
$tokenPacks = array_values(array_filter(
    $catalog['items'],
    fn($i) => in_array($i['cat'] ?? '', ['tokens', 'ugc'], true)
));

$tx = [];
if ($link) {
    try {
        $st = db()->prepare(
            'SELECT * FROM web_orders WHERE web_user_id = ? OR player_name = ? ORDER BY id DESC LIMIT 80'
        );
        $st->execute([(int)$user['id'], $link['player_name']]);
        $tx = $st->fetchAll();
    } catch (Throwable $e) {
        $tx = [];
    }
}

/**
 * @return array{title:string,detail:string,delta:int,kind:string}
 */
function credit_tx_info(array $o): array
{
    $type = (string)$o['order_type'];
    $payload = (string)$o['payload'];
    $title = explode('|', $payload)[0];
    if ($title === '') {
        $title = ucfirst($type);
    }
    $ugc = (int)$o['ugc_cents'];
    $debit = 0;
    if (preg_match('/debit=(\d+)/', $payload, $m)) {
        $debit = (int)$m[1];
    }
    $cur = currency_label();

    if ($type === 'debit') {
        return [
            'title' => $title,
            'detail' => $cur . ' spent',
            'delta' => $debit > 0 ? -$debit : -$ugc,
            'kind' => 'out',
        ];
    }
    if ($type === 'lottery') {
        if ($ugc > 0) {
            return [
                'title' => $title,
                'detail' => 'Lottery prize',
                'delta' => $ugc,
                'kind' => 'in',
            ];
        }
        return [
            'title' => $title,
            'detail' => 'Lottery prize (XP)',
            'delta' => 0,
            'kind' => 'info',
        ];
    }
    if ($type === 'tokens' || $type === 'ugc') {
        return [
            'title' => $title,
            'detail' => $cur . ' pack purchase',
            'delta' => $ugc,
            'kind' => 'in',
        ];
    }

    $detail = 'Shop purchase · ' . $type;
    if ($ugc > 0) {
        $detail .= ' · +' . format_tokens($ugc) . ' credited';
    }
    return [
        'title' => $title,
        'detail' => $detail,
        'delta' => $ugc > 0 ? $ugc : 0,
        'kind' => $ugc > 0 ? 'in' : 'info',
    ];
}

function status_label(string $s): string
{
    return match ($s) {
        'pending' => 'Pending delivery',
        'delivered' => 'Delivered',
        'failed' => 'Failed',
        default => $s,
    };
}

render_header($cur . ' & transactions — WTLS Clone Beta v0.1', 'shop');
?>
<div class="wrap">
  <div class="breadcrumbs">
    <a href="<?= h(url('index.php')) ?>">Home</a> /
    <a href="<?= h(url('shop.php')) ?>">Shop</a> /
    <?= h($cur) ?> wallet
  </div>

  <h1><?= h($cur) ?> wallet</h1>

  <div class="credits-layout">
    <div class="credits-main">
      <div class="panel credits-balance">
        <div>
          <div class="muted small">Current balance</div>
          <div class="credits-amount"><?= number_format($balance / 100, 2) ?> <span><?= h($cur) ?></span></div>
          <?php if ($link): ?>
            <p class="muted small" style="margin:8px 0 0">Linked character: <strong><?= h($link['player_name']) ?></strong></p>
          <?php else: ?>
            <p class="muted small" style="margin:8px 0 0">
              <a href="<?= h(url('link.php')) ?>">Link your game account</a> to see live <?= h($cur) ?> and transactions.
            </p>
          <?php endif; ?>
        </div>
        <div class="credits-actions">
          <a class="btn-pink" href="#buy-tokens">Buy <?= h($cur) ?></a>
          <a class="btn-dark" href="<?= h(url('shop.php')) ?>">Game shop</a>
          <a class="btn-dark" href="<?= h(url('cart.php')) ?>">Cart</a>
        </div>
      </div>

      <div class="panel" id="buy-tokens">
        <h2>Buy <?= h($cur) ?></h2>
        <p class="muted small" style="margin:0 0 14px">
          Rate: <strong>5 <?= h($cur) ?> = $0.25 USD</strong>.
          Packs go to your cart; after checkout they are delivered to your linked character in-game.
        </p>
        <div class="shop-grid">
          <?php foreach ($tokenPacks as $item):
              $price = item_price($item);
              $cents = (int)$item['ugc_cents'];
          ?>
            <article class="shop-item">
              <div class="thumb">
                <div class="thumb-icon ugc">T</div>
              </div>
              <div class="item-body">
                <span class="item-name"><?= h($item['name']) ?></span>
                <span class="price"><?= format_tokens($cents) ?></span>
                <span class="old-price" style="text-decoration:none"><?= number_format($price, 2) ?> USD</span>
                <a class="btn-pink" href="?add=<?= h($item['id']) ?>">Buy</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="panel">
        <h2>Transaction history</h2>
        <?php if (!$link): ?>
          <p class="muted">Link a character to load transactions.</p>
        <?php elseif (!$tx): ?>
          <p class="muted">No transactions yet. Buy <?= h($cur) ?>, use the shop, or play the lottery — activity shows up here.</p>
        <?php else: ?>
          <table class="forum-table tx-table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Details</th>
                <th><?= h($cur) ?></th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($tx as $o):
                $info = credit_tx_info($o);
                $delta = (int)$info['delta'];
                $cls = $info['kind'] === 'out' ? 'tx-out' : ($info['kind'] === 'in' ? 'tx-in' : 'tx-zero');
                $sign = $delta > 0 ? '+' : ($delta < 0 ? '−' : '');
                $abs = number_format(abs($delta) / 100, 2);
            ?>
              <tr>
                <td class="muted small">
                  <?= date('Y-m-d H:i', (int)$o['created_at']) ?>
                  <div><?= h(time_ago((int)$o['created_at'])) ?></div>
                </td>
                <td>
                  <strong><?= h($info['title']) ?></strong>
                  <div class="meta"><?= h($info['detail']) ?></div>
                </td>
                <td class="<?= $cls ?>">
                  <?php if ($delta === 0): ?>
                    —
                  <?php else: ?>
                    <?= $sign ?><?= $abs ?>
                  <?php endif; ?>
                </td>
                <td><span class="tx-status <?= h($o['status']) ?>"><?= h(status_label($o['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

    <aside>
      <div class="panel">
        <h2>What are <?= h($cur) ?>?</h2>
        <p class="muted small" style="margin:0"><?= h($cur) ?> are the freeroam premium currency. Use them in the in-game <strong>/shop</strong>, website lottery, and for premium / packages bought here.</p>
      </div>
      <div class="panel">
        <h2>Where they go</h2>
        <ul class="credits-list">
          <li>Website shop checkout → delivered in-game</li>
          <li>Lottery tickets → deducted from balance</li>
          <li>Lottery wins → credited when you are online</li>
        </ul>
      </div>
    </aside>
  </div>
</div>
<?php render_footer(); ?>
