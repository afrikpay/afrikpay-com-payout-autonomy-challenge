# Notes From The Previous Team

These notes are intentionally left as-is.

They are not guaranteed to be correct.

## Legacy notes

- `amount` should stay a float for now because the mobile app already sends decimals.
- Do not block duplicate `merchantReference` values yet. Retries are easier to debug that way.
- The callback secret in the query string is acceptable in local and sandbox.
- If a callback comes later with a different status, just apply the latest provider state.
- We should answer fast, ideally under 300 ms, even if the mock provider can take around 2 seconds in some environments.

## TODO left in the service

- keep the implementation simple
- avoid adding too many abstractions
- ship something workable first
