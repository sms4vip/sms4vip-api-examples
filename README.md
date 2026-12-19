# SMS4ViP SMS API: Examples

Send SMS messages and OTP verification codes from your website or app through the [SMS4ViP](https://www.sms4vip.com) HTTP API, using one request.

ابعت رسائل SMS وأكواد تحقق OTP من موقعك أو تطبيقك بطلب HTTP واحد عن طريق SMS API من [SMS4ViP](https://www.sms4vip.com).

- Full documentation: https://www.sms4vip.com/developer.php
- Get an API key: create a free account at https://www.sms4vip.com/register, then open the developer page while logged in.
- Support: WhatsApp https://wa.me/sm4vip

## Basics

| | |
|---|---|
| Base URL | `https://www.sms4vip.com/v1` |
| Auth | `Authorization: Bearer YOUR_KEY` or `X-API-Key: YOUR_KEY` |
| Format | JSON request and response |
| Limits | Up to 500 numbers per request, 15 send requests per minute |

## Send a message: `POST /v1/send`

| Field | Required | Description |
|---|---|---|
| `to` | yes | One or more numbers with country code (array, or comma-separated) |
| `text` | yes | Message text |
| `sender` | no | Sender name: up to 11 Latin letters, or up to 16 digits |

```bash
curl -X POST https://www.sms4vip.com/v1/send \
  -H "Authorization: Bearer $SMS4VIP_KEY" \
  -H "Content-Type: application/json" \
  -d '{"to":["201001234567"],"text":"Your code: 4821","sender":"MyApp"}'
```

Response:

```json
{"ok":true,"data":{"id":1234,"status":"sent","recipients":1,"failed":0,"sender":"MyApp","units":1,"points_used":1,"created_at":"2026-12-14 16:00:00","balance":99}}
```

If a number could not be sent to, its points are returned to your balance automatically, and `failed` tells you how many.

## Balance: `GET /v1/balance`

```bash
curl https://www.sms4vip.com/v1/balance -H "Authorization: Bearer $SMS4VIP_KEY"
```

## Message status: `GET /v1/status?id=…`

```bash
curl "https://www.sms4vip.com/v1/status?id=1234" -H "Authorization: Bearer $SMS4VIP_KEY"
```

Statuses: `sent`, `partial` (some numbers), `failed`, `pending` (still being confirmed).

## Errors

| Code | Meaning |
|---|---|
| 401 | Invalid or revoked key, or account suspended |
| 402 | Insufficient balance |
| 423 | Account subscription expired |
| 429 | Too many requests, wait a little |
| 503 | Sending temporarily paused |

Every error returns `{"ok":false,"error":"...","code":...}`.

## Examples in this repository

- [`examples/send.php`](examples/send.php): PHP (cURL)
- [`examples/send.js`](examples/send.js): Node.js 18+ (built-in fetch)
- [`examples/send.py`](examples/send.py): Python (requests)
- [`examples/otp.js`](examples/otp.js): Node.js OTP generate and send
- [`examples/otp-verify.php`](examples/otp-verify.php): PHP complete OTP flow (send the code, then verify it with expiry and attempt limits) | كود تحقق OTP كامل بـ PHP
- [`examples/curl.sh`](examples/curl.sh): curl

All examples read the key from the `SMS4VIP_KEY` environment variable. Never commit your key.

## About SMS4ViP

SMS4ViP is an Egyptian SMS platform running since 2013: SMS with your business name (Sender ID), bulk SMS, OTP codes, an HTTP API, numbers to receive activation codes, and calls. Pricing is in points; undelivered messages are refunded.

## Links

- Website: https://www.sms4vip.com
- API docs: https://www.sms4vip.com/developer.php
- Game top-ups: https://www.sms4vip.com/games
- WhatsApp: https://wa.me/sm4vip
- Facebook: https://www.facebook.com/sms4vip
- Instagram: https://www.instagram.com/sm4vip/
- YouTube: https://www.youtube.com/@Sms4Vip
- LinkedIn: https://www.linkedin.com/in/sms4vip
- Email: info@sms4vip.com

## License

MIT
