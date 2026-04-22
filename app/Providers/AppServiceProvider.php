<?php

namespace App\Providers;

use App\Services\Phone\PhoneNumberService;
use App\Services\Phone\PhoneValidatorResolver;
use App\Services\Phone\Validators\CameroonPhoneValidator;
use App\Services\Phone\Validators\EthiopiaPhoneValidator;
use App\Services\Phone\Validators\MoroccoPhoneValidator;
use App\Services\Phone\Validators\MozambiquePhoneValidator;
use App\Services\Phone\Validators\UgandaPhoneValidator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PhoneValidatorResolver::class, function () {
            return new PhoneValidatorResolver([
                new CameroonPhoneValidator(),
                new EthiopiaPhoneValidator(),
                new MoroccoPhoneValidator(),
                new MozambiquePhoneValidator(),
                new UgandaPhoneValidator(),
            ]);
        });

        $this->app->singleton(PhoneNumberService::class, function ($app) {
            return new PhoneNumberService(
                $app->make(PhoneValidatorResolver::class)
            );
        });
    }

    public function boot(): void
    {
        //
    }
}
