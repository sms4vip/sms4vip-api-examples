"""Send an SMS with the SMS4ViP API.

Usage: SMS4VIP_KEY=s4v_xxx python send.py 201001234567 "Hello" [Sender]
"""
import os
import sys

import requests

key = os.environ.get("SMS4VIP_KEY")
if not key or len(sys.argv) < 3:
    sys.exit("Set SMS4VIP_KEY. Usage: python send.py <number> <text> [sender]")

body = {"to": sys.argv[1].split(","), "text": sys.argv[2]}
if len(sys.argv) > 3:
    body["sender"] = sys.argv[3]

r = requests.post(
    "https://www.sms4vip.com/v1/send",
    headers={"Authorization": f"Bearer {key}"},
    json=body,
    timeout=30,
)
data = r.json()
if r.status_code != 200 or not data.get("ok"):
    sys.exit(f"Error {r.status_code}: {data.get('error')}")
print(data["data"])
