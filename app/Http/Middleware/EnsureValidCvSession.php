<?php

namespace App\Http\Middleware;

use App\Services\Cv\CvSessionStore;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureValidCvSession
{
    public function __construct(
        private readonly CvSessionStore $store,
    ) {
    }

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $uuid = (string) $request->route('session_uuid');

        if ($uuid === '' || ! $this->store->exists($uuid)) {
            return response()->json(['message' => 'Invalid or expired session.'], 404);
        }

        $request->attributes->set('cv_session_uuid', $uuid);

        return $next($request);
    }
}

