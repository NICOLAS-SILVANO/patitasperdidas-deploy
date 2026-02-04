import './bootstrap';
import * as bootstrap from 'bootstrap';

const enableNavAnimations = () => {
	const navItems = document.querySelectorAll('.home-nav__item');

	if (!navItems.length) {
		return;
	}

	const mobileQuery = window.matchMedia('(max-width: 768px)');
	const isMobile = () => mobileQuery.matches;
	const closeAll = () => navItems.forEach((item) => item.classList.remove('is-open'));

	navItems.forEach((item) => {
		const trigger = item.querySelector('.home-nav__trigger');
		if (!trigger) {
			return;
		}

		const open = () => item.classList.add('is-open');
		const close = () => item.classList.remove('is-open');

		trigger.addEventListener('click', (event) => {
			if (!isMobile()) {
				return;
			}
			event.preventDefault();
			const wasOpen = item.classList.contains('is-open');
			closeAll();
			if (!wasOpen) {
				open();
			}
		});

		item.addEventListener('mouseenter', () => {
			if (isMobile()) {
				return;
			}
			open();
		});

		item.addEventListener('mouseleave', () => {
			if (isMobile()) {
				return;
			}
			close();
		});

		item.addEventListener('focusin', () => {
			if (isMobile()) {
				return;
			}
			open();
		});

		item.addEventListener('focusout', () => {
			if (isMobile()) {
				return;
			}
			close();
		});
	});

	document.addEventListener('keyup', (event) => {
		if (event.key === 'Escape') {
			closeAll();
		}
	});

	window.addEventListener('resize', () => {
		if (!isMobile()) {
			closeAll();
		}
	});

	document.addEventListener('click', (event) => {
		if (!isMobile()) {
			return;
		}
		if (event.target.closest('.home-nav__item')) {
			return;
		}
		closeAll();
	});
};

document.addEventListener('DOMContentLoaded', enableNavAnimations);

export { bootstrap };