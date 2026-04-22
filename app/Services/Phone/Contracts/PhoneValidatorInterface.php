<?php

namespace App\Services\Phone\Contracts;

interface PhoneValidatorInterface
{
    public function supports(string $phone): bool;

    public function country(): string;

    public function countryCode(): string;

    public function isValid(string $phone): bool;

    public function nationalNumber(string $phone): string;
}
