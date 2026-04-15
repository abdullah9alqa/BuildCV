<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cv\Step1Request;
use App\Http\Requests\Cv\Step2Request;
use App\Http\Requests\Cv\Step3Request;
use App\Services\Cv\CvSessionStore;
use Illuminate\Http\JsonResponse;

final class CvFormController extends Controller
{
    public function __construct(
        private readonly CvSessionStore $store,
    ) {
    }

    public function getStep1(string $session_uuid): JsonResponse
    {
        $state = $this->store->get($session_uuid);

        return response()->json([
            'session_uuid' => $session_uuid,
            'step' => 'step_1',
            'data' => $state['step_1'] ?? [],
        ]);
    }

    public function step1(Step1Request $request, string $session_uuid): JsonResponse
    {
        $this->store->putStep($session_uuid, 'step_1', $request->validated());

        return response()->json(['message' => 'Step 1 saved.']);
    }

    public function getStep2(string $session_uuid): JsonResponse
    {
        $state = $this->store->get($session_uuid);

        return response()->json([
            'session_uuid' => $session_uuid,
            'step' => 'step_2',
            'data' => $state['step_2'] ?? [],
        ]);
    }

    public function step2(Step2Request $request, string $session_uuid): JsonResponse
    {
        $payload = $request->validated();

        if (($payload['skip'] ?? false) === true) {
            $this->store->putStep($session_uuid, 'step_2', [
                'skip' => true,
                'items' => [],
            ]);
        } else {
            $this->store->putStep($session_uuid, 'step_2', [
                'skip' => false,
                'items' => $payload['items'] ?? [],
            ]);
        }

        return response()->json(['message' => 'Step 2 saved.']);
    }

    public function getStep3(string $session_uuid): JsonResponse
    {
        $state = $this->store->get($session_uuid);

        return response()->json([
            'session_uuid' => $session_uuid,
            'step' => 'step_3',
            'data' => $state['step_3'] ?? [],
        ]);
    }

    public function step3(Step3Request $request, string $session_uuid): JsonResponse
    {
        $this->store->putStep($session_uuid, 'step_3', $request->validated());

        return response()->json(['message' => 'Step 3 saved.']);
    }

    public function preview(string $session_uuid): JsonResponse
    {
        $state = $this->store->get($session_uuid);

        return response()->json([
            'session_uuid' => $session_uuid,
            'data' => $state,
        ]);
    }
}

