<?php
/**
 * Site generation handoff from WP Starter
 *
 * @package SG_AI_Studio
 */

namespace SG_AI_Studio\Site_Editor;

/**
 * The first editor load after an AI site generation.
 *
 * The Continue Editing button on the WP Starter Success screen opens the
 * homepage in the block editor with the chat open and sg_ai_handoff=site_generation.
 * The chat config of that load already carries the handoff welcome heading and
 * confirmation card text, so the chat shows them from its first render. The
 * chat then drops the parameter from the URL and passes it, with the ID of the
 * post being edited, to the block actions endpoint. On that request only, the
 * chat gets the generation summary WP Starter stored. Serving it marks the
 * handoff used, so every later load is a normal one.
 */
class Site_Generation_Handoff {

	/**
	 * Query parameter WP Starter adds to the Continue Editing URL.
	 *
	 * @var string
	 */
	const QUERY_ARG = 'sg_ai_handoff';

	/**
	 * Handoff that passes the generation summary to the chat.
	 *
	 * @var string
	 */
	const SITE_GENERATION = 'site_generation';

	/**
	 * Option WP Starter stores the summary JSON of the installed generation in.
	 *
	 * @var string
	 */
	const SUMMARY_OPTION = 'siteground_wizard_generation_summary';

	/**
	 * Option holding the fingerprint of the summary whose handoff was served.
	 *
	 * A new generation stores a new summary, so its handoff is served again.
	 *
	 * @var string
	 */
	const USED_OPTION = 'sg_ai_studio_site_generation_handoff_used';

	/**
	 * Version of the summary format this class reads.
	 *
	 * @var int
	 */
	const SCHEMA_VERSION = 1;

	/**
	 * Largest summary WP Starter stores, in bytes.
	 *
	 * @var int
	 */
	const MAX_BYTES = 32768;

	/**
	 * Get the chat texts of a handoff that is still to be served, without marking it used.
	 *
	 * @param string $handoff Handoff the editor was opened with.
	 * @param int    $post_id ID of the post open in the editor.
	 * @return array|null The welcome_msg and handoff_notice, or null when this is not the
	 *                    handoff, it was already used or the summary is missing or invalid.
	 */
	public function get_pending_messages( string $handoff, int $post_id ): ?array {
		if ( null === $this->find_pending( $handoff, $post_id ) ) {
			return null;
		}

		return array(
			'welcome_msg'    => __( 'Your site is ready. What would you like to change first?', 'sg-ai-studio' ),
			'handoff_notice' => __( "Your AI Site Generation Summary is loaded. I already know your business details, so you don't need to repeat them.", 'sg-ai-studio' ),
		);
	}

	/**
	 * Claim the handoff for this editor load and mark it used.
	 *
	 * @param string $handoff Handoff the editor was opened with.
	 * @param int    $post_id ID of the post open in the editor.
	 * @return array|null The generation summary, with its schema_version and prompt, or null
	 *                    when this is not the handoff, it was already used or the summary is
	 *                    missing or invalid.
	 */
	public function consume( string $handoff, int $post_id ): ?array {
		$pending = $this->find_pending( $handoff, $post_id );

		if ( null === $pending ) {
			return null;
		}

		update_option( self::USED_OPTION, $pending['fingerprint'], false );

		return array(
			'schema_version' => self::SCHEMA_VERSION,
			'prompt'         => $pending['prompt'],
		);
	}

	/**
	 * Find the summary of a handoff that is still to be served.
	 *
	 * @param string $handoff Handoff the editor was opened with.
	 * @param int    $post_id ID of the post open in the editor.
	 * @return array|null The summary fingerprint and prompt, or null when this is not the
	 *                    handoff, it was already used or the summary is missing or invalid.
	 */
	private function find_pending( string $handoff, int $post_id ): ?array {
		if ( self::SITE_GENERATION !== $handoff || ! $this->is_editable_front_page( $post_id ) ) {
			return null;
		}

		$raw = get_option( self::SUMMARY_OPTION );

		if ( ! is_string( $raw ) || strlen( $raw ) > self::MAX_BYTES ) {
			return null;
		}

		$fingerprint = md5( $raw );

		if ( get_option( self::USED_OPTION ) === $fingerprint ) {
			return null;
		}

		$summary = json_decode( $raw, true );

		if ( ! $this->is_valid_summary( $summary ) ) {
			return null;
		}

		return array(
			'fingerprint' => $fingerprint,
			'prompt'      => $summary['prompt'],
		);
	}

	/**
	 * Check whether a post is the static front page, the only page the Continue
	 * Editing button opens, and the current user can edit it.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	private function is_editable_front_page( int $post_id ): bool {
		return $post_id > 0
			&& 'page' === get_option( 'show_on_front' )
			&& (int) get_option( 'page_on_front' ) === $post_id
			&& current_user_can( 'edit_post', $post_id );
	}

	/**
	 * Check that a decoded summary is in the format this class reads.
	 *
	 * @param mixed $summary The decoded summary.
	 * @return bool
	 */
	private function is_valid_summary( $summary ): bool {
		return is_array( $summary )
			&& isset( $summary['schema_version'], $summary['prompt'] )
			&& self::SCHEMA_VERSION === $summary['schema_version']
			&& is_string( $summary['prompt'] )
			&& '' !== trim( $summary['prompt'] );
	}
}
