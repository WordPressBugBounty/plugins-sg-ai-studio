/**
 * AI Site Editor entry points in the block editor.
 *
 * The AI Site Editor panel is the AI Agent chat: it follows the selected
 * block, offers its quick actions and applies the agent's edits. This script
 * only adds the ways in:
 *  - an "AI Site Editor" button in the editor header, in the pinned items
 *    slot, that opens and closes the chat,
 *  - an "AI Site Editor" item in the editor More menu (PluginMoreMenuItem),
 *    that opens it,
 *  - an "Edit with AI" button in the block toolbar (BlockControls), that
 *    opens and closes it.
 * Both buttons show pressed while the chat is open.
 * When the editor is opened through AI Edit, it also collapses the Settings
 * sidebar.
 *
 * @package SG_AI_Studio
 */

(function (wp, config) {
	'use strict';

	if (!wp || !wp.element || !wp.hooks || !wp.compose || !wp.blockEditor || !wp.components || !wp.plugins || !wp.i18n) {
		return;
	}

	if (config && config.locale) {
		try {
			wp.i18n.setLocaleData(typeof config.locale === 'string' ? JSON.parse(config.locale) : config.locale, 'sg-ai-studio');
		} catch (error) {
			// Fall back to the untranslated strings.
		}
	}

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var BlockControls = wp.blockEditor.BlockControls;
	var Button = wp.components.Button;
	var Fill = wp.components.Fill;
	var ToolbarButton = wp.components.ToolbarButton;
	var __ = wp.i18n.__;

	var aiAgentIcon = el(
		'svg',
		{ xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 20 20', width: 24, height: 24, 'aria-hidden': true, focusable: false },
		((config && config.iconPaths) || []).map(function (path, index) {
			return el('path', { key: index, fill: 'currentColor', d: path });
		})
	);

	/* ------------------------------------------------------------------ *
	 * Opening and closing the chat
	 * ------------------------------------------------------------------ */

	/*
	 * The chat listens for these events on window and opens, minimizes or
	 * toggles itself, so its bubble stays available after closing. They are
	 * window events, not the chat's BroadcastChannel, so only the chat in this
	 * tab reacts.
	 */
	var OPEN_CHAT_EVENT = 'sg-ai-studio:open-chat';
	var TOGGLE_CHAT_EVENT = 'sg-ai-studio:toggle-chat';

	function dispatchChatEvent(name) {
		window.dispatchEvent(new window.CustomEvent(name));
	}

	function openChat() {
		dispatchChatEvent(OPEN_CHAT_EVENT);
	}

	function toggleChat() {
		dispatchChatEvent(TOGGLE_CHAT_EVENT);
	}

	/* ------------------------------------------------------------------ *
	 * Whether the chat is open, for the pressed state of the buttons
	 * ------------------------------------------------------------------ */

	/*
	 * The chat sends no event when it opens or closes. While it is open docked
	 * or full screen, it sets one of these classes on <html> to make room
	 * beside the editor, and removes it when minimized or unmounted. The
	 * floating popover sets none, so the buttons show unpressed there.
	 */
	var CHAT_OPEN_CLASSES = ['wpais-docked', 'wpais-full'];

	function isChatOpen() {
		var classes = document.documentElement.classList;

		return CHAT_OPEN_CLASSES.some(function (name) {
			return classes.contains(name);
		});
	}

	// One observer for all buttons, started by the first one that mounts.
	var chatOpenListeners = [];
	var chatOpenObserver = null;

	function subscribeToChatOpen(listener) {
		chatOpenListeners.push(listener);

		if (!chatOpenObserver && window.MutationObserver) {
			chatOpenObserver = new window.MutationObserver(function () {
				var isOpen = isChatOpen();

				chatOpenListeners.slice().forEach(function (notify) {
					notify(isOpen);
				});
			});
			chatOpenObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
		}

		return function () {
			chatOpenListeners = chatOpenListeners.filter(function (notify) {
				return notify !== listener;
			});
		};
	}

	var useState = wp.element.useState;
	var useEffect = wp.element.useEffect;

	// Editors without hooks (before WP 5.2) show the buttons unpressed.
	function useChatOpen() {
		if (!useState || !useEffect) {
			return false;
		}

		var state = useState(isChatOpen);
		var setIsOpen = state[1];

		useEffect(function () {
			// The chat may have changed between the render and this effect.
			setIsOpen(isChatOpen());

			return subscribeToChatOpen(setIsOpen);
		}, []);

		return state[0];
	}

	/* ------------------------------------------------------------------ *
	 * Header button and More menu item
	 * ------------------------------------------------------------------ */

	// Header slot of the pinned plugin items, left of the More menu:
	// PinnedItems/core since WP 6.6, PinnedItems/core/edit-post in WP 5.5 - 6.5.
	// The editor renders only one of them, so the button shows once. Older
	// editors have neither and keep the More menu item only.
	var HEADER_SLOTS = ['PinnedItems/core', 'PinnedItems/core/edit-post'];

	// wp.editor since WP 6.6, wp.editPost before.
	var PluginMoreMenuItem = (wp.editor && wp.editor.PluginMoreMenuItem) || (wp.editPost && wp.editPost.PluginMoreMenuItem);

	function HeaderButton() {
		return el(Button, { icon: aiAgentIcon, label: __('AI Site Editor', 'sg-ai-studio'), isPressed: useChatOpen(), onClick: toggleChat });
	}

	/* ------------------------------------------------------------------ *
	 * AI Edit: Settings sidebar collapsed
	 * ------------------------------------------------------------------ */

	/*
	 * In AI Edit the Settings sidebar starts collapsed, so the chat has the
	 * room. WordPress keeps the sidebar state per user, so the next editor load
	 * opens with it collapsed too, until the user opens it.
	 *
	 * It has to be saved as hidden before the editor first renders. The editor
	 * does not keep which sidebar panel was open, so on every load the sidebar
	 * re-opens its default panel unless the saved state is hidden - after any
	 * plugin effect, which is why closing it once mounted does not hold. Since
	 * WP 6.6 the state is the isComplementaryAreaVisible preference of the core
	 * scope; the saved preferences are loaded by the time this script runs,
	 * and the editor renders on DOM ready. Older editors close it through
	 * closeGeneralSidebar() on DOM ready.
	 */
	function collapseSettingsSidebar() {
		try {
			var preferences = wp.data.dispatch('core/preferences');

			if (preferences && preferences.set) {
				preferences.set('core', 'isComplementaryAreaVisible', false);
			}
		} catch (error) {
			// No preferences store before WP 6.0.
		}

		if (!wp.domReady) {
			return;
		}

		wp.domReady(function () {
			try {
				var editPost = wp.data.dispatch('core/edit-post');

				if (editPost && editPost.closeGeneralSidebar) {
					editPost.closeGeneralSidebar();
				}
			} catch (error) {
				// No post editor store; leave the sidebar as it is.
			}
		});
	}

	if (config && config.isAiEdit && wp.data) {
		collapseSettingsSidebar();
	}

	wp.plugins.registerPlugin('sg-ai-site-editor', {
		icon: aiAgentIcon,
		render: function () {
			return el(
				Fragment,
				null,
				Fill
					? HEADER_SLOTS.map(function (name) {
						return el(Fill, { key: name, name: name }, el(HeaderButton));
					})
					: null,
				PluginMoreMenuItem
					? el(PluginMoreMenuItem, { icon: aiAgentIcon, onClick: openChat }, __('AI Site Editor', 'sg-ai-studio'))
					: null
			);
		}
	});

	/* ------------------------------------------------------------------ *
	 * Block toolbar button, on the selected block only
	 * ------------------------------------------------------------------ */

	function EditWithAiControls() {
		return el(
			BlockControls,
			{ group: 'other' },
			el(ToolbarButton, { icon: aiAgentIcon, label: __('Edit with AI', 'sg-ai-studio'), isActive: useChatOpen(), onClick: toggleChat })
		);
	}

	// Always the same element tree, so selecting a block never remounts its
	// edit component; unselected blocks render nothing extra.
	var withSiteEditor = wp.compose.createHigherOrderComponent(function (BlockEdit) {
		return function (props) {
			return el(
				Fragment,
				null,
				el(BlockEdit, props),
				props.isSelected ? el(EditWithAiControls) : null
			);
		};
	}, 'withSiteEditor');

	wp.hooks.addFilter('editor.BlockEdit', 'sg-ai-studio/site-editor', withSiteEditor);
})(window.wp, window.sgAiSiteEditor);
