<?php

declare(strict_types=1);

namespace StellarWP\AmrLms\StellarWP\Validation;

use StellarWP\AmrLms\StellarWP\Validation\Rules\Boolean;
use StellarWP\AmrLms\StellarWP\Validation\Rules\Currency;
use StellarWP\AmrLms\StellarWP\Validation\Rules\DateTime;
use StellarWP\AmrLms\StellarWP\Validation\Rules\Email;
use StellarWP\AmrLms\StellarWP\Validation\Rules\Exclude;
use StellarWP\AmrLms\StellarWP\Validation\Rules\ExcludeIf;
use StellarWP\AmrLms\StellarWP\Validation\Rules\ExcludeUnless;
use StellarWP\AmrLms\StellarWP\Validation\Rules\In;
use StellarWP\AmrLms\StellarWP\Validation\Rules\InStrict;
use StellarWP\AmrLms\StellarWP\Validation\Rules\Integer;
use StellarWP\AmrLms\StellarWP\Validation\Rules\Max;
use StellarWP\AmrLms\StellarWP\Validation\Rules\Min;
use StellarWP\AmrLms\StellarWP\Validation\Rules\Nullable;
use StellarWP\AmrLms\StellarWP\Validation\Rules\NullableIf;
use StellarWP\AmrLms\StellarWP\Validation\Rules\NullableUnless;
use StellarWP\AmrLms\StellarWP\Validation\Rules\Numeric;
use StellarWP\AmrLms\StellarWP\Validation\Rules\Optional;
use StellarWP\AmrLms\StellarWP\Validation\Rules\OptionalIf;
use StellarWP\AmrLms\StellarWP\Validation\Rules\OptionalUnless;
use StellarWP\AmrLms\StellarWP\Validation\Rules\Required;
use StellarWP\AmrLms\StellarWP\Validation\Rules\Size;

class ServiceProvider
{
    /**
     * @var array<class-string>
     */
    private array $validationRules = [
        Required::class,
        Min::class,
        Max::class,
        Size::class,
        Numeric::class,
        In::class,
        InStrict::class,
        Integer::class,
        Email::class,
        Currency::class,
        Exclude::class,
        ExcludeIf::class,
        ExcludeUnless::class,
        Nullable::class,
        NullableIf::class,
        NullableUnless::class,
        Optional::class,
        OptionalIf::class,
        OptionalUnless::class,
        DateTime::class,
        Boolean::class,
    ];

    /**
     * Registers the validation rules registrar with the container
     */
    public function register(): void
    {
        Config::getServiceContainer()->singleton(ValidationRulesRegistrar::class, function () {
            $register = new ValidationRulesRegistrar();

            foreach ($this->validationRules as $rule) {
                $register->register($rule);
            }

            do_action(Config::getHookPrefix() . 'register_validation_rules', $register);

            return $register;
        });
    }
}
