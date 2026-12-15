<?php
/* Shared by main.php (issues the form token) and send-mail.php (checks it): .env reader, signed time token, per-IP rate limit.
   Only function definitions: nothing is printed if this file is requested directly. */
declare(strict_types=1);

/* production: keep the file OUTSIDE the web root (../.env.mitsubishi) so no server config can ever expose it; local dev falls back to ./.env */
function mmk_env(): array
{
    $file = null;
    foreach ([getenv('MMK_ENV_FILE') ?: '', dirname(__DIR__, 2) . '/.env.mitsubishi', dirname(__DIR__) . '/.env'] as $c) {
        if ($c !== '' && is_file($c)) {
            $file = $c;
            break;
        }
    }
    $out = [];
    foreach ($file ? (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: []) : [] as $line) {
        if ($line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        $out[trim($k)] = trim(trim($v), "\"'");
    }
    return $out;
}

/* HMAC secret: FORM_SECRET if set, else derived from the SMTP password so it works with no extra setup */
function mmk_secret(array $env): string
{
    return $env['FORM_SECRET'] ?? hash('sha256', 'mmk-form|' . ($env['MAIL_PASSWORD'] ?? ''));
}

/* "<unix time>.<hmac>": proves the form was requested from one of our pages, and when */
function mmk_token(string $secret, ?int $now = null): string
{
    $t = (string) ($now ?? time());
    return $t . '.' . hash_hmac('sha256', $t, $secret);
}

/* valid when the signature matches and the token is 3 seconds to 4 hours old (a human needs a moment to fill the form) */
function mmk_token_ok(string $token, string $secret, ?int $now = null): bool
{
    [$t, $sig] = array_pad(explode('.', $token, 2), 2, '');
    $age = ($now ?? time()) - (int) $t;
    return ctype_digit($t) && hash_equals(hash_hmac('sha256', $t, $secret), $sig) && $age >= 3 && $age <= 14400;
}

/* true when this client already sent 5 messages in 10 minutes or 20 in 24 hours; otherwise records this one */
function mmk_rate_limited(string $key, ?string $dir = null, ?int $now = null): bool
{
    $f = ($dir ?? sys_get_temp_dir()) . '/mmk-rate-' . hash('sha256', $key) . '.json';
    $now ??= time();
    $hits = is_file($f) ? (json_decode((string) file_get_contents($f), true) ?: []) : [];
    $hits = array_values(array_filter($hits, fn ($t) => $t > $now - 86400));
    if (count(array_filter($hits, fn ($t) => $t > $now - 600)) >= 5 || count($hits) >= 20) {
        return true;
    }
    $hits[] = $now;
    file_put_contents($f, json_encode($hits), LOCK_EX);
    return false;
}

/* The visitor's address for the rate limit. REMOTE_ADDR is used as is, unless the request came from a proxy we trust (a private/loopback address,
   or any address listed in TRUSTED_PROXIES in .env, comma separated). Only then are the proxy's headers believed, so a visitor cannot fake their IP.
   ponytail: TRUSTED_PROXIES takes single addresses, not CIDR ranges; list Cloudflare's edge IPs there only if the site sits behind it. */
function mmk_client_ip(array $env, ?array $server = null): string
{
    $server ??= $_SERVER;
    $remote = (string) ($server['REMOTE_ADDR'] ?? 'unknown');
    $listed = array_map('trim', explode(',', $env['TRUSTED_PROXIES'] ?? ''));
    $trusted = fn (string $ip): bool => in_array($ip, $listed, true) || (filter_var($ip, FILTER_VALIDATE_IP) && !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE));
    if (!$trusted($remote)) {
        return $remote;
    }
    $cf = (string) ($server['HTTP_CF_CONNECTING_IP'] ?? '');
    if (filter_var($cf, FILTER_VALIDATE_IP)) {
        return $cf;
    }
    $chain = array_reverse(array_map('trim', explode(',', (string) ($server['HTTP_X_FORWARDED_FOR'] ?? ''))));
    foreach ($chain as $ip) { // nearest hop first: the first address that is not one of our own proxies is the visitor
        if (filter_var($ip, FILTER_VALIDATE_IP) && !$trusted($ip)) {
            return $ip;
        }
    }
    return $remote;
}
