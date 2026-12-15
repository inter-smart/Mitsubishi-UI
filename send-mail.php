<?php
/* Form endpoint: receives the JSON the site forms POST, validates it on the server, sends it by Brevo SMTP.
   Settings come from .env (see .env.example). Recipients are server config only, never from the request. */
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/php-vendor/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

function reply(int $code, string $message): never
{
    http_response_code($code);
    echo json_encode(['ok' => $code === 200, 'message' => $message]);
    exit;
}

function env(): array
{
    /* production: keep the file OUTSIDE the web root (../.env.mitsubishi) so no server config can ever expose it; local dev falls back to ./.env */
    $file = null;
    foreach ([getenv('MMK_ENV_FILE') ?: '', dirname(__DIR__) . '/.env.mitsubishi', __DIR__ . '/.env'] as $c) {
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
/* same-origin only: the browser sends Origin on a cross-site POST */
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && parse_url($origin, PHP_URL_HOST) !== ($_SERVER['SERVER_NAME'] ?? '')) {
    reply(403, 'Forbidden.');
}
$in = json_decode(file_get_contents('php://input', false, null, 0, 20000) ?: '', true);
if (!is_array($in)) {
    reply(400, 'Invalid request.');
}

$name = clean($in['name'] ?? '', 100);
$phone = clean($in['phone'] ?? '', 30);
$email = clean($in['email'] ?? '', 150);
$type = clean($in['type'] ?? 'General', 20);
$vehicle = clean($in['vehicle'] ?? '', 60);
$vehicles = ['', 'Destinator', 'L200', 'Outlander', 'Xpander', 'Pajero Sport'];
$types = ['General', 'Enquiry', 'Contact', 'Parts', 'Fleet'];
$digits = strlen(preg_replace('/\D/', '', $phone));

if (mb_strlen($name) < 2 || !preg_match('/^\+?[\d\s\-()]+$/', $phone) || $digits < 7 || $digits > 15
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($type, $types, true) || !in_array($vehicle, $vehicles, true)) {
    reply(422, 'Please check the form and try again.');
}

/* optional extras (parts / fleet forms); the message keeps its line breaks */
$message = mb_substr(preg_replace('/[\x00-\x08\x0B-\x1F\x7F]/', '', trim((string) ($in['message'] ?? ''))), 0, 2000); // keeps line breaks (\n), drops \r and control characters
$rows = ['Form' => $type, 'Name' => $name, 'Phone' => $phone, 'Email' => $email, 'Vehicle' => $vehicle,
    'Part' => clean($in['part'] ?? '', 120), 'Company' => clean($in['company'] ?? '', 120), 'Fleet size' => clean($in['size'] ?? '', 60),
    'Page' => clean($in['source'] ?? '', 300)];
$body = '';
foreach (array_filter($rows, 'strlen') as $label => $value) {
    $body .= $label . ': ' . $value . "\n";
}
$body .= $message !== '' ? "\nMessage:\n" . $message . "\n" : '';

$e = env();
$to = array_filter(array_map('trim', explode(',', $e['MAIL_TO'] ?? '')), fn ($a) => filter_var($a, FILTER_VALIDATE_EMAIL));
if (!$to || empty($e['MAIL_HOST']) || empty($e['MAIL_USERNAME']) || empty($e['MAIL_PASSWORD']) || empty($e['MAIL_FROM_ADDRESS'])) {
    error_log('send-mail: mail settings missing in .env');
    reply(500, 'Sorry, we could not send your enquiry right now.');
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
    $mail->Body = $body;
    $mail->send();
} catch (Exception $ex) {
    error_log('send-mail: ' . $mail->ErrorInfo); // SMTP response only, no credentials
    reply(502, 'Sorry, we could not send your enquiry right now.');
}
reply(200, 'Sent.');
