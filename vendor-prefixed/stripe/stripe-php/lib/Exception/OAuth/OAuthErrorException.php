<?php

namespace StellarWP\AmrLms\Stripe\Exception\OAuth;

/**
 * Implements properties and methods common to all (non-SPL) Stripe OAuth
 * exceptions.
 */
abstract class OAuthErrorException extends \StellarWP\AmrLms\Stripe\Exception\ApiErrorException
{
    protected function constructErrorObject()
    {
        if (null === $this->jsonBody) {
            return null;
        }

        return \StellarWP\AmrLms\Stripe\OAuthErrorObject::constructFrom($this->jsonBody);
    }
}
