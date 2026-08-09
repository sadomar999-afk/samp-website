<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

$pages = [
    'content/news.php',
    'content/videos.php',
    'content/screenshots.php',
    'servers/playing.php',
    'servers/lottery.php',
    'servers/leaderboards.php',
    'forums/index.php',
    'community/users.php',
    'shop.php',
];
$pick = $pages[random_int(0, count($pages) - 1)];
header('Location: ' . url($pick));
exit;
