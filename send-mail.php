<?php
/* Form endpoint: receives the JSON the site forms POST, validates it on the server, sends it by Brevo SMTP.
   Settings come from .env (see .env.example). Recipients are server config only, never from the request. */
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/php-vendor/autoload.php';
require __DIR__ . '/includes/form-guard.php';
require __DIR__ . '/includes/mail-template.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

function reply(int $code, string $message): never
{
    http_response_code($code);
    echo json_encode(['ok' => $code === 200, 'message' => $message]);
    exit;
}

/* one-line, header-safe text: no CR/LF or control characters, capped length */
function clean(mixed $v, int $max): string
{
    $v = is_string($v) ? $v : '';
    return mb_substr(trim(preg_replace('/[\s\x00-\x1F\x7F]+/', ' ', $v)), 0, $max); // newlines and control characters become one space
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    reply(405, 'Method not allowed.');
}
/* same-origin only: browsers always send Origin on a fetch POST, so a missing or foreign Origin is refused */
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin === '' || parse_url($origin, PHP_URL_HOST) !== parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) {
    reply(403, 'Forbidden.');
}
/* the page embeds a signed, time-stamped token (main.php); a bot that never loaded a page cannot produce one */
$e = mmk_env();
if (!mmk_token_ok($_SERVER['HTTP_X_FORM_TOKEN'] ?? '', mmk_secret($e))) {
    reply(403, 'Please reload the page and try again.');
}
$in = json_decode(file_get_contents('php://input', false, null, 0, 20000) ?: '', true);
if (!is_array($in)) {
    reply(400, 'Invalid request.');
}
/* honeypot: real visitors never see this field; answer as if it worked so bots learn nothing */
if (!empty($in['website'])) {
    reply(200, 'Sent.');
}

$name = clean($in['name'] ?? '', 100);
$phone = clean($in['phone'] ?? '', 30);
$email = clean($in['email'] ?? '', 150);
$type = clean($in['type'] ?? 'General', 20);
$vehicle = clean($in['vehicle'] ?? '', 60);
$vehicles = ['', 'Xpander', 'Outlander Sport', 'Destinator', 'Pajero Sport', 'Montero Sport', 'Outlander', 'L200'];
$types = ['General', 'Enquiry', 'Contact', 'Parts', 'Fleet'];
$digits = strlen(preg_replace('/\D/', '', $phone));

if (mb_strlen($name) < 2 || !preg_match('/^\+?[\d\s\-()]+$/', $phone) || $digits < 7 || $digits > 15
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($type, $types, true) || !in_array($vehicle, $vehicles, true)) {
    reply(422, 'Please check the form and try again.');
}

/* optional extras (parts / fleet forms); the message keeps its line breaks */
$message = mb_substr(preg_replace('/[\x00-\x08\x0B-\x1F\x7F]/', '', trim((string) ($in['message'] ?? ''))), 0, 2000); // keeps line breaks (\n), drops \r and control characters
/* the page the visitor was on: kept only when it is on this site (a bot could otherwise slip a phishing link into the e-mail) */
$src = clean($in['source'] ?? '', 300);
$source = parse_url($src, PHP_URL_HOST) === parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST) && preg_match('#^https?://#i', $src) ? $src : '';
$rows = ['Form' => $type, 'Name' => $name, 'Phone' => $phone, 'Email' => $email, 'Vehicle' => $vehicle,
    'Part' => clean($in['part'] ?? '', 120), 'Company' => clean($in['company'] ?? '', 120), 'Fleet size' => clean($in['size'] ?? '', 60),
    'Page' => $source];
$rows = array_filter($rows, 'strlen');

$to = array_filter(array_map('trim', explode(',', $e['MAIL_TO'] ?? '')), fn ($a) => filter_var($a, FILTER_VALIDATE_EMAIL));
if (!$to || empty($e['MAIL_HOST']) || empty($e['MAIL_USERNAME']) || empty($e['MAIL_PASSWORD']) || empty($e['MAIL_FROM_ADDRESS'])) {
    error_log('send-mail: mail settings missing in .env');
    reply(500, 'Sorry, we could not send your enquiry right now.');
}
/* mmk_client_ip() reads the real visitor address when a trusted proxy sits in front (see TRUSTED_PROXIES in .env.example) */
if (mmk_rate_limited(mmk_client_ip($e))) {
    header('Retry-After: 600');
    reply(429, 'Too many enquiries from this connection. Please try again in a few minutes or call us.');
}

$mail = new PHPMailer(true);
try {
    $port = (int) ($e['MAIL_PORT'] ?? 587);
    $mail->isSMTP();
    $mail->Host = $e['MAIL_HOST'];
    $mail->Port = $port;
    $mail->SMTPAuth = true;
    $mail->Username = $e['MAIL_USERNAME'];
    $mail->Password = $e['MAIL_PASSWORD'];
    $mail->SMTPSecure = $port === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS; // 587 is STARTTLS, 465 is implicit TLS
    $mail->Timeout = 15;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($e['MAIL_FROM_ADDRESS'], $e['MAIL_FROM_NAME'] ?? '');
    foreach ($to as $addr) {
        $mail->addAddress($addr);
    }
    $mail->addReplyTo($email, $name); // visitor is Reply-To, never From
    $mail->Subject = 'Website enquiry (' . $type . ')' . ($vehicle !== '' ? ': ' . $vehicle : '') . ' - ' . $name;
    $site = rtrim($e['SITE_URL'] ?? '', '/'); // the logo needs an absolute URL; without SITE_URL the mail shows a text wordmark
    $mail->isHTML(true);
    $mail->Body = mmk_mail_html($rows, $message, $type, $name, $email, $site !== '' ? $site . '/assets/img/logo-main.png' : '');
    $mail->AltBody = mmk_mail_text($rows, $message);
    $mail->send();
} catch (Exception $ex) {
    error_log('send-mail: ' . $mail->ErrorInfo); // SMTP response only, no credentials
    reply(502, 'Sorry, we could not send your enquiry right now.');
}
reply(200, 'Sent.');
