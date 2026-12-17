<?php
/**
 * WooCommerce Tags API class for managing WooCommerce product tags via REST API
 *
 * @package SG_AI_Studio
 */

namespace SG_AI_Studio\Rest;

use WP_REST_Response;
use WP_REST_Request;
use WP_Term;
use SG_AI_Studio\Activity_Log\Activity_Log_Helper;

/**
 * Handles REST API endpoints for WooCommerce product tag operations.
 *
 * Only DELETE is exposed here. Creating, editing and assigning product tags already
 * works through the generic Terms and Products endpoints, while Terms deliberately
 * rejects DELETE for every taxonomy.
 */
class WooCommerce_Tags extends Rest_Controller_Base {
	/**
	 * REST API base
	 *
	 * @var string
	 */
	private $base = '/products/tags';

	/**
	 * Register REST API routes
	 *
	 * @return void
	 */
	public function register_rest_routes() {
		register_rest_route(
			$this->namespace,
			'/' . $this->base . '/(?P<id>[\d]+)',
			array(
				array(
					'methods'             => 'DELETE',
					'callback'            => array( $this, 'delete_tag' ),
					'permission_callback' => array( $this, 'delete_tag_permissions_check' ),
					'args'                => array(
						'id' => array(
							'description' => 'Unique identifier for the WooCommerce product tag.',
							'type'        => 'integer',
							'required'    => true,
						),
					),
					'description'         => 'Permanently deletes a specific WooCommerce product tag and unassigns it from its products.',
				),
				'schema' => array( $this, 'get_tag_schema' ),
			)
		);
	}

	/**
	 * Check if a user has permission to delete a WooCommerce product tag
	 *
	 * @param WP_REST_Request $request Full details about the request.
	 * @return bool|\WP_Error True if the request has access to delete the item, WP_Error object otherwise.
	 */
	public function delete_tag_permissions_check( $request ) {
		return $this->check_jwt_authorization( $request );
	}

	/**
	 * Get WooCommerce product tag schema
	 *
	 * @return array
	 */
	public function get_tag_schema() {
		return array(
			'$schema'    => 'http://json-schema.org/draft-04/schema#',
			'title'      => 'woocommerce_product_tag',
			'type'       => 'object',
			'properties' => array(
				'id'          => array(
					'description' => 'Unique identifier for the WooCommerce product tag.',
					'type'        => 'integer',
					'readonly'    => true,
				),
				'count'       => array(
					'description' => 'Number of products the WooCommerce product tag was assigned to.',
					'type'        => 'integer',
					'readonly'    => true,
				),
				'description' => array(
					'description' => 'The description of the WooCommerce product tag.',
					'type'        => 'string',
				),
				'name'        => array(
					'description' => 'The name of the WooCommerce product tag.',
					'type'        => 'string',
				),
				'slug'        => array(
					'description' => 'The slug of the WooCommerce product tag.',
					'type'        => 'string',
				),
			),
		);
	}

	/**
	 * Delete a WooCommerce product tag
	 *
	 * @param WP_REST_Request $request Full details about the request.
	 * @return WP_REST_Response Response object.
	 */
	public function delete_tag( $request ) {
		// Check if powermode is enabled.
		if ( ! get_option( 'sg_ai_studio_powermode', false ) ) {
			return new WP_REST_Response(
				array(
					'success' => false,
					'message' => __( 'Powermode is disabled. This operation is not allowed.', 'sg-ai-studio' ),
				),
				412
			);
		}

		$term_id = (int) $request['id'];
		$tag     = get_term( $term_id, 'product_tag' );

		if ( is_wp_error( $tag ) || ! $tag ) {
			return new WP_REST_Response(
				array(
					'success' => false,
					'message' => __( 'Invalid WooCommerce product tag ID.', 'sg-ai-studio' ),
				),
				404
			);
		}

		// Capture the tag before deleting it so the agent can report what was removed.
		$previous = $this->prepare_tag_for_response( $tag );

		// Delete the tag. WordPress also removes its term relationships, unassigning it from every product.
		$result = wp_delete_term( $term_id, 'product_tag' );

		if ( is_wp_error( $result ) || ! $result ) {
			return new WP_REST_Response(
				array(
					'success' => false,
					'message' => __( 'The WooCommerce product tag could not be deleted.', 'sg-ai-studio' ),
				),
				500
			);
		}

		// Log the activity.
		/* translators: %1$s is the WooCommerce product tag name, %2$d is the WooCommerce product tag ID. */
		Activity_Log_Helper::add_log_entry( 'WooCommerce Tags', sprintf( __( 'WooCommerce Product Tag Deleted: %1$s (ID: %2$d)', 'sg-ai-studio' ), $previous['name'], $term_id ) );

		// Clear all caches.
		if ( \function_exists( '\sg_cachepress_purge_cache' ) ) {
			\sg_cachepress_purge_cache();
		}
		\wp_cache_flush();

		return new WP_REST_Response(
			array(
				'success' => true,
				'message' => __( 'The WooCommerce product tag has been permanently deleted.', 'sg-ai-studio' ),
				'data'    => $previous,
			),
			200
		);
	}

	/**
	 * Prepare a WooCommerce product tag for the response
	 *
	 * @param WP_Term $tag WooCommerce product tag object.
	 * @return array Prepared WooCommerce product tag data.
	 */
	protected function prepare_tag_for_response( $tag ) {
		return array(
			'id'          => $tag->term_id,
			'count'       => $tag->count,
			'description' => $tag->description,
			'name'        => $tag->name,
			'slug'        => $tag->slug,
		);
	}
}
