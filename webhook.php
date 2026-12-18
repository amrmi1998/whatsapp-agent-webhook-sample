<?php
declare(strict_types=1);
// WhatsApp Cloud API webhook receiver (sample).
require __DIR__ . '/src/Router.php';
require __DIR__ . '/src/WhatsAppClient.php';

// 1) Verification handshake (Meta sends a GET once when you save the URL)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $ok = ($_GET['hub_mode'] ?? '') === 'subscribe'
        && hash_equals(getenv('WHATSAPP_VERIFY_TOKEN') ?: '', $_GET['hub_verify_token'] ?? '');
    http_response_code($ok ? 200 : 403);
    echo $ok ? ($_GET['hub_challenge'] ?? '') : 'Forbidden';
    exit;
}

// 2) Incoming events (POST). Verify the signature before trusting anything.
$raw = file_get_contents('php://input') ?: '';
$secret = getenv('META_APP_SECRET') ?: '';
if ($secret !== '') {
    $expected = 'sha256=' . hash_hmac('sha256', $raw, $secret);
    if (!hash_equals($expected, $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '')) {
        http_response_code(403);
        exit('Bad signature');
    }
}

$payload = json_decode($raw, true);
$message = $payload['entry'][0]['changes'][0]['value']['messages'][0] ?? null;

if ($message && ($message['type'] ?? '') === 'text') {
    $from = $message['from'];               // sender wa_id
    $text = $message['text']['body'] ?? '';
    $id   = $message['id'];                  // dedupe key in production (store seen IDs)

    $reply = Router::reply($text);
    (new WhatsAppClient())->sendText($from, $reply);
}

// Always 200 quickly so Meta doesn't retry.
http_response_code(200);
echo 'OK';
