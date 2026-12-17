<?php
/**
 * Block actions for the AI Site Editor
 *
 * @package SG_AI_Studio
 */

namespace SG_AI_Studio\Block_Actions;

/**
 * Quick actions the chat offers for the block selected in the block editor.
 *
 * Actions are keyed by block name (core/heading, core/image, ...) plus two
 * special keys: `page`, used when no block is selected, and `fallback`, used
 * for any selected block that is not in the map. Variations share their block
 * name, so Row and Stack use `core/group`. The frontend maps `core/button` to
 * `core/buttons`.
 *
 * Each action is an array with:
 *  - id:      Unique, stable id in the form <block>.<action>.
 *  - label:   Translatable button label.
 *  - prompt:  Translatable text submitted to the agent. It refers to "the selected block";
 *             the frontend attaches the selection payload, so the prompt never
 *             embeds block content.
 *  - show_if: One of self::SHOW_IF_CONDITIONS, or null to always show the
 *             action. The frontend evaluates it from the block attributes.
 *
 * The order of each list is the display order.
 *
 * The `site_generation` list is not part of the map: it is added only on the
 * first editor load after an AI site generation (see Site_Generation_Handoff).
 * In AI Edit, the AI Edit page actions replace the `page` list.
 */
class Block_Actions {

	/**
	 * Conditions an action may declare in `show_if`.
	 *
	 * @var string[]
	 */
	const SHOW_IF_CONDITIONS = array(
		'alt_empty',         // Image, cover or media & text has no alt text.
		'caption_empty',     // Image has no caption.
		'link_empty',        // Button URL is empty or #.
		'no_buttons_inside', // Cover has no core/buttons inside.
		'has_text',          // Block has text content. Fallback actions only.
	);

	/**
	 * Get the actions for every supported block, for the page and the fallback.
	 *
	 * @return array Lists of actions keyed by block name, plus `page` and `fallback`.
	 */
	public function get_all(): array {
		return array(
			'page'            => array(
				array(
					'id'      => 'page.change_layout',
					'label'   => __( 'Change page layout', 'sg-ai-studio' ),
					'prompt'  => __( 'Propose 2-3 different layout directions for this page (section order, column structure, hero style). Keep all existing content. Do not change anything until I pick one.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'page.new_page',
					'label'   => __( 'Create a new page', 'sg-ai-studio' ),
					'prompt'  => __( 'I want to create a new page. Ask me what the page is for, then create it as a draft. Do not modify the page currently open.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'page.improve_copy',
					'label'   => __( 'Improve the copy on this page', 'sg-ai-studio' ),
					'prompt'  => __( 'Improve the copy on this page for clarity, flow and persuasiveness. Keep the meaning, the structure and the layout. Change text only.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'page.scannable',
					'label'   => __( 'Make this page easier to scan', 'sg-ai-studio' ),
					'prompt'  => __( 'Make this page easier to scan. Keep the content and the layout. Split long paragraphs, add subheadings where the topic changes and turn enumerations into lists.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'page.missing',
					'label'   => __( 'What is this page missing?', 'sg-ai-studio' ),
					'prompt'  => __( 'Review this page and tell me which sections or content it is missing for its purpose. Do not change anything - list your suggestions and I will pick.', 'sg-ai-studio' ),
					'show_if' => null,
				),
			),
			'core/paragraph'  => array(
				array(
					'id'      => 'paragraph.fix',
					'label'   => __( 'Fix grammar and clarity', 'sg-ai-studio' ),
					'prompt'  => __( 'Fix the grammar, spelling and clarity of the selected paragraph. Keep the meaning, tone and length.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'paragraph.shorter',
					'label'   => __( 'Make it shorter', 'sg-ai-studio' ),
					'prompt'  => __( 'Make the selected paragraph about half as long. Keep the key message.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'paragraph.expand',
					'label'   => __( 'Expand with more detail', 'sg-ai-studio' ),
					'prompt'  => __( 'Expand the selected paragraph with more useful detail, consistent with the rest of the page. Roughly double the length.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'paragraph.simplify',
					'label'   => __( 'Simplify for easier reading', 'sg-ai-studio' ),
					'prompt'  => __( 'Rewrite the selected paragraph in plain language with short sentences. Keep the meaning.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'paragraph.to_list',
					'label'   => __( 'Turn into a bulleted list', 'sg-ai-studio' ),
					'prompt'  => __( 'Convert the selected paragraph into a bulleted list. One point per item, keep the meaning.', 'sg-ai-studio' ),
					'show_if' => null,
				),
			),
			'core/heading'    => array(
				array(
					'id'      => 'heading.benefit',
					'label'   => __( 'Rewrite as a benefit for the reader', 'sg-ai-studio' ),
					'prompt'  => __( 'Rewrite the selected heading so it states the benefit for the reader. Keep the heading level.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'heading.alternatives',
					'label'   => __( 'Give me 5 alternatives', 'sg-ai-studio' ),
					'prompt'  => __( 'Suggest 5 alternative versions of the selected heading with different angles. Do not change the page until I pick one.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'heading.shorter',
					'label'   => __( 'Make it shorter', 'sg-ai-studio' ),
					'prompt'  => __( 'Shorten the selected heading to 6 words or fewer. Keep the meaning and the heading level.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'heading.add_paragraph',
					'label'   => __( 'Add a supporting paragraph below', 'sg-ai-studio' ),
					'prompt'  => __( 'Add a short paragraph directly below the selected heading that supports it, consistent with the rest of the page.', 'sg-ai-studio' ),
					'show_if' => null,
				),
			),
			'core/list'       => array(
				array(
					'id'      => 'list.polish',
					'label'   => __( 'Polish and make items consistent', 'sg-ai-studio' ),
					'prompt'  => __( 'Polish the selected list so all items are consistent in structure, tense, length and punctuation. Keep the meaning.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'list.more',
					'label'   => __( 'Add more items', 'sg-ai-studio' ),
					'prompt'  => __( 'Add 2-3 more relevant items to the selected list, in the same style.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'list.shorter',
					'label'   => __( 'Make each item shorter', 'sg-ai-studio' ),
					'prompt'  => __( 'Shorten each item in the selected list. Keep the meaning of every item.', 'sg-ai-studio' ),
					'show_if' => null,
				),
			),
			'core/image'      => array(
				array(
					'id'      => 'image.alt',
					'label'   => __( 'Write alt text', 'sg-ai-studio' ),
					'prompt'  => __( 'Write descriptive alt text for the selected image based on what it shows and the surrounding content.', 'sg-ai-studio' ),
					'show_if' => 'alt_empty',
				),
				array(
					'id'      => 'image.regenerate',
					'label'   => __( 'Regenerate this image', 'sg-ai-studio' ),
					'prompt'  => __( 'Generate a new image to replace the selected one. Keep the same subject, style and aspect ratio, and fit it to the surrounding content.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'image.edit',
					'label'   => __( 'Edit this image', 'sg-ai-studio' ),
					'prompt'  => __( 'I want to edit the selected image. Ask me what to change.', 'sg-ai-studio' ),
					'show_if' => null,
				),
			),
			'core/cover'      => array(
				array(
					'id'      => 'cover.rewrite',
					'label'   => __( 'Rewrite the headline and text', 'sg-ai-studio' ),
					'prompt'  => __( 'Rewrite the headline and text inside the selected cover section to be clearer and more compelling. Keep the layout, buttons and image.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'cover.regenerate_bg',
					'label'   => __( 'Regenerate the background image', 'sg-ai-studio' ),
					'prompt'  => __( 'Generate a new background image for the selected cover section that fits its text. Keep the overlay and layout.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'cover.readability',
					'label'   => __( 'Make the text easier to read', 'sg-ai-studio' ),
					'prompt'  => __( 'Improve the readability of the text in the selected cover section by adjusting the overlay opacity or the text color. Use the theme palette. Do not change the text.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'cover.add_cta',
					'label'   => __( 'Add a call-to-action button', 'sg-ai-studio' ),
					'prompt'  => __( 'Add a call-to-action button to the selected cover section, below the text. Write a label that fits and link it to the most relevant page on this site.', 'sg-ai-studio' ),
					'show_if' => 'no_buttons_inside',
				),
				array(
					'id'      => 'cover.full_screen',
					'label'   => __( 'Make it full screen', 'sg-ai-studio' ),
					'prompt'  => __( 'Make the selected cover section full screen height.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'cover.alt',
					'label'   => __( 'Write alt text', 'sg-ai-studio' ),
					'prompt'  => __( 'Write descriptive alt text for the background image of the selected cover section.', 'sg-ai-studio' ),
					'show_if' => 'alt_empty',
				),
			),
			'core/buttons'    => array(
				array(
					'id'      => 'buttons.link',
					'label'   => __( 'Link it to the most relevant page', 'sg-ai-studio' ),
					'prompt'  => __( "Link the selected button to the most relevant page on this site based on its label. Pick from the site's existing pages and tell me which one you chose.", 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'buttons.label',
					'label'   => __( 'Rewrite the label to get more clicks', 'sg-ai-studio' ),
					'prompt'  => __( 'Rewrite the label of the selected button to be clearer and more action-driven. Keep it to 2-4 words.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'buttons.secondary',
					'label'   => __( 'Add a secondary button', 'sg-ai-studio' ),
					'prompt'  => __( "Add a secondary button next to the selected one, using the theme's outline style. Write a label that complements the first one and link it to the most relevant page.", 'sg-ai-studio' ),
					'show_if' => null,
				),
			),
			'core/group'      => array(
				array(
					'id'      => 'group.rewrite',
					'label'   => __( 'Rewrite this section', 'sg-ai-studio' ),
					'prompt'  => __( 'Rewrite all text in the selected section to be clearer and more compelling. Keep the layout, images and buttons.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'group.background',
					'label'   => __( 'Give it a contrasting background', 'sg-ai-studio' ),
					'prompt'  => __( 'Give the selected section a background color that contrasts with the sections around it. Use the theme palette and keep the text readable.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'group.columns',
					'label'   => __( 'Split into columns', 'sg-ai-studio' ),
					'prompt'  => __( 'Rearrange the content of the selected section into columns. Keep all content.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'group.spacing',
					'label'   => __( 'Add more breathing room', 'sg-ai-studio' ),
					'prompt'  => __( "Increase the padding of the selected section by one step on the theme's spacing scale.", 'sg-ai-studio' ),
					'show_if' => null,
				),
			),
			'core/columns'    => array(
				array(
					'id'      => 'columns.add',
					'label'   => __( 'Add a column with matching content', 'sg-ai-studio' ),
					'prompt'  => __( 'Add one more column to the selected columns block, with content that matches the structure and style of the existing columns.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'columns.consistent',
					'label'   => __( 'Make the columns consistent', 'sg-ai-studio' ),
					'prompt'  => __( 'Make the columns in the selected block consistent: same structure and similar text length. Keep the meaning of each.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'columns.rewrite',
					'label'   => __( 'Rewrite all columns', 'sg-ai-studio' ),
					'prompt'  => __( 'Rewrite the text in all columns of the selected block to be clearer and more compelling. Keep the structure.', 'sg-ai-studio' ),
					'show_if' => null,
				),
			),
			'core/media-text' => array(
				array(
					'id'      => 'media_text.rewrite',
					'label'   => __( 'Rewrite the text', 'sg-ai-studio' ),
					'prompt'  => __( 'Rewrite the text in the selected media & text block to be clearer and more compelling. Keep the image and layout.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'media_text.regenerate',
					'label'   => __( 'Regenerate the image', 'sg-ai-studio' ),
					'prompt'  => __( 'Generate a new image for the selected media & text block that fits its text. Keep the aspect ratio.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'media_text.alt',
					'label'   => __( 'Write alt text', 'sg-ai-studio' ),
					'prompt'  => __( 'Write descriptive alt text for the image in the selected media & text block.', 'sg-ai-studio' ),
					'show_if' => 'alt_empty',
				),
			),
			'core/gallery'    => array(
				array(
					'id'      => 'gallery.alt',
					'label'   => __( 'Write alt text for all images', 'sg-ai-studio' ),
					'prompt'  => __( 'Write descriptive alt text for every image in the selected gallery that does not have one.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'gallery.captions',
					'label'   => __( 'Write captions for all images', 'sg-ai-studio' ),
					'prompt'  => __( 'Write a short caption for every image in the selected gallery.', 'sg-ai-studio' ),
					'show_if' => null,
				),
				array(
					'id'      => 'gallery.intro',
					'label'   => __( 'Add an intro paragraph above', 'sg-ai-studio' ),
					'prompt'  => __( 'Add a short paragraph directly above the selected gallery that introduces it, consistent with the rest of the page.', 'sg-ai-studio' ),
					'show_if' => null,
				),
			),
			'fallback'        => array(
				array(
					'id'      => 'fallback.rewrite',
					'label'   => __( 'Rewrite', 'sg-ai-studio' ),
					'prompt'  => __( 'Rewrite the text in the selected block to be clearer and more compelling. Keep the meaning and structure.', 'sg-ai-studio' ),
					'show_if' => 'has_text',
				),
				array(
					'id'      => 'fallback.explain',
					'label'   => __( 'Explain what this block does', 'sg-ai-studio' ),
					'prompt'  => __( 'Explain what the selected block is and what I can do with it. Do not change anything.', 'sg-ai-studio' ),
					'show_if' => null,
				),
			),
		);
	}

	/**
	 * Get the page actions offered in AI Edit, when no block is selected.
	 *
	 * @return array The list of actions that replaces `page` in AI Edit.
	 */
	public function get_ai_edit_page_actions(): array {
		return array(
			array(
				'id'      => 'page.create_full_page',
				'label'   => __( 'Create full page', 'sg-ai-studio' ),
				'prompt'  => __( 'Help me build this page into a complete page. Ask me what the page is for and who it is for, then propose the sections it needs. Once I confirm, build all sections on this page, keeping any content that is already here.', 'sg-ai-studio' ),
				'show_if' => null,
			),
			array(
				'id'      => 'page.change_layout',
				'label'   => __( 'Change page Layout', 'sg-ai-studio' ),
				'prompt'  => __( 'Propose 2-3 different layout directions for this page (section order, column structure, hero style). Keep all existing content. Do not change anything until I pick one.', 'sg-ai-studio' ),
				'show_if' => null,
			),
			array(
				'id'      => 'page.styling',
				'label'   => __( 'Styling & Colors', 'sg-ai-studio' ),
				'prompt'  => __( 'Suggest 2-3 style directions for this page (color palette, typography, spacing, button style) that fit its content. Do not change anything until I pick one.', 'sg-ai-studio' ),
				'show_if' => null,
			),
			array(
				'id'      => 'page.add_section',
				'label'   => __( 'Add new section', 'sg-ai-studio' ),
				'prompt'  => __( 'I want to add a new section to this page. Ask me what it should contain and where it should go, then add it in the same style as the rest of the page.', 'sg-ai-studio' ),
				'show_if' => null,
			),
		);
	}

	/**
	 * Get the actions offered on the first editor load after an AI site generation.
	 *
	 * @return array The `site_generation` list of actions.
	 */
	public function get_site_generation(): array {
		return array(
			array(
				'id'      => 'site_generation.overview',
				'label'   => __( 'What did you build for me?', 'sg-ai-studio' ),
				'prompt'  => __( 'Give me a short overview of the site you just built for me: which pages it has and what each one is for. Then tell me the first 3 things worth customizing. Do not change anything.', 'sg-ai-studio' ),
				'show_if' => null,
			),
			array(
				'id'      => 'site_generation.images',
				'label'   => __( 'Regenerate the images to fit my business', 'sg-ai-studio' ),
				'prompt'  => __( 'Regenerate the images on this page so they fit my business as described in the site generation summary. Keep their size and position.', 'sg-ai-studio' ),
				'show_if' => null,
			),
			array(
				'id'      => 'site_generation.missing_pages',
				'label'   => __( 'What pages is my site missing?', 'sg-ai-studio' ),
				'prompt'  => __( 'Based on my business and the site generation summary, tell me which pages my site is missing (for example Contact, Privacy Policy, Services). Do not create anything until I pick.', 'sg-ai-studio' ),
				'show_if' => null,
			),
			array(
				'id'      => 'site_generation.launch_ready',
				'label'   => __( 'Is my site ready to launch?', 'sg-ai-studio' ),
				'prompt'  => __( 'Check whether my site is ready to launch: missing pages, placeholder content, empty contact details, site title and tagline. List what is missing and offer to fix each item. Do not change anything yet.', 'sg-ai-studio' ),
				'show_if' => null,
			),
		);
	}
}
