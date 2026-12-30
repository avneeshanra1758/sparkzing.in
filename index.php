<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/reels.php';

$description = 'SparkZing makes premium seeds, dry fruits, berries and roasted makhana in Kota, Rajasthan. Naturally refreshing snacks with no artificial additives. Order on WhatsApp or call ' . SPARK_PHONE_DISPLAY . '.';
spark_render_head(SPARK_NAME, $description, '', 'assets/img/products/seeds-berries-bliss.jpg');
$reels = spark_reels();
$logo = spark_url('assets/img/logo-lockup.png');
$heroImg = spark_url('assets/img/products/hero-pouch.png');
$duoImg = spark_url('assets/img/products/makhana-duo.jpg');
$words = ['Seeds', 'Berries', 'Makhana', 'Cranberry', 'No artificial additives', 'Made in India', 'Kota'];
?>
<section class="lg:hidden">
    <div class="relative mx-3 mt-3 overflow-hidden rounded-[2rem] bg-cocoa-deep text-white shadow-2xl shadow-cocoa/30">
        <div class="pointer-events-none absolute -right-10 top-8 h-56 w-56 animate-pulseglow rounded-full bg-ember/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-8 top-24 h-40 w-40 rounded-full bg-amber-200/20 blur-2xl"></div>
        <img class="relative z-10 mx-auto mt-8 h-auto max-h-[50vh] w-auto max-w-[72%] animate-floaty object-contain object-top drop-shadow-2xl" src="<?= spark_e($heroImg) ?>" alt="SparkZing Seeds Berries Bliss pouch">
        <div class="relative z-10 bg-gradient-to-t from-cocoa-deep via-cocoa-deep to-transparent px-5 pb-6 pt-2">
            <img class="mb-4 h-12 w-auto rounded-xl bg-white px-2 py-1" src="<?= spark_e($logo) ?>" alt="SparkZing">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.22em] text-ember-soft">Kota · Pan India</p>
            <h1 class="mt-2 text-[2.6rem] font-extrabold leading-[0.92] tracking-tight">Goodness you can <span class="text-ember">trust.</span></h1>
            <p class="mt-3 text-sm leading-relaxed text-white/80">Premium seeds, dry fruits, berries and roasted makhana. Healthy snacking, packed in Kota.</p>
            <div class="mt-5 grid grid-cols-2 gap-2">
                <a class="rounded-full bg-ember py-3 text-center text-sm font-extrabold" href="<?= spark_e(spark_url('products')) ?>">Shop</a>
                <a class="rounded-full border border-white/30 py-3 text-center text-sm font-extrabold" href="#reels">Reels</a>
            </div>
        </div>
    </div>
</section>

<section class="relative hidden overflow-hidden lg:block">
    <div class="pointer-events-none absolute -left-24 top-10 h-72 w-72 animate-pulseglow rounded-full bg-ember/20 blur-3xl"></div>
    <div class="mx-auto grid min-h-[calc(100vh-8.5rem)] max-w-7xl grid-cols-2 items-center gap-10 px-8 py-8">
        <div class="animate-rise">
            <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-ember-deep">Kota, Rajasthan · Pan India</p>
            <h1 class="mt-4 text-7xl font-extrabold leading-[0.9] tracking-tight xl:text-8xl">Goodness<br>you can<br><span class="text-ember">trust.</span></h1>
            <p class="mt-6 max-w-md text-lg leading-relaxed text-cocoa-soft"><?= spark_e(SPARK_BIO) ?> Roasted makhana, seed mixes and cranberries, the way they look on the pouch.</p>
            <div class="mt-8 flex gap-3">
                <a class="rounded-full bg-ember px-7 py-3.5 font-extrabold text-white shadow-lg shadow-orange-900/15 transition hover:-translate-y-0.5" href="<?= spark_e(spark_url('products')) ?>">Shop the range</a>
                <a class="rounded-full border border-cocoa px-7 py-3.5 font-extrabold transition hover:-translate-y-0.5 hover:bg-white" href="#reels">Watch the reels</a>
            </div>
            <ul class="mt-8 flex flex-wrap gap-2 text-sm font-bold">
                <li class="rounded-full bg-white px-4 py-2 shadow-sm">Naturally refreshing</li>
                <li class="rounded-full bg-white px-4 py-2 shadow-sm">Nutrient rich</li>
                <li class="rounded-full bg-white px-4 py-2 shadow-sm">No artificial additives</li>
            </ul>
        </div>
        <div class="relative h-[640px]">
            <div class="absolute inset-x-8 bottom-8 top-8 rounded-[3rem] bg-gradient-to-br from-ember-soft via-white to-sand"></div>
            <img class="relative z-10 h-full w-full animate-floaty object-contain object-center p-6 drop-shadow-2xl" src="<?= spark_e($heroImg) ?>" alt="SparkZing Seeds Berries Bliss stand-up pouch">
            <a class="absolute bottom-10 left-0 z-20 w-56 overflow-hidden rounded-3xl border border-white/70 bg-white/90 p-3 shadow-2xl backdrop-blur transition hover:-translate-y-1" href="<?= spark_e(spark_url('products/peri-peri-makhana')) ?>">
                <img class="h-28 w-full rounded-2xl object-cover object-[80%_center]" src="<?= spark_e($duoImg) ?>" alt="Cheezy Crunch and Peri Peri makhana">
                <strong class="mt-2 block text-sm">Makhana, two ways</strong>
                <span class="text-xs text-cocoa-soft">Cheezy crunch and peri peri</span>
            </a>
        </div>
    </div>
</section>

<section id="reels" class="bg-cocoa-deep py-8 text-sand sm:py-10">
    <div class="mx-auto mb-5 flex max-w-7xl flex-col gap-2 px-4 sm:px-6 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-ember">Instagram · <?= spark_e(SPARK_INSTAGRAM_HANDLE) ?></p>
            <h2 class="mt-1 text-3xl font-extrabold tracking-tight text-white sm:text-5xl">Reels, playing now.</h2>
        </div>
        <p class="max-w-sm text-sm text-sand/75">They play on their own and keep sliding. A new Instagram reel joins this row by itself.</p>
    </div>
    <div class="overflow-hidden">
        <div class="reel-track" data-reel-track data-feed="<?= spark_e(spark_url('reels-feed.php?v=4')) ?>">
            <?php foreach (array_merge($reels, $reels) as $reel): ?>
                <?php if (empty($reel['video'])) continue; ?>
                <article class="reel-card">
                    <video autoplay muted loop playsinline preload="auto" <?php if (!empty($reel['poster'])): ?>poster="<?= spark_e($reel['poster']) ?>"<?php endif; ?> src="<?= spark_e($reel['video']) ?>"></video>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="mt-6 overflow-hidden border-y border-cocoa/10 bg-white py-3">
    <div class="flex w-max animate-marquee gap-8 px-4 text-sm font-extrabold uppercase tracking-[0.18em] text-cocoa-soft">
        <?php foreach (array_merge($words, $words) as $word): ?>
            <span class="flex items-center gap-8"><?= spark_e($word) ?> <span class="text-ember">●</span></span>
        <?php endforeach; ?>
    </div>
</div>

<section class="mx-auto grid max-w-7xl gap-4 px-4 py-12 sm:px-6 md:grid-cols-3">
    <?php
    $promises = [
        ['Seeds, fruit, makhana', 'The snacks on the kraft pouches. Nothing invented on the side.'],
        ['Packed in Kota', SPARK_ADDRESS . '. Sent across India.'],
        ['Order in one tap', 'WhatsApp or call ' . SPARK_PHONE_DISPLAY . '.'],
    ];
    foreach ($promises as $i => $promise): ?>
        <article data-reveal class="rounded-[1.6rem] bg-cocoa p-6 text-sand shadow-xl" style="animation-delay: <?= $i * 90 ?>ms">
            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-ember">0<?= $i + 1 ?></p>
            <h2 class="mt-3 text-2xl font-extrabold text-white"><?= spark_e($promise[0]) ?></h2>
            <p class="mt-2 text-sm leading-relaxed text-sand/80"><?= spark_e($promise[1]) ?></p>
        </article>
    <?php endforeach; ?>
</section>

<section id="products" class="mx-auto max-w-7xl px-4 pb-6 sm:px-6">
    <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-ember-deep">The pouch range</p>
            <h2 class="mt-2 text-4xl font-extrabold tracking-tight sm:text-5xl">Snacks worth opening.</h2>
        </div>
        <a class="text-sm font-extrabold text-ember-deep" href="<?= spark_e(spark_url('products')) ?>">All products →</a>
    </div>
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        <?php foreach (spark_products() as $product) spark_product_card($product); ?>
    </div>
</section>

<section class="mx-auto grid max-w-7xl items-center gap-8 px-4 py-8 sm:px-6 lg:grid-cols-2">
    <img data-reveal class="h-[420px] w-full rounded-[2rem] object-cover shadow-2xl shadow-cocoa/10" src="<?= spark_e(spark_url('assets/img/products/makhana-crunch.jpg')) ?>" alt="SparkZing Makhana Crunch pouch">
    <div data-reveal>
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-ember-deep">Why SparkZing</p>
        <h2 class="mt-2 text-4xl font-extrabold tracking-tight sm:text-5xl">The label says it plainly.</h2>
        <ul class="mt-6 divide-y divide-cocoa/10 text-lg font-bold">
            <li class="py-3">Naturally refreshing</li>
            <li class="py-3">Nutrient rich</li>
            <li class="py-3">No artificial additives</li>
            <li class="py-3">Goodness you can trust</li>
        </ul>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a class="rounded-full bg-cocoa px-6 py-3 text-center font-extrabold text-white" href="<?= spark_e(spark_url('about')) ?>">Our story</a>
            <a class="rounded-full bg-[#1f8f4e] px-6 py-3 text-center font-extrabold text-white" href="<?= spark_e(spark_wa_link('Hi SparkZing, I want to place an order.')) ?>" target="_blank" rel="noopener">Order on WhatsApp</a>
        </div>
    </div>
</section>

<section class="mx-4 mb-16 overflow-hidden rounded-[2rem] bg-ember px-6 py-12 text-white sm:mx-6 sm:px-12">
    <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 md:flex-row md:items-center">
        <div>
            <img class="mb-4 h-12 w-auto rounded-xl bg-white px-3 py-1" src="<?= spark_e($logo) ?>" alt="SparkZing">
            <h2 class="text-4xl font-extrabold tracking-tight">Tell us the pouch. We will pack it.</h2>
            <p class="mt-2 max-w-xl text-white/85"><?= spark_e(SPARK_ADDRESS) ?> · <?= spark_e(SPARK_PHONE_DISPLAY) ?></p>
        </div>
        <a class="rounded-full bg-white px-7 py-3.5 font-extrabold text-cocoa" href="<?= spark_e(spark_url('contact')) ?>">Contact SparkZing</a>
    </div>
</section>
<?php spark_render_footer(); ?>
