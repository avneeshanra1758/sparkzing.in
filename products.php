<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/footer.php';

$description = 'Shop SparkZing snacks from Kota, Rajasthan: Seeds Berries Bliss, Golden Crunch, Classic Cranberry, Spicy Cranberry Bites, Cheezy Crunch Makhana, Peri Peri Makhana and Makhana Crunch.';
spark_render_head('Healthy snacks from Kota', $description, 'products', 'assets/img/products/golden-crunch.jpg');
?>
<section class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-ember-deep">SparkZing · <?= spark_e(SPARK_CITY) ?></p>
    <h1 class="mt-2 max-w-3xl text-5xl font-extrabold tracking-tight sm:text-6xl">All products</h1>
    <p class="mt-4 max-w-2xl text-lg text-cocoa-soft">Every pack is ready to order on WhatsApp or by phone. Pan India delivery from Kota, Rajasthan <?= spark_e(SPARK_PIN) ?>.</p>
    <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        <?php foreach (spark_products() as $product) spark_product_card($product); ?>
    </div>
</section>
<?php spark_render_footer(); ?>
