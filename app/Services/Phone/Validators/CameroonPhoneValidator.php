<?php

namespace App\Services\Phone\Validators;

class CameroonPhoneValidator extends AbstractPhoneValidator
{
    public function supports(string $phone): bool
    {
        return str_starts_with($phone, '(237)');
    }

    public function country(): string
    {
        return 'Cameroon';
    }

    public function countryCode(): string
    {
        return '+237';
    }

    protected function pattern(): string
    {
        return '/^\(237\)\ ?[2368]\d{7,8}$/';
    }
}
