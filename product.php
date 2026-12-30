<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/footer.php';

$slug = preg_replace('/[^a-z0-9-]/', '', strtolower((string) ($_GET['slug'] ?? ''))) ?? '';
$product = spark_product($slug);
if ($product === null) {
    http_response_code(404);
    spark_render_head('Product not found', 'This SparkZing product is not on the menu.', 'products');
    echo '<section class="page"><h1>That pouch is not here.</h1><p><a href="' . spark_e(spark_url('products')) . '">See every SparkZing product</a>.</p></section>';
    spark_render_footer();
    exit;
}

$stories = [
    'seeds-berries-bliss' => [
        'Seeds Berries Bliss is the SparkZing trail mix you see through the kraft window: green pumpkin seeds, pale sunflower and melon seeds, ruby cranberries and darker dried berries in one pouch.',
        'The label carries the house line, goodness you can trust, plus three marks we print on every classic pouch: naturally refreshing, nutrient rich, and no artificial additives. It is a snack for people who want crunch and fruit in the same handful.',
        'Keep the pouch sealed between servings. It travels well in a desk drawer, a gym bag, or a tiffin. Order from Kota and we send it across India.',
    ],
    'golden-crunch' => [
        'Golden Crunch is the warmer cousin of our seed mix. Peanuts, pumpkin seeds, sunflower seeds, melon seeds and dried fruit sit together in the same kraft pouch, with the orange SparkZing brush under the name.',
        'It is built for everyday snacking: a bowl next to chai, a scoop over breakfast, or a shareable pouch when friends drop in. The promise on the pack stays the same. Naturally refreshing, nutrient rich, no artificial additives.',
        'If you like a nuttier bite than Seeds Berries Bliss, start here. Call or WhatsApp the Kota number and tell us how many pouches you want.',
    ],
    'classic-cranberry' => [
        'Classic Cranberry is dried cranberry, simply packed. The berries in the window are deep red, glossy and ready for a bowl, a bake, or a straight-from-the-pouch snack.',
        'SparkZing prints the same three promises on this pouch: naturally refreshing, nutrient rich, no artificial additives. There is no spice on this one. The taste is the fruit.',
        'It pairs with our seed mixes if you want extra berry, and it is an easy order from Kota, Rajasthan for homes anywhere in India.',
    ],
    'spicy-cranberry-bites' => [
        'Spicy Cranberry Bites take the same dried cranberries and finish them with a warm spice. You still get the sweet-tart fruit, then a gentle heat that makes the next piece automatic.',
        'The pouch matches the rest of the kraft range, with the flame-and-leaf mark, the Indian flag, and the line no artificial additives. It is the cranberry for people who find plain fruit a little too quiet.',
        'Ask for Spicy Cranberry Bites by name on WhatsApp. We pack from Kota and deliver pan India.',
    ],
    'cheezy-crunch-makhana' => [
        'Cheezy Crunch Makhana is roasted fox nuts in a silver pouch, seasoned like a cheese snack and finished with little black seeds. The bowl in our photo is the idea: a light pile that still tastes loud.',
        'Makhana, also called phool makhana, is the base. We roast it and coat it, so the crunch comes from the fox nut rather than a fried chip. The round label on the pouch reads Cheezy Crunch Makhana.',
        'It sits beside Peri Peri Makhana if you want one mild bowl and one hot bowl. Order either, or both, on the same WhatsApp message.',
    ],
    'peri-peri-makhana' => [
        'Peri Peri Makhana is roasted fox nuts with a red chilli coat. The pouch is clear, the seasoning is visible, and the flavour is the bright peri peri heat people look for when they want spice without a heavy fried snack.',
        'SparkZing keeps this one next to Cheezy Crunch because the two makhanas cover most of a snack table: one savoury and cheesy, one hot. Both are fox nuts first.',
        'Tell us the spice level you want when you call ' . SPARK_PHONE_DISPLAY . '. We are in Kota, Rajasthan, and we ship across India.',
    ],
    'makhana-crunch' => [
        'Makhana Crunch is the coconut-leaning fox nut mix. White roasted makhana, toasted coconut pieces and a mild spice show through the silver pouch, with the SparkZing logo and the line goodness you can trust.',
        'The pack also carries sparkzing.in, contact@sparkzing.in and Made in India. It is the gentler makhana in the range, useful when peri peri is too hot and cheese is not the mood.',
        'Order Makhana Crunch on WhatsApp or by phone. The address for SparkZing is Kota, Rajasthan 324001.',
    ],
];
$paragraphs = $stories[$product['slug']] ?? [$product['blurb']];
$description = $product['name'] . ' by SparkZing in Kota, Rajasthan. ' . $product['blurb'] . ' Order on WhatsApp or call ' . SPARK_PHONE_DISPLAY . '. Pan India delivery.';
spark_render_head($product['name'] . ' in Kota', $description, 'products/' . $product['slug'], $product['image'], 'product');

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => 'SparkZing ' . $product['name'],
    'image' => array_map(static fn (string $img): string => spark_abs($img), $product['gallery']),
    'description' => $description,
    'brand' => ['@type' => 'Brand', 'name' => SPARK_NAME],
    'category' => $product['category'],
    'countryOfOrigin' => 'IN',
];
$crumbs = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => spark_abs()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => spark_abs('products')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $product['name'], 'item' => spark_abs('products/' . $product['slug'])],
    ],
];
$faq = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'How do I order ' . $product['name'] . '?',
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Send a WhatsApp message or call ' . SPARK_PHONE_DISPLAY . '. SparkZing is based in Kota, Rajasthan ' . SPARK_PIN . ' and delivers across India.'],
        ],
        [
            '@type' => 'Question',
            'name' => 'Where is SparkZing based?',
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => SPARK_ADDRESS . ', India.'],
        ],
    ],
];
echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
echo '<script type="application/ld+json">' . json_encode($crumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
echo '<script type="application/ld+json">' . json_encode($faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
?>
<article class="mx-auto grid max-w-6xl items-start gap-8 px-4 py-6 sm:px-6 lg:grid-cols-2 lg:py-10">
        <div class="min-w-0 lg:sticky lg:top-24">
        <div class="overflow-hidden rounded-[1.75rem] bg-sand shadow-[0_20px_50px_rgba(59,36,22,0.08)]">
            <img id="product-photo" class="h-[340px] w-full bg-sand object-contain sm:h-[460px] lg:h-[520px]" src="<?= spark_e(spark_url($product['gallery'][0])) ?>" alt="<?= spark_e($product['name']) ?> by SparkZing">
        </div>
        <?php if (count($product['gallery']) > 1): ?>
            <div class="mt-3 flex gap-3">
                <?php foreach ($product['gallery'] as $index => $image): ?>
                    <button type="button" data-product-thumb class="h-20 w-20 overflow-hidden rounded-2xl border-2 <?= $index === 0 ? 'border-ember' : 'border-transparent' ?> bg-white" data-src="<?= spark_e(spark_url($image)) ?>">
                        <img class="h-full w-full object-cover" src="<?= spark_e(spark_url($image)) ?>" alt="">
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
        <div class="min-w-0 rounded-[1.75rem] bg-white p-5 shadow-[0_20px_50px_rgba(59,36,22,0.06)] sm:p-8">
        <p class="text-sm text-cocoa-soft"><a class="font-bold text-cocoa" href="<?= spark_e(spark_url()) ?>">Home</a> / <a class="font-bold text-cocoa" href="<?= spark_e(spark_url('products')) ?>">Products</a> / <?= spark_e($product['name']) ?></p>
        <p class="mt-4 inline-flex rounded-full bg-ember-soft px-3 py-1 text-xs font-extrabold uppercase tracking-[0.14em] text-ember-deep"><?= spark_e($product['category']) ?> · Kota</p>
        <h1 class="mt-3 text-4xl font-extrabold leading-[0.95] tracking-tight sm:text-5xl"><?= spark_e($product['name']) ?></h1>
        <p class="mt-4 text-base leading-relaxed text-cocoa-soft sm:text-lg"><?= spark_e($product['blurb']) ?></p>
        <ul class="mt-5 flex flex-wrap gap-2">
            <?php foreach ($product['highlights'] as $point): ?>
                <li class="rounded-full bg-sand px-3 py-1.5 text-sm font-bold"><?= spark_e($point) ?></li>
            <?php endforeach; ?>
        </ul>
        <?php spark_order_actions($product['name']); ?>
        <p class="mt-4 text-sm leading-relaxed text-cocoa-soft"><?= spark_e(SPARK_PHONE_DISPLAY) ?> · <?= spark_e(SPARK_ADDRESS) ?> · Pan India delivery</p>
    </div>
</article>
<section class="mx-auto grid max-w-6xl gap-4 px-4 pb-8 sm:px-6 md:grid-cols-3">
    <div class="rounded-[1.5rem] bg-cocoa p-5 text-sand">
        <h2 class="text-lg font-extrabold text-white">In the pouch</h2>
        <ul class="mt-3 space-y-2 text-sm">
            <?php foreach ($product['ingredients'] as $item): ?>
                <li><?= spark_e($item) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="rounded-[1.5rem] bg-white p-5 shadow-sm">
        <h2 class="text-lg font-extrabold">Best enjoyed</h2>
        <p class="mt-3 text-sm leading-relaxed text-cocoa-soft"><?= spark_e($product['best_for']) ?></p>
    </div>
    <div class="rounded-[1.5rem] bg-ember p-5 text-white">
        <h2 class="text-lg font-extrabold">Ships from Kota</h2>
        <p class="mt-3 text-sm leading-relaxed text-white/90"><?= spark_e(SPARK_ADDRESS) ?>. WhatsApp or call <?= spark_e(SPARK_PHONE_DISPLAY) ?>.</p>
    </div>
</section>
<section class="mx-auto grid max-w-6xl gap-4 px-4 pb-10 sm:px-6 lg:grid-cols-2">
    <div class="rounded-[1.5rem] bg-white p-6 text-sm leading-relaxed text-cocoa-soft shadow-sm sm:text-base">
        <h2 class="text-2xl font-extrabold text-cocoa">About this pouch</h2>
        <div class="mt-4 space-y-3">
            <?php foreach ($paragraphs as $paragraph): ?>
                <p><?= spark_e($paragraph) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="grid content-start gap-3">
        <details class="rounded-[1.5rem] bg-white p-5 shadow-sm" open>
            <summary class="cursor-pointer text-base font-extrabold text-cocoa">How do I order <?= spark_e($product['name']) ?>?</summary>
            <p class="mt-2 text-sm leading-relaxed text-cocoa-soft">Use WhatsApp or call <?= spark_e(SPARK_PHONE_DISPLAY) ?>. Tell us the product and how many pouches you want.</p>
        </details>
        <details class="rounded-[1.5rem] bg-white p-5 shadow-sm">
            <summary class="cursor-pointer text-base font-extrabold text-cocoa">Where do you ship from?</summary>
            <p class="mt-2 text-sm leading-relaxed text-cocoa-soft"><?= spark_e(SPARK_ADDRESS) ?>, with pan India delivery. Email <?= spark_e(SPARK_EMAIL) ?>.</p>
        </details>
    </div>
</section>
<section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6">
    <h2 class="mb-5 text-3xl font-extrabold tracking-tight">More from the pouch range</h2>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <?php
        $shown = 0;
        foreach (spark_products() as $other) {
            if ($other['slug'] === $product['slug'] || $shown >= 3) {
                continue;
            }
            spark_product_card($other);
            $shown++;
        }
        ?>
    </div>
</section>
<?php spark_render_footer(); ?>
