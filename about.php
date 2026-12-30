<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/footer.php';

$description = 'SparkZing is a Kota, Rajasthan snack brand. Premium seeds, dry fruits, berries and roasted makhana. Goodness you can trust. Call ' . SPARK_PHONE_DISPLAY . '.';
spark_render_head('About SparkZing Kota', $description, 'about', 'assets/img/products/makhana-crunch.jpg');
?>
<section class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 lg:grid-cols-2">
    <div>
        <img class="mb-6 h-14 w-auto" src="<?= spark_e(spark_url('assets/img/logo-lockup.png')) ?>" alt="SparkZing — Goodness you can Trust">
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-ember-deep">Kota, Rajasthan <?= spark_e(SPARK_PIN) ?></p>
        <h1 class="mt-3 text-5xl font-extrabold tracking-tight sm:text-6xl">Fuel your day, naturally.</h1>
        <p class="mt-5 text-lg leading-relaxed text-cocoa-soft"><?= spark_e(SPARK_BIO) ?></p>
    </div>
    <img class="h-[460px] w-full rounded-[2rem] object-cover shadow-2xl" src="<?= spark_e(spark_url('assets/img/products/golden-crunch.jpg')) ?>" alt="SparkZing Golden Crunch pouch">
</section>
<section class="mx-auto max-w-3xl space-y-5 px-4 pb-16 text-lg leading-relaxed text-cocoa-soft sm:px-6">
    <p>SparkZing packs the snacks you see on the pouches: seed and berry mixes, dried cranberries, and roasted makhana. The mark is a flame holding a leaf. Spark is cocoa, Zing is ember, and the line under the logo is the one we mean: goodness you can trust.</p>
    <p>On the classic kraft pouches you will find three promises: naturally refreshing, nutrient rich, and no artificial additives. The silver makhana pouches carry the same name into cheese, peri peri, and coconut crunch.</p>
    <p>We are in <?= spark_e(SPARK_ADDRESS) ?>. Orders go out on WhatsApp and phone at <?= spark_e(SPARK_PHONE_DISPLAY) ?>, and by email at <?= spark_e(SPARK_EMAIL) ?>.</p>
    <div class="flex flex-col gap-3 pt-2 sm:flex-row">
        <a class="rounded-full bg-ember px-6 py-3 text-center font-extrabold text-white" href="<?= spark_e(spark_url('products')) ?>">See the products</a>
        <a class="rounded-full border border-cocoa px-6 py-3 text-center font-extrabold" href="<?= spark_e(SPARK_INSTAGRAM) ?>" target="_blank" rel="noopener">Instagram</a>
    </div>
</section>
<?php spark_render_footer(); ?>
