<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

$user = current_web_user();
$link = $user ? linked_character((int)$user['id']) : null;

// Add to cart
if (isset($_GET['add'])) {
    $id = preg_replace('/[^a-z0-9_]/i', '', $_GET['add']);
    if (find_item($id)) {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
        flash_set('ok', 'Item added to shopping cart.');
    }
    $q = $_GET;
    unset($q['add']);
    header('Location: shop.php' . ($q ? ('?' . http_build_query($q)) : ''));
    exit;
}

$cat = $_GET['cat'] ?? 'all';
$q = trim($_GET['q'] ?? '');

$items = $catalog['items'];
$discountItems = array_values(array_filter($items, fn($i) => (int)($i['discount'] ?? 0) > 0));

$filtered = array_values(array_filter($items, function ($i) use ($cat, $q) {
    if ($cat === 'discounts' && (int)($i['discount'] ?? 0) <= 0) {
        return false;
    }
    if ($cat !== 'all' && $cat !== 'discounts' && $i['cat'] !== $cat) {
        return false;
    }
    if ($q !== '' && stripos($i['name'], $q) === false) {
        return false;
    }
    return true;
}));

function render_item_card(array $item): void
{
    $price = item_price($item);
    $disc = (int)($item['discount'] ?? 0);
    $icon = h($item['icon'] ?? 'misc');
    ?>
    <article class="shop-item">
      <div class="thumb">
        <div class="thumb-icon <?= $icon ?>"><?= strtoupper(substr($icon, 0, 1)) ?></div>
        <?php if ($disc > 0): ?>
          <span class="discount-badge"><?= $disc ?>% DISCOUNT</span>
        <?php endif; ?>
      </div>
      <div class="item-body">
        <a class="item-name" href="?add=<?= h($item['id']) ?>"><?= h($item['name']) ?></a>
        <?php if ($disc > 0): ?>
          <span class="old-price"><?= number_format((float)$item['usd'], 2) ?> USD</span>
        <?php endif; ?>
        <span class="price"><?= number_format($price, 2) ?> USD</span>
        <a class="btn-pink" href="?add=<?= h($item['id']) ?>">Buy</a>
      </div>
    </article>
    <?php
}

render_header('Game shop — WTLS Clone Beta v0.1', 'shop');
?>
<div class="page">
  <aside class="sidebar">
    <section class="side-box">
      <h2>Shopping cart</h2>
      <?php if (cart_count() < 1): ?>
        <p class="muted">Shopping cart is empty</p>
      <?php else: ?>
        <p class="muted"><?= cart_count() ?> item(s) in cart</p>
        <a class="btn-dark" href="<?= h(url('cart.php')) ?>">Open cart</a>
      <?php endif; ?>
    </section>
    <section class="side-box">
      <h3>Benefits of premium account</h3>
      <p class="muted small">Premium on the game server and website.</p>
      <a href="<?= h(url('help/premium.php')) ?>">List of benefits</a>
    </section>
    <section class="side-box">
      <h3>Voucher</h3>
      <p class="muted small">Do you have voucher, which you wish to use for this purchase?</p>
      <a class="btn-dark" href="#">Use voucher</a>
    </section>
  </aside>
  <main class="content">

<h1>Game shop</h1>

<form class="toolbar" method="get" action="shop.php">
  <div>
    <label>Game server</label><br>
    <select name="server">
      <option>San Andreas Multiplayer — Freeroam</option>
    </select>
  </div>
  <div>
    <label>Category</label><br>
    <select name="cat" onchange="this.form.submit()">
      <?php foreach ($catalog['categories'] as $key => $label): ?>
        <option value="<?= h($key) ?>" <?= $cat === $key ? 'selected' : '' ?>><?= h($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div style="flex:1">
    <label>Search</label><br>
    <input type="search" name="q" placeholder="Search..." value="<?= h($q) ?>">
  </div>
  <div style="align-self:end">
    <button class="btn-dark" type="submit">Search</button>
  </div>
</form>

<?php if ($cat === 'all' && $q === '' && count($discountItems)): ?>
  <h2 class="section-title">Discounts</h2>
  <div class="shop-grid">
    <?php foreach ($discountItems as $item) {
        render_item_card($item);
    } ?>
  </div>

  <h2 class="section-title">Most purchased items</h2>
  <div class="shop-grid">
    <?php
    foreach (['prem_5', 'pkg_50', 'money_15m', 'tok_100', 'prem_30'] as $id) {
        $it = find_item($id);
        if ($it) {
            render_item_card($it);
        }
    }
    ?>
  </div>

  <h2 class="section-title">All items</h2>
<?php else: ?>
  <h2 class="section-title"><?= h($catalog['categories'][$cat] ?? 'Items') ?></h2>
<?php endif; ?>

<div class="shop-grid">
  <?php if (!count($filtered)): ?>
    <p class="muted">No items found.</p>
  <?php else: ?>
    <?php foreach ($filtered as $item) {
        render_item_card($item);
    } ?>
  <?php endif; ?>
</div>

  </main>
</div>
<?php render_footer(); ?>
