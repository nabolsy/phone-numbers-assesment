<?php

namespace App\Services\Phone\Validators;

class UnknownPhoneValidator extends AbstractPhoneValidator
{
    public function supports(string $phone): bool
    {
        return true;
    }

    public function country(): string
    {
        return 'Unknown';
    }

    public function countryCode(): string
    {
        return 'N/A';
    }

    protected function pattern(): string
    {
        return '/a^/';
    }
}
