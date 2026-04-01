# Candidate Brief

## Goal

You are joining a team that owns a small internal payout service.

Your mission is to turn the current codebase into a safer and more defendable baseline.

## What we evaluate

We evaluate your ability to:

- understand the task
- detect weak assumptions
- challenge a bad instruction
- prioritize a realistic scope
- produce clean and tested code

## Constraints

- Prefer a small and robust improvement over a large and fragile rewrite.
- If a requirement looks unsafe or incoherent, document it and explain what you chose to do.
- If you run out of time, prioritize security, idempotence, status management and tests.

## Deliverables

Please add:

- `ANALYSE.md`
- `AI_USAGE.md` if relevant

## Timebox

Target duration: 3h to 4h.

## Debrief

Be ready to explain:

- what you challenged
- what you fixed first
- what you left out
- how the service behaves with duplicate requests
- how the service behaves with repeated or out-of-order callbacks
