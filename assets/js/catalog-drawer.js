import 'woocommerce/product-filters';
import { getContext, getElement, store } from '@wordpress/interactivity';


const dialogs = new WeakMap();
const focusable = 'button, a[href], input, select, textarea, [tabindex]:not([tabindex="-1"])';
const tabbables = (dialog) => [...dialog.querySelectorAll(focusable)]
	.filter((el) => !el.disabled && el.getClientRects().length && getComputedStyle(el).visibility !== 'hidden');

// Track the existing hide-on-scroll header without changing its behavior.
const updateOffset = () => {
	const header = document.querySelector('.site-header');
	document.documentElement.style.setProperty('--alice-catalog-header-offset', `${Math.max(0, header?.getBoundingClientRect().bottom || 0)}px`);
};
window.addEventListener('scroll', updateOffset, { passive: true });
window.addEventListener('resize', updateOffset);
updateOffset();
// Header transform transitions continue after the last scroll event.
const header = document.querySelector('.site-header');
header?.addEventListener('transitionend', updateOffset);

const native = store('woocommerce/product-filters');
const { actions } = store('alice-theme/catalog-drawer', {
	actions: {
		open() { native.actions.openOverlay(); actions.sync(); },
		close() { native.actions.closeOverlay(); actions.sync(); },
		escape(event) { if (event.key === 'Escape') actions.close(); },
		sync() {

			const ref = getElement().ref.closest('.catalog-filters--drawer');
			if (!ref) return;
			const open = !!getContext('woocommerce/product-filters').isOverlayOpened;
			document.body.style.overflow = open ? 'hidden' : 'auto';
			let entry = dialogs.get(ref);
			if (open && !entry) {
				const dialog = ref.querySelector('[role="dialog"]');
				const trigger = ref.querySelector('.wc-block-product-filters__open-overlay');
				const inerted = [];
				let node = dialog;
				while (node && node !== document.body) {
					for (const sibling of node.parentElement.children) {
						if (sibling !== node && !sibling.inert && !['SCRIPT', 'STYLE', 'LINK'].includes(sibling.tagName)) {
							sibling.inert = true;
							inerted.push(sibling);
						}
					}
					node = node.parentElement;
				}
				const trap = (event) => {
					if (event.key !== 'Tab') return;
					const items = tabbables(dialog);
					const first = items[0];
					const last = items.at(-1);
					if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
					else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
				};
				dialog.setAttribute('aria-modal', 'true');
				trigger.setAttribute('aria-expanded', 'true');
				dialog.addEventListener('keydown', trap);
				entry = { dialog, trigger, inerted, trap };
				dialogs.set(ref, entry);
				requestAnimationFrame(() => tabbables(dialog)[0]?.focus({ preventScroll: true }));
			} else if (!open && entry) {
				entry.inerted.forEach((el) => { el.inert = false; });
				entry.dialog.removeAttribute('aria-modal');
				entry.trigger.setAttribute('aria-expanded', 'false');
				entry.dialog.removeEventListener('keydown', entry.trap);
				dialogs.delete(ref);
				entry.trigger.focus({ preventScroll: true });
			}
		},
	},
});
