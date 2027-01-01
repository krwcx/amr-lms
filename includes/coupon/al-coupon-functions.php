<?php
/**
 * Coupon functions
 *
 * @since 4.1.0
 *
 * @package AmrLms\Coupons
 */

use AmrLms\Core\Models\Product;
use AmrLms\Core\Models\Transaction;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const AMRLMS_COUPON_META_KEY_CODE                = 'code';
const AMRLMS_COUPON_META_KEY_TYPE                = 'type';
const AMRLMS_COUPON_META_KEY_AMOUNT              = 'amount';
const AMRLMS_COUPON_META_KEY_REDEMPTIONS         = 'redemptions';
const AMRLMS_COUPON_META_KEY_START_DATE          = 'start_date';
const AMRLMS_COUPON_META_KEY_END_DATE            = 'end_date';
const AMRLMS_COUPON_META_KEY_PREFIX_APPLY_TO_ALL = 'apply_to_all_';

const AMRLMS_TRANSACTION_COUPON_META_KEY = 'coupon';

const AMRLMS_COUPON_TYPE_FLAT       = 'flat';
const AMRLMS_COUPON_TYPE_PERCENTAGE = 'percentage';

const AMRLMS_COUPON_ASSOCIATED_FIELDS = array( 'courses', 'groups' );

/**
 * Checks if a coupon is valid.
 *
 * @since 4.1.0
 *
 * @param string $coupon_code Coupon code.
 * @param int    $post_id     Course/Group ID.
 *
 * @return array{is_valid: bool, error: string}
 */
function amrlms_check_coupon_is_valid( string $coupon_code, int $post_id ): array {
	$errors = array(
		'invalid'     => __( 'Coupon is invalid.', 'amrlms' ),
		'expired'     => __( 'Coupon has expired.', 'amrlms' ),
		'usage_limit' => __( 'Coupon max redemption limit reached.', 'amrlms' ),
	);

	$course_post_type = AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::COURSE );
	$group_post_type  = AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::GROUP );

	/**
	 * Override the coupon check and return with the expected response array.
	 *
	 * @since 4.20.2
	 *
	 * @return null|array{
	 *     is_valid: bool,
	 *     error: string
	 * }
	 */
	$response = apply_filters( 'amrlms_coupon_check_is_valid', null, $coupon_code, $post_id, $errors );
	if ( $response !== null ) {
		return $response;
	}

	// Check if params are empty.

	if ( empty( $coupon_code ) || empty( $post_id ) ) {
		return array(
			'is_valid' => false,
			'error'    => $errors['invalid'],
		);
	}

	// Check if post type is valid.

	$post_type = get_post_type( $post_id );

	$valid_post_types = array( $course_post_type, $group_post_type );

	if ( ! in_array( $post_type, $valid_post_types, true ) ) {
		return array(
			'is_valid' => false,
			'error'    => $errors['invalid'],
		);
	}

	// Check if a coupon exists.

	$coupon = amrlms_get_coupon_by_code( $coupon_code );

	if ( is_null( $coupon ) ) {
		return array(
			'is_valid' => false,
			'error'    => $errors['invalid'],
		);
	}

	$coupon_settings = amrlms_get_setting( $coupon );

	// Check if the passed course/group is allowed.

	$post_type_fieal_key_hash = array(
		$course_post_type => 'courses',
		$group_post_type  => 'groups',
	);

	$post_type_fieal_key = $post_type_fieal_key_hash[ $post_type ];

	if ( 'on' !== $coupon_settings[ AMRLMS_COUPON_META_KEY_PREFIX_APPLY_TO_ALL . $post_type_fieal_key ] ) {
		$valid_post_ids = $coupon_settings[ $post_type_fieal_key ];

		if ( empty( $valid_post_ids ) || ! in_array( $post_id, $valid_post_ids, true ) ) {
			return array(
				'is_valid' => false,
				'error'    => $errors['invalid'],
			);
		}
	}

	// Check redemptions limit if needed.

	if (
		$coupon_settings['max_redemptions'] > 0 &&
		$coupon_settings[ AMRLMS_COUPON_META_KEY_REDEMPTIONS ] >= $coupon_settings['max_redemptions']
	) {
		return array(
			'is_valid' => false,
			'error'    => $errors['usage_limit'],
		);
	}

	// Check dates if needed.

	$current_time = time();
	$start_date   = (int) $coupon_settings[ AMRLMS_COUPON_META_KEY_START_DATE ];
	$end_date     = (int) $coupon_settings[ AMRLMS_COUPON_META_KEY_END_DATE ];

	if ( $start_date > 0 && $current_time < $start_date ) {
		return array(
			'is_valid' => false,
			'error'    => $errors['invalid'],
		);
	}

	if ( $end_date > 0 && $current_time >= $end_date ) {
		return array(
			'is_valid' => false,
			'error'    => $errors['expired'],
		);
	}

	return array(
		'is_valid' => true,
		'error'    => '',
	);
}

/**
 * Returns a new price.
 *
 * @since 4.1.0
 *
 * @param int   $coupon_id Coupon ID.
 * @param float $price     Price.
 *
 * @return float
 */
function amrlms_calculate_coupon_discounted_price( int $coupon_id, float $price ): float {
	$coupon = get_post( $coupon_id );

	/**
	 * Filters the calculated price for when a coupon would be applied.
	 *
	 * @since 4.20.2
	 *
	 * @param null|float   $new_price The new price if we are overriding.
	 * @param null|WP_Post $coupon    The coupon WP_Post object if one is found.
	 * @param float        $price     The price to be discounted by the coupon.
	 *
	 * @return float|null
	 */
	$new_price = apply_filters( 'amrlms_coupon_discounted_price', null, $coupon, $price );
	if ( $new_price !== null ) {
		return $new_price;
	}

	if ( is_null( $coupon ) ) {
		return $price;
	}

	$coupon_settings = amrlms_get_setting( $coupon );

	if ( empty( $coupon_settings ) ) {
		return $price;
	}

	$coupon_type = $coupon_settings[ AMRLMS_COUPON_META_KEY_TYPE ];
	$amount      = (float) $coupon_settings[ AMRLMS_COUPON_META_KEY_AMOUNT ];

	if ( AMRLMS_COUPON_TYPE_PERCENTAGE === $coupon_type ) {
		$price = $price - ( $price / 100 * $amount );
	} elseif ( AMRLMS_COUPON_TYPE_FLAT === $coupon_type ) {
		$price = $price - $amount;
	}

	if ( amrlms_is_zero_decimal_currency( amrlms_get_currency_code() ) ) {
		$price = ceil( $price );
	}

	if ( $price < 0 ) {
		$price = 0;
	}

	return round( $price, 2 );
}

/**
 * Finds a coupon post by a coupon code.
 *
 * @since 4.1.0
 *
 * @param string $coupon_code Coupon Code.
 *
 * @return WP_Post|null
 */
function amrlms_get_coupon_by_code( string $coupon_code ): ?WP_Post {
	if ( empty( $coupon_code ) ) {
		return null;
	}

	$query_args = array(
		'post_type'      => AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::COUPON ),
		'posts_per_page' => - 1,
		'post_status'    => 'publish',
		// phpcs:ignore
		'meta_query'     => array(
			array(
				'key'     => AMRLMS_COUPON_META_KEY_CODE,
				'value'   => $coupon_code,
				'compare' => '=',
			),
		),
	);

	$query = new WP_Query( $query_args );

	$post = empty( $query->posts ) ? null : $query->posts[0];

	/**
	 * Filter or override a WP_Post for a particular coupon code.
	 *
	 * @since 4.20.2
	 *
	 * @param null|WP_Post $post        The parameter to override the coupon fetching by coupon code.
	 * @param string       $coupon_code The coupon string.
	 *
	 * @return WP_Post|null
	 */
	return apply_filters( 'amrlms_coupon_get_by_code', $post, $coupon_code ); // @phpstan-ignore-line
}

/**
 * Checks if active coupons exist.
 *
 * @since 4.1.0
 * @since 5.3.2 Treats a missing published count, such as when the coupon post type is not registered, as no coupons.
 *
 * @return bool
 */
function amrlms_active_coupons_exist(): bool {
	/**
	 * Override whether there is a valid coupon that exists.
	 *
	 * @since 4.20.2
	 *
	 * @param null|bool $coupons_exist Flag whether a valid coupon exists.
	 */
	$coupons_exist = apply_filters( 'amrlms_coupon_exists_and_is_active', null );
	if ( $coupons_exist !== null ) {
		return $coupons_exist;
	}

	$coupon_post_type = AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::COUPON );

	$coupon_counts = wp_count_posts( strval( $coupon_post_type ) );

	if ( 0 === ( $coupon_counts->publish ?? 0 ) ) {
		return false;
	}

	$current_time = time();

	$meta_query_groups = array(
		array(
			'relation' => 'AND',
			array(
				'key'     => AMRLMS_COUPON_META_KEY_START_DATE,
				'compare' => '<=',
				'value'   => $current_time,
				'type'    => 'NUMERIC',
			),
			array(
				'key'     => AMRLMS_COUPON_META_KEY_END_DATE,
				'compare' => '>',
				'value'   => $current_time,
				'type'    => 'NUMERIC',
			),
		),
		array(
			'relation' => 'AND',
			array(
				'key'     => AMRLMS_COUPON_META_KEY_START_DATE,
				'compare' => '<=',
				'value'   => $current_time,
				'type'    => 'NUMERIC',
			),
			array(
				'key'     => AMRLMS_COUPON_META_KEY_END_DATE,
				'compare' => '=',
				'value'   => 0,
				'type'    => 'NUMERIC',
			),
		),
	);

	foreach ( $meta_query_groups as $meta_query ) {
		$query_args = array(
			'post_type'      => $coupon_post_type,
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'fields'         => 'ids',
			'meta_query'     => $meta_query,
		);

		$query = new WP_Query( $query_args );

		if ( $query->post_count > 0 ) {
			return true;
		}
	}

	return false;
}

/**
 * Increments redemptions meta of a coupon.
 *
 * @since 4.1.0
 *
 * @param int $coupon_id Coupon Post ID.
 * @param int $post_id   Course/Group ID.
 * @param int $user_id   User ID.
 *
 * @return void
 */
function amrlms_increment_coupon_redemptions( int $coupon_id, int $post_id, int $user_id ): void {
	amrlms_detach_coupon( $post_id, $user_id );

	if ( is_null( get_post( $coupon_id ) ) ) {
		return;
	}

	$redemptions = (int) amrlms_get_setting(
		$coupon_id,
		AMRLMS_COUPON_META_KEY_REDEMPTIONS
	);

	/**
	 * Fires before coupon redemptions are incremented.
	 *
	 * @since 4.20.2
	 *
	 * @param int $coupon_id The coupon post ID.
	 * @param int $post_id   The course post ID.
	 * @param int $user_id   The user ID.
	 */
	do_action( 'amrlms_coupon_before_redemption', $coupon_id, $post_id, $user_id );

	amrlms_update_setting(
		$coupon_id,
		AMRLMS_COUPON_META_KEY_REDEMPTIONS,
		$redemptions + 1
	);

	/**
	 * Fires after coupon redemptions are incremented.
	 *
	 * @since 4.20.2
	 *
	 * @param int $coupon_id The coupon post ID.
	 * @param int $post_id   The course post ID.
	 * @param int $user_id   The user ID.
	 */
	do_action( 'amrlms_coupon_after_redemption', $coupon_id, $post_id, $user_id );
}

/**
 * Attaches a coupon to a course/group.
 *
 * @since 4.1.0
 *
 * @param int   $post_id          Course/Group ID.
 * @param int   $coupon_id        Coupon Post ID.
 * @param float $price            Full price.
 * @param float $discounted_price Price by a coupon.
 *
 * @return void
 */
function amrlms_attach_coupon( int $post_id, int $coupon_id, float $price, float $discounted_price ): void {
	if ( ! is_user_logged_in() ) {
		return;
	}

	$coupon_settings = amrlms_get_setting( $coupon_id );

	try {
		$coupon_dto = AmrLms_Coupon_DTO::create(
			array(
				'currency'                       => amrlms_get_currency_code(),
				'price'                          => $price,
				'discount'                       => $price - $discounted_price,
				'discounted_price'               => $discounted_price,
				'coupon_id'                      => $coupon_id,
				AMRLMS_COUPON_META_KEY_CODE   => $coupon_settings[ AMRLMS_COUPON_META_KEY_CODE ],
				AMRLMS_COUPON_META_KEY_TYPE   => $coupon_settings[ AMRLMS_COUPON_META_KEY_TYPE ],
				AMRLMS_COUPON_META_KEY_AMOUNT => $coupon_settings[ AMRLMS_COUPON_META_KEY_AMOUNT ],
			)
		);
	} catch ( AmrLms_DTO_Validation_Exception $e ) {
		return;
	}

	/**
	 * Filters the AmrLms_Coupon_DTO when a coupon is being applied.
	 *
	 * @since 4.20.2
	 *
	 * @param AmrLms_Coupon_DTO  $coupon_dto The computed price with discounts applied.
	 * @param int                   $post_id    Product post ID.
	 * @param int|null              $coupon_id  The coupon post ID.
	 *
	 * @return AmrLms_Coupon_DTO
	 */
	$coupon_dto = apply_filters( 'amrlms_coupon_to_attach', $coupon_dto, $post_id, $coupon_id );

	set_transient(
		amrlms_map_coupon_transient_key( $post_id, get_current_user_id() ),
		$coupon_dto->to_array(),
		DAY_IN_SECONDS
	);

	/**
	 * Fires after a coupon is attached to a product.
	 *
	 * @since 4.20.1
	 *
	 * @param int                  $product_id Product ID.
	 * @param int                  $coupon_id  Coupon ID.
	 * @param int                  $user_id    User ID.
	 * @param AmrLms_Coupon_DTO $coupon_dto Coupon DTO.
	 *
	 * @return void
	 */
	do_action( 'amrlms_coupon_attached', $post_id, $coupon_id, get_current_user_id(), $coupon_dto );
}

/**
 * Detaches a coupon from a course/group.
 *
 * @since 4.1.0
 *
 * @param int $post_id Course/Group ID.
 * @param int $user_id User ID.
 *
 * @return void
 */
function amrlms_detach_coupon( int $post_id, int $user_id ): void {
	delete_transient(
		amrlms_map_coupon_transient_key( $post_id, $user_id )
	);

	/**
	 * Fires after a coupon is detached from a product.
	 *
	 * @since 4.20.1
	 *
	 * @param int $product_id Product ID.
	 * @param int $user_id    User ID.
	 *
	 * @return void
	 */
	do_action( 'amrlms_coupon_detached', $post_id, $user_id );
}

/**
 * Get an attached coupon data of a course/group.
 *
 * @since 4.1.0
 *
 * @param int $post_id Course/Group ID.
 * @param int $user_id User ID.
 *
 * @return AmrLms_Coupon_DTO|null
 */
function amrlms_get_attached_coupon_data( int $post_id, int $user_id ): ?AmrLms_Coupon_DTO {
	$attached_coupon_data = get_transient(
		amrlms_map_coupon_transient_key( $post_id, $user_id )
	);

	if ( false === $attached_coupon_data ) {
		return null;
	}

	try {
		/**
		 * Filters the AmrLms_Coupon_DTO for the coupon attached by the user.
		 *
		 * @since 4.20.2
		 *
		 * @param AmrLms_Coupon_DTO $coupon_dto The DTO of the coupon being fetched.
		 * @param int                  $post_id    Product post ID.
		 * @param int                  $user_id    The user ID associated with the coupon.
		 *
		 * @return AmrLms_Coupon_DTO
		 */
		return apply_filters( 'amrlms_coupon_attached_data', AmrLms_Coupon_DTO::create( (array) $attached_coupon_data ), $post_id, $user_id );
	} catch ( AmrLms_DTO_Validation_Exception $e ) {
		return null;
	}
}

/**
 * Check if a course/group has an attached coupon.
 *
 * @since 4.1.0
 *
 * @param int $post_id Course/Group ID.
 * @param int $user_id User ID.
 *
 * @return bool
 */
function amrlms_post_has_attached_coupon( int $post_id, int $user_id ): bool {
	$attached_coupon_data = get_transient(
		amrlms_map_coupon_transient_key( $post_id, $user_id )
	);

	/**
	 * Filters whether the post has an attached coupon for the user.
	 *
	 * @since 4.20.2
	 *
	 * @param bool $has_coupon Whether the post has an attached coupon.
	 * @param int  $post_id    Product post ID.
	 * @param int  $user_id    The user ID we are checking for a coupon.
	 *
	 * @return bool
	 */
	return apply_filters( 'amrlms_coupon_is_attached_to_product', false !== $attached_coupon_data, $post_id, $user_id );
}

/**
 * Maps a coupon transient key.
 *
 * @since 4.1.0
 *
 * @param int $post_id Post ID.
 * @param int $user_id User ID.
 *
 * @return string
 */
function amrlms_map_coupon_transient_key( int $post_id, int $user_id ): string {
	return "al_coupon_for_post_{$post_id}_by_user_{$user_id}";
}

/**
 * Syncs associated metas of a coupon.
 *
 * @since 4.1.0
 *
 * @param int    $post_id Coupon Post ID.
 * @param string $field   Field Name (courses|groups).
 * @param array  $ids     IDs.
 *
 * @return void
 */
function amrlms_sync_coupon_associated_metas( int $post_id, string $field, array $ids ): void {
	if ( ! in_array( $field, AMRLMS_COUPON_ASSOCIATED_FIELDS, true ) ) {
		return;
	}

	$meta_prefix = "{$field}_";

	/**
	 * Existing associated IDs.
	 *
	 * @var array<string> $existing_ids
	 */
	$existing_ids = (array) amrlms_get_setting( $post_id, $field );

	// Delete associated metas that we no longer need.
	if ( ! empty( $existing_ids ) ) {
		foreach ( array_diff( $existing_ids, $ids ) as $id ) {
			delete_post_meta( $post_id, "{$meta_prefix}{$id}" );
		}
	}

	// Add associated metas we need.
	foreach ( $ids as $id ) {
		update_post_meta( $post_id, "{$meta_prefix}{$id}", $id );
	}
}

/**
 * Handles a coupon applying action made via AJAX request on AMR LMS Register page.
 *
 * @since 4.1.0
 *
 * @return void
 */
function amrlms_apply_coupon(): void {
	if (
		empty( $_POST['nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'amrlms-coupon-nonce' ) ||
		empty( $_POST['post_id'] ) ||
		! is_user_logged_in() ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid request.', 'amrlms' ),
			)
		);
	}

	if ( empty( $_POST['coupon_code'] ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Please enter the coupon code.', 'amrlms' ),
			)
		);
	}

	$product = Product::find( (int) $_POST['post_id'] );

	if ( ! $product ) {
		wp_send_json_error(
			array(
				'message' => __( 'Product not found.', 'amrlms' ),
			)
		);
	}

	// Check if the coupon code is valid.

	$coupon_code = sanitize_text_field( wp_unslash( $_POST['coupon_code'] ) );

	$coupon_validation_result = amrlms_check_coupon_is_valid( $coupon_code, $product->get_id() );

	if ( ! $coupon_validation_result['is_valid'] ) {
		wp_send_json_error(
			array(
				'message' => $coupon_validation_result['error'],
			)
		);
	}

	// Check if we are processing the "subscribe" pricing.

	if ( $product->is_price_type_subscribe() ) {
		wp_send_json_error(
			array(
				'message' => __( 'Subscriptions are not supported for now.', 'amrlms' ),
			)
		);
	}

	// Process an action.

	try {
		$product_pricing = $product->get_pricing();
	} catch ( AmrLms_DTO_Validation_Exception $e ) {
		wp_send_json_error(
			array(
				'message' => __( 'Something went wrong.', 'amrlms' ),
			)
		);
	}

	$coupon           = amrlms_get_coupon_by_code( $coupon_code );
	$discounted_price = amrlms_calculate_coupon_discounted_price( $coupon->ID, $product_pricing->price );
	$discount         = ( $product_pricing->price - $discounted_price ) * -1;

	$price = $discounted_price;
	if ( ! amrlms_is_zero_decimal_currency( amrlms_get_currency_code() ) ) {
		$price = intval( $price * 100 );
	}

	amrlms_attach_coupon( $product->get_id(), $coupon->ID, $product_pricing->price, $discounted_price );

	wp_send_json_success(
		array(
			'coupon_code' => $coupon_code,
			'discount'    => esc_html(
				amrlms_get_price_formatted( $discount )
			),
			'total'       => array(
				'value'        => $discounted_price,
				'stripe_value' => $price,
				'formatted'    => esc_html(
					amrlms_get_price_formatted( $discounted_price )
				),
			),
			'message'     => __( 'Coupon applied.', 'amrlms' ),
		)
	);
}

/**
 * Handles a coupon removing action made via AJAX request on AMR LMS Register page.
 *
 * @since 4.1.0
 *
 * @return void
 */
function amrlms_remove_coupon(): void {
	if (
		empty( $_POST['nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'amrlms-coupon-nonce' ) ||
		empty( $_POST['post_id'] ) ||
		! is_user_logged_in() ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid request.', 'amrlms' ),
			)
		);
	}

	// Check if we are processing a course/group.

	$product = Product::find( (int) $_POST['post_id'] );

	if ( ! $product ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid product.', 'amrlms' ),
			)
		);
	}

	// Detach the coupon.

	amrlms_detach_coupon( $product->get_id(), get_current_user_id() );

	// Calculate the price.

	try {
		$product_pricing = $product->get_pricing();
	} catch ( AmrLms_DTO_Validation_Exception $e ) {
		wp_send_json_error(
			array(
				'message' => __( 'Something went wrong.', 'amrlms' ),
			)
		);
	}

	wp_send_json_success(
		array(
			'total'   => array(
				'value'        => number_format( $product_pricing->price, 2, '.', '' ),
				'stripe_value' => amrlms_is_zero_decimal_currency( $product_pricing->currency )
					? $product_pricing->price
					: intval( $product_pricing->price * 100 ),
				'formatted'    => esc_html(
					amrlms_get_price_formatted( $product_pricing->price )
				),
			),
			'message' => __( 'Coupon removed.', 'amrlms' ),
		)
	);
}

/**
 * Increments coupon's redemptions and saves a coupon to transaction's meta.
 *
 * @since 4.1.0
 *
 * @param int $transaction_id Transaction ID.
 *
 * @return void
 */
function amrlms_process_coupon_after_transaction( int $transaction_id ): void {
	$transaction = Transaction::find( $transaction_id );

	if ( ! $transaction ) {
		return;
	}

	$product = $transaction->get_product();
	$user    = $transaction->get_user();

	if ( ! $product || 0 === $user->ID ) {
		return;
	}

	if ( ! amrlms_post_has_attached_coupon( $product->get_id(), $user->ID ) ) {
		return;
	}

	$coupon_data = amrlms_get_attached_coupon_data( $product->get_id(), $user->ID );

	if ( ! $coupon_data ) {
		return;
	}

	try {
		update_post_meta(
			$transaction_id,
			AMRLMS_TRANSACTION_COUPON_META_KEY,
			AmrLms_Transaction_Coupon_DTO::create( $coupon_data->to_array() )->to_array()
		);

		update_post_meta(
			$transaction_id,
			Transaction::$meta_key_pricing_info,
			AmrLms_Pricing_DTO::create( $coupon_data->to_array() )->to_array()
		);
	} catch ( AmrLms_DTO_Validation_Exception $e ) {
		return;
	}

	// Maybe we'll need to filter transactions by a coupon code.
	update_post_meta(
		$transaction_id,
		AMRLMS_TRANSACTION_COUPON_META_KEY . '_code',
		$coupon_data->code
	);

	amrlms_increment_coupon_redemptions( $coupon_data->coupon_id, $product->get_id(), $user->ID );
}

/**
 * Modifies course/group price if a coupon is attached.
 *
 * @since 4.1.0
 *
 * @param float    $price   Course/Group Price.
 * @param int      $post_id Course/Group ID.
 * @param int|null $user_id User ID.
 *
 * @return float
 */
function amrlms_get_price_by_coupon( float $price, int $post_id, ?int $user_id ): float {
	if ( is_null( $user_id ) || 0 === $user_id ) {
		return $price;
	}

	if ( ! amrlms_post_has_attached_coupon( $post_id, $user_id ) ) {
		return $price;
	}

	$attached_coupon_data = amrlms_get_attached_coupon_data( $post_id, $user_id );

	if ( ! $attached_coupon_data ) {
		return $price;
	}

	return $attached_coupon_data->discounted_price;
}

/**
 * Enrolls a user if the price by coupon is 0.
 *
 * @since 4.1.0
 *
 * @return void
 */
function amrlms_enroll_with_zero_price(): void {
	if (
		empty( $_POST['nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'amrlms-coupon-nonce' ) ||
		empty( (int) $_POST['post_id'] ) ||
		! is_user_logged_in()
	) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid request.', 'amrlms' ),
			)
		);
	}

	// Check if we are processing a course/group.

	$product = Product::find( (int) $_POST['post_id'] );

	if ( ! $product ) {
		wp_send_json_error(
			array(
				'message' => __( 'Product not found.', 'amrlms' ),
			)
		);
	}

	if ( ! $product->can_be_purchased() ) {
		wp_send_json_error(
			array(
				'message' => __( 'Product can not be purchased.', 'amrlms' ),
			)
		);
	}

	// Check if the price by coupon is 0.

	try {
		$product_pricing = $product->get_pricing();
	} catch ( AmrLms_DTO_Validation_Exception $e ) {
		wp_send_json_error(
			array(
				'message' => __( 'Something went wrong.', 'amrlms' ),
			)
		);
	}

	$user  = wp_get_current_user();
	$price = amrlms_get_price_by_coupon( $product_pricing->price, $product->get_id(), $user->ID );

	if ( $price > 0 ) {
		wp_send_json_error(
			array(
				'message' => __( 'You have to pay for access.', 'amrlms' ),
			)
		);
	}

	// Attach a coupon.

	$coupon_data = amrlms_get_attached_coupon_data( $product->get_id(), $user->ID );

	if ( empty( $coupon_data ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Something went wrong.', 'amrlms' ),
			)
		);
	}

	amrlms_attach_coupon( $product->get_id(), $coupon_data->coupon_id, $product_pricing->price, 0 );

	// Create a transaction.

	$transaction_id = amrlms_transaction_create(
		array(
			Transaction::$meta_key_is_free => true,
		),
		$product->get_post(),
		$user
	);

	$transaction = Transaction::find( $transaction_id );

	if ( ! $transaction ) {
		wp_send_json_error(
			array(
				'message' => __( 'Something went wrong.', 'amrlms' ),
			)
		);
	}

	// Enroll.

	$product->enroll( $user );

	/**
	 * Fires when a user was enrolled to a product when the price was calculated to zero.
	 *
	 * @since 4.20.2
	 *
	 * @param Product     $product  Product model.
	 * @param WP_User     $user     The WP_User being enrolled.
	 *
	 * @return void
	 */
	do_action( 'amrlms_coupon_user_enrolled_with_zero_price', $product, $user );

	// Redirect.

	wp_send_json_success(
		array(
			'redirect_url' => get_permalink( $product->get_id() ),
		)
	);
}

if ( ! function_exists( 'amrlms_coupons_init' ) ) {
	/**
	 * Add filters and actions for the coupon functionality.
	 *
	 * @since 4.5.0
	 *
	 * @return void
	 */
	function amrlms_coupons_init() {
		add_action( 'wp_ajax_amrlms_apply_coupon', 'amrlms_apply_coupon' );
		add_action( 'wp_ajax_amrlms_remove_coupon', 'amrlms_remove_coupon' );
		add_action( 'wp_ajax_amrlms_enroll_with_zero_price', 'amrlms_enroll_with_zero_price' );
		add_action( 'amrlms_transaction_created', 'amrlms_process_coupon_after_transaction' );
		add_filter( 'amrlms_get_price_by_coupon', 'amrlms_get_price_by_coupon', 10, 3 );
	}
}
