<?php

namespace App\Services\Ai;

interface AiEnhancer
{
    public function enhanceJobDescription(string $raw): string;
}

