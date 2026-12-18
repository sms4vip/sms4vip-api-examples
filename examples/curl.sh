#!/bin/sh
# Usage: SMS4VIP_KEY=s4v_xxx ./curl.sh 201001234567 "Hello"
set -e
: "${SMS4VIP_KEY:?Set SMS4VIP_KEY}"
curl -sS -X POST https://www.sms4vip.com/v1/send \
  -H "Authorization: Bearer $SMS4VIP_KEY" \
  -H "Content-Type: application/json" \
  -d "{\"to\":[\"$1\"],\"text\":\"$2\"}"
echo
