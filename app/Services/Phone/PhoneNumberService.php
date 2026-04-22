<?php

namespace App\Services\Phone;

use App\Data\PhoneNumberData;

class PhoneNumberService
{
    public function __construct(
        private PhoneValidatorResolver $resolver
    ) {}

    public function transform(string $phone): PhoneNumberData
    {
        $validator = $this->resolver->resolve($phone);

        return new PhoneNumberData(
            country: $validator->country(),
            state: $validator->isValid($phone) ? 'OK' : 'NOK',
            countryCode: $validator->countryCode(),
            phoneNumber: $validator->nationalNumber($phone),
            rawPhone: $phone
        );
    }
}
