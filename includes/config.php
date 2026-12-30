<?php

declare(strict_types=1);

const SPARK_NAME = 'SparkZing';
const SPARK_TAGLINE = 'Goodness you can trust';
const SPARK_PHONE_DISPLAY = '+91-9116974392';
const SPARK_PHONE_TEL = '+919116974392';
const SPARK_PHONE_WA = '919116974392';
const SPARK_EMAIL = 'contact@sparkzing.in';
const SPARK_INSTAGRAM = 'https://www.instagram.com/spark.zing/';
const SPARK_INSTAGRAM_HANDLE = '@spark.zing';
const SPARK_CITY = 'Kota';
const SPARK_STATE = 'Rajasthan';
const SPARK_PIN = '324001';
const SPARK_ADDRESS = 'Kota, Rajasthan 324001';
const SPARK_BIO = 'Fuel your day, naturally. Premium seeds, dry fruits and berries. Healthy snacking made delicious. Pan India delivery.';

function spark_base(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = rtrim(dirname($script), '/');
    if ($dir === '/' || $dir === '.' || $dir === '') {
        return '';
    }
    return $dir;
}

function spark_url(string $path = ''): string
{
    $base = spark_base();
    $path = ltrim($path, '/');
    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return ($base === '' ? '' : $base) . '/' . $path;
}

function spark_abs(string $path = ''): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return ($https ? 'https' : 'http') . '://' . $host . spark_url($path);
}

function spark_e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function spark_wa_link(string $message): string
{
    return 'https://wa.me/' . SPARK_PHONE_WA . '?text=' . rawurlencode($message);
}

function spark_products(): array
{
    return [
        [
            'slug' => 'seeds-berries-bliss',
            'name' => 'Seeds Berries Bliss',
            'category' => 'Trail mix',
            'image' => 'assets/img/products/seeds-berries-bliss.jpg',
            'gallery' => [
                'assets/img/products/seeds-berries-bliss.jpg',
                'assets/img/products/seeds-berries-bliss-alt.jpg',
            ],
            'position' => 'center',
            'blurb' => 'A colourful mix of pumpkin, sunflower and melon seeds with dried cranberries and dark berries.',
            'highlights' => ['Naturally refreshing', 'Nutrient rich', 'No artificial additives'],
            'ingredients' => ['Pumpkin seeds', 'Sunflower seeds', 'Melon seeds', 'Dried cranberries', 'Dark dried berries'],
            'best_for' => 'Desk snacking, tiffin boxes, and a handful between meals.',
        ],
        [
            'slug' => 'golden-crunch',
            'name' => 'Golden Crunch',
            'category' => 'Trail mix',
            'image' => 'assets/img/products/golden-crunch.jpg',
            'gallery' => ['assets/img/products/golden-crunch.jpg'],
            'position' => 'center',
            'blurb' => 'Peanuts, seeds and dried fruit roasted into a warm, golden everyday crunch.',
            'highlights' => ['Naturally refreshing', 'Nutrient rich', 'No artificial additives'],
            'ingredients' => ['Peanuts', 'Pumpkin seeds', 'Sunflower seeds', 'Melon seeds', 'Raisins', 'Dried fruit pieces'],
            'best_for' => 'Evening chai time and a crunchy mix to share.',
        ],
        [
            'slug' => 'classic-cranberry',
            'name' => 'Classic Cranberry',
            'category' => 'Dried fruit',
            'image' => 'assets/img/products/classic-cranberry.jpg',
            'gallery' => ['assets/img/products/classic-cranberry.jpg'],
            'position' => 'center',
            'blurb' => 'Plump dried cranberries with a sweet-tart bite. Nothing artificial on the label.',
            'highlights' => ['Naturally refreshing', 'Nutrient rich', 'No artificial additives'],
            'ingredients' => ['Dried cranberries'],
            'best_for' => 'Breakfast bowls, baking, and snacking straight from the pouch.',
        ],
        [
            'slug' => 'spicy-cranberry-bites',
            'name' => 'Spicy Cranberry Bites',
            'category' => 'Dried fruit',
            'image' => 'assets/img/products/spicy-cranberry-bites.jpg',
            'gallery' => ['assets/img/products/spicy-cranberry-bites.jpg'],
            'position' => 'center',
            'blurb' => 'The same cranberry sweetness, finished with a warm spice that keeps you reaching back.',
            'highlights' => ['Naturally refreshing', 'Nutrient rich', 'No artificial additives'],
            'ingredients' => ['Dried cranberries', 'Spice blend'],
            'best_for' => 'Anyone who likes fruit with a little heat.',
        ],
        [
            'slug' => 'cheezy-crunch-makhana',
            'name' => 'Cheezy Crunch Makhana',
            'category' => 'Makhana',
            'image' => 'assets/img/products/makhana-duo.jpg',
            'gallery' => ['assets/img/products/makhana-duo.jpg'],
            'position' => 'left',
            'blurb' => 'Roasted fox nuts tossed in a savoury cheese seasoning. Light, loud, and made for movie nights.',
            'highlights' => ['Roasted, not fried', 'Fox nuts (makhana)', 'Cheese seasoning'],
            'ingredients' => ['Phool makhana (fox nuts)', 'Cheese seasoning', 'Black seeds'],
            'best_for' => 'Sharing bowls, evening snacks, and a lighter swap for chips.',
        ],
        [
            'slug' => 'peri-peri-makhana',
            'name' => 'Peri Peri Makhana',
            'category' => 'Makhana',
            'image' => 'assets/img/products/makhana-duo.jpg',
            'gallery' => ['assets/img/products/makhana-duo.jpg'],
            'position' => 'right',
            'blurb' => 'Roasted makhana with a bright peri peri chilli coat. Crunchy, spicy, and hard to put down.',
            'highlights' => ['Roasted, not fried', 'Fox nuts (makhana)', 'Peri peri spice'],
            'ingredients' => ['Phool makhana (fox nuts)', 'Peri peri seasoning', 'Red chilli'],
            'best_for' => 'Spice lovers who still want a lighter snack.',
        ],
        [
            'slug' => 'makhana-crunch',
            'name' => 'Makhana Crunch',
            'category' => 'Makhana',
            'image' => 'assets/img/products/makhana-crunch.jpg',
            'gallery' => ['assets/img/products/makhana-crunch.jpg'],
            'position' => 'center',
            'blurb' => 'White roasted makhana with coconut and a gentle spice. Made in India, from Kota to your door.',
            'highlights' => ['Roasted makhana', 'Coconut pieces', 'Made in India'],
            'ingredients' => ['Phool makhana (fox nuts)', 'Coconut pieces', 'Mild spices'],
            'best_for' => 'A milder crunch when you want coconut with your makhana.',
        ],
    ];
}

function spark_product(string $slug): ?array
{
    foreach (spark_products() as $product) {
        if ($product['slug'] === $slug) {
            return $product;
        }
    }
    return null;
}
