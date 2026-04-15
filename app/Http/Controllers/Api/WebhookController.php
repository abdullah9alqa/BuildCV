<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use App\Services\Pdf\CvPdfService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class WebhookController extends Controller
{
    public function __construct(
        private readonly PaymentService $payments,
        private readonly CvPdfService $pdfs,
    ) {
    }

    public function stripe(Request $request): Response
    {
        try {
            $event = $this->payments->handleStripeWebhook(
                $request->getContent(),
                $request->header('Stripe-Signature'),
            );
        } catch (Throwable $e) {
            return response()->json(['message' => 'Invalid webhook.'], 400);
        }

        $uuid = $this->payments->markPaidFromEvent($event);

        if (! is_string($uuid) || $uuid === '') {
            return response()->json(['received' => true]);
        }

        $payment = Payment::query()->where('session_uuid', $uuid)->first();
        if (! $payment) {
            return response()->json(['received' => true]);
        }

        $payment->status = 'paid';
        $payment->save();

        try {
            $path = $this->pdfs->generateAndStore($uuid);
            $payment->pdf_path = $path;
            $payment->save();
        } catch (Throwable $e) {
            // ACK webhook; PDF can be generated on-demand on download.
        }

        return response()->json(['received' => true]);
    }
}

