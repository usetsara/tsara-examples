# Tsara Payment Integration Examples

This repository provides small, working examples for integrating Tsara checkout and payment APIs.

The HTML API forms are local development harnesses. They may ask for a secret key so you can exercise server endpoints, but production applications must keep secret keys on the server and must not expose them in browser code.

## Examples

### 1. Checkout Form (Hosted on Your Site)
Use Tsara's inline checkout directly from your site.

Folder:
- `checkout/`

Files:
- `index.html` - example checkout page using the pinned `@tsara/checkout-js@0.1.0` browser build
- `webhook.php` - example webhook handler with signature verification

### 2. Checkout Link (Create via API, Redirect to Tsara)
Create a checkout session with the canonical checkout API and redirect the customer to the hosted checkout URL.

Folder:
- `checkout-link/`

Files:
- `create_link.html` - example `POST /v1/checkout` integration

### 3. Customers
Create, list, and update customers.

Folder:
- `customers/`

Files:
- `create.html` - example `POST /v1/customers` integration
- `list.html` - example `GET /v1/customers` integration
- `update.html` - example `POST /v1/customers/update` integration

### 4. Payment Links
Create, list, update status, and inspect payment-link transactions.

Folder:
- `payment-links/`

Files:
- `create.html` - example `POST /v1/payment-links` integration
- `list.html` - example `GET /v1/payment-links` integration
- `status.html` - example `POST /v1/payment-links/status` integration
- `transactions.html` - example `GET /v1/payment-links/transactions` integration

### 5. Stablecoin Onramp and Offramp
Create stablecoin payment flows for fiat-to-crypto and crypto-to-fiat transactions.

Folder:
- `stablecoin/`

Files:
- `onramp.html` - example `POST /v1/stablecoin/onramp` integration
- `onramp-status.html` - example `GET /v1/stablecoin/onramp/status?provider_reference=...&refresh=1`
- `offramp.html` - example `POST /v1/stablecoin/offramp` integration
- `offramp-quote.html` - example `POST /v1/stablecoin/offramp/quote` integration
- `offramp-status.html` - example `GET /v1/stablecoin/offramp/status?provider_reference=...&refresh=1`

### 6. Bill Payments
Create direct and crypto-funded bill payment flows.

Folder:
- `bill/`

Files:
- `airtime.html` - example `POST /v1/bill/airtime` integration
- `electricity.html` - example `POST /v1/bill/electricity` integration
- `crypto.html` - example `POST /v1/bill/crypto` integration
- `crypto-fetch.html` - example `GET /v1/bill/crypto` integration
- `crypto-reconcile.html` - example `GET /v1/bill/crypto/reconcile` integration
- `crypto-retry.html` - example `POST /v1/bill/crypto/retry` integration

### 7. Fiat Transfers
Create, list, and reconcile transfers from either the authenticated business wallet or a business-owned reserved account.

Folder:
- `fiat/`

Files:
- `wallet-balance.html` - example `GET /v1/wallet` integration for live and test business wallets
- `business-wallet-transfers.html` - examples for `POST /v1/transfers`, transfer status, name enquiry, and bank listing
- `transfers.html` - reserved-account examples for `POST /v1/fiat/transfers`, transfer status, name enquiry, and bank listing

### 8. Payouts
Single and bulk payouts from a business account.

Folder:
- `payouts/`

Files:
- `name-enquiry.html` - example `POST /v1/payouts/name-enquiry` integration
- `single.html` - example `POST /v1/payouts` integration
- `bulk.html` - example `POST /v1/payouts/bulk` integration
- `fetch.html` - example `GET /v1/payouts` and `GET /v1/payouts/bulk` integration
- `reconcile.html` - example `GET /v1/payouts/reconcile` integration
- `webhook.php` - example payout webhook handler with signature verification
- `webhook-resend.html` - example `POST /v1/payouts/webhook-resend` integration
- `webhook-attempts.html` - example `GET /v1/payouts/webhook-attempts` integration
- `webhook-logs.html` - explains why payout delivery history uses the attempts endpoint

### 9. Refunds
Manual refund creation, operator flow, and webhook support.

Folder:
- `refunds/`

Files:
- `create.html` - example `POST /v1/refunds` integration
- `fetch.html` - example `GET /v1/refunds` integration
- `process.html` - example `POST /v1/refunds/process` integration
- `finalize.html` - example `POST /v1/refunds/finalize` integration
- `webhook.php` - example refund webhook handler with signature verification
- `webhook-resend.html` - example `POST /v1/webhook/refund-resend` integration
- `webhook-attempts.html` - example `GET /v1/webhook/refund-attempts` integration
- `webhook-logs.html` - example `GET /v1/webhook/refund-logs` integration

### 10. Webhooks
Verify signed events and route every currently supported business webhook family.

Folder:
- `webhooks/`

Files:
- `events.html` - event catalogue for payment, incoming transfer, refund, payout, and test events
- `webhook.php` - generic PHP handler with HMAC-SHA512 signature verification and event routing

Supported event names:
- `payment.success`, `payment.failed`, `payment.timeout`, `payment.dispute`
- `transfer.received`
- `refund.pending`, `refund.processing`, `refund.successful`, `refund.failed`
- `payout.item.processing`, `payout.item.successful`, `payout.item.failed`, `payout.batch.completed`
- `webhook.test`

### 11. Official SDKs
Install and use the official PHP, Node.js, and browser Checkout packages.

Folder:
- `sdk/`

Files:
- `README.md` - server and browser SDK quickstart
- `node-starter/` - runnable Node.js Checkout, status, and webhook example
- `php-starter/` - runnable PHP Checkout, status, and webhook example

### 12. Navigation
Open `index.html` in the repo root to jump into the examples quickly.

## Current API direction

Canonical routes used in this repo:
- `GET https://api.tsara.ng/v1/wallet`
- `POST https://api.tsara.ng/v1/checkout`
- `POST https://api.tsara.ng/v1/customers`
- `GET https://api.tsara.ng/v1/customers`
- `POST https://api.tsara.ng/v1/customers/update`
- `POST https://api.tsara.ng/v1/payment-links`
- `GET https://api.tsara.ng/v1/payment-links`
- `POST https://api.tsara.ng/v1/payment-links/status`
- `GET https://api.tsara.ng/v1/payment-links/transactions`
- `POST https://api.tsara.ng/v1/stablecoin/onramp`
- `GET https://api.tsara.ng/v1/stablecoin/onramp/status?provider_reference=...&refresh=1`
- `POST https://api.tsara.ng/v1/stablecoin/offramp`
- `POST https://api.tsara.ng/v1/stablecoin/offramp/quote`
- `GET https://api.tsara.ng/v1/stablecoin/offramp/status?provider_reference=...&refresh=1`
- `POST https://api.tsara.ng/v1/bill/airtime`
- `POST https://api.tsara.ng/v1/bill/electricity`
- `POST https://api.tsara.ng/v1/transfers`
- `GET https://api.tsara.ng/v1/transfers`
- `GET https://api.tsara.ng/v1/transfers/banks`
- `POST https://api.tsara.ng/v1/transfers/name-enquiry`
- `POST https://api.tsara.ng/v1/transfers/status`
- `POST https://api.tsara.ng/v1/fiat/transfers`
- `GET https://api.tsara.ng/v1/fiat/transfers`
- `GET https://api.tsara.ng/v1/fiat/transfers/banks`
- `POST https://api.tsara.ng/v1/fiat/transfers/name-enquiry`
- `POST https://api.tsara.ng/v1/fiat/transfers/status`
- `POST https://api.tsara.ng/v1/payouts/name-enquiry`
- `POST https://api.tsara.ng/v1/payouts`
- `GET https://api.tsara.ng/v1/payouts`
- `GET https://api.tsara.ng/v1/payouts/reconcile`
- `POST https://api.tsara.ng/v1/payouts/bulk`
- `GET https://api.tsara.ng/v1/payouts/bulk`
- `POST https://api.tsara.ng/v1/payouts/webhook-resend`
- `GET https://api.tsara.ng/v1/payouts/webhook-attempts`
- `POST https://api.tsara.ng/v1/refunds`
- `GET https://api.tsara.ng/v1/refunds`
- `POST https://api.tsara.ng/v1/refunds/process`
- `POST https://api.tsara.ng/v1/refunds/finalize`
- `POST https://api.tsara.ng/v1/webhook/refund-resend`
- `GET https://api.tsara.ng/v1/webhook/refund-logs`
- `GET https://api.tsara.ng/v1/webhook/refund-attempts`
- `POST https://api.tsara.ng/v1/bill/crypto`
- `GET https://api.tsara.ng/v1/bill/crypto`
- `GET https://api.tsara.ng/v1/bill/crypto/reconcile`
- `POST https://api.tsara.ng/v1/bill/crypto/retry`

Do not use old create-link shapes such as:
- `GET /v1/checkout/create`

## Curl snippets

### Create customer
```sh
curl -X POST https://api.tsara.ng/v1/customers \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "name": "John Doe",
    "type": "individual"
  }'
```

### List customers
```sh
curl "https://api.tsara.ng/v1/customers?search=john&type=individual&page=1&limit=10" \
  -H "Authorization: Bearer sk_live_xxxxx"
```

### Update customer
```sh
curl -X POST https://api.tsara.ng/v1/customers/update \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "customer_id": "id_1234567890",
    "email": "user@example.com",
    "name": "John Doe Updated",
    "type": "individual"
  }'
```

### Create payment link
```sh
curl -X POST https://api.tsara.ng/v1/payment-links \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "currency": "NGN",
    "title": "January dues",
    "description": "Membership dues",
    "amount": 5000,
    "slug": "jan-dues",
    "type": "fixed",
    "quantity_limit": 1,
    "fields": ["First Name", "Last Name", "Email", "Phone"]
  }'
```

### List payment links
```sh
curl "https://api.tsara.ng/v1/payment-links?status=active&page=1&limit=10" \
  -H "Authorization: Bearer sk_live_xxxxx"
```

### Update payment-link status
```sh
curl -X POST https://api.tsara.ng/v1/payment-links/status \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "uid": "plink_123",
    "status": "active"
  }'
```

### List payment-link transactions
```sh
curl "https://api.tsara.ng/v1/payment-links/transactions?uid=plink_1234567890&status=success&page=1&limit=10" \
  -H "Authorization: Bearer sk_live_xxxxx"
```

### Checkout
```sh
curl -X POST https://api.tsara.ng/v1/checkout \
  -H "Content-Type: application/json" \
  -d '{
    "public_key": "pk_live_xxxxx",
    "trx_id": "ORDER-1234567890",
    "email": "customer@example.com",
    "name": "Test Client",
    "phone": "08012345678",
    "amount": 1000,
    "amount_type": "fiat",
    "currency": "NGN",
    "redirect_url": "https://yourwebsite.com/checkout/return",
    "success_url": "https://yourwebsite.com/checkout/success",
    "cancel_url": "https://yourwebsite.com/checkout/cancelled",
    "timeout_url": "https://yourwebsite.com/checkout/expired"
  }'
```

Tsara appends `trx_id`, `reference`, and `status` to the final redirect URL. When the override URLs are not supplied, checkout falls back to `redirect_url`.

#### Duplicate checkout protection

Every submitted `trx_id` must be unique. Tsara may reuse a matching pending checkout created within the previous three minutes when rapid requests have the same business, customer, amount, currency, amount type, asset, and environment.

When `reused` is `true`:
- no additional transaction or payment account was created
- `trx_id` and `data.id` are the original transaction ID
- `requested_trx_id` is the newer ID submitted in the duplicate request
- continue with the returned `trx_id`, checkout URL, and payment instructions
- status checks and webhook events use the returned original `trx_id`

```json
{
  "success": true,
  "status_code": 200,
  "message": "Existing checkout reused",
  "data": {
    "id": "ORDER-1234567890",
    "status": "pending",
    "checkout_url": "https://checkout.tsara.ng/?trx_id=ORDER-1234567890",
    "reused": true,
    "requested_trx_id": "ORDER-1234567891"
  },
  "trx_id": "ORDER-1234567890",
  "requested_trx_id": "ORDER-1234567891",
  "reused": true
}
```

```sh
```

### Stablecoin onramp
```sh
curl -X POST https://api.tsara.ng/v1/stablecoin/onramp \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "reference": "onramp_001",
    "fiat_currency": "NGN",
    "amount": 2000,
    "asset": "USDC",
    "chain": "SOLANA"
  }'
```

### Stablecoin offramp
```sh
curl -X POST https://api.tsara.ng/v1/stablecoin/offramp \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "reference": "offramp_001",
    "fiat_currency": "NGN",
    "amount": 2000,
    "asset": "USDC",
    "chain": "SOLANA",
    "bank_code": "090286",
    "account_number": "0110000000"
  }'
```

### Stablecoin offramp quote
```sh
curl -X POST https://api.tsara.ng/v1/stablecoin/offramp/quote \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "reference": "offramp-quote-001",
    "fiat_currency": "NGN",
    "amount": 2000,
    "asset": "USDC",
    "chain": "SOLANA",
    "bank_code": "090286",
    "account_number": "0110000000"
  }'
```

### Airtime bill
```sh
curl -X POST https://api.tsara.ng/v1/bill/airtime \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "provider": "MTN",
    "phone_number": "08012345678",
    "amount": 1000,
    "idempotency_key": "bill-airtime-order-001"
  }'
```

### Electricity bill
```sh
curl -X POST https://api.tsara.ng/v1/bill/electricity \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "provider": "IKEDC",
    "number": "1234567890",
    "vend_type": "PREPAID",
    "amount": 2000,
    "idempotency_key": "bill-electricity-order-001"
  }'
```

### Create business wallet transfer
```sh
curl -X POST https://api.tsara.ng/v1/transfers \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "amount": 5000,
    "currency": "NGN",
    "bank_code": "090286",
    "account_number": "0110000000",
    "reference": "merchant_transfer_001",
    "idempotency_key": "merchant_transfer_001_attempt_1",
    "narration": "Vendor payment",
    "save_beneficiary": false
  }'
```

This route uses the authenticated business wallet automatically; do not send a source account ID. It requires a live secret key and reserves `amount + fee` before provider execution.

### Check business wallet transfer status
```sh
curl -X POST https://api.tsara.ng/v1/transfers/status \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{"uid":"trf_1234567890"}'
```

### Create reserved account transfer
```sh
curl -X POST https://api.tsara.ng/v1/fiat/transfers \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "amount": 5000,
    "source_bank_account_id": "bank_001",
    "currency": "NGN",
    "reference": "merchant_payout_001",
    "idempotency_key": "merchant_payout_001_attempt_1",
    "narration": "Vendor payment",
    "beneficiary": {
      "bank_code": "090286",
      "account_number": "0110000000"
    }
  }'
```

A transfer reserves `amount + fee` before execution. Reusing an idempotency key with the exact same payload returns the existing transfer; changing the payload returns `409`.

### Check reserved account transfer status
```sh
curl -X POST https://api.tsara.ng/v1/fiat/transfers/status \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{"uid":"trf_1234567890"}'
```
### Payout name enquiry
```sh
curl -X POST https://api.tsara.ng/v1/payouts/name-enquiry \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "bank_code": "090286",
    "account_number": "0110000000"
  }'
```

### Single payout
```sh
curl -X POST https://api.tsara.ng/v1/payouts \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "reference": "payout_001",
    "source_account_number": "0111632855",
    "narration": "Vendor payout",
    "idempotency_key": "payout-idem-001",
    "amount": 5000,
    "beneficiary": {
      "bank_code": "090286",
      "account_number": "0110000000"
    }
  }'
```

### Bulk payout
```sh
curl -X POST https://api.tsara.ng/v1/payouts/bulk \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "reference": "bulk_payout_001",
    "source_account_number": "0111632855",
    "narration": "Weekly settlements",
    "idempotency_key": "bulk-idem-001",
    "items": [
      {
        "reference": "item_001",
        "bank_code": "090286",
        "account_number": "0110000000",
        "amount": 5000
      },
      {
        "reference": "item_002",
        "bank_code": "100004",
        "account_number": "8093930950",
        "amount": 7000
      }
    ]
  }'
```

### Fetch payout
```sh
curl "https://api.tsara.ng/v1/payouts?reference=payout_001" \
  -H "Authorization: Bearer sk_live_xxxxx"
```

### Reconcile payout
```sh
curl "https://api.tsara.ng/v1/payouts/reconcile?type=single&reference=payout_001&refresh=1" \
  -H "Authorization: Bearer sk_live_xxxxx"
```

### Resend payout webhook
```sh
curl -X POST https://api.tsara.ng/v1/payouts/webhook-resend \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "reference": "payout_001",
    "item_reference": "payout_001_item_1"
  }'
```

### List payout webhook attempts
```sh
curl "https://api.tsara.ng/v1/payouts/webhook-attempts?reference=payout_001" \
  -H "Authorization: Bearer sk_live_xxxxx"
```

### Payout webhook payloads
Payout item events:
- `payout.item.processing`
- `payout.item.successful`
- `payout.item.failed`

Payout batch completion event:
- `payout.batch.completed`

All payout webhooks are signed with `X_TSARA_SIGNATURE` using your business webhook secret.

### Create refund
```sh
curl -X POST https://api.tsara.ng/v1/refunds   -H "Authorization: Bearer sk_live_xxxxx"   -H "Content-Type: application/json"   -d '{
    "transaction_reference": "ts-88355107",
    "amount": 200,
    "reference": "rf_order_001",
    "reason": "Customer requested a partial refund"
  }'
```

### Fetch refund
```sh
curl "https://api.tsara.ng/v1/refunds?reference=rf_order_001"   -H "Authorization: Bearer sk_live_xxxxx"
```

### Move refund to processing
```sh
curl -X POST https://api.tsara.ng/v1/refunds/process   -H "Authorization: Bearer sk_live_xxxxx"   -H "Content-Type: application/json"   -d '{
    "reference": "rf_order_001",
    "note": "Operations team has started processing this refund"
  }'
```

### Finalize refund
```sh
curl -X POST https://api.tsara.ng/v1/refunds/finalize   -H "Authorization: Bearer sk_live_xxxxx"   -H "Content-Type: application/json"   -d '{
    "reference": "rf_order_001",
    "status": "successful",
    "provider_reference": "rf_provider_001",
    "provider_response": "{\"message\":\"Refund completed\"}",
    "note": "Refund completed manually"
  }'
```

### Resend refund webhook
```sh
curl -X POST https://api.tsara.ng/v1/webhook/refund-resend   -H "Authorization: Bearer sk_live_xxxxx"   -H "Content-Type: application/json"   -d '{
    "reference": "rf_order_001"
  }'
```

### List refund webhook attempts
```sh
curl "https://api.tsara.ng/v1/webhook/refund-attempts?reference=rf_order_001"   -H "Authorization: Bearer sk_live_xxxxx"
```

### List refund webhook logs
```sh
curl "https://api.tsara.ng/v1/webhook/refund-logs?reference=rf_order_001&limit=20"   -H "Authorization: Bearer sk_live_xxxxx"
```

### Refund webhook payloads
Refund events:
- `refund.pending`
- `refund.processing`
- `refund.successful`
- `refund.failed`

All refund webhooks are signed with `X_TSARA_SIGNATURE` using your business webhook secret.

### Crypto-funded bill
```sh
curl -X POST https://api.tsara.ng/v1/bill/crypto \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "service": "AIRTIME",
    "provider": "MTN",
    "amount": 2000,
    "phone_number": "08012345678",
    "asset": "solana:usdc",
    "idempotency_key": "bill-airtime-001"
  }'
```

### Fetch crypto-funded bill
```sh
curl "https://api.tsara.ng/v1/bill/crypto?trx_id=ts-1234567890" \
  -H "Authorization: Bearer sk_live_xxxxx"
```

### Reconcile crypto-funded bill
```sh
curl "https://api.tsara.ng/v1/bill/crypto/reconcile?provider_reference=provider-guid-here" \
  -H "Authorization: Bearer sk_live_xxxxx"
```

### Retry crypto-funded bill
```sh
curl -X POST https://api.tsara.ng/v1/bill/crypto/retry \
  -H "Authorization: Bearer sk_live_xxxxx" \
  -H "Content-Type: application/json" \
  -d '{
    "trx_id": "ts-1234567890"
  }'
```

## Getting Started

1. Clone the repository:
   ```sh
   git clone https://github.com/usetsara/payment-examples.git
   cd payment-examples
   ```

2. Replace placeholder values such as:
   - `sk_live_xxxxx`
   - redirect URLs
   - `sk_webhook_xxxxx`
   - provider references

3. Host the example you want to test:
   - `index.html`
   - `checkout/`
   - `checkout-link/`
   - `customers/`
   - `payment-links/`
   - `stablecoin/`
   - `bill/`
   - `payouts/`
   - `refunds/`

4. Implement your actual order update logic inside `checkout/webhook.php`.

## Notes

- The browser examples already dump the full JSON response in a `<pre>` block for quick debugging.
- Stablecoin status refresh examples use `provider_reference` plus `refresh=1`.
- Bill crypto examples use fetch, reconcile, and retry as separate support operations.
- Payout examples are asynchronous by design; create returns a local pending state, not final settlement.
- Use the payout reconcile example when you need the latest provider-backed state for in-flight items.
- The create examples call out which identifiers to save for the follow-up status/support pages.
- Replace the placeholder secret key before testing any route.

## Webhook notes

- Tsara sends the raw request body and `X_TSARA_SIGNATURE` header.
- Verify the signature before you trust the payload.
- Return `200 OK` quickly after processing the event.
- Use your own transaction reference lookup before marking an order as paid.

## License

MIT License
