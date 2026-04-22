<?php

namespace App\Services\Phone\Validators;

class UgandaPhoneValidator extends AbstractPhoneValidator
{
    public function supports(string $phone): bool
    {
        return str_starts_with($phone, '(256)');
    }

    public function country(): string
    {
        return 'Uganda';
    }

    public function countryCode(): string
    {
        return '+256';
    }

    protected function pattern(): string
    {
        return '/^\(256\)\ ?\d{9}$/';
    }
}
