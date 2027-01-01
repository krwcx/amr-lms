<?php

// File generated from our OpenAPI spec

namespace StellarWP\AmrLms\Stripe\Service;

/**
 * @phpstan-import-type RequestOptionsArray from \StellarWP\AmrLms\Stripe\Util\RequestOptions
 */
/**
 * @psalm-import-type RequestOptionsArray from \StellarWP\AmrLms\Stripe\Util\RequestOptions
 */
class CustomerSessionService extends \StellarWP\AmrLms\Stripe\Service\AbstractService
{
    /**
     * Creates a customer session object that includes a single-use client secret that
     * you can use on your front-end to grant client-side API access for certain
     * customer resources.
     *
     * @param null|array $params
     * @param null|RequestOptionsArray|\StellarWP\AmrLms\Stripe\Util\RequestOptions $opts
     *
     * @throws \StellarWP\AmrLms\Stripe\Exception\ApiErrorException if the request fails
     *
     * @return \StellarWP\AmrLms\Stripe\CustomerSession
     */
    public function create($params = null, $opts = null)
    {
        return $this->request('post', '/v1/customer_sessions', $params, $opts);
    }
}
