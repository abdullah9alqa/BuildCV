<?php

namespace App\Services\Payments;

use App\Services\Cv\CvSessionStore;
use Stripe\Checkout\Session as StripeCheckoutSession;
use Stripe\Event as StripeEvent;

interface PaymentService
{
    public function createCheckoutSession(string $cvSessionUuid): StripeCheckoutSession;

    public function handleStripeWebhook(string $payload, ?string $signatureHeader): StripeEvent;

    public function markPaidFromEvent(StripeEvent $event): ?string;
}

