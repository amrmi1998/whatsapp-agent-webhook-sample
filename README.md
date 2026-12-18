# WhatsApp Agent Webhook — Sample

A minimal, readable skeleton of a **WhatsApp Business API sales/support agent**: webhook verification, incoming-message handling, keyword/menu routing in Arabic + English, and sending replies through the WhatsApp Cloud API.

> ⚠️ Simplified sample written for demonstration — placeholders only, no real tokens, numbers, or client data. I run a production version of this pattern for my agency's inbox; that code and its prompts stay private.

## Problem → Solution
Businesses lose leads when WhatsApp replies are slow. An agent that instantly greets, answers the common questions (prices, services, portfolio), and hands off to a human for anything else keeps the conversation alive 24/7.

## Stack
PHP 8 (no framework) · WhatsApp Cloud API (Meta Graph API) · cURL

## What's inside
- `webhook.php` — GET verification handshake + POST event receiver with signature check
- `src/Router.php` — intent routing: greeting / prices / portfolio / human handoff (Arabic + English keywords)
- `src/WhatsAppClient.php` — send text messages via Graph API, token from environment
- `.env.example` — required variables (placeholders)

## Run it
1. Create a Meta app + WhatsApp test number, copy `.env.example` values into your server environment.
2. Expose `webhook.php` over HTTPS and set it as the webhook URL with your verify token.
3. Subscribe to the `messages` field and send your test number a message like «الأسعار» or "prices".

## Design notes
- **Verify signatures** (`X-Hub-Signature-256`) before trusting any payload.
- **Idempotency:** message IDs are deduplicated so Meta retries don't double-reply.
- **Human handoff is a feature,** not a failure: unknown intents get a polite "connecting you to the team" reply.

By [Amr Mohamed Ibrahim](https://nexadigital.agency/amr/) — Full-Stack Developer & Designer.
