<?php
/**
 * WTLS Clone Beta v0.1 lottery: 100 tickets, each wins 75 XP or 4.50 Tokens.
 * Ticket price paid in Tokens from linked character. Draw when all sold.
 */

const LOTTERY_TICKET_COUNT = 100;
const LOTTERY_TICKET_PRICE_CENTS = 50;   // 0.50 Tokens
const LOTTERY_PRIZE_XP = 75;
const LOTTERY_PRIZE_UGC_CENTS = 450;     // 4.50 Tokens
const LOTTERY_DRAW_INTERVAL = 1800;      // 30 minutes (new round cadence after draw)

function lottery_ensure_tables(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS `web_lottery_rounds` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `status` ENUM('open','closed') NOT NULL DEFAULT 'open',
      `ticket_price_cents` INT NOT NULL DEFAULT 50,
      `created_at` INT UNSIGNED NOT NULL DEFAULT 0,
      `drawn_at` INT UNSIGNED NOT NULL DEFAULT 0,
      PRIMARY KEY (`id`),
      KEY `status` (`status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS `web_lottery_tickets` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `round_id` INT UNSIGNED NOT NULL,
      `ticket_num` TINYINT UNSIGNED NOT NULL,
      `owner_web_user_id` INT UNSIGNED NULL,
      `owner_player_name` VARCHAR(24) NULL,
      `bought_at` INT UNSIGNED NOT NULL DEFAULT 0,
      `prize_type` ENUM('none','xp','ugc') NOT NULL DEFAULT 'none',
      `prize_amount` INT NOT NULL DEFAULT 0,
      PRIMARY KEY (`id`),
      UNIQUE KEY `round_ticket` (`round_id`, `ticket_num`),
      KEY `round_id` (`round_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function lottery_create_round(): array
{
    $pdo = db();
    $pdo->prepare(
        'INSERT INTO web_lottery_rounds (status, ticket_price_cents, created_at, drawn_at) VALUES (\'open\', ?, ?, 0)'
    )->execute([LOTTERY_TICKET_PRICE_CENTS, time()]);
    $roundId = (int)$pdo->lastInsertId();

    $ins = $pdo->prepare(
        'INSERT INTO web_lottery_tickets (round_id, ticket_num) VALUES (?, ?)'
    );
    for ($n = 1; $n <= LOTTERY_TICKET_COUNT; $n++) {
        $ins->execute([$roundId, $n]);
    }

    $st = $pdo->prepare('SELECT * FROM web_lottery_rounds WHERE id = ?');
    $st->execute([$roundId]);
    return $st->fetch();
}

function lottery_open_round(): array
{
    lottery_ensure_tables();
    $pdo = db();
    $round = $pdo->query("SELECT * FROM web_lottery_rounds WHERE status = 'open' ORDER BY id DESC LIMIT 1")->fetch();
    if (!$round) {
        return lottery_create_round();
    }
    return $round;
}

function lottery_sold_count(int $roundId): int
{
    $st = db()->prepare('SELECT COUNT(*) FROM web_lottery_tickets WHERE round_id = ? AND owner_player_name IS NOT NULL');
    $st->execute([$roundId]);
    return (int)$st->fetchColumn();
}

function lottery_tickets(int $roundId): array
{
    $st = db()->prepare('SELECT * FROM web_lottery_tickets WHERE round_id = ? ORDER BY ticket_num ASC');
    $st->execute([$roundId]);
    return $st->fetchAll();
}

function lottery_queue_order(int $webUserId, string $playerName, string $orderType, string $payload, int $ugcCents): void
{
    db()->prepare(
        'INSERT INTO web_orders (web_user_id, player_name, order_type, payload, ugc_cents, status, created_at, delivered_at)
         VALUES (?, ?, ?, ?, ?, \'pending\', ?, 0)'
    )->execute([$webUserId, $playerName, $orderType, $payload, $ugcCents, time()]);
}

/**
 * Draw when all tickets purchased. Each ticket wins XP or UGC.
 * Credits winners via playersdata + pending web_orders for in-game notice.
 */
function lottery_try_draw(array $round): bool
{
    if ($round['status'] !== 'open') {
        return false;
    }
    $roundId = (int)$round['id'];
    if (lottery_sold_count($roundId) < LOTTERY_TICKET_COUNT) {
        return false;
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $tickets = lottery_tickets($roundId);
        $updTicket = $pdo->prepare(
            'UPDATE web_lottery_tickets SET prize_type = ?, prize_amount = ? WHERE id = ?'
        );
        $insOrder = $pdo->prepare(
            'INSERT INTO web_orders (web_user_id, player_name, order_type, payload, ugc_cents, status, created_at, delivered_at)
             VALUES (?, ?, \'lottery\', ?, ?, \'pending\', ?, 0)'
        );

        foreach ($tickets as $t) {
            if (empty($t['owner_player_name'])) {
                continue;
            }
            $isXp = (random_int(0, 1) === 0);
            $type = $isXp ? 'xp' : 'ugc';
            $amount = $isXp ? LOTTERY_PRIZE_XP : LOTTERY_PRIZE_UGC_CENTS;
            $updTicket->execute([$type, $amount, (int)$t['id']]);

            $name = $t['owner_player_name'];
            $webId = (int)($t['owner_web_user_id'] ?? 0);
            $num = (int)$t['ticket_num'];

            // Deliver via WebShopBridge when the player is online (same as shop).
            if ($isXp) {
                $insOrder->execute([
                    $webId,
                    $name,
                    sprintf('Lottery ticket #%d — %d XP|xp=%d', $num, $amount, $amount),
                    0,
                    time(),
                ]);
            } else {
                $insOrder->execute([
                    $webId,
                    $name,
                    sprintf('Lottery ticket #%d — %s Tokens|xp=0', $num, number_format($amount / 100, 2)),
                    $amount,
                    time(),
                ]);
            }
        }

        $pdo->prepare("UPDATE web_lottery_rounds SET status = 'closed', drawn_at = ? WHERE id = ?")
            ->execute([time(), $roundId]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    lottery_create_round();
    return true;
}

function lottery_buy_ticket(int $ticketNum, array $user, array $link): string
{
    lottery_ensure_tables();
    $round = lottery_open_round();
    lottery_try_draw($round);
    $round = lottery_open_round();

    $ticketNum = max(1, min(LOTTERY_TICKET_COUNT, $ticketNum));
    $price = (int)$round['ticket_price_cents'];
    $playerName = $link['player_name'];
    $pdo = db();

    $pdo->beginTransaction();
    try {
        $st = $pdo->prepare(
            'SELECT * FROM web_lottery_tickets WHERE round_id = ? AND ticket_num = ? FOR UPDATE'
        );
        $st->execute([(int)$round['id'], $ticketNum]);
        $ticket = $st->fetch();
        if (!$ticket) {
            throw new RuntimeException('Ticket not found.');
        }
        if (!empty($ticket['owner_player_name'])) {
            throw new RuntimeException('That ticket is already sold.');
        }

        $bal = $pdo->prepare('SELECT UGC FROM playersdata WHERE PlayerName = ? FOR UPDATE');
        $bal->execute([$playerName]);
        $row = $bal->fetch();
        if (!$row) {
            throw new RuntimeException('Linked character not found in game database.');
        }
        $ugc = (int)$row['UGC'];
        if ($ugc < $price) {
            throw new RuntimeException(
                'Not enough Tokens. Ticket costs ' . number_format($price / 100, 2) . ' Tokens.'
            );
        }

        $pdo->prepare('UPDATE playersdata SET UGC = UGC - ? WHERE PlayerName = ?')
            ->execute([$price, $playerName]);
        $newBal = $ugc - $price;

        $pdo->prepare(
            'UPDATE web_lottery_tickets
             SET owner_web_user_id = ?, owner_player_name = ?, bought_at = ?
             WHERE id = ?'
        )->execute([(int)$user['id'], $playerName, time(), (int)$ticket['id']]);

        // Sync live session to absolute balance (idempotent if player was offline)
        lottery_queue_order(
            (int)$user['id'],
            $playerName,
            'debit',
            sprintf('Lottery ticket #%d|debit=%d|set=%d', $ticketNum, $price, $newBal),
            $price
        );

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    $round = lottery_open_round();
    lottery_try_draw($round);

    return 'Ticket #' . $ticketNum . ' purchased for ' . number_format($price / 100, 2) . ' Tokens.';
}

function lottery_bootstrap(): array
{
    lottery_ensure_tables();
    $round = lottery_open_round();
    lottery_try_draw($round);
    $round = lottery_open_round();
    return $round;
}
