<?php

namespace App\Services\Phone\Validators;

class MoroccoPhoneValidator extends AbstractPhoneValidator
{
    public function supports(string $phone): bool
    {
        return str_starts_with($phone, '(212)');
    }

    public function country(): string
    {
        return 'Morocco';
    }

    public function countryCode(): string
    {
        return '+212';
    }

    protected function pattern(): string
    {
        return '/^\(212\)\ ?[5-9]\d{8}$/';
    }
}
