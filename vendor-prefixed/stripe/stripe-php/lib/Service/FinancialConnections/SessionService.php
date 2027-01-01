<?php

// File generated from our OpenAPI spec

namespace StellarWP\AmrLms\Stripe\Service\FinancialConnections;

/**
 * @phpstan-import-type RequestOptionsArray from \StellarWP\AmrLms\Stripe\Util\RequestOptions
 */
/**
 * @psalm-import-type RequestOptionsArray from \StellarWP\AmrLms\Stripe\Util\RequestOptions
 */
class SessionService extends \StellarWP\AmrLms\Stripe\Service\AbstractService
{
    /**
     * To launch the Financial Connections authorization flow, create a
     * <code>Session</code>. The session’s <code>client_secret</code> can be used to
     * launch the flow using Stripe.js.
     *
     * @param null|array $params
     * @param null|RequestOptionsArray|\StellarWP\AmrLms\Stripe\Util\RequestOptions $opts
     *
     * @throws \StellarWP\AmrLms\Stripe\Exception\ApiErrorException if the request fails
     *
     * @return \StellarWP\AmrLms\Stripe\FinancialConnections\Session
     */
    public function create($params = null, $opts = null)
    {
        return $this->request('post', '/v1/financial_connections/sessions', $params, $opts);
    }

    /**
     * Retrieves the details of a Financial Connections <code>Session</code>.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\StellarWP\AmrLms\Stripe\Util\RequestOptions $opts
     *
     * @throws \StellarWP\AmrLms\Stripe\Exception\ApiErrorException if the request fails
     *
     * @return \StellarWP\AmrLms\Stripe\FinancialConnections\Session
     */
    public function retrieve($id, $params = null, $opts = null)
    {
        return $this->request('get', $this->buildPath('/v1/financial_connections/sessions/%s', $id), $params, $opts);
    }
}
