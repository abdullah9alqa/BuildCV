<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $payments,
    ) {
    }

    public function createCheckout(Request $request, string $session_uuid): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc,dns', 'max:190'],
        ]);

        Payment::query()->updateOrCreate(
            ['session_uuid' => $session_uuid],
            [
                'email' => $validated['email'],
                'amount' => ((int) config('services.stripe.price_cents', 499)) / 100,
                'status' => 'pending',
            ]
        );

        $checkout = $this->payments->createCheckoutSession($session_uuid);

        Payment::query()
            ->where('session_uuid', $session_uuid)
            ->update(['stripe_id' => (string) $checkout->id]);

        return response()->json([
            'checkout_session_id' => (string) $checkout->id,
            'checkout_url' => (string) $checkout->url,
        ]);
    }
}

