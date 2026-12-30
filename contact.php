<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/footer.php';

$sent = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $note = trim((string) ($_POST['note'] ?? ''));
    if ($name === '' || $phone === '') {
        $error = 'Name and phone are needed so we can call you back.';
    } else {
        $line = date('c') . "\t" . str_replace(["\n", "\t"], ' ', $name) . "\t" . str_replace(["\n", "\t"], ' ', $phone) . "\t" . str_replace(["\n", "\t"], ' ', $note) . "\n";
        $dir = __DIR__ . '/cache';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($dir . '/enquiries.txt', $line, FILE_APPEND | LOCK_EX);
        $sent = true;
    }
}

$description = 'Contact SparkZing in Kota, Rajasthan ' . SPARK_PIN . '. Call ' . SPARK_PHONE_DISPLAY . ', WhatsApp the same number, or email ' . SPARK_EMAIL . '.';
spark_render_head('Contact SparkZing in Kota', $description, 'contact');
?>
<section class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-2">
    <div>
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-ember-deep">Orders and questions</p>
        <h1 class="mt-3 text-5xl font-extrabold tracking-tight sm:text-6xl">Talk to SparkZing.</h1>
        <p class="mt-4 text-lg text-cocoa-soft">Call, WhatsApp, or leave a note. We pack from Kota and send across India.</p>
        <dl class="mt-8 space-y-4 text-sm">
            <div class="rounded-3xl bg-white p-5 shadow-sm"><dt class="font-extrabold">Phone / WhatsApp</dt><dd class="mt-1"><a class="text-lg font-bold text-ember-deep" href="tel:<?= spark_e(SPARK_PHONE_TEL) ?>"><?= spark_e(SPARK_PHONE_DISPLAY) ?></a></dd></div>
            <div class="rounded-3xl bg-white p-5 shadow-sm"><dt class="font-extrabold">Email</dt><dd class="mt-1"><a href="mailto:<?= spark_e(SPARK_EMAIL) ?>"><?= spark_e(SPARK_EMAIL) ?></a></dd></div>
            <div class="rounded-3xl bg-white p-5 shadow-sm"><dt class="font-extrabold">Address</dt><dd class="mt-1"><?= spark_e(SPARK_ADDRESS) ?>, India</dd></div>
        </dl>
    </div>
    <div class="rounded-[2rem] bg-white p-6 shadow-xl shadow-cocoa/10 sm:p-8">
        <?php spark_order_actions('SparkZing snacks'); ?>
        <?php if ($sent): ?>
            <p class="mt-6 rounded-2xl bg-ember-soft p-4 font-semibold">Received. We will reach you on the number you shared. WhatsApp is faster.</p>
        <?php else: ?>
            <?php if ($error !== ''): ?><p class="mt-4 font-semibold text-ember-deep"><?= spark_e($error) ?></p><?php endif; ?>
            <form class="mt-6 grid gap-4" method="post" action="<?= spark_e(spark_url('contact')) ?>">
                <label class="grid gap-1 text-sm font-bold">Name<input class="rounded-2xl border border-cocoa/15 bg-cream px-4 py-3 font-medium" name="name" required maxlength="80" value="<?= spark_e($_POST['name'] ?? '') ?>"></label>
                <label class="grid gap-1 text-sm font-bold">Phone<input class="rounded-2xl border border-cocoa/15 bg-cream px-4 py-3 font-medium" name="phone" required maxlength="20" inputmode="tel" value="<?= spark_e($_POST['phone'] ?? '') ?>"></label>
                <label class="grid gap-1 text-sm font-bold">What do you want to order?<textarea class="rounded-2xl border border-cocoa/15 bg-cream px-4 py-3 font-medium" name="note" rows="4" maxlength="500"><?= spark_e($_POST['note'] ?? '') ?></textarea></label>
                <button class="rounded-full bg-cocoa py-3.5 font-extrabold text-white" type="submit">Send</button>
            </form>
        <?php endif; ?>
    </div>
</section>
<?php spark_render_footer(); ?>
