<?php

namespace StellarWP\AmrLms\Mpdf\PsrLogAwareTrait;

use StellarWP\AmrLms\Psr\Log\LoggerInterface;

trait PsrLogAwareTrait 
{

	/**
	 * @var \StellarWP\AmrLms\Psr\Log\LoggerInterface
	 */
	protected $logger;

	public function setLogger(LoggerInterface $logger)
	{
		$this->logger = $logger;
	}
	
}
