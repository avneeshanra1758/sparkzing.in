<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/reels.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$reels = spark_reels(false);
echo json_encode(['reels' => $reels], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
