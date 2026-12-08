<?php
/**
 * Frontend class for managing frontend interface
 *
 * @package SG_AI_Studio
 */

namespace SG_AI_Studio\Frontend;

use SG_AI_Studio;
use SG_AI_Studio\Helper\Helper;
use SG_AI_Studio\Vendor\SiteGround_i18n\i18n_Service;

/**
 * Handle all hooks for frontend AI chat integration.
 */
class Frontend {

	/**
	 * Register the JavaScript for the frontend area.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public function enqueue_scripts() {
		global $wp_version;

		// Bail if not on frontend or user cannot use the AI Agent.
		if ( is_admin() || ! Helper::can_use_agent() ) {
			return;
		}

		// Enqueue the chat script.
		wp_enqueue_script(
			'siteground-ai-studio-chat',
			\SG_AI_Studio\URL . '/assets/js/chat.js',
			array( 'jquery' ),
			\SG_AI_Studio\VERSION,
			true
		);

		// Get user ID for transient.
		$user_id = get_current_user_id();

		// Get thread_id from request or from user-specific transient.
		$thread_id = get_transient( 'sg_ai_studio_thread_id_' . $user_id );

		// This function is required to check for active plugins.
		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		// Check if WooCommerce is active to provide contextual suggestions.
		if ( is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
			// --- WOOCOMMERCE-SPECIFIC WELCOME MESSAGE ---
			$welcome_message_string = __(
				"**Hi! I am your WordPress AI Assistant. How can I help you manage your store today?**",
				'sg-ai-studio'
			);
		} else {
			// --- STANDARD WORDPRESS WELCOME MESSAGE ---
			$welcome_message_string = __(
				"**Hi! I am your WordPress AI Assistant. How can I help you manage your site today?**",
				'sg-ai-studio'
			);
		}

		// Create i18n service instance.
		$i18n_service = new i18n_Service( 'sg-ai-studio' );

		// Derive the current page context (re-derived on every load, never cached).
		$page_context = Helper::get_page_context();

		// Localize the script with necessary data.
		$localized_data = array(
			'config'       => array(
				'home_url'         => get_home_url(),
				'admin_url'        => admin_url(),
				'rest_base'        => rtrim( esc_url_raw( rest_url() ), '/' ),
				'threadId'         => $thread_id,
				'localeSlug'       => join( '-', explode( '_', \get_user_locale() ) ),
				'locale'           => $i18n_service->get_i18n_data_json(),
				'wp_nonce'         => wp_create_nonce( 'wp_rest' ),
				'assetsPath'       => \SG_AI_Studio\URL . '/assets/',
				'is_staging'       => Helper::is_staging_environment(),
				'welcome_msg'      => $welcome_message_string,
				'minimizeOverride' => false, // Always start minimized on frontend.
				'plugin_version'   => \SG_AI_Studio\VERSION,
				'wp_version'       => $wp_version,
				'chat_bubble_fe_hidden' => (bool) get_option( 'sg_ai_studio_chat_bubble_fe_hidden', false ),
				'defaultDisplayMode'      => get_option( 'sg_ai_studio_chat_display_mode_frontend', 'popover' ),
				'chatSource'       => 'wp_frontend_chatbox',
				'quickActions'     => Helper::get_quick_actions(),
			),
			'page'         => 'chat',
			'domElementId' => 'wp-ai-studio-container',
		);

		// Only expose page_context when the current page could be determined.
		if ( null !== $page_context ) {
			$localized_data['config']['page_context'] = $page_context;
		}

		wp_localize_script(
			'siteground-ai-studio-chat',
			'WPAIStudioConfig',
			$localized_data
		);
	}

	/**
	 * Add floating chat widget to frontend footer
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public function add_floating_chat() {
		// Only show for users who can use the AI Agent on frontend.
		if ( is_admin() || ! Helper::can_use_agent() ) {
			return;
		}

		$api_key = get_option( 'sg_ai_studio_api_key', '' );

		wp_add_inline_script(
			'siteground-ai-studio-chat',
			'jQuery( document ).ready(function() {WPAIStudioChat.init(WPAIStudioConfig);});',
			'after'
		);

		?>
		<div id="wp-ai-studio-container" class="sg-ai-floating-chat <?php echo empty( $api_key ) ? 'no-api-key' : ''; ?>"></div>
		<?php
	}
}
