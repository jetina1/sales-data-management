<?php

namespace App\Rules;

use App\Services\AgentShortCodeService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class AgentShortCodeInQuota implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $service = app(AgentShortCodeService::class);
        $code = trim((string) $value);

        if (! $service->isInRange($code)) {
            $fail($service->rangeMessage());
        }
    }
}
