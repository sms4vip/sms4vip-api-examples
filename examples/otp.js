// Generate a 6-digit OTP and send it by SMS with the SMS4ViP API (Node.js 18+).
// Store a hash of the code with an expiry in your own database, then compare on verify.
import { randomInt, createHash } from 'node:crypto';

export async function sendOtp(phone, { sender = 'MyApp', minutes = 5 } = {}) {
  const code = String(randomInt(0, 1_000_000)).padStart(6, '0');
  const res = await fetch('https://www.sms4vip.com/v1/send', {
    method: 'POST',
    headers: { Authorization: `Bearer ${process.env.SMS4VIP_KEY}`, 'Content-Type': 'application/json' },
    body: JSON.stringify({ to: [phone], sender, text: `Your verification code is ${code}. It expires in ${minutes} minutes. Do not share it.` }),
  });
  const json = await res.json();
  if (!res.ok || !json.ok) throw new Error(`SMS4ViP ${res.status}: ${json.error ?? 'unknown'}`);
  return {
    messageId: json.data.id,
    codeHash: createHash('sha256').update(code).digest('hex'),
    expiresAt: Date.now() + minutes * 60_000,
  };
}

// Example: node otp.js 201001234567
if (import.meta.url === `file://${process.argv[1]}`) {
  console.log(await sendOtp(process.argv[2]));
}
