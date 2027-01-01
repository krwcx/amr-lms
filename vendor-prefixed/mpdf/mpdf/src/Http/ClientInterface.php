<?php

namespace StellarWP\AmrLms\Mpdf\Http;

use StellarWP\AmrLms\Psr\Http\Message\RequestInterface;

interface ClientInterface
{

	public function sendRequest(RequestInterface $request);

}
