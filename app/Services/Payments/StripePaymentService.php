<?php

namespace App\Services\Payments;

use Illuminate\Support\Carbon;
use RuntimeException;
use Stripe\Checkout\Session as StripeCheckoutSession;
use Stripe\Event as StripeEvent;
use Stripe\Exception\SignatureVerificationException;
use Stripe\StripeClient;
use Stripe\Webhook;
use UnexpectedValueException;

final class StripePaymentService implements PaymentService
{
    public function __construct(
        private readonly StripeClient $stripe,
        private readonly string $webhookSecret,
        private readonly int $priceCents,
        private readonly string $currency,
        private readonly string $successUrl,
        private readonly string $cancelUrl,
    ) {
    }

    public function createCheckoutSession(string $cvSessionUuid): StripeCheckoutSession
    {
        $session = $this->stripe->checkout->sessions->create([
            'mode' => 'payment',
            'success_url' => $this->successUrl,
            'cancel_url' => $this->cancelUrl,
            'client_reference_id' => $cvSessionUuid,
            'metadata' => [
                'cv_session_uuid' => $cvSessionUuid,
            ],
            'line_items' => [
                [
                    'quantity' => 1,
                    'price_data' => [
                        'currency' => $this->currency,
                        'unit_amount' => $this->priceCents,
                        'product_data' => [
                            'name' => 'CV PDF Export',
                        ],
                    ],
                ],
            ],
        ]);

        return $session;
    }

    public function handleStripeWebhook(string $payload, ?string $signatureHeader): StripeEvent
    {
        if ($this->webhookSecret === '') {
            throw new RuntimeException('Stripe webhook secret is not configured.');
        }

        if (! is_string($signatureHeader) || $signatureHeader === '') {
            throw new RuntimeException('Missing Stripe signature header.');
        }

        try {
            /** @var StripeEvent $event */
            $event = Webhook::constructEvent($payload, $signatureHeader, $this->webhookSecret);
        } catch (UnexpectedValueException|SignatureVerificationException $e) {
            throw new RuntimeException('Invalid Stripe webhook signature.', 0, $e);
        }

        return $event;
    }

    public function markPaidFromEvent(StripeEvent $event): ?string
    {
        if ($event->type !== 'checkout.session.completed') {
            return null;
        }

        /** @var array<string, mixed> $data */
        $data = $event->data->object->toArray();

        $uuid = (string) ($data['metadata']['cv_session_uuid'] ?? $data['client_reference_id'] ?? '');
        if ($uuid === '') {
            return null;
        }

        return $uuid;
    }
}

