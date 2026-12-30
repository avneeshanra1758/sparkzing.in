<?php

declare(strict_types=1);

function spark_focus(array $product): string
{
    if ($product['position'] === 'left') {
        return '18% center';
    }
    if ($product['position'] === 'right') {
        return '82% center';
    }
    return 'center';
}

function spark_product_card(array $product): void
{
    ?>
    <a data-reveal class="group flex flex-col overflow-hidden rounded-[1.7rem] border border-cocoa/10 bg-white shadow-[0_18px_40px_rgba(59,36,22,0.06)] transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_24px_50px_rgba(241,90,34,0.16)]" href="<?= spark_e(spark_url('products/' . $product['slug'])) ?>">
        <div class="aspect-square overflow-hidden bg-gradient-to-b from-white to-sand">
            <img class="h-full w-full object-cover transition duration-500 group-hover:scale-105" style="object-position: <?= spark_e(spark_focus($product)) ?>" src="<?= spark_e(spark_url($product['image'])) ?>" alt="<?= spark_e($product['name']) ?> by SparkZing">
        </div>
        <div class="flex flex-1 flex-col p-5">
            <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-ember"><?= spark_e($product['category']) ?></p>
            <h3 class="mt-2 text-2xl font-extrabold tracking-tight"><?= spark_e($product['name']) ?></h3>
            <p class="mt-2 text-sm leading-relaxed text-cocoa-soft"><?= spark_e($product['blurb']) ?></p>
            <span class="mt-4 text-sm font-bold text-ember-deep">View pouch →</span>
        </div>
    </a>
    <?php
}

function spark_render_footer(): void
{
    $logo = spark_url('assets/img/logo-lockup.png');
    ?>
</main>
<footer class="bg-cocoa-deep text-sand">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4">
        <div>
            <img src="<?= spark_e($logo) ?>" alt="SparkZing" class="h-14 w-auto bg-white/95 rounded-2xl px-3 py-2">
            <p class="mt-4 max-w-xs text-sm leading-relaxed text-sand/80">Premium seeds, dry fruits, berries and roasted makhana from Kota, packed for pan India delivery.</p>
        </div>
        <div>
            <h2 class="text-xs font-extrabold uppercase tracking-[0.18em] text-white">Visit</h2>
            <p class="mt-3 text-sm leading-relaxed"><?= spark_e(SPARK_ADDRESS) ?><br>India</p>
            <p class="mt-3 text-sm"><a class="font-bold text-white" href="tel:<?= spark_e(SPARK_PHONE_TEL) ?>"><?= spark_e(SPARK_PHONE_DISPLAY) ?></a><br><a class="text-white" href="mailto:<?= spark_e(SPARK_EMAIL) ?>"><?= spark_e(SPARK_EMAIL) ?></a></p>
        </div>
        <div>
            <h2 class="text-xs font-extrabold uppercase tracking-[0.18em] text-white">Shop</h2>
            <ul class="mt-3 space-y-2 text-sm">
                <?php foreach (spark_products() as $product): ?>
                    <li><a class="hover:text-white" href="<?= spark_e(spark_url('products/' . $product['slug'])) ?>"><?= spark_e($product['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h2 class="text-xs font-extrabold uppercase tracking-[0.18em] text-white">Follow</h2>
            <p class="mt-3 text-sm leading-relaxed">New reels on <?= spark_e(SPARK_INSTAGRAM_HANDLE) ?> show up on the homepage on their own.</p>
            <a class="mt-4 inline-flex rounded-full bg-ember px-5 py-2.5 text-sm font-bold text-white" href="<?= spark_e(SPARK_INSTAGRAM) ?>" target="_blank" rel="noopener">Instagram</a>
        </div>
    </div>
    <p class="border-t border-white/10 px-4 py-5 text-center text-xs text-sand/70">© <?= date('Y') ?> SparkZing · Made in India · <?= spark_e(SPARK_CITY) ?>, <?= spark_e(SPARK_STATE) ?> <?= spark_e(SPARK_PIN) ?></p>
</footer>
<div class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 gap-2 border-t border-cocoa/10 bg-white/95 p-3 backdrop-blur lg:hidden">
    <a class="rounded-full bg-ember py-3 text-center text-sm font-extrabold text-white" href="tel:<?= spark_e(SPARK_PHONE_TEL) ?>">Call</a>
    <a class="rounded-full bg-[#1f8f4e] py-3 text-center text-sm font-extrabold text-white" href="<?= spark_e(spark_wa_link('Hi SparkZing, I want to place an order.')) ?>" target="_blank" rel="noopener">WhatsApp</a>
</div>
<script src="<?= spark_e(spark_url('assets/js/main.js')) ?>"></script>
</body>
</html>
    <?php
}

function spark_order_actions(string $productName): void
{
    $message = 'Hi SparkZing, I want to order ' . $productName . '.';
    ?>
    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <a class="inline-flex items-center justify-center rounded-full bg-[#1f8f4e] px-6 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-emerald-900/10 transition hover:-translate-y-0.5" href="<?= spark_e(spark_wa_link($message)) ?>" target="_blank" rel="noopener">Order on WhatsApp</a>
        <a class="inline-flex items-center justify-center rounded-full bg-ember px-6 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-orange-900/10 transition hover:-translate-y-0.5" href="tel:<?= spark_e(SPARK_PHONE_TEL) ?>">Call <?= spark_e(SPARK_PHONE_DISPLAY) ?></a>
    </div>
    <?php
}
