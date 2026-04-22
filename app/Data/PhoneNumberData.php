<?php

namespace App\Data;

class PhoneNumberData
{
    public function __construct(
        public string $country,
        public string $state,
        public string $countryCode,
        public string $phoneNumber,
        public string $rawPhone
    ) {}
}
