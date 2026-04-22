<?php

namespace App\Services\Phone\Validators;

class MozambiquePhoneValidator extends AbstractPhoneValidator
{
    public function supports(string $phone): bool
    {
        return str_starts_with($phone, '(258)');
    }

    public function country(): string
    {
        return 'Mozambique';
    }

    public function countryCode(): string
    {
        return '+258';
    }

    protected function pattern(): string
    {
        return '/^\(258\)\ ?[28]\d{7,8}$/';
    }
}
