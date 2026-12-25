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
	'(min-width: 600px) and (any-pointer: coarse)'
);
const quickTapWindow = 250;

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
		handlePointerDown(event) {
			getContext().lastPointerType = event.pointerType;
		},
		handleClick(event) {
			const menu = getCategoryMenu();
			const context = getContext();
			const link = event.target.closest(
				':is(.wc-block-product-categories-list--depth-0, .site-header__navigation-list--depth-0) > :is(.wc-block-product-categories-list-item, .site-header__navigation-item) > a'
			);

			// Trust the preceding pointerdown: some mobile browsers expose a
			// synthesized click as a mouse click even when the user tapped.
			const pointerType = context.lastPointerType || event.pointerType;
			context.lastPointerType = '';
			if (event.target.closest('[data-header-submenu-only]')) {
				event.preventDefault();
			}

			if (
				!link ||
				!mediumTouchViewport.matches ||
				'touch' !== pointerType ||
				0 === event.detail
			) {
				context.lastTopLevelHref = '';
				context.lastTopLevelTap = 0;
				return;
			}

			const item = link.parentElement;
			if (!item.querySelector(':scope > :is(.wc-block-product-categories-list, .site-header__navigation-list)')) {
				context.lastTopLevelHref = '';
				context.lastTopLevelTap = 0;
				return;
			}

			const now = performance.now();
			if (context.lastTopLevelHref === link.href) {
				const isQuickSecondTap = now - context.lastTopLevelTap <= quickTapWindow;
				context.lastTopLevelHref = '';
				context.lastTopLevelTap = 0;

				if (isQuickSecondTap) {
					return;
				}

				event.preventDefault();
				item.classList.remove('is-expanded');
				item.classList.add('is-collapsed');
				return;
			}

			if (item.classList.contains('is-expanded')) {
				event.preventDefault();
				item.classList.remove('is-expanded');
				item.classList.add('is-collapsed');
				return;
			}

			event.preventDefault();
			menu.querySelectorAll(
				':is(.wc-block-product-categories-list--depth-0, .site-header__navigation-list--depth-0) > :is(.wc-block-product-categories-list-item, .site-header__navigation-item)'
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

			if (!menu.contains(event.target)) {
				const context = getContext();
				context.lastTopLevelHref = '';
				context.lastTopLevelTap = 0;
				context.lastPointerType = '';
				menu.querySelector('.is-expanded > a, .is-collapsed > a')?.blur();
				menu.querySelectorAll('.is-expanded, .is-collapsed').forEach((item) => {
					item.classList.remove('is-expanded', 'is-collapsed');
				});
			}

			if (compactViewport.matches && menu.open && !menu.contains(event.target)) {
				menu.open = false;
			}
		},
		handleFocusOut(event) {
			const collapsedItem = event.target.closest(
				':is(.wc-block-product-categories-list--depth-0, .site-header__navigation-list--depth-0) > :is(.wc-block-product-categories-list-item, .site-header__navigation-item).is-collapsed'
			);

			if (collapsedItem && !collapsedItem.contains(event.relatedTarget)) {
				collapsedItem.classList.remove('is-collapsed');
			}
		},
		handlePointerOver(event) {
			if (mediumTouchViewport.matches || 'mouse' !== event.pointerType) {
				return;
			}

			getCategoryMenu()
				.querySelectorAll(':is(.wc-block-product-categories-list--depth-0, .site-header__navigation-list--depth-0) > :is(.wc-block-product-categories-list-item, .site-header__navigation-item).is-collapsed')
				.forEach((collapsedItem) => collapsedItem.classList.remove('is-collapsed'));
		},
		handleDocumentKeydown(event) {
			if ('Escape' !== event.key) {
				return;
			}

			const menu = getCategoryMenu();
			const context = getContext();
			context.lastTopLevelHref = '';
			context.lastTopLevelTap = 0;
			if (compactViewport.matches && menu.open) {
				menu.open = false;
				menu.querySelector('.site-header__categories-toggle')?.focus();
				return;
			}

			const focusedItem = document.activeElement?.closest(
				':is(.wc-block-product-categories-list--depth-0, .site-header__navigation-list--depth-0) > :is(.wc-block-product-categories-list-item, .site-header__navigation-item)'
			);
			menu.querySelectorAll('.is-expanded').forEach((expandedItem) => {
				expandedItem.classList.remove('is-expanded');
				expandedItem.classList.add('is-collapsed');
			});
			focusedItem?.classList.add('is-collapsed');
			focusedItem?.querySelector(':scope > a')?.focus();
		},
	},
});
