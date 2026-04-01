# Provider Callback Example

Current legacy example:

```http
POST /v1/providers/mock/callback/PYO-123456?secret=provider-demo-secret
Content-Type: application/json

{
  "status": "SUCCESS",
  "providerReference": "mock-provider-001"
}
```

Expected statuses from the provider:

- `PENDING`
- `PROCESSING`
- `SUCCESS`
- `FAILED`

Note:

The mock provider may send callbacks more than once.
