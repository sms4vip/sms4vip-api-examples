<?php
/**
 * Complete OTP flow with the SMS4ViP SMS API (PHP 7.4+, cURL).
 * كود تحقق OTP كامل: إرسال الكود برسالة SMS والتحقق منه.
 *
 * - Generates a random 6-digit code and sends it by SMS.
 * - Stores only a hash of the code, with an expiry, in the PHP session.
 * - Limits wrong attempts and resends.
 *
 * Usage in your app:
 *   session_start();
 *   require 'otp-verify.php';
 *   otp_send('201001234567', 'MyApp');        // step 1: after the user types the phone number
 *   if (otp_verify($_POST['code'])) { ... }   // step 2: after the user types the code
 *
 * The API key is read from the SMS4VIP_KEY environment variable. Never commit your key.
 * Docs: https://www.sms4vip.com/developer.php
 */

const OTP_TTL_SECONDS = 300;      // code is valid for 5 minutes
const OTP_MAX_ATTEMPTS = 5;       // wrong tries before the code is cancelled
const OTP_RESEND_SECONDS = 60;    // wait before sending a new code

function sms4vip_send(array $to, string $text, ?string $sender = null): array
{
    $key = getenv('SMS4VIP_KEY');
    if (!$key) throw new RuntimeException('Set the SMS4VIP_KEY environment variable');
    $body = ['to' => $to, 'text' => $text];
    if ($sender) $body['sender'] = $sender;

    $ch = curl_init('https://www.sms4vip.com/v1/send');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $key, 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE),
        CURLOPT_TIMEOUT => 30,
    ]);
    $raw = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $res = json_decode((string) $raw, true);
    if ($code !== 200 || empty($res['ok'])) {
        throw new RuntimeException('SMS4ViP error ' . $code . ': ' . ($res['error'] ?? 'request failed'));
    }
    return $res['data'];
}

/** Step 1: create a code, send it by SMS and remember its hash. Returns the API message id. */
function otp_send(string $phone, string $sender = 'MyApp'): int
{
    $now = time();
    $last = $_SESSION['otp']['sent_at'] ?? 0;
    if ($now - $last < OTP_RESEND_SECONDS) {
        throw new RuntimeException('Please wait before requesting a new code');
    }
    $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $minutes = intdiv(OTP_TTL_SECONDS, 60);
    $data = sms4vip_send([$phone], "Your verification code is $code. It expires in $minutes minutes. Do not share it.", $sender);

    $_SESSION['otp'] = [
        'phone' => $phone,
        'hash' => password_hash($code, PASSWORD_DEFAULT),
        'expires' => $now + OTP_TTL_SECONDS,
        'attempts' => 0,
        'sent_at' => $now,
    ];
    return (int) $data['id'];
}

/** Step 2: check the code the user typed. True once, then the code is cleared. */
function otp_verify(string $input): bool
{
    $otp = $_SESSION['otp'] ?? null;
    if (!$otp || time() > $otp['expires']) {
        unset($_SESSION['otp']);
        return false;
    }
    $input = preg_replace('/\D/', '', $input);
    if (password_verify($input, $otp['hash'])) {
        unset($_SESSION['otp']);
        $_SESSION['phone_verified'] = $otp['phone'];
        return true;
    }
    $_SESSION['otp']['attempts']++;
    if ($_SESSION['otp']['attempts'] >= OTP_MAX_ATTEMPTS) unset($_SESSION['otp']);
    return false;
}

// Command-line test:  SMS4VIP_KEY=s4v_xxx php otp-verify.php 201001234567
if (PHP_SAPI === 'cli' && realpath($argv[0] ?? '') === __FILE__) {
    $_SESSION = [];
    $phone = $argv[1] ?? exit("Usage: php otp-verify.php <number>\n");
    echo 'Sent, message id ' . otp_send($phone) . "\nType the code: ";
    echo otp_verify(trim((string) fgets(STDIN))) ? "Verified\n" : "Wrong or expired code\n";
}
