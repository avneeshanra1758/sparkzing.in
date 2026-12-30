<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/xml; charset=utf-8');
$urls = ['', 'products', 'about', 'contact'];
foreach (spark_products() as $product) {
    $urls[] = 'products/' . $product['slug'];
}
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach ($urls as $path) {
    echo '<url><loc>' . spark_e(spark_abs($path)) . '</loc></url>';
}
echo '</urlset>';
