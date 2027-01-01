<?php

// File generated from our OpenAPI spec

namespace StellarWP\AmrLms\Stripe\Service\BillingPortal;

/**
 * @phpstan-import-type RequestOptionsArray from \StellarWP\AmrLms\Stripe\Util\RequestOptions
 */
/**
 * @psalm-import-type RequestOptionsArray from \StellarWP\AmrLms\Stripe\Util\RequestOptions
 */
class SessionService extends \StellarWP\AmrLms\Stripe\Service\AbstractService
{
    /**
     * Creates a session of the customer portal.
     *
     * @param null|array $params
     * @param null|RequestOptionsArray|\StellarWP\AmrLms\Stripe\Util\RequestOptions $opts
     *
     * @throws \StellarWP\AmrLms\Stripe\Exception\ApiErrorException if the request fails
     *
     * @return \StellarWP\AmrLms\Stripe\BillingPortal\Session
     */
    public function create($params = null, $opts = null)
    {
        return $this->request('post', '/v1/billing_portal/sessions', $params, $opts);
    }
}
