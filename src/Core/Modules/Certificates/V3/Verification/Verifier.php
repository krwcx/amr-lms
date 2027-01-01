<?php
/**
 * Credential verifier.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\V3\Verification;

use AmrLms\Core\Modules\Certificates\V3\Credentials\Checksum_Calculator;
use AmrLms\Core\Modules\Certificates\V3\Credentials\Credential_Exception;
use AmrLms\Core\Modules\Certificates\V3\Credentials\Credential_Unavailable_Exception;
use AmrLms\Core\Modules\Certificates\V3\Credentials\Logger;
use AmrLms\Core\Modules\Certificates\V3\Credentials\Repository;
use Exception;

/**
 * Checks the credential behind a verification link against its stored checksum.
 *
 * It reads the credential on every call and keeps no outcome, since a kept outcome would survive the change it should catch. A site whose stored license state is not active gets the unavailable state, without a read.
 *
 * Each way of not verifying a credential writes one line to the Certificates log, with a code that names its cause.
 *
 * @since 5.3.0
 */
final class Verifier {
	/**
	 * Most characters of a requested value written to the log, which is the length of a UUID.
	 *
	 * @since 5.3.0
	 */
	private const LOG_VALUE_LENGTH = 36;

	/**
	 * Credential repository.
	 *
	 * @since 5.3.0
	 *
	 * @var Repository
	 */
	private Repository $repository;

	/**
	 * Credential checksum calculator.
	 *
	 * @since 5.3.0
	 *
	 * @var Checksum_Calculator
	 */
	private Checksum_Calculator $checksum_calculator;

	/**
	 * Certificates logger.
	 *
	 * @since 5.3.0
	 *
	 * @var Logger
	 */
	private Logger $logger;

	/**
	 * Constructor.
	 *
	 * @since 5.3.0
	 *
	 * @param Repository          $repository          Credential repository.
	 * @param Checksum_Calculator $checksum_calculator Credential checksum calculator.
	 * @param Logger              $logger              Certificates logger.
	 */
	public function __construct( Repository $repository, Checksum_Calculator $checksum_calculator, Logger $logger ) {
		$this->repository          = $repository;
		$this->checksum_calculator = $checksum_calculator;
		$this->logger              = $logger;
	}

	/**
	 * Returns the state the verification page shows for a requested UUID.
	 *
	 * @since 5.3.0
	 *
	 * @param string $uuid Requested value, as given.
	 *
	 * @return State
	 */
	public function verify( string $uuid ): State {

		$credential = null;

		try {
			$credential = $this->repository->find_by_uuid( $uuid );

			if ( $credential === null ) {
				$this->logger->info(
					sprintf( 'No credential matches the requested %s.', $this->log_value( $uuid ) ),
					Log_Code::CREDENTIAL_NOT_FOUND()->getValue()
				);

				return State::INVALID();
			}

			// The stored row, since decoding normalizes some of its values.
			$checksum = $this->checksum_calculator->calculate( $credential->stored_row );
		} catch ( Credential_Unavailable_Exception $e ) {
			$previous = $e->getPrevious();

			$this->logger->error(
				sprintf(
					'Credential %s could not be checked. %s%s',
					$credential !== null ? $credential->uuid : $this->log_value( $uuid ),
					$e->getMessage(),
					$previous instanceof Exception ? ' ' . $previous->getMessage() : ''
				),
				Log_Code::CHECK_FAILED()->getValue()
			);

			return State::UNAVAILABLE();
		} catch ( Credential_Exception $e ) {
			$this->logger->error(
				sprintf(
					'Credential %s has stored values that could not be read. %s',
					$credential !== null ? $credential->uuid : $this->log_value( $uuid ),
					$e->getMessage()
				),
				Log_Code::RECORD_UNREADABLE()->getValue()
			);

			return State::INVALID();
		}

		if ( ! hash_equals( $credential->checksum, $checksum ) ) {
			$this->logger->info(
				sprintf( 'Credential %s does not match its stored checksum.', $credential->uuid ),
				Log_Code::CHECKSUM_MISMATCH()->getValue()
			);

			return State::INVALID();
		}

		return State::VERIFIED();
	}

	/**
	 * Returns a requested value cut to the length of a UUID, since it is public input and a long one would fill the log.
	 *
	 * @since 5.3.0
	 *
	 * @param string $value Requested value, as given.
	 *
	 * @return string
	 */
	private function log_value( string $value ): string {
		return substr( $value, 0, self::LOG_VALUE_LENGTH );
	}
}
