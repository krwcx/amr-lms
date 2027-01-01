<?php
/**
 * AmrLms Admin Import Mapper.
 *
 * @since 4.3.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AmrLms_Admin_Import_Mapper' ) ) {
	/**
	 * Class AmrLms Admin Import Mapper.
	 *
	 * @since 4.3.0
	 */
	class AmrLms_Admin_Import_Mapper {
		/**
		 * File Handler class instance.
		 *
		 * @since 4.3.0
		 *
		 * @var AmrLms_Admin_Import_File_Handler
		 */
		private $file_handler;

		/**
		 * Logger class instance.
		 *
		 * @since 4.3.0
		 * @since 4.5.0   Changed to the `AmrLms_Import_Export_Logger` class.
		 *
		 * @var AmrLms_Import_Export_Logger
		 */
		private $logger;

		/**
		 * Constructor.
		 *
		 * @since 4.3.0
		 * @since 4.5.0   Changed the $logger param to the `AmrLms_Import_Export_Logger` class.
		 *
		 * @param AmrLms_Admin_Import_File_Handler $file_handler File Handler class instance.
		 * @param AmrLms_Import_Export_Logger      $logger       Logger class instance.
		 */
		public function __construct(
			AmrLms_Admin_Import_File_Handler $file_handler,
			AmrLms_Import_Export_Logger $logger
		) {
			$this->file_handler = $file_handler;
			$this->logger       = $logger;
		}

		/**
		 * Maps the importers list.
		 *
		 * @since 4.3.0
		 *
		 * @param array $import_options Import options.
		 * @param int   $user_id        User ID.
		 *
		 * @return AmrLms_Admin_Import[]
		 */
		public function map( array $import_options, int $user_id ): array {
			$default_importer_args = array(
				$import_options['info']['home_url'],
				$this->file_handler,
				$this->logger,
			);

			$with_progress = (
				! empty( $import_options['users'] ) &&
				in_array( 'progress', $import_options['users'], true )
			);

			$importers = array(
				new AmrLms_Admin_Import_Media( ...$default_importer_args ),
			);

			// Post type settings must be imported before everything else because settings there may affect the import process.
			foreach ( $import_options['post_type_settings'] as $post_type ) {
				$importers[] = new AmrLms_Admin_Import_Post_Type_Settings(
					$post_type,
					...$default_importer_args
				);
			}

			// Taxonomies must be imported before posts.
			if ( ! empty( $import_options['post_types'] ) ) {
				$importers[] = new AmrLms_Admin_Import_Taxonomies( ...$default_importer_args );
			}

			// Quizzes must be imported before posts.
			// The reason is we are using the legacy importer for quizzes, and the imported quizzes will be
			// additionally processed in the posts' importer.
			if (
				in_array(
					AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::QUIZ ),
					$import_options['post_types'],
					true
				)
			) {
				$importers[] = new AmrLms_Admin_Import_Proquiz(
					$user_id,
					new WpProQuiz_Helper_Import(),
					...$default_importer_args
				);
			}

			// Import posts.
			foreach ( $import_options['post_types'] as $post_type ) {
				$importers[] = new AmrLms_Admin_Import_Posts(
					$post_type,
					$user_id,
					...$default_importer_args
				);
			}

			// Import users.
			if ( ! empty( $import_options['users'] ) ) {
				$importers[] = new AmrLms_Admin_Import_Users(
					$import_options['info']['db_prefix'],
					$with_progress,
					...$default_importer_args
				);

				// Import quiz statistics and user activity.
				if ( $with_progress ) {
					$importers[] = new AmrLms_Admin_Import_Proquiz_Statistics(
						new WpProQuiz_Model_StatisticRefMapper(),
						...$default_importer_args
					);
					$importers[] = new AmrLms_Admin_Import_User_Activity( ...$default_importer_args );
				}
			}

			// Import pages and settings.
			if ( in_array( 'settings', $import_options['other'], true ) ) {
				$importers[] = new AmrLms_Admin_Import_Pages( $user_id, ...$default_importer_args );
				$importers[] = new AmrLms_Admin_Import_Settings(
					...$default_importer_args
				);
			}

			/**
			 * Filters the list of importers.
			 *
			 * @since 4.3.0
			 *
			 * @param array $importers      Already added importers.
			 * @param array $import_options Import options.
			 *
			 * @return array Importers.
			 */
			$importers = apply_filters( 'amrlms_import_importers', $importers, $import_options );

			return array_values(
				array_filter(
					$importers,
					function( $importer ) {
						return $importer instanceof AmrLms_Admin_Import;
					}
				)
			);
		}
	}
}
