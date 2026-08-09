<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

$user = current_web_user();
$link = $user ? linked_character((int)$user['id']) : null;

if (isset($_GET['remove'])) {
    $id = preg_replace('/[^a-z0-9_]/i', '', $_GET['remove']);
    unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    if (!$user) {
        flash_set('err', 'Login required.');
        header('Location: login.php');
        exit;
    }
    if (!$link) {
        flash_set('err', 'Link your game account first.');
        header('Location: link.php');
        exit;
    }

    $lines = cart();
    if (!$lines) {
        flash_set('err', 'Shopping cart is empty.');
        header('Location: cart.php');
        exit;
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        foreach ($lines as $id => $qty) {
            $item = find_item($id);
            if (!$item) {
                continue;
            }
            $qty = max(1, (int)$qty);

            $premDays = 0;
            $cash = 0;
            $nc = 0;
            if ($item['cat'] === 'premium' && preg_match('/(\d+)\s*days/i', $item['name'], $m)) {
                $premDays = (int)$m[1];
            }
            if ($item['cat'] === 'money') {
                $cash = (int)($item['cash'] ?? 0);
            }
            if ($item['id'] === 'namechange') {
                $nc = 1;
            }

            // Payload for the gamemode dialog + reward apply:
            // "Item Name|cash=0|prem=60|nc=0"
            $payload = sprintf(
                '%s|cash=%d|prem=%d|nc=%d',
                $item['name'],
                $cash,
                $premDays,
                $nc
            );

            for ($n = 0; $n < $qty; $n++) {
                $pdo->prepare(
                    'INSERT INTO web_orders (web_user_id, player_name, order_type, payload, ugc_cents, status, created_at, delivered_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, 0)'
                )->execute([
                    (int)$user['id'],
                    $link['player_name'],
                    $item['cat'],
                    $payload,
                    ($item['cat'] === 'tokens' || $item['cat'] === 'ugc') ? (int)$item['ugc_cents'] : 0,
                    'pending',
                    time(),
                ]);
            }
        }

        $pdo->commit();
        $_SESSION['cart'] = [];
        flash_set('ok', 'Purchase queued! Join the server — you will get an in-game dialog when it delivers.');
        header('Location: shop.php');
        exit;
    } catch (Throwable $e) {
        $pdo->rollBack();
        flash_set('err', 'Checkout failed. Check database connection.');
        header('Location: cart.php');
        exit;
    }
}

render_header('Shopping cart — WTLS Clone Beta v0.1', 'shop');
$lines = cart();
?>
<div class="wrap">
<h1>Shopping cart</h1>

<div class="panel-card" style="max-width:100%">
<?php if (!$lines): ?>
  <p class="muted">Shopping cart is empty</p>
  <a class="btn-pink" href="shop.php">Back to shop</a>
<?php else: ?>
  <table class="cart-table">
    <thead>
      <tr><th>Item</th><th>Qty</th><th>Price</th><th></th></tr>
    </thead>
    <tbody>
    <?php
    $total = 0.0;
    foreach ($lines as $id => $qty):
        $item = find_item($id);
        if (!$item) {
            continue;
        }
        $line = item_price($item) * max(1, (int)$qty);
        $total += $line;
    ?>
      <tr>
        <td><?= h($item['name']) ?></td>
        <td><?= (int)$qty ?></td>
        <td class="price"><?= number_format($line, 2) ?> USD</td>
        <td><a href="?remove=<?= h($id) ?>">Remove</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <p style="margin-top:16px">Total: <span class="price"><?= number_format($total, 2) ?> USD</span></p>
  <form method="post" style="display:flex;gap:10px;margin-top:14px">
    <button class="btn-pink" type="submit" name="checkout" value="1">Checkout (demo)</button>
    <a class="btn-dark" href="shop.php">Continue shopping</a>
  </form>
  <p class="muted small" style="margin-top:12px">Demo checkout queues delivery to your linked character in-game (dialog + rewards).</p>
<?php endif; ?>
</div>
</div>
<?php render_footer(); ?>
