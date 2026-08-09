<?php
/**
 * Shared portal helpers + layout render.
 */
session_start();

$configFile = dirname(__DIR__) . '/config.php';
if (!is_file($configFile)) {
    $configFile = dirname(__DIR__) . '/config.example.php';
}
$config = require $configFile;
$catalog = require __DIR__ . '/catalog.php';

function db(): PDO
{
    static $pdo = null;
    global $config;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $config['db_host'], $config['db_name']);
        $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

function h(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function base_url(): string
{
    // Works for php -S from /public (normalize Windows dirname quirks)
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = str_replace('\\', '/', dirname($script));
    // If in subdirectory like /forums, go up to site root
    if (preg_match('#/(forums|community|servers|content|help)(/|$)#', $dir)) {
        $dir = str_replace('\\', '/', dirname($dir));
    }
    if ($dir === '/' || $dir === '\\' || $dir === '.' || $dir === '') {
        return '/';
    }
    return rtrim($dir, '/') . '/';
}

function url(string $path): string
{
    return base_url() . ltrim($path, '/');
}

function current_web_user(): ?array
{
    if (empty($_SESSION['web_user_id'])) {
        return null;
    }
    $st = db()->prepare('SELECT * FROM web_users WHERE id = ? LIMIT 1');
    $st->execute([(int)$_SESSION['web_user_id']]);
    $u = $st->fetch();
    return $u ?: null;
}

/** XP required to level up from current xLevel (matches gamemode LevelUp). */
function xp_needed_for_level(int $xLevel): int
{
    return 2000 + ($xLevel - 1) * 400;
}

function player_level_xp(string $playerName): array
{
    $st = db()->prepare('SELECT xLevel, XP FROM playersdata WHERE PlayerName = ? LIMIT 1');
    $st->execute([$playerName]);
    $row = $st->fetch();
    if (!$row) {
        return ['level' => 1, 'xp' => 0, 'needed' => xp_needed_for_level(1), 'pct' => 0];
    }
    $level = max(0, (int)$row['xLevel']);
    $xp = max(0, (int)$row['XP']);
    $needed = max(1, xp_needed_for_level($level));
    $pct = (int)min(100, round(($xp / $needed) * 100));
    return ['level' => $level, 'xp' => $xp, 'needed' => $needed, 'pct' => $pct];
}

function linked_character(?int $webUserId): ?array
{
    if (!$webUserId) {
        return null;
    }
    $st = db()->prepare('SELECT * FROM web_links WHERE web_user_id = ? LIMIT 1');
    $st->execute([$webUserId]);
    return $st->fetch() ?: null;
}

function player_ugc_cents(string $playerName): int
{
    $st = db()->prepare('SELECT UGC FROM playersdata WHERE PlayerName = ? LIMIT 1');
    $st->execute([$playerName]);
    $row = $st->fetch();
    return $row ? (int)$row['UGC'] : 0;
}

function currency_label(): string
{
    global $config;
    return (string)($config['currency_label'] ?? 'Tokens');
}

function site_brand(): string
{
    global $config;
    return (string)($config['site_brand'] ?? $config['site_name'] ?? 'WTLS Clone Beta v0.1');
}

/** Format token cents for display (100 = 1.00 Token). */
function format_tokens(int $cents): string
{
    return number_format($cents / 100, 2) . ' ' . currency_label();
}

function cart(): array
{
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    return $_SESSION['cart'];
}

function cart_count(): int
{
    $n = 0;
    foreach (cart() as $qty) {
        $n += (int)$qty;
    }
    return $n;
}

function find_item(string $id): ?array
{
    global $catalog;
    foreach ($catalog['items'] as $item) {
        if ($item['id'] === $id) {
            return $item;
        }
    }
    return null;
}

function item_price(array $item): float
{
    $usd = (float)$item['usd'];
    $disc = (int)($item['discount'] ?? 0);
    if ($disc > 0) {
        return round($usd * (1 - $disc / 100), 2);
    }
    return $usd;
}

function flash_set(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function flash_get(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function time_ago(int $ts): string
{
    $d = max(0, time() - $ts);
    if ($d < 60) return $d . 's ago';
    if ($d < 3600) return floor($d / 60) . 'm ago';
    if ($d < 86400) return floor($d / 3600) . 'h ago';
    return floor($d / 86400) . 'd ago';
}

/** Build nav notification dropdown items (GTA-MP style). */
function nav_notifications(?array $user, ?array $link): array
{
    $items = [];
    if (!$user) {
        return $items;
    }

    $items[] = [
        'id' => 'login_xp',
        'html' => 'You earned <span class="XP">500 XP</span> for <strong>logging in on the site</strong>!',
        'time' => time() - 3600,
        'unread' => empty($_SESSION['notif_read']['login_xp']),
    ];
    $items[] = [
        'id' => 'welcome',
        'html' => 'Welcome to <strong>' . h(site_brand()) . '</strong>!',
        'time' => time() - 7200,
        'unread' => empty($_SESSION['notif_read']['welcome']),
    ];

    if ($link) {
        try {
            $st = db()->prepare('SELECT * FROM web_orders WHERE player_name = ? ORDER BY id DESC LIMIT 8');
            $st->execute([$link['player_name']]);
            foreach ($st->fetchAll() as $o) {
                $title = h(explode('|', (string)$o['payload'])[0]);
                $status = h((string)$o['status']);
                $id = 'order_' . (int)$o['id'];
                $items[] = [
                    'id' => $id,
                    'html' => 'Shop order <strong>' . $title . '</strong> is <span class="XP">' . $status . '</span>',
                    'time' => (int)$o['created_at'],
                    'unread' => empty($_SESSION['notif_read'][$id]),
                ];
            }
        } catch (Throwable $e) {
        }
    }

    usort($items, static fn($a, $b) => $b['time'] <=> $a['time']);
    return array_slice($items, 0, 12);
}

function nav_notifications_unread(array $items): int
{
    $n = 0;
    foreach ($items as $it) {
        if (!empty($it['unread'])) {
            $n++;
        }
    }
    return $n;
}

function ensure_portal_seed(): void
{
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        $n = (int)db()->query('SELECT COUNT(*) FROM web_forum_cats')->fetchColumn();
        if ($n < 1) {
            // soft fail if portal.sql not imported yet
        }
    } catch (Throwable $e) {
        // tables may not exist yet
    }
}

function render_header(string $title = '', string $active = ''): void
{
    global $config;
    ensure_portal_seed();
    if ($title === '') {
        $title = site_brand();
    }
    $user = current_web_user();
    $link = $user ? linked_character((int)$user['id']) : null;
    $ugc = $link ? player_ugc_cents($link['player_name']) : null;
    $flash = flash_get();
    $cartN = cart_count();
    $activeNav = $active;
    $brand = site_brand();
    $notifItems = $user ? nav_notifications($user, $link) : [];
    $notifUnread = nav_notifications_unread($notifItems);
    $playerXp = $link ? player_level_xp($link['player_name']) : ['level' => 1, 'xp' => 0, 'needed' => xp_needed_for_level(1), 'pct' => 0];
    include __DIR__ . '/layout_header.php';
}

function render_footer(): void
{
    include __DIR__ . '/layout_footer.php';
}
