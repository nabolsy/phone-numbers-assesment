<?php

namespace App\Services\Phone;

use App\Services\Phone\Contracts\PhoneValidatorInterface;
use App\Services\Phone\Validators\UnknownPhoneValidator;

class PhoneValidatorResolver
{
    /**
     * @param  PhoneValidatorInterface[]  $validators
     */
    public function __construct(
        private array $validators
    ) {}

    public function resolve(string $phone): PhoneValidatorInterface
    {
        foreach ($this->validators as $validator) {
            if ($validator->supports($phone)) {
                return $validator;
            }
        }

        return new UnknownPhoneValidator();
    }
}
