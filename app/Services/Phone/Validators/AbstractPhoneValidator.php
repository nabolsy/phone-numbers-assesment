<?php

namespace App\Services\Phone\Validators;

use App\Services\Phone\Contracts\PhoneValidatorInterface;

abstract class AbstractPhoneValidator implements PhoneValidatorInterface
{
    abstract protected function pattern(): string;

    public function isValid(string $phone): bool
    {
        return preg_match($this->pattern(), $phone) === 1;
    }

    public function nationalNumber(string $phone): string
    {
        return preg_replace('/^\(\d+\)\s?/', '', $phone) ?? $phone;
    }
}
