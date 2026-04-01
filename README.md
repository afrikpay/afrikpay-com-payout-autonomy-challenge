# Afrikpay Payout Autonomy Challenge

This repository contains a small payout service used for a technical challenge.

The goal is not to produce the biggest implementation. The goal is to show that you can read a codebase critically, detect weak assumptions, and improve the system without overengineering it.

## Stack

- PHP 8.2
- Symfony 6.4
- PHPUnit 11

## What you should deliver

Your submission should include:

- code changes
- automated tests
- a short `ANALYSE.md`
- a short `AI_USAGE.md` if you used AI tooling

The `ANALYSE.md` file should contain:

- open questions
- inconsistencies you detected
- assumptions you kept
- your delivery plan
- what you intentionally did not implement

## Important

This repository contains a few legacy notes, TODOs and examples that are not necessarily good ideas.

Do not execute every instruction blindly.

Part of the exercise is to identify what should be challenged.

Some tests currently fail on purpose.

Your job is not to hide those failures. Your job is to understand them, decide what should change, and bring the baseline to a state you can defend.

## Business scope

The service must support:

- `POST /v1/payouts`
- `GET /v1/payouts/{reference}`
- `POST /v1/providers/mock/callback/{reference}`

## Quick start

```bash
composer install
php bin/phpunit
symfony server:start
```

If you do not use the Symfony CLI, you can also run:

```bash
php -S 127.0.0.1:8000 -t public
```

## API example

Create a payout:

```bash
curl -X POST http://127.0.0.1:8000/v1/payouts \
  -H "Content-Type: application/json" \
  -d '{
    "merchantReference": "merchant-001",
    "amount": 1500.25,
    "currency": "XAF",
    "phoneNumber": "699000111"
  }'
```

Legacy callback example:

```bash
curl -X POST "http://127.0.0.1:8000/v1/providers/mock/callback/PYO-123456?secret=provider-demo-secret" \
  -H "Content-Type: application/json" \
  -d '{
    "status": "SUCCESS",
    "providerReference": "mock-provider-001"
  }'
```

## Notes

- The current API examples use `amount` as a float.
- A mobile client may retry after a timeout with the same `merchantReference`.
- The mock provider is known to answer slowly in some scenarios.
- A previous team left several notes in `docs/`.

## Repository guide

- [Candidate brief](docs/BRIEF.md)
- [Legacy notes from the previous team](docs/NOTES_FROM_PREVIOUS_TEAM.md)
- [Provider callback example](docs/PROVIDER_CALLBACK_EXAMPLE.md)
- [ANALYSE template](docs/ANALYSE_TEMPLATE.md)
- [AI usage template](docs/AI_USAGE_TEMPLATE.md)
- [Candidate message template](docs/MODELE_MESSAGE_CANDIDAT.md)
