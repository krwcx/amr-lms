<?php

// File generated from our OpenAPI spec

namespace StellarWP\AmrLms\Stripe\Service\Issuing;

/**
 * @phpstan-import-type RequestOptionsArray from \StellarWP\AmrLms\Stripe\Util\RequestOptions
 */
/**
 * @psalm-import-type RequestOptionsArray from \StellarWP\AmrLms\Stripe\Util\RequestOptions
 */
class PersonalizationDesignService extends \StellarWP\AmrLms\Stripe\Service\AbstractService
{
    /**
     * Returns a list of personalization design objects. The objects are sorted in
     * descending order by creation date, with the most recently created object
     * appearing first.
     *
     * @param null|array $params
     * @param null|RequestOptionsArray|\StellarWP\AmrLms\Stripe\Util\RequestOptions $opts
     *
     * @throws \StellarWP\AmrLms\Stripe\Exception\ApiErrorException if the request fails
     *
     * @return \StellarWP\AmrLms\Stripe\Collection<\StellarWP\AmrLms\Stripe\Issuing\PersonalizationDesign>
     */
    public function all($params = null, $opts = null)
    {
        return $this->requestCollection('get', '/v1/issuing/personalization_designs', $params, $opts);
    }

    /**
     * Creates a personalization design object.
     *
     * @param null|array $params
     * @param null|RequestOptionsArray|\StellarWP\AmrLms\Stripe\Util\RequestOptions $opts
     *
     * @throws \StellarWP\AmrLms\Stripe\Exception\ApiErrorException if the request fails
     *
     * @return \StellarWP\AmrLms\Stripe\Issuing\PersonalizationDesign
     */
    public function create($params = null, $opts = null)
    {
        return $this->request('post', '/v1/issuing/personalization_designs', $params, $opts);
    }

    /**
     * Retrieves a personalization design object.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\StellarWP\AmrLms\Stripe\Util\RequestOptions $opts
     *
     * @throws \StellarWP\AmrLms\Stripe\Exception\ApiErrorException if the request fails
     *
     * @return \StellarWP\AmrLms\Stripe\Issuing\PersonalizationDesign
     */
    public function retrieve($id, $params = null, $opts = null)
    {
        return $this->request('get', $this->buildPath('/v1/issuing/personalization_designs/%s', $id), $params, $opts);
    }

    /**
     * Updates a card personalization object.
     *
     * @param string $id
     * @param null|array $params
     * @param null|RequestOptionsArray|\StellarWP\AmrLms\Stripe\Util\RequestOptions $opts
     *
     * @throws \StellarWP\AmrLms\Stripe\Exception\ApiErrorException if the request fails
     *
     * @return \StellarWP\AmrLms\Stripe\Issuing\PersonalizationDesign
     */
    public function update($id, $params = null, $opts = null)
    {
        return $this->request('post', $this->buildPath('/v1/issuing/personalization_designs/%s', $id), $params, $opts);
    }
}
