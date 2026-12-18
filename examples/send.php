<?php
// Send an SMS with the SMS4ViP API.  Usage: SMS4VIP_KEY=s4v_xxx php send.php 201001234567 "Hello"
$key = getenv('SMS4VIP_KEY') ?: exit("Set SMS4VIP_KEY\n");
[$_, $to, $text] = $argv + [null, null, null];
if (!$to || !$text) exit("Usage: php send.php <number> <text> [sender]\n");
$body = ['to' => explode(',', $to), 'text' => $text];
if (!empty($argv[3])) $body['sender'] = $argv[3];

$ch = curl_init('https://www.sms4vip.com/v1/send');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $key, 'Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE),
    CURLOPT_TIMEOUT => 30,
]);
$raw = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$res = json_decode((string) $raw, true);
if ($code !== 200 || empty($res['ok'])) {
    fwrite(STDERR, "Error $code: " . ($res['error'] ?? $raw) . "\n");
    exit(1);
}
$d = $res['data'];
echo "Sent id={$d['id']} status={$d['status']} recipients={$d['recipients']} failed={$d['failed']} balance={$d['balance']}\n";
