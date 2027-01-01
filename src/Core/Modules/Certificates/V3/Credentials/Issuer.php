<?php
/**
 * Credential issuer.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\V3\Credentials;

use AmrLms\Core\Models\Certificate;
use AmrLms\Core\Modules\Certificates\Engines\Engine;
use AmrLms\Core\Modules\Certificates\V3\Credentials\DTO\Credential;
use AmrLms\Core\Modules\Certificates\V3\Credentials\DTO\Issuance_Context;
use AmrLms\Core\Modules\Certificates\V3\Snapshots\Snapshot_Exception;
use AmrLms\Core\Modules\Certificates\V3\Snapshots\Store;
use AmrLms\Core\Modules\Certificates\V3\Template\Storage\Template_Exception;
use AmrLms\Core\Modules\Certificates\V3\Tokens\Value_Snapshot;

/**
 * Issues the credential for a learner and the certificate awarded for what they completed, freezing what the certificate said at that moment.
 *
 * @since 5.3.0
 */
final class Issuer {
	/**
	 * Credential repository.
	 *
	 * @since 5.3.0
	 *
	 * @var Repository
	 */
	private Repository $repository;

	/**
	 * Template reader.
	 *
	 * @since 5.3.0
	 *
	 * @var Template_Reader
	 */
	private Template_Reader $template_reader;

	/**
	 * Snapshot store.
	 *
	 * @since 5.3.0
	 *
	 * @var Store
	 */
	private Store $store;

	/**
	 * Captures the token values the credential stores.
	 *
	 * @since 5.3.0
	 *
	 * @var Value_Snapshot
	 */
	private Value_Snapshot $value_snapshot;

	/**
	 * UUID generator.
	 *
	 * @since 5.3.0
	 *
	 * @var Uuid_Generator
	 */
	private Uuid_Generator $uuid_generator;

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
	 * @param Repository      $repository      Credential repository.
	 * @param Template_Reader $template_reader Template reader.
	 * @param Store           $store           Snapshot store.
	 * @param Value_Snapshot  $value_snapshot  Captures the token values the credential stores.
	 * @param Uuid_Generator  $uuid_generator  UUID generator.
	 * @param Logger          $logger          Certificates logger.
	 */
	public function __construct(
		Repository $repository,
		Template_Reader $template_reader,
		Store $store,
		Value_Snapshot $value_snapshot,
		Uuid_Generator $uuid_generator,
		Logger $logger
	) {
		$this->repository      = $repository;
		$this->template_reader = $template_reader;
		$this->store           = $store;
		$this->value_snapshot  = $value_snapshot;
		$this->uuid_generator  = $uuid_generator;
		$this->logger          = $logger;
	}

	/**
	 * Issues the credential for a context and its certificate, or returns the one the learner already holds for that attempt.
	 *
	 * @since 5.3.0
	 *
	 * @param Issuance_Context $context     What the credential is issued from.
	 * @param Certificate      $certificate Certificate awarded for the context's entity.
	 *
	 * @throws Credential_Exception If the credential cannot be stored.
	 * @throws Snapshot_Exception   If the template snapshot cannot be stored.
	 * @throws Template_Exception   If the certificate's template is stored at a schema version this version cannot read.
	 *
	 * @return int The credential's ID.
	 */
	public function issue( Issuance_Context $context, Certificate $certificate ): int {
		$existing = $this->repository->find_for( $context->learner->ID, $context->entity_type, $context->entity->ID, $context->attempt );

		if ( $existing ) {
			$this->logger->info( 'Credential already held for ' . $this->describe( $context ) . '.' );

			return $existing->id;
		}

		$snapshot_id = $this->store->store( $this->template_reader->read( $certificate ) );
		$tokens      = $this->value_snapshot->capture( $context );

		$id = $this->repository->insert(
			new Credential(
				[
					'uuid'        => $this->uuid_generator->generate(),
					'user_id'     => $context->learner->ID,
					'entity_type' => $context->entity_type,
					'entity_id'   => $context->entity->ID,
					'attempt'     => $context->attempt,
					'issued_at'   => time(),
					'tokens'      => $tokens,
					'snapshot_id' => $snapshot_id,
					'engine'      => Engine::V3(),
					'site_url'    => home_url(),
				]
			)
		);

		$this->logger->info( 'Credential issued for ' . $this->describe( $context ) . '.' );

		return $id;
	}

	/**
	 * Describes who and what a credential is for, without any token value.
	 *
	 * @since 5.3.0
	 *
	 * @param Issuance_Context $context What the credential is issued from.
	 *
	 * @return string
	 */
	private function describe( Issuance_Context $context ): string {
		$description = sprintf( 'user %d and %s %d', $context->learner->ID, $context->entity_type->getValue(), $context->entity->ID );

		if ( $context->entity_type->equals( Entity_Type::QUIZ() ) ) {
			$description .= sprintf( ', attempt %d', $context->attempt );
		}

		return $description;
	}
}
