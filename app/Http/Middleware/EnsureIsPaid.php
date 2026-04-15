<?php

namespace App\Http\Middleware;

use App\Models\Payment;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureIsPaid
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $uuid = (string) $request->attributes->get('cv_session_uuid', (string) $request->route('session_uuid'));

        $isPaid = Payment::query()
            ->where('session_uuid', $uuid)
            ->where('status', 'paid')
            ->exists();

        if (! $isPaid) {
            return response()->json(['message' => 'Payment required.'], 402);
        }

        return $next($request);
    }
}

