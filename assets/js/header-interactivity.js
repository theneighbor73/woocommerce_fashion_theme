import { getContext, getElement, store } from '@wordpress/interactivity';

let frameRequested = false;

const { state, actions } = store('alice/header', {
	state: {
		isHidden: false,
		lastScrollY: 0,
	},
	actions: {
		queueHeaderUpdate() {
			if (frameRequested) {
				return;
			}

			frameRequested = true;
			window.requestAnimationFrame(() => {
				frameRequested = false;
				actions.updateHeaderVisibility();
			});
		},
		updateHeaderVisibility() {
			const currentY = window.scrollY;

			if (currentY <= 8) {
				state.isHidden = false;
			} else if (currentY > state.lastScrollY + 4) {
				state.isHidden = true;
			} else if (currentY < state.lastScrollY - 4) {
				state.isHidden = false;
			}

			state.lastScrollY = currentY;
		},
		revealHeader() {
			state.isHidden = false;
		},
	},
});

const compactViewport = window.matchMedia('(max-width: 599px)');
const mediumTouchViewport = window.matchMedia(
	'(min-width: 600px) and (max-width: 839px) and (pointer: coarse)'
);
const quickTapWindow = 350;

function syncCategoryDisclosure() {
	document.querySelectorAll('.site-header__categories.is-enhanced').forEach((menu) => {
		menu.open = !compactViewport.matches;
	});
}

compactViewport.addEventListener('change', syncCategoryDisclosure);

function getCategoryMenu() {
	return getElement().ref;
}

store('alice/header-categories', {
	callbacks: {
		initialize() {
			const menu = getCategoryMenu();
			menu.classList.add('is-enhanced');

			// Keep the full tree visible as a no-script fallback; collapse it only
			// after the native compact disclosure is ready to control it.
			if (compactViewport.matches) {
				menu.open = false;
			}
		},
	},
	actions: {
		handleClick(event) {
			const menu = getCategoryMenu();
			const link = event.target.closest(
				'.wc-block-product-categories-list--depth-0 > .wc-block-product-categories-list-item > a'
			);

			if (!link || !mediumTouchViewport.matches || 0 === event.detail) {
				return;
			}

			const item = link.parentElement;
			if (!item.querySelector(':scope > .wc-block-product-categories-list')) {
				return;
			}

			const context = getContext();
			const now = Date.now();

			if (context.lastTopLevelHref === link.href) {
				if (now - context.lastTopLevelTap <= quickTapWindow) {
					// A quick second tap follows the category's native destination.
					context.lastTopLevelHref = '';
					context.lastTopLevelTap = 0;
					return;
				}

				event.preventDefault();
				item.classList.remove('is-expanded');
				item.classList.add('is-collapsed');
				context.lastTopLevelHref = '';
				context.lastTopLevelTap = 0;
				return;
			}

			event.preventDefault();
			menu.querySelectorAll(
				'.wc-block-product-categories-list--depth-0 > .wc-block-product-categories-list-item'
			).forEach((expandedItem) => {
				expandedItem.classList.remove('is-expanded');
				expandedItem.classList.remove('is-collapsed');
			});
			item.classList.add('is-expanded');
			context.lastTopLevelHref = link.href;
			context.lastTopLevelTap = now;
		},
		handleDocumentClick(event) {
			const menu = getCategoryMenu();

			if (compactViewport.matches && menu.open && !menu.contains(event.target)) {
				menu.open = false;
			}
		},
		handleFocusOut(event) {
			const collapsedItem = event.target.closest(
				'.wc-block-product-categories-list--depth-0 > .wc-block-product-categories-list-item.is-collapsed'
			);

			if (collapsedItem && !collapsedItem.contains(event.relatedTarget)) {
				collapsedItem.classList.remove('is-collapsed');
			}
		},
		handlePointerOver(event) {
			const collapsedItem = event.target.closest(
				'.wc-block-product-categories-list--depth-0 > .wc-block-product-categories-list-item.is-collapsed'
			);

			collapsedItem?.classList.remove('is-collapsed');
		},
		handleDocumentKeydown(event) {
			if ('Escape' !== event.key) {
				return;
			}

			const menu = getCategoryMenu();
			if (compactViewport.matches && menu.open) {
				menu.open = false;
				menu.querySelector('.site-header__categories-toggle')?.focus();
				return;
			}

			const focusedItem = document.activeElement?.closest(
				'.wc-block-product-categories-list--depth-0 > .wc-block-product-categories-list-item'
			);
			menu.querySelectorAll('.is-expanded').forEach((expandedItem) => {
				expandedItem.classList.remove('is-expanded');
			});
			focusedItem?.classList.add('is-collapsed');
			focusedItem?.querySelector(':scope > a')?.focus();
		},
	},
});
