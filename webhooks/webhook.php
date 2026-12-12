<?php
// Generic Tsara webhook handler covering payment, transfer, refund, payout,
// and test events. Set TSARA_WEBHOOK_SECRET to the active whsec_* value.

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

$secret = getenv('TSARA_WEBHOOK_SECRET') ?: '';
if ($secret === '') {
    http_response_code(500);
    echo 'Webhook secret is not configured';
    exit;
}

$signature = trim((string) ($_SERVER['HTTP_X_TSARA_SIGNATURE'] ?? ''));
$rawPayload = file_get_contents('php://input');
if ($signature === '' || $rawPayload === false || $rawPayload === '') {
    http_response_code(400);
    echo 'Missing signature or payload';
    exit;
}

$expectedSignature = hash_hmac('sha512', $rawPayload, $secret);
if (!hash_equals($expectedSignature, $signature)) {
    http_response_code(401);
    echo 'Invalid signature';
    exit;
}

$payload = json_decode($rawPayload, true);
if (!is_array($payload)) {
    http_response_code(400);
    echo 'Invalid JSON';
    exit;
}

$event = (string) ($payload['event'] ?? '');
$data = is_array($payload['data'] ?? null) ? $payload['data'] : [];
$reference = $data['reference'] ?? $data['payout_reference'] ?? $data['trx_id'] ?? null;

// Before returning 200, store the event durably and reject duplicates using
// an idempotency key such as "$event:$reference" in your own database.
switch ($event) {
    case 'payment.success':
        // Mark the matching order as paid exactly once.
        break;
    case 'payment.failed':
    case 'payment.timeout':
    case 'payment.dispute':
        // Update the matching payment without delivering paid value.
        break;
    case 'transfer.received':
        // Record the incoming NGN transfer exactly once.
        break;
    case 'refund.pending':
    case 'refund.processing':
    case 'refund.successful':
    case 'refund.failed':
        // Update the refund identified by data.reference.
        break;
    case 'payout.item.processing':
    case 'payout.item.successful':
    case 'payout.item.failed':
        // Update the payout item identified by data.item.reference.
        break;
    case 'payout.batch.completed':
        // Reconcile the complete payout batch and its items.
        break;
    case 'webhook.test':
        // Test delivery only. Do not create or release value.
        break;
    default:
        // Store unknown signed events for review so new event types do not
        // cause repeated delivery failures.
        break;
}

error_log('Accepted Tsara webhook ' . ($event ?: 'unknown') . ' for ' . ($reference ?: 'unknown'));
http_response_code(200);
echo 'OK';
