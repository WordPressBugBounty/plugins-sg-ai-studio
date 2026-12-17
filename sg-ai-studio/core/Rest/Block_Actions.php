<?php
/**
 * Block Actions API class for serving the AI Site Editor quick actions via REST API
 *
 * @package SG_AI_Studio
 */

namespace SG_AI_Studio\Rest;

use WP_REST_Response;
use WP_REST_Request;
use SG_AI_Studio\Helper\Helper;
use SG_AI_Studio\Block_Actions\Block_Actions as Block_Actions_Core;
use SG_AI_Studio\Site_Editor\Site_Editor;
use SG_AI_Studio\Site_Editor\Site_Generation_Handoff;

/**
 * Handles the REST API endpoint for the block editor quick actions.
 *
 * The chat frontend fetches the actions when it needs them, with the logged-in
 * user's cookie and REST nonce. Read only, except on the site generation
 * handoff: the request that serves it marks it used.
 */
class Block_Actions extends Rest_Controller_Base {

	/**
	 * REST API base
	 *
	 * @var string
	 */
	private $base = 'block-actions';

	/**
	 * Block actions provider.
	 *
	 * @var Block_Actions_Core
	 */
	private $block_actions;

	/**
	 * Site generation handoff.
	 *
	 * @var Site_Generation_Handoff
	 */
	private $handoff;

	/**
	 * AI Site Editor entry points, which tell AI Edit apart.
	 *
	 * @var Site_Editor
	 */
	private $site_editor;

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->block_actions = new Block_Actions_Core();
		$this->handoff       = new Site_Generation_Handoff();
		$this->site_editor   = new Site_Editor();
	}

	/**
	 * Register REST API routes
	 *
	 * @return void
	 */
	public function register_rest_routes() {
		register_rest_route(
			$this->namespace,
			'/' . $this->base,
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'get_block_actions' ),
					'permission_callback' => array( $this, 'ai_studio_agent_permissions_check' ),
					'description'         => 'Retrieves the quick actions for the block selected in the editor, keyed by block name, plus the page key used when no block is selected and the fallback key used for any block that is not listed. When the request comes from an editor opened through AI Edit (its referer has the sg_ai_edit parameter), the page key holds the AI Edit page actions. On the first editor load after an AI site generation it also returns the site_generation and generation_summary keys, and marks the handoff used.',
					'args'                => array(
						'handoff' => array(
							'description' => 'Handoff the editor was opened with, from the sg_ai_handoff URL parameter. Only site_generation is acted on.',
							'type'        => 'string',
						),
						'post_id' => array(
							'description' => 'ID of the post open in the editor.',
							'type'        => 'integer',
						),
					),
				),
				'schema' => array( $this, 'get_block_actions_schema' ),
			)
		);
	}

	/**
	 * Check if a user has permission to use the AI Agent chat
	 *
	 * @param WP_REST_Request $request Full details about the request.
	 * @return bool True if the user may use the AI Agent, false otherwise.
	 */
	public function ai_studio_agent_permissions_check( $request ) {
		return Helper::can_use_agent();
	}

	/**
	 * Get the quick actions for every supported block, for the page and the fallback
	 *
	 * In AI Edit, the AI Edit page actions replace the page list. On the site
	 * generation handoff, also the site_generation actions and the
	 * generation_summary. The handoff welcome_msg and handoff_notice come with the
	 * chat config instead, so the chat shows them from its first render.
	 *
	 * @param WP_REST_Request $request Full details about the request.
	 * @return WP_REST_Response Response object.
	 */
	public function get_block_actions( $request ) {
		$response = array(
			'success' => true,
			'data'    => $this->block_actions->get_all(),
		);

		if ( $this->is_ai_edit( $request ) ) {
			$response['data']['page'] = $this->block_actions->get_ai_edit_page_actions();
		}

		$generation_summary = $this->handoff->consume( (string) $request->get_param( 'handoff' ), (int) $request->get_param( 'post_id' ) );

		if ( null !== $generation_summary ) {
			$response['data']['site_generation']    = $this->block_actions->get_site_generation();
			$response['data']['generation_summary'] = $generation_summary;
		}

		return new WP_REST_Response( $response, 200 );
	}

	/**
	 * Check whether the request comes from an editor opened through AI Edit.
	 *
	 * The chat sends only the handoff parameters, so the editor URL is read from
	 * the referer. Without a referer, the editor gets the regular page actions.
	 *
	 * @param WP_REST_Request $request Full details about the request.
	 * @return bool
	 */
	private function is_ai_edit( $request ): bool {
		$referer = (string) $request->get_header( 'referer' );

		return '' !== $referer && $this->site_editor->is_ai_edit_url( $referer ) && $this->site_editor->is_available();
	}

	/**
	 * Get block actions schema
	 *
	 * @return array
	 */
	public function get_block_actions_schema() {
		return array(
			'$schema'              => 'http://json-schema.org/draft-04/schema#',
			'title'                => 'block-actions',
			'description'          => 'Lists of quick actions keyed by block name, plus the page key used when no block is selected, the fallback key used for any block that is not listed and, on the site generation handoff only, the site_generation key and the generation_summary. The order of each list is the display order.',
			'type'                 => 'object',
			'properties'           => array(
				'generation_summary' => array(
					'description' => 'Summary of the AI site generation, on the site generation handoff only.',
					'type'        => 'object',
					'readonly'    => true,
					'properties'  => array(
						'schema_version' => array(
							'description' => 'Version of the summary format.',
							'type'        => 'integer',
							'readonly'    => true,
						),
						'prompt'         => array(
							'description' => 'Prompt the site was generated from.',
							'type'        => 'string',
							'readonly'    => true,
						),
					),
				),
			),
			'additionalProperties' => array(
				'type'  => 'array',
				'items' => array(
					'type'       => 'object',
					'properties' => array(
						'id'      => array(
							'description' => 'Unique, stable action id in the form <block>.<action>.',
							'type'        => 'string',
							'readonly'    => true,
						),
						'label'   => array(
							'description' => 'Translated button label.',
							'type'        => 'string',
							'readonly'    => true,
						),
						'prompt'  => array(
							'description' => 'Translated text submitted to the agent. It refers to the selected block, whose payload the frontend attaches.',
							'type'        => 'string',
							'readonly'    => true,
						),
						'show_if' => array(
							'description' => 'Condition the frontend evaluates from the block attributes before showing the action, or null to always show it.',
							'type'        => array( 'string', 'null' ),
							'enum'        => array_merge( Block_Actions_Core::SHOW_IF_CONDITIONS, array( null ) ),
							'readonly'    => true,
						),
					),
				),
			),
		);
	}
}
