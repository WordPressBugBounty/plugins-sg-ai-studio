<?php
/**
 * AI Site Editor entry points in wp-admin and the block editor
 *
 * @package SG_AI_Studio
 */

namespace SG_AI_Studio\Site_Editor;

use SG_AI_Studio\Admin\Admin;
use SG_AI_Studio\Helper\Helper;
use WP_Post;

/**
 * Wires the AI Site Editor into wp-admin.
 *
 * The AI Site Editor panel is the AI Agent chat: in the block editor it reads
 * the selected block, offers its quick actions and applies the agent's edits.
 * This class adds the ways in - the AI Edit row action on the Posts and Pages
 * lists and the editor script with the toolbar button and the More menu item.
 */
class Site_Editor {

	/**
	 * Query parameter the chat reads on load to open itself.
	 *
	 * The chat removes it from the URL once read, so a reload opens the editor
	 * with the chat closed again.
	 *
	 * @var string
	 */
	const OPEN_CHAT_PARAM = 'open_chat';

	/**
	 * Query parameter that marks an editor load as AI Edit.
	 *
	 * The chat does not remove it from the URL, so a reload stays in AI Edit.
	 *
	 * @var string
	 */
	const AI_EDIT_PARAM = 'sg_ai_edit';

	/**
	 * Chat source of the chat in the block editor.
	 *
	 * @var string
	 */
	const CHAT_SOURCE_EDIT = 'ai_studio_gutenberg_edit';

	/**
	 * Chat source of the chat in the block editor opened through AI Edit.
	 *
	 * @var string
	 */
	const CHAT_SOURCE_AI_EDIT = 'ai_studio_gutenberg_ai_edit';

	/**
	 * Post types whose list gets the AI Edit row action.
	 *
	 * @var string[]
	 */
	const ROW_ACTION_POST_TYPES = array( 'post', 'page' );

	/**
	 * Path data of the AI Agent icon, drawn in the current text color.
	 *
	 * @var string[]
	 */
	const ICON_PATHS = array(
		'M11.5624 5.99174C13.0169 5.47687 13.5555 3.82318 13.5017 2.65721C8.03445 0.0552238 2.54056 4.71766 3.42922 9.9226C3.57905 10.8756 3.9762 11.7727 4.58105 12.5243C5.1859 13.2759 5.97728 13.8557 6.87623 14.2059C6.74146 14.3417 6.49905 14.6936 6.39142 14.8294C8.14208 15.209 9.40792 15.1547 10.5123 14.7479C11.3906 14.4302 12.1705 13.8881 12.7745 13.1757C13.2797 12.6004 13.6398 11.9125 13.8246 11.1695C13.8517 11.0881 13.6631 10.8985 13.9593 11.0338C14.2556 11.169 13.8784 12.3079 13.7707 12.5789C13.6238 12.9211 13.4433 13.248 13.2321 13.5548C12.6573 14.3919 11.8909 15.0797 10.9966 15.561C9.62318 16.3202 7.25342 16.5097 5.77183 15.7505C4.29025 14.9913 3.53685 16.293 4.93747 17.0251C12.6125 20.1696 18.8874 10.6275 11.5624 5.99174ZM12.6935 12.1455C11.0776 14.8022 7.87301 14.2059 6.0952 12.3879C4.3174 10.5698 4.50647 7.99644 5.82613 6.18227C6.53909 5.23353 7.46237 4.46305 8.52339 3.9314C9.58442 3.39975 10.7543 3.12142 11.9411 3.11826C11.9717 3.2878 11.9892 3.45945 11.9934 3.63168C12.0206 4.01002 11.962 4.3896 11.8221 4.74216C11.6821 5.09471 11.4645 5.41115 11.1852 5.66789L10.7542 6.0475C12.8283 7.34728 13.9055 10.1665 12.6935 12.1455Z',
		'M5.7208 8.97398C6.12465 5.04215 10.6489 4.26112 12.3191 9.5126C13.9893 14.7641 5.10121 13.714 5.7208 8.97398ZM9.41022 11.5595C12.992 11.6943 11.2685 8.0315 8.92541 7.22381C6.58231 6.41611 5.2898 11.5595 9.41022 11.5595Z',
		'M16.641 2.9495C16.6597 2.8653 16.8202 2.8653 16.8389 2.9495C16.9757 3.56526 17.2672 4.56796 17.7928 5.09354C18.3184 5.61912 19.3211 5.91067 19.9369 6.04744C20.021 6.06614 20.021 6.22671 19.9369 6.24541C19.3211 6.38217 18.3184 6.67373 17.7928 7.19931C17.2672 7.72488 16.9757 8.72759 16.8389 9.34335C16.8202 9.42754 16.6597 9.42754 16.641 9.34335C16.5042 8.72759 16.2126 7.72488 15.6871 7.19931C15.1615 6.67373 14.1588 6.38217 13.543 6.24541C13.4588 6.22671 13.4588 6.06614 13.543 6.04744C14.1588 5.91067 15.1615 5.61912 15.6871 5.09354C16.2126 4.56796 16.5042 3.56526 16.641 2.9495Z',
		'M1.872 11.4308C1.88373 11.378 1.98441 11.378 1.99614 11.4308C2.0819 11.8169 2.26472 12.4457 2.59429 12.7753C2.92385 13.1048 3.5526 13.2877 3.93872 13.3734C3.99151 13.3851 3.99151 13.4858 3.93872 13.4976C3.5526 13.5833 2.92385 13.7661 2.59429 14.0957C2.26472 14.4253 2.0819 15.054 1.99614 15.4401C1.98441 15.4929 1.88373 15.4929 1.872 15.4401C1.78624 15.054 1.60342 14.4253 1.27386 14.0957C0.944292 13.7661 0.315542 13.5833 -0.0705732 13.4976C-0.123368 13.4858 -0.123368 13.3851 -0.0705732 13.3734C0.315542 13.2877 0.944292 13.1048 1.27386 12.7753C1.60342 12.4457 1.78624 11.8169 1.872 11.4308Z',
	);

	/**
	 * Check whether the current user gets the AI Site Editor.
	 *
	 * Needs the site connected, since the chat renders nothing otherwise, the
	 * Gutenberg setting on, and a user allowed to use the AI Agent.
	 *
	 * @return bool
	 */
	public function is_available(): bool {
		return (bool) get_option( 'sg_ai_studio_connected', false )
			&& (bool) get_option( 'sg_ai_studio_gutenberg_actions', false )
			&& Helper::can_use_agent();
	}

	/**
	 * Enqueue the AI Site Editor script in the post editor.
	 *
	 * @return void
	 */
	public function enqueue_editor_assets() {
		if ( ! $this->is_post_editor_screen() || ! $this->is_available() ) {
			return;
		}

		wp_enqueue_script(
			'sg-ai-studio-site-editor',
			\SG_AI_Studio\URL . '/assets/js/site-editor.js',
			array( 'wp-block-editor', 'wp-components', 'wp-compose', 'wp-data', 'wp-dom-ready', 'wp-editor', 'wp-element', 'wp-hooks', 'wp-i18n', 'wp-plugins' ),
			\SG_AI_Studio\VERSION,
			true
		);

		wp_localize_script(
			'sg-ai-studio-site-editor',
			'sgAiSiteEditor',
			array(
				'iconPaths' => self::ICON_PATHS,
				'locale'    => Admin::get_i18n_data_json(),
				'isAiEdit'  => $this->is_ai_edit_request(),
			)
		);
	}

	/**
	 * Add the AI Edit row action between Edit and Quick Edit.
	 *
	 * @param array   $actions Row actions, keyed by action.
	 * @param WP_Post $post    Post of the row.
	 * @return array Row actions.
	 */
	public function add_row_action( $actions, $post ) {
		if ( ! $post instanceof WP_Post || ! $this->has_row_action( $post ) ) {
			return $actions;
		}

		// Not _draft_or_post_title(): it lives in wp-admin/includes/template.php,
		// which is not loaded when another plugin fires the filter outside the list table.
		$title = get_the_title( $post );

		if ( '' === $title ) {
			$title = __( '(no title)', 'sg-ai-studio' );
		}

		$link = sprintf(
			'<a href="%1$s" aria-label="%2$s">%3$s%4$s</a>',
			esc_url( $this->get_ai_edit_url( $post ) ),
			/* translators: %s is the post title. */
			esc_attr( sprintf( __( 'Edit &#8220;%s&#8221; with the AI Site Editor', 'sg-ai-studio' ), $title ) ),
			$this->get_icon_svg(),
			esc_html__( 'AI Edit', 'sg-ai-studio' )
		);

		return $this->insert_before( $actions, 'inline hide-if-no-js', array( 'sg_ai_edit' => $link ) );
	}

	/**
	 * Get the URL that opens the post in the block editor in AI Edit, with the chat open.
	 *
	 * @param WP_Post $post The post.
	 * @return string The URL, empty when the user cannot edit the post.
	 */
	public function get_ai_edit_url( WP_Post $post ): string {
		$edit_url = get_edit_post_link( $post->ID, 'raw' );

		if ( empty( $edit_url ) ) {
			return '';
		}

		return add_query_arg(
			array(
				self::OPEN_CHAT_PARAM => '1',
				self::AI_EDIT_PARAM   => '1',
			),
			$edit_url
		);
	}

	/**
	 * Check whether the current page load is the post editor opened through AI Edit.
	 *
	 * @return bool
	 */
	public function is_ai_edit_request(): bool {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only: picks the chat texts of this load.
		$is_ai_edit = isset( $_GET[ self::AI_EDIT_PARAM ] ) && '1' === sanitize_key( wp_unslash( $_GET[ self::AI_EDIT_PARAM ] ) );

		return $is_ai_edit && $this->is_post_editor_screen() && $this->is_available();
	}

	/**
	 * Get the chat source the chat sends from the current page load.
	 *
	 * @return string|null The chat source in the block editor post screen, for any
	 *                     post type, or null elsewhere.
	 */
	public function get_chat_source(): ?string {
		if ( $this->is_ai_edit_request() ) {
			return self::CHAT_SOURCE_AI_EDIT;
		}

		return $this->is_post_editor_screen() ? self::CHAT_SOURCE_EDIT : null;
	}

	/**
	 * Check whether a URL is an AI Edit URL.
	 *
	 * @param string $url The URL, e.g. the referer of a request the chat sends.
	 * @return bool
	 */
	public function is_ai_edit_url( string $url ): bool {
		$query = wp_parse_url( $url, PHP_URL_QUERY );

		if ( empty( $query ) ) {
			return false;
		}

		wp_parse_str( $query, $args );

		return isset( $args[ self::AI_EDIT_PARAM ] ) && '1' === $args[ self::AI_EDIT_PARAM ];
	}

	/**
	 * Check whether a list row gets the AI Edit action.
	 *
	 * @param WP_Post $post Post of the row.
	 * @return bool
	 */
	private function has_row_action( WP_Post $post ): bool {
		return in_array( $post->post_type, self::ROW_ACTION_POST_TYPES, true )
			&& 'trash' !== $post->post_status
			&& current_user_can( 'edit_post', $post->ID )
			&& function_exists( 'use_block_editor_for_post' )
			&& use_block_editor_for_post( $post )
			&& $this->is_available();
	}

	/**
	 * Check whether the current screen is the post editor, not the site,
	 * widgets or customizer block editors.
	 *
	 * @return bool
	 */
	private function is_post_editor_screen(): bool {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		return $screen && 'post' === $screen->base && $screen->is_block_editor();
	}

	/**
	 * Insert items into an associative array right before a given key.
	 *
	 * @param array  $items Items, keyed.
	 * @param string $key   Key to insert before. When missing, the new items go last.
	 * @param array  $new   Items to insert, keyed.
	 * @return array Items with the new ones inserted.
	 */
	private function insert_before( array $items, string $key, array $new ): array {
		$position = array_search( $key, array_keys( $items ), true );

		if ( false === $position ) {
			return array_merge( $items, $new );
		}

		return array_slice( $items, 0, $position, true ) + $new + array_slice( $items, $position, null, true );
	}

	/**
	 * Get the AI Agent icon for the row action.
	 *
	 * @return string The inline SVG.
	 */
	private function get_icon_svg(): string {
		$paths = '';

		foreach ( self::ICON_PATHS as $path ) {
			$paths .= '<path fill="currentColor" d="' . esc_attr( $path ) . '"/>';
		}

		return '<svg aria-hidden="true" focusable="false" width="14" height="14" viewBox="0 0 20 20" style="vertical-align:-2px;margin-right:3px">' . $paths . '</svg>';
	}
}
