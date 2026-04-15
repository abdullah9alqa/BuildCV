<?php

namespace App\Services\Cv;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

final class CvSessionStore
{
    public const TTL_SECONDS = 7200; // 2 hours
    private const KEY_PREFIX = 'cv_session_';

    public function create(): string
    {
        $uuid = (string) Str::uuid();
        $now = Carbon::now()->toIso8601String();

        $this->cache()->put($this->key($uuid), [
            'session_uuid' => $uuid,
            'created_at' => $now,
            'updated_at' => $now,
            'step_1' => [],
            'step_2' => [],
            'step_3' => [],
        ], self::TTL_SECONDS);

        return $uuid;
    }

    public function exists(string $uuid): bool
    {
        return $uuid !== '' && $this->cache()->has($this->key($uuid));
    }

    /**
     * @return array<string, mixed>
     */
    public function get(string $uuid): array
    {
        /** @var array<string, mixed>|null $state */
        $state = $this->cache()->get($this->key($uuid));

        return $state ?? [];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function putStep(string $uuid, string $stepKey, array $data): void
    {
        $state = $this->get($uuid);
        if ($state === []) {
            return;
        }

        // Merge into existing step data (so partial updates don't overwrite).
        $existing = Arr::get($state, $stepKey, []);
        $existing = is_array($existing) ? $existing : [];
        $merged = array_replace_recursive($existing, $data);

        Arr::set($state, $stepKey, $merged);
        $state['updated_at'] = Carbon::now()->toIso8601String();

        $this->cache()->put($this->key($uuid), $state, self::TTL_SECONDS);
    }

    private function key(string $uuid): string
    {
        return self::KEY_PREFIX.$uuid;
    }

    private function cache()
    {
        return Cache::store('file');
    }
}

