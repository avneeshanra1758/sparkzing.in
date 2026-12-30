<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function spark_render_head(string $title, string $description, string $path = '', string $image = '', string $type = 'website'): void
{
    $canonical = spark_abs($path);
    $imageUrl = $image !== '' ? spark_abs($image) : spark_abs('assets/img/products/seeds-berries-bliss.jpg');
    $fullTitle = $title === SPARK_NAME ? $title . ' · ' . SPARK_TAGLINE : $title . ' | ' . SPARK_NAME;
    $logo = spark_url('assets/img/logo-lockup.png');
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= spark_e($fullTitle) ?></title>
    <meta name="description" content="<?= spark_e($description) ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= spark_e($canonical) ?>">
    <meta property="og:locale" content="en_IN">
    <meta property="og:site_name" content="<?= spark_e(SPARK_NAME) ?>">
    <meta property="og:type" content="<?= spark_e($type) ?>">
    <meta property="og:title" content="<?= spark_e($fullTitle) ?>">
    <meta property="og:description" content="<?= spark_e($description) ?>">
    <meta property="og:url" content="<?= spark_e($canonical) ?>">
    <meta property="og:image" content="<?= spark_e($imageUrl) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= spark_e($fullTitle) ?>">
    <meta name="twitter:description" content="<?= spark_e($description) ?>">
    <meta name="twitter:image" content="<?= spark_e($imageUrl) ?>">
    <meta name="geo.region" content="IN-RJ">
    <meta name="geo.placename" content="Kota">
    <link rel="icon" href="<?= spark_e(spark_url('assets/img/favicon.png')) ?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cocoa: { DEFAULT: '#3B2416', deep: '#24150E', soft: '#6A4632' },
                        ember: { DEFAULT: '#F15A22', deep: '#D44512', soft: '#FFE6D8' },
                        cream: '#FFF7F1',
                        sand: '#F6E7D8'
                    },
                    fontFamily: { sans: ['Outfit', 'sans-serif'] },
                    keyframes: {
                        floaty: { '0%, 100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-14px)' } },
                        rise: { from: { opacity: '0', transform: 'translateY(22px)' }, to: { opacity: '1', transform: 'translateY(0)' } },
                        marquee: { from: { transform: 'translateX(0)' }, to: { transform: 'translateX(-50%)' } },
                        pulseglow: { '0%, 100%': { transform: 'scale(1)', opacity: '0.45' }, '50%': { transform: 'scale(1.08)', opacity: '0.75' } }
                    },
                    animation: {
                        floaty: 'floaty 5.5s ease-in-out infinite',
                        rise: 'rise .7s ease both',
                        marquee: 'marquee 32s linear infinite',
                        pulseglow: 'pulseglow 6s ease-in-out infinite'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?= spark_e(spark_url('assets/css/style.css?v=2')) ?>">
</head>
<body class="bg-cream font-sans text-cocoa antialiased">
<?php spark_schema_org(); ?>
<a class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-cocoa focus:px-4 focus:py-2 focus:text-white" href="#main">Skip to content</a>
<header id="site-header" class="sticky top-0 z-40 border-b border-cocoa/10 bg-cream/90 backdrop-blur-xl">
    <div class="offer-ticker bg-ember text-white" aria-label="Offers">
        <?php
        $offers = [
            'Pan India delivery from Kota',
            'Order on WhatsApp ' . SPARK_PHONE_DISPLAY,
            'No artificial additives',
            'Seeds, berries and roasted makhana',
            'Goodness you can trust',
            'Call ' . SPARK_PHONE_DISPLAY . ' to order',
        ];
        $offers = array_merge($offers, $offers);
        ?>
        <div class="offer-track">
            <?php foreach ($offers as $offer): ?>
                <span><?= spark_e($offer) ?><i aria-hidden="true">●</i></span>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-4 py-3 sm:px-6">
        <a class="shrink-0" href="<?= spark_e(spark_url()) ?>">
            <img src="<?= spark_e($logo) ?>" alt="SparkZing — Goodness you can Trust" class="h-10 w-auto sm:h-12">
        </a>
        <button id="nav-toggle" class="ml-auto rounded-full border border-cocoa/15 bg-white px-4 py-2 text-sm font-bold lg:hidden" type="button" aria-expanded="false" aria-controls="site-nav">Menu</button>
        <nav id="site-nav" class="hidden basis-full flex-col gap-1 border-t border-cocoa/10 pt-3 text-sm font-bold lg:ml-6 lg:flex lg:basis-auto lg:flex-row lg:items-center lg:gap-1 lg:border-0 lg:pt-0">
            <a class="rounded-full px-3 py-2 hover:bg-ember-soft" href="<?= spark_e(spark_url()) ?>">Home</a>
            <a class="rounded-full px-3 py-2 hover:bg-ember-soft" href="<?= spark_e(spark_url('products')) ?>">Products</a>
            <a class="rounded-full px-3 py-2 hover:bg-ember-soft" href="<?= spark_e(spark_url('#reels')) ?>">Reels</a>
            <a class="rounded-full px-3 py-2 hover:bg-ember-soft" href="<?= spark_e(spark_url('about')) ?>">About</a>
            <a class="rounded-full px-3 py-2 hover:bg-ember-soft" href="<?= spark_e(spark_url('contact')) ?>">Contact</a>
        </nav>
        <div class="ml-auto hidden items-center gap-2 lg:flex">
            <a class="rounded-full border border-cocoa px-4 py-2 text-sm font-bold transition hover:-translate-y-0.5" href="tel:<?= spark_e(SPARK_PHONE_TEL) ?>">Call</a>
            <a class="rounded-full bg-[#1f8f4e] px-4 py-2 text-sm font-bold text-white transition hover:-translate-y-0.5" href="<?= spark_e(spark_wa_link('Hi SparkZing, I want to place an order.')) ?>" target="_blank" rel="noopener">WhatsApp</a>
        </div>
    </div>
</header>
<main id="main">
    <?php
}

function spark_schema_org(): void
{
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'FoodEstablishment',
        'name' => SPARK_NAME,
        'url' => spark_abs(),
        'image' => spark_abs('assets/img/logo-lockup.png'),
        'description' => SPARK_BIO,
        'telephone' => SPARK_PHONE_DISPLAY,
        'email' => SPARK_EMAIL,
        'servesCuisine' => 'Healthy snacks',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => SPARK_CITY,
            'addressRegion' => SPARK_STATE,
            'postalCode' => SPARK_PIN,
            'addressCountry' => 'IN',
        ],
        'sameAs' => [SPARK_INSTAGRAM],
    ];
    echo '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}
