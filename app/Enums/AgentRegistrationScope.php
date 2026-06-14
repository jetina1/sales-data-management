<?php

namespace App\Enums;

enum AgentRegistrationScope: string
{
    case AgentOnly = 'agent_only';
    case AgentAndMerchant = 'agent_and_merchant';

    public function label(): string
    {
        return match ($this) {
            self::AgentOnly => '1 agent only',
            self::AgentAndMerchant => 'Agent + merchant',
        };
    }

    public function includesMerchant(): bool
    {
        return $this === self::AgentAndMerchant;
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $scope) => [$scope->value => $scope->label()])
            ->all();
    }
}
