<?php

namespace App\Services\Phone\Validators;

class EthiopiaPhoneValidator extends AbstractPhoneValidator
{
    public function supports(string $phone): bool
    {
        return str_starts_with($phone, '(251)');
    }

    public function country(): string
    {
        return 'Ethiopia';
    }

    public function countryCode(): string
    {
        return '+251';
    }

    protected function pattern(): string
    {
        return '/^\(251\)\ ?[1-59]\d{8}$/';
    }
}
