<?php
/**
 * Delivery / status API for payment webhooks or the gamemode.
 * POST: api_key, order_id  → mark delivered + credit UGC if still pending
 * GET:  api_key, pending=1 → list pending orders (JSON)
 */
header('Content-Type: application/json');

$configFile = dirname(__DIR__) . '/config.php';
if (!is_file($configFile)) {
    $configFile = dirname(__DIR__) . '/config.example.php';
}
$config = require $configFile;

$key = $_REQUEST['api_key'] ?? '';
if (!hash_equals($config['api_key'], $key)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'forbidden']);
    exit;
}

$dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $config['db_host'], $config['db_name']);
$pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

if (isset($_GET['pending'])) {
    $rows = $pdo->query("SELECT id, player_name, order_type, payload, ugc_cents, created_at FROM web_orders WHERE status = 'pending' ORDER BY id ASC LIMIT 50")->fetchAll();
    echo json_encode(['ok' => true, 'orders' => $rows]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $st = $pdo->prepare("SELECT * FROM web_orders WHERE id = ? AND status = 'pending' LIMIT 1");
    $st->execute([$orderId]);
    $order = $st->fetch();
    if (!$order) {
        echo json_encode(['ok' => false, 'error' => 'not_found_or_delivered']);
        exit;
    }

    $pdo->beginTransaction();
    try {
        if ((int)$order['ugc_cents'] > 0) {
            $pdo->prepare('UPDATE playersdata SET UGC = UGC + ? WHERE PlayerName = ?')
                ->execute([(int)$order['ugc_cents'], $order['player_name']]);
        }
        $pdo->prepare("UPDATE web_orders SET status = 'delivered', delivered_at = ? WHERE id = ?")
            ->execute([time(), $orderId]);
        $pdo->commit();
        echo json_encode(['ok' => true, 'order_id' => $orderId]);
    } catch (Throwable $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'db']);
    }
    exit;
}

echo json_encode(['ok' => false, 'error' => 'bad_request']);
