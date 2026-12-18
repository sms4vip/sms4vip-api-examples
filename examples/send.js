// Send an SMS with the SMS4ViP API (Node.js 18+).
// Usage: SMS4VIP_KEY=s4v_xxx node send.js 201001234567 "Hello" [Sender]
const key = process.env.SMS4VIP_KEY;
const [to, text, sender] = process.argv.slice(2);
if (!key) throw new Error('Set SMS4VIP_KEY');
if (!to || !text) throw new Error('Usage: node send.js <number> <text> [sender]');

const body = { to: to.split(','), text };
if (sender) body.sender = sender;

const res = await fetch('https://www.sms4vip.com/v1/send', {
  method: 'POST',
  headers: { Authorization: `Bearer ${key}`, 'Content-Type': 'application/json' },
  body: JSON.stringify(body),
});
const json = await res.json();
if (!res.ok || !json.ok) {
  console.error(`Error ${res.status}: ${json.error ?? 'unknown'}`);
  process.exit(1);
}
console.log(json.data);
