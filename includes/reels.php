<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function spark_media_code(string $id): string
{
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-_';
    if (!ctype_digit($id)) {
        return '';
    }
    $n = ltrim($id, '0');
    if ($n === '') {
        return '';
    }
    $code = '';
    while ($n !== '0') {
        $rem = 0;
        $next = '';
        $len = strlen($n);
        for ($i = 0; $i < $len; $i++) {
            $rem = $rem * 10 + (int) $n[$i];
            $digit = intdiv($rem, 64);
            $rem %= 64;
            if ($next !== '' || $digit !== 0) {
                $next .= (string) $digit;
            }
        }
        $code = $alphabet[$rem] . $code;
        $n = $next === '' ? '0' : $next;
    }
    return $code;
}

function spark_seed_reels(): array
{
    return [
        [
            'id' => '4001921672219494106',
            'code' => 'DeJro7LlIba',
            'caption' => 'Taste that makes every moment special. Catch SparkZing snacks, from makhana to crunchy mixes.',
        ],
        [
            'id' => '3993224423180031523',
            'code' => 'DdqyHS0D1Yj',
            'caption' => 'SparkZing reel.',
        ],
        [
            'id' => '3949053725620608702',
            'code' => 'DbN23DCjJ6-',
            'caption' => 'SparkZing reel.',
        ],
    ];
}

function spark_cache_file(): string
{
    return dirname(__DIR__) . '/cache/reels.json';
}

function spark_read_cache(): array
{
    $file = spark_cache_file();
    if (!is_file($file)) {
        return [];
    }
    $data = json_decode((string) file_get_contents($file), true);
    if (($data['version'] ?? 0) !== 4) {
        return [];
    }
    return is_array($data['reels'] ?? null) ? $data['reels'] : [];
}

function spark_http_get(string $url): string
{
    $agents = [
        'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
    ];
    foreach ($agents as $agent) {
        $body = '';
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => 18,
                CURLOPT_USERAGENT => $agent,
                CURLOPT_HTTPHEADER => ['Accept-Language: en-US,en;q=0.9'],
            ]);
            $result = curl_exec($ch);
            curl_close($ch);
            $body = is_string($result) ? $result : '';
        } else {
            $context = stream_context_create([
                'http' => [
                    'header' => "User-Agent: {$agent}\r\nAccept-Language: en-US,en;q=0.9\r\n",
                    'timeout' => 18,
                ],
            ]);
            $result = @file_get_contents($url, false, $context);
            $body = is_string($result) ? $result : '';
        }
        if ($body !== '' && (str_contains($body, 'spark.zing') || str_contains($body, '"product_type":"clips"'))) {
            return $body;
        }
    }
    return '';
}

function spark_parse_reels(string $html): array
{
    $reels = [];
    if ($html === '') {
        return $reels;
    }
    $offset = 0;
    $needle = '"product_type":"clips"';
    while (($pos = strpos($html, $needle, $offset)) !== false) {
        $chunk = substr($html, max(0, $pos - 30000), 30000);
        if (!preg_match_all('/"pk":"(\d+)","image_versions2"/', $chunk, $pks) || $pks[1] === []) {
            $offset = $pos + strlen($needle);
            continue;
        }
        $id = (string) end($pks[1]);
        $code = spark_media_code($id);
        $caption = '';
        if (preg_match('/"text":"(.*?)"\s*,\s*"audience"/s', $chunk, $cap)) {
            $decoded = json_decode('"' . $cap[1] . '"');
            $caption = is_string($decoded) ? $decoded : '';
        }
        if ($code !== '') {
            $reels[$code] = [
                'id' => $id,
                'code' => $code,
                'caption' => trim(preg_replace('/\s+/', ' ', $caption) ?? $caption),
            ];
        }
        $offset = $pos + strlen($needle);
    }
    return array_values($reels);
}

function spark_ig_url(string $raw): string
{
    $decoded = json_decode('"' . $raw . '"');
    return is_string($decoded) ? $decoded : str_replace('\\/', '/', $raw);
}

function spark_reel_file(string $code): array
{
    $html = spark_http_get('https://www.instagram.com/reel/' . rawurlencode($code) . '/');
    $video = '';
    $poster = '';
    if (preg_match('/"video_versions":\[\{"type":\d+,"url":"(.*?)"/', $html, $match)) {
        $video = spark_ig_url($match[1]);
    }
    if (preg_match('/"display_uri":"(https:[^"]+)"/', $html, $match)) {
        $poster = spark_ig_url($match[1]);
    }
    return ['video' => $video, 'poster' => $poster];
}

function spark_reels(bool $force = false): array
{
    $file = spark_cache_file();
    $cached = spark_read_cache();
    $fresh = $cached !== [] && is_file($file) && (time() - (int) filemtime($file) < 1800);
    if ($fresh && !$force && $cached !== []) {
        return $cached;
    }

    $html = spark_http_get('https://www.instagram.com/spark.zing/reels/');
    $found = spark_parse_reels($html);
    $merged = [];
    foreach (array_merge($found, $cached, spark_seed_reels()) as $reel) {
        if (empty($reel['code'])) {
            continue;
        }
        $code = $reel['code'];
        if (!isset($merged[$code])) {
            $merged[$code] = $reel;
            continue;
        }
        if (($reel['caption'] ?? '') !== '' && ($merged[$code]['caption'] ?? '') === '') {
            $merged[$code]['caption'] = $reel['caption'];
        }
    }
    $list = array_values($merged);
    usort($list, static function (array $a, array $b): int {
        return strcmp((string) ($b['id'] ?? '0'), (string) ($a['id'] ?? '0'));
    });
    $list = array_slice($list, 0, 8);
    foreach ($list as $index => $reel) {
        if (!empty($reel['video'])) {
            continue;
        }
        $fileMeta = spark_reel_file((string) $reel['code']);
        if ($fileMeta['video'] !== '') {
            $list[$index]['video'] = $fileMeta['video'];
        }
        if ($fileMeta['poster'] !== '') {
            $list[$index]['poster'] = $fileMeta['poster'];
        }
    }
    $list = array_values(array_filter($list, static function (array $reel): bool {
        return !empty($reel['video']);
    }));

    if (!is_dir(dirname($file))) {
        mkdir(dirname($file), 0755, true);
    }
    file_put_contents($file, json_encode([
        'version' => 4,
        'updated' => time(),
        'reels' => $list,
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

    return $list;
}
