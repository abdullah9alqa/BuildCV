<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cv\Step1Request;
use App\Http\Requests\Cv\Step2Request;
use App\Http\Requests\Cv\Step3Request;
use App\Services\Cv\CvSessionStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use stdClass;

final class CvController extends Controller
{
    public function __construct(
        private readonly CvSessionStore $store,
    ) {
    }

    public function step1(Request $request, string $session_uuid): JsonResponse
    {
        if ($request->isMethod('get')) {
            return $this->getStep($session_uuid, 'step_1');
        }

        /** @var Step1Request $form */
        $form = app(Step1Request::class);
        $form->validateResolved();
        $validated = $form->validated();
        $this->store->putStep($session_uuid, 'step_1', $validated);

        return response()->json(['message' => 'Step 1 saved.']);
    }

    public function step2(Request $request, string $session_uuid): JsonResponse
    {
        if ($request->isMethod('get')) {
            return $this->getStep($session_uuid, 'step_2');
        }

        /** @var Step2Request $form */
        $form = app(Step2Request::class);
        $form->validateResolved();
        $validated = $form->validated();

        if (($validated['skip'] ?? false) === true) {
            $this->store->putStep($session_uuid, 'step_2', [
                'skip' => true,
                'items' => [],
            ]);
        } else {
            $this->store->putStep($session_uuid, 'step_2', [
                'skip' => false,
                'items' => $validated['items'] ?? [],
            ]);
        }

        return response()->json(['message' => 'Step 2 saved.']);
    }

    public function step3(Request $request, string $session_uuid): JsonResponse
    {
        if ($request->isMethod('get')) {
            return $this->getStep($session_uuid, 'step_3');
        }

        $validated = $request->validate([
            // Support payloads that send everything under an "items" object.
            'items' => ['sometimes', 'array'],

            'items.skills' => ['sometimes', 'array'],
            'items.skills.*' => ['string', 'max:60'],
            'items.courses' => ['sometimes', 'array'],
            'items.courses.*' => ['string', 'max:190'],
            'items.languages' => ['sometimes', 'array'],
            'items.languages.*' => ['string', 'max:60'],
            'items.projects' => ['sometimes', 'array'],
            'items.projects.*.name' => ['required_with:items.projects', 'string', 'max:190'],
            'items.projects.*.url' => ['nullable', 'url', 'max:255'],
            'items.projects.*.description' => ['nullable', 'string', 'max:2000'],

            // Also allow the original flat payload shape (no "items" wrapper).
            'skills' => ['sometimes', 'array'],
            'skills.*' => ['string', 'max:60'],
            'courses' => ['sometimes', 'array'],
            'courses.*' => ['string', 'max:190'],
            'languages' => ['sometimes', 'array'],
            'languages.*' => ['string', 'max:60'],
            'projects' => ['sometimes', 'array'],
            'projects.*.name' => ['required_with:projects', 'string', 'max:190'],
            'projects.*.url' => ['nullable', 'url', 'max:255'],
            'projects.*.description' => ['nullable', 'string', 'max:2000'],
        ]);

        $items = is_array($validated['items'] ?? null) ? $validated['items'] : $validated;

        $this->store->putStep($session_uuid, 'step_3', [
            'items' => $items,
        ]);

        return response()->json([
            'message' => 'Step 3 saved.',
            'session_uuid' => $session_uuid,
            'step' => 'step_3',
            'data' => [
                'items' => $items,
            ],
        ]);
    }

    private function getStep(string $sessionUuid, string $stepKey): JsonResponse
    {
        $state = $this->store->get($sessionUuid);
        $data = $state[$stepKey] ?? null;

        if (! is_array($data) || $data === []) {
            $data = new stdClass(); // forces {} instead of []
        }

        return response()->json([
            'session_uuid' => $sessionUuid,
            'step' => $stepKey,
            'data' => $data,
        ]);
    }
}

