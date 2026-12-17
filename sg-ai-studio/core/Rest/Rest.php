<?php
/**
 * Rest class for managing REST API endpoints
 *
 * @package SG_AI_Studio
 */

namespace SG_AI_Studio\Rest;

use SG_AI_Studio\Helper\Helper;
use SG_AI_Studio\Rest\Auth;
use SG_AI_Studio\Rest\Posts;
use SG_AI_Studio\Rest\Categories;
use SG_AI_Studio\Rest\Tags;
use SG_AI_Studio\Rest\Plugins;
use SG_AI_Studio\Rest\Themes;
use SG_AI_Studio\Rest\Pages;
use SG_AI_Studio\Rest\Comments;
use SG_AI_Studio\Rest\Users;
use SG_AI_Studio\Rest\Media;
use SG_AI_Studio\Rest\Settings;
use SG_AI_Studio\Rest\Settings_Page;
use SG_AI_Studio\Rest\Products;
use SG_AI_Studio\Rest\Orders;
use SG_AI_Studio\Rest\Coupons;
use SG_AI_Studio\Rest\Reports;
use SG_AI_Studio\Rest\WooCommerce_Categories;
use SG_AI_Studio\Rest\WooCommerce_Tags;
use SG_AI_Studio\Rest\Activity_Log;
use SG_AI_Studio\Rest\Core;
use SG_AI_Studio\Rest\Post_Types;
use SG_AI_Studio\Rest\Taxonomies;
use SG_AI_Studio\Rest\Terms;
use SG_AI_Studio\Rest\Menus;
use SG_AI_Studio\Rest\Site_Snapshot;
use SG_AI_Studio\Rest\Entity;
use SG_AI_Studio\Rest\Template_Parts;
use SG_AI_Studio\Rest\Block_Actions;

/**
 * Handles custom REST API endpoints.
 */
class Rest extends Rest_Controller_Base {

	/**
	 * Auth instance
	 *
	 * @var Auth
	 */
	private $auth;

	/**
	 * Posts API instance
	 *
	 * @var Posts
	 */
	private $posts;

	/**
	 * Categories API instance
	 *
	 * @var Categories
	 */
	private $categories;

	/**
	 * Tags API instance
	 *
	 * @var Tags
	 */
	private $tags;

	/**
	 * Plugins API instance
	 *
	 * @var Plugins
	 */
	private $plugins;

	/**
	 * Themes API instance
	 *
	 * @var Themes
	 */
	private $themes;

	/**
	 * Pages API instance
	 *
	 * @var Pages
	 */
	private $pages;

	/**
	 * Comments API instance
	 *
	 * @var Comments
	 */
	private $comments;

	/**
	 * Users API instance
	 *
	 * @var Users
	 */
	private $users;

	/**
	 * Media API instance
	 *
	 * @var Media
	 */
	private $media;

	/**
	 * Settings API instance
	 *
	 * @var Settings
	 */
	private $settings;

	/**
	 * Settings Page API instance
	 *
	 * @var Settings_Page
	 */
	private $settings_page;

	/**
	 * Products API instance
	 *
	 * @var Products
	 */
	private $products;

	/**
	 * Orders API instance
	 *
	 * @var Orders
	 */
	private $orders;

	/**
	 * Coupons API instance
	 *
	 * @var Coupons
	 */
	private $coupons;

	/**
	 * Reports API instance
	 *
	 * @var Reports
	 */
	private $reports;

	/**
	 * WooCommerce Categories API instance
	 *
	 * @var WooCommerce_Categories
	 */
	private $woocommerce_categories;

	/**
	 * WooCommerce Tags API instance
	 *
	 * @var WooCommerce_Tags
	 */
	private $woocommerce_tags;

	/**
	 * Activity Log API instance
	 *
	 * @var Activity_Log
	 */
	private $activity_log;

	/**
	 * Core API instance
	 *
	 * @var Core
	 */
	private $core;

	/**
	 * Post Types API instance
	 *
	 * @var Post_Types
	 */
	private $post_types;

	/**
	 * Taxonomies API instance
	 *
	 * @var Taxonomies
	 */
	private $taxonomies;

	/**
	 * Terms API instance
	 *
	 * @var Terms
	 */
	private $terms;

	/**
	 * Menus API instance
	 *
	 * @var Menus
	 */
	private $menus;

	/**
	 * Site Snapshot API instance
	 *
	 * @var Site_Snapshot
	 */
	private $site_snapshot;

	/**
	 * Entity API instance
	 *
	 * @var Entity
	 */
	private $entity;

	/**
	 * Template Parts API instance
	 *
	 * @var Template_Parts
	 */
	private $template_parts;

	/**
	 * Block Actions API instance
	 *
	 * @var Block_Actions
	 */
	private $block_actions;

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->auth          = new Auth();
		$this->posts         = new Posts();
		$this->categories    = new Categories();
		$this->tags          = new Tags();
		$this->plugins       = new Plugins();
		$this->themes        = new Themes();
		$this->pages         = new Pages();
		$this->comments      = new Comments();
		$this->users         = new Users();
		$this->media         = new Media();
		$this->settings      = new Settings();
		$this->settings_page = new Settings_Page();
		$this->core          = new Core();
		$this->post_types    = new Post_Types();
		$this->taxonomies    = new Taxonomies();
		$this->terms         = new Terms();
		$this->menus         = new Menus();
		$this->site_snapshot = new Site_Snapshot();
		$this->entity        = new Entity();
		$this->template_parts = new Template_Parts();
		$this->block_actions = new Block_Actions();

		// Only initialize WooCommerce endpoints if WooCommerce is active.
		if ( function_exists( 'is_plugin_active' ) && \is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
			$this->products               = new Products();
			$this->orders                 = new Orders();
			$this->coupons                = new Coupons();
			$this->reports                = new Reports();
			$this->woocommerce_categories = new WooCommerce_Categories();
			$this->woocommerce_tags       = new WooCommerce_Tags();
		}

		$this->activity_log = new Activity_Log();
	}

	/**
	 * Register REST API routes
	 *
	 * @return void
	 */
	public function register_rest_routes() {
		// Register auth endpoints.
		$this->auth->register_rest_routes();

		// Register post management endpoints.
		$this->posts->register_rest_routes();

		// Register categories management endpoints.
		$this->categories->register_rest_routes();

		// Register tags management endpoints.
		$this->tags->register_rest_routes();

		// Register plugin management endpoints.
		$this->plugins->register_rest_routes();

		// Register theme management endpoints.
		$this->themes->register_rest_routes();

		// Register page management endpoints.
		$this->pages->register_rest_routes();

		// Register comment management endpoints.
		$this->comments->register_rest_routes();

		// Register user management endpoints.
		$this->users->register_rest_routes();

		// Register media management endpoints.
		$this->media->register_rest_routes();

		// Register settings management endpoints.
		$this->settings->register_rest_routes();

		// Register settings page endpoints.
		$this->settings_page->register_rest_routes();

		// Register core management endpoints.
		$this->core->register_rest_routes();

		// Register post types endpoints.
		$this->post_types->register_rest_routes();

		// Register taxonomy discovery endpoints.
		$this->taxonomies->register_rest_routes();

		// Register term management endpoints for any REST visible taxonomy.
		$this->terms->register_rest_routes();

		// Register menu management endpoints.
		$this->menus->register_rest_routes();

		// Register site snapshot endpoint.
		$this->site_snapshot->register_rest_routes();

		// Register entity endpoint.
		$this->entity->register_rest_routes();

		// Register template parts endpoint.
		$this->template_parts->register_rest_routes();

		// Register block editor quick actions endpoint.
		$this->block_actions->register_rest_routes();

		// Register WooCommerce endpoints if WooCommerce is active.
		if ( class_exists( 'WooCommerce' ) ) {
			// Register product management endpoints.
			if ( $this->products ) {
				$this->products->register_rest_routes();
			}

			// Register order management endpoints.
			if ( $this->orders ) {
				$this->orders->register_rest_routes();
			}

			// Register coupons management endpoints.
			if ( $this->coupons ) {
				$this->coupons->register_rest_routes();
			}

			// Register reports endpoints.
			if ( $this->reports ) {
				$this->reports->register_rest_routes();
			}

			// Register WooCommerce categories management endpoints.
			if ( $this->woocommerce_categories ) {
				$this->woocommerce_categories->register_rest_routes();
			}

			// Register WooCommerce product tags management endpoints.
			if ( $this->woocommerce_tags ) {
				$this->woocommerce_tags->register_rest_routes();
			}
		}

		// Register activity log endpoints.
		$this->activity_log->register_rest_routes();

		// Register REST API route for spam comments detection.
		register_rest_route(
			$this->namespace,
			'/spam-comments',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_spam_comments' ),
				'permission_callback' => function() {
					return current_user_can( 'moderate_comments' );
				},
			)
		);

		register_rest_route(
			$this->namespace,
			'/ping',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'ping_response' ),
				'permission_callback' => array( $this, 'disconnect_permissions_check' ),
			)
		);

		register_rest_route(
			$this->namespace,
			'/disconnect',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'disconnect' ),
				'permission_callback' => array( $this, 'disconnect_permissions_check' ),
			)
		);

		register_rest_route(
			$this->namespace,
			'/update-domain',
			array(
				'methods'             => 'PUT',
				'callback'            => array( $this->auth, 'update_domain' ),
				'permission_callback' => array( $this, 'disconnect_permissions_check' ),
			)
		);

		register_rest_route(
			$this->namespace,
			'/usage',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_usage' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			)
		);

		// Connection status for the WP 7.0+ Connectors page.
		register_rest_route(
			$this->namespace,
			'/connection-status',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_connection_status' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			)
		);

		register_rest_route(
			$this->namespace,
			'/onboarding-shown',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'get_onboarding' ),
					'permission_callback' => function () {
						return Helper::can_use_agent();
					},
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, 'update_onboarding' ),
					'permission_callback' => function () {
						return current_user_can( 'manage_options' );
					},
				),
			)
		);

	}

	/**
	 * Apply SG AI Studio list filters to WooCommerce product queries.
	 *
	 * Delegates to Products::filter_products_query(). Returns the args untouched when the
	 * WooCommerce endpoints are not initialized.
	 *
	 * @param array $wp_query_args WP_Query args built by the WooCommerce product data store.
	 * @param array $query_vars    Query vars passed to wc_get_products().
	 * @return array
	 */
	public function filter_products_query( $wp_query_args, $query_vars ) {
		if ( ! $this->products ) {
			return $wp_query_args;
		}

		return $this->products->filter_products_query( $wp_query_args, $query_vars );
	}

	/**
	 * Apply the `_fields` query parameter to responses across our namespace.
	 *
	 * Narrows the items carried in each endpoint's { success, data } envelope to the
	 * requested fields (see Rest_Controller_Base::filter_fields_in_data), then removes
	 * `_fields` from the request so WordPress core's `rest_filter_response_fields()`
	 * (hooked on `rest_post_dispatch` at priority 10) skips its own top-level filtering
	 * — which, against our envelope, would strip the whole body to an empty array.
	 * Runs at priority 9, before core's filter. Responses that don't use the `data`
	 * envelope are left untouched (the param is still removed so core can't break them).
	 *
	 * @param \WP_REST_Response|\WP_HTTP_Response|\WP_Error|mixed $response The dispatched response.
	 * @param \WP_REST_Server                                     $server   The REST server instance.
	 * @param \WP_REST_Request                                    $request  The request being processed.
	 * @return mixed The (possibly narrowed) response.
	 */
	public function apply_fields_filter( $response, $server, $request ) {
		$route = $request->get_route();

		if ( ! is_string( $route ) || 0 !== strpos( ltrim( $route, '/' ), $this->namespace . '/' ) ) {
			return $response;
		}

		$fields = $this->get_requested_fields( $request );

		// Stop core from re-applying its own `_fields` filter to our envelope.
		unset( $request['_fields'] );

		if ( empty( $fields ) || ! ( $response instanceof \WP_REST_Response ) ) {
			return $response;
		}

		$payload = $response->get_data();

		if ( is_array( $payload ) && array_key_exists( 'data', $payload ) ) {
			$payload['data'] = $this->filter_fields_in_data( $payload['data'], $fields );
			$response->set_data( $payload );
		}

		return $response;
	}

	/**
	 * Get spam comments from WordPress database
	 *
	 * @param \WP_REST_Request $request The REST request object.
	 * @return \WP_REST_Response The spam comments response.
	 */
	public function get_spam_comments( $request ) {
		// Query for spam comments directly from WordPress database.
		$args = array(
			'status'  => 'spam',  // Get only comments marked as spam.
			'orderby' => 'comment_date',
			'order'   => 'DESC',
		);

		$spam_comments = get_comments( $args );

		// Extract comment IDs.
		$spam_comment_ids = array();
		foreach ( $spam_comments as $comment ) {
			$spam_comment_ids[] = intval( $comment->comment_ID );
		}

		// Return the response in the requested format.
		return new \WP_REST_Response(
			array(
				'ids'   => $spam_comment_ids,
				'count' => count( $spam_comment_ids ),
			),
			200
		);
	}

	/**
	 * Ping response function
	 *
	 * @return \WP_REST_Response
	 */
	public function ping_response() {
		// Check if get_plugins() function exists.
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$active_theme        = wp_get_theme();
		$all_plugins         = get_plugins();
		$active_plugins      = get_option( 'active_plugins' );
		$active_plugins_data = array();
		$plugin_count        = 0;

		$site_issue_counts = \json_decode( get_transient( 'health-check-site-status-result' ), true );

		if ( isset( $site_issues_counts['recommended'] ) && isset( $site_issue_counts['critical'] ) && $site_issue_counts['recommended'] + $site_issue_counts['critical'] <= 0 ) {
			$site_health = 'Great';
		} elseif ( isset( $site_issue_counts['critical'] ) && 1 === (int) $site_issue_counts['critical'] ) {
			$site_health = 'Your site has a critical issue';
		} elseif ( isset( $site_issue_counts['critical'] ) && (int) $site_issue_counts['critical'] > 1 ) {
			$site_health = 'Your site has several critical issues';
		} else {
			$site_health = 'Good';
		}

		foreach ( $active_plugins as $plugin ) {
			foreach ( $all_plugins as $key1 => $value1 ) {
				if ( $plugin === $key1 ) {
					$active_plugins_data[ $plugin_count ]['name']    = $value1['Name'];
					$active_plugins_data[ $plugin_count ]['version'] = $value1['Version'];
					$plugin_count++;

				}
			}
		}

		$data = array(
			'site_name'        => get_bloginfo( 'name' ),
			'site_description' => get_bloginfo( 'description' ),
			'site_url'         => get_option( 'siteurl' ),
			'home_url'         => get_option( 'home' ),
			'version'          => get_bloginfo( 'version' ),
			'site_health'      => $site_health,
			'active_plugins'   => $active_plugins_data,
			'active_theme'     => array(
				'name'    => $active_theme->get( 'Name' ),
				'version' => $active_theme->get( 'Version' ),
			),
		);

		update_option('sg_ai_studio_connected', true);

		return new \WP_REST_Response(
			array(
				'success' => true,
				'data'    => $data,
			)
		);
	}

	/**
	 * Check if a user has permission to disconnect
	 *
	 * @param \WP_REST_Request $request Full details about the request.
	 * @return bool|\WP_Error True if the request has access to disconnect, WP_Error object otherwise.
	 */
	public function disconnect_permissions_check( $request ) {
		return $this->check_jwt_authorization( $request );
	}

	/**
	 * Disconnect the site and clean up all plugin data
	 *
	 * @param \WP_REST_Request $request Full details about the request.
	 * @return \WP_REST_Response Response object on success.
	 */
	public function disconnect( $request ) {
		$result = Helper::cleanup_plugin_data();

		// Prepare response.
		if ( $result['success'] ) {
			return new \WP_REST_Response(
				array(
					'success' => true,
					'message' => __( 'Successfully disconnected and cleaned up all SG AI Studio data.', 'sg-ai-studio' ),
				),
				200
			);
		} else {
			return new \WP_REST_Response(
				array(
					'success' => false,
					'message' => __( 'Disconnect completed with some errors.', 'sg-ai-studio' ),
					'errors'  => $result['errors'],
				),
				207
			);
		}
	}

	/**
	 * Get usage data from AI Studio API
	 *
	 * @param \WP_REST_Request $request Full details about the request.
	 * @return \WP_REST_Response Response object on success.
	 */
	/**
	 * Returns the plugin connection status for the WP 7.0+ Connectors page.
	 *
	 * @return \WP_REST_Response
	 */
	public function get_connection_status() {
		$connected  = (bool) get_option( 'sg_ai_studio_connected', false );
		$client_id  = get_option( 'sg_ai_studio_client_id', '' );
		$client_key = get_option( 'sg_ai_studio_client_key', '' );

		return rest_ensure_response(
			array(
				'connected' => $connected && ! empty( $client_id ) && ! empty( $client_key ),
			)
		);
	}

	/**
	 * Get onboarding show status
	 *
	 * @param \WP_REST_Request $request Full details about the request.
	 * @return \WP_REST_Response Response object on success.
	 */
	/**
	 * Returns the plugin connection status for the WP 7.0+ Connectors page.
	 *
	 * @return \WP_REST_Response
	 */
	public function get_onboarding() {
		// Only administrators see the onboarding, it lists admin-only actions.
		if ( ! current_user_can( 'manage_options' ) ) {
			return rest_ensure_response(
				array(
					'shown' => true,
				)
			);
		}

		$onboarding = (bool) get_option( 'sg_ai_studio_onboarding_shown', false );

		return rest_ensure_response(
			array(
				'shown' => (bool) $onboarding,
			)
		);
	}

	/**
	 * Update onboarding show status
	 *
	 * @param \WP_REST_Request $request Full details about the request.
	 * @return \WP_REST_Response|\WP_Error Response object on success, or WP_Error object on failure.
	 */
	public function update_onboarding( $request ) {
		$onboarding = (bool) $request->get_param( 'shown' );
		// Update the option.
		update_option( 'sg_ai_studio_onboarding_shown', $onboarding, 'yes' );

		if ( \function_exists( '\sg_cachepress_purge_cache' ) ) {
			\sg_cachepress_purge_cache();
			\wp_cache_flush();
		} else {
			\wp_cache_flush();
		}

		return new \WP_REST_Response(
			array(
				'shown' => (bool) $onboarding,
			),
			200
		);
	}

	public function get_usage( $request ) {
		$auth_token = Helper::generate_ai_studio_token();

		if ( false === $auth_token ) {
			return new \WP_REST_Response(
				array(
					'success' => false,
					'message' => __( 'Failed to generate authentication token.', 'sg-ai-studio' ),
				),
				500
			);
		}

		// Determine API URL based on environment.
		if ( Helper::is_staging_environment() ) {
			$api_url = 'https://api.staging.studio.siteground.ai/api/v1/reporting/wp-usage';
		} else {
			$api_url = 'https://api.studio.siteground.ai/api/v1/reporting/wp-usage';
		}

		// Call AI Studio Backend API.
		$api_response = wp_remote_get(
			$api_url,
			array(
				'headers' => array(
					'Authorization' => 'Bearer ' . $auth_token,
				),
				'timeout' => 30,
			)
		);

		// Check if API call failed.
		if ( is_wp_error( $api_response ) ) {
			return new \WP_REST_Response(
				array(
					'success' => false,
					'message' => __( 'Failed to fetch usage data.', 'sg-ai-studio' ),
					'error'   => $api_response->get_error_message(),
				),
				500
			);
		}

		$response_body = wp_remote_retrieve_body( $api_response );
		$status_code   = wp_remote_retrieve_response_code( $api_response );

		return new \WP_REST_Response(
			json_decode( $response_body, true ),
			$status_code
		);
	}

}
