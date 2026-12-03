/*
 * Carousel initialisation for Elezone.
 *
 * The original static HTML never called .owlCarousel(), which left every
 * Owl slider hidden (Owl's CSS sets display:none until .owl-loaded is added).
 * This file fixes that and works with dynamically rendered markup as well.
 */
(function ($) {
	"use strict";

	function initCarousels() {

		// Main hero slider
		if ($('#owl-mainslider').length && !$('#owl-mainslider').hasClass('owl-loaded')) {
			$('#owl-mainslider').owlCarousel({
				items: 1,
				loop: true,
				autoplay: true,
				autoplayTimeout: 6000,
				autoplayHoverPause: true,
				smartSpeed: 800,
				nav: true,
				dots: true,
				rtl: true,
				navText: [
					'<i class="fal fa-angle-right"></i>',
					'<i class="fal fa-angle-left"></i>'
				]
			});
		}

		// Interior decoration projects carousel
		if ($('.owl-decoproject').length && !$('.owl-decoproject').hasClass('owl-loaded')) {
			$('.owl-decoproject').owlCarousel({
				loop: true,
				rtl: true,
				margin: 15,
				smartSpeed: 600,
				nav: true,
				dots: false,
				navText: [
					'<i class="fal fa-angle-right"></i>',
					'<i class="fal fa-angle-left"></i>'
				],
				responsive: {
					0:    { items: 1 },
					576:  { items: 2 },
					992:  { items: 3 },
					1200: { items: 4 }
				}
			});
		}

		// Facade projects carousel
		if ($('.owl-outproject').length && !$('.owl-outproject').hasClass('owl-loaded')) {
			$('.owl-outproject').owlCarousel({
				loop: true,
				rtl: true,
				margin: 15,
				smartSpeed: 600,
				nav: true,
				dots: false,
				navText: [
					'<i class="fal fa-angle-right"></i>',
					'<i class="fal fa-angle-left"></i>'
				],
				responsive: {
					0:    { items: 1 },
					576:  { items: 2 },
					992:  { items: 3 },
					1200: { items: 4 }
				}
			});
		}

		// Homepage selected products carousel
		$('.owl-home-products').each(function () {
			var $slider = $(this);
			if ($slider.hasClass('owl-loaded')) {
				return;
			}

			var autoplay      = String($slider.data('autoplay')) === '1' || $slider.data('autoplay') === true;
			var autoplaySpeed = parseInt($slider.data('autoplay-speed'), 10) || 4000;
			var colsDesktop   = parseInt($slider.data('cols-desktop'), 10) || 4;
			var colsTablet    = parseInt($slider.data('cols-tablet'), 10) || 2;
			var colsMobile    = parseInt($slider.data('cols-mobile'), 10) || 1;
			var showNav       = $slider.data('nav') !== undefined
				? (String($slider.data('nav')) === '1' || $slider.data('nav') === true)
				: true;
			var showDots      = $slider.data('dots') !== undefined
				? (String($slider.data('dots')) === '1' || $slider.data('dots') === true)
				: false;

			$slider.owlCarousel({
				loop: true,
				rtl: true,
				margin: 24,
				smartSpeed: 600,
				autoplay: autoplay,
				autoplayTimeout: autoplaySpeed,
				autoplayHoverPause: true,
				nav: showNav,
				dots: showDots,
				navText: [
					'<i class="fal fa-angle-right"></i>',
					'<i class="fal fa-angle-left"></i>'
				],
				responsive: {
					0:    { items: colsMobile },
					576:  { items: colsTablet },
					992:  { items: Math.max(colsTablet, Math.min(colsDesktop, 3)) },
					1200: { items: colsDesktop }
				}
			});
		});
	}

	function initHeaderSearch() {
			$(document).on('click', '.m_search', function (e) {
				e.preventDefault();
				e.stopPropagation();
				var $searchWrap = $(this).closest('.menu_wrapper, .mobnav, header').find('form.search_wrap').first();
				if (!$searchWrap.length) {
					$searchWrap = $('form.search_wrap').first();
				}
				var willOpen = !$searchWrap.hasClass('active');
				$('form.search_wrap').removeClass('active');
				if (willOpen) {
					$searchWrap.addClass('active');
					$searchWrap.find('input[type="text"], input[type="search"]').first().trigger('focus');
				}
			});

			$(document).on('click', 'form.search_wrap', function (e) {
				e.stopPropagation();
			});

			$(document).on('click', function () {
				$('form.search_wrap').removeClass('active');
			});

			$(document).on('keydown', function (e) {
				if (e.key === 'Escape') {
					$('form.search_wrap').removeClass('active');
				}
			});
		}

		function initMobileMenu() {
				var $body = $('body');

				// Inject expand arrows for mobile submenus if not already present
				$('#of-mobile-nav .menu-item-has-children').each(function () {
					var $item = $(this);
					if (!$item.children('.explain-menu').length) {
						$item.append('<span class="explain-menu" aria-hidden="true"><i class="fal fa-angle-down"></i></span>');
					}
				});

				// Open off-canvas menu
				$(document).on('click', '#of-trigger', function (e) {
					e.preventDefault();
					e.stopPropagation();
					$body.addClass('mobile-js-menu lock-scroll');
					$('.of-site-mask').addClass('active');
				});

				// Close off-canvas menu via close button or backdrop mask
				$(document).on('click', '#of-close-off-canvas, .of-site-mask', function (e) {
					e.preventDefault();
					$body.removeClass('mobile-js-menu lock-scroll');
					$('.of-site-mask').removeClass('active');
				});

				// Toggle submenus in mobile menu
				$(document).on('click', '#of-mobile-nav .explain-menu', function (e) {
					e.preventDefault();
					e.stopPropagation();
					var $parent = $(this).closest('li');
					$parent.toggleClass('show-sub-menu');
					$parent.children('.sub-menu').stop(true, true).slideToggle(200);
				});

				// Close on Escape key
				$(document).on('keydown', function (e) {
					if (e.key === 'Escape' && $body.hasClass('mobile-js-menu')) {
						$body.removeClass('mobile-js-menu lock-scroll');
						$('.of-site-mask').removeClass('active');
					}
				});
  }

  $(document).ready(function () {
		initCarousels();
		initHeaderSearch();
		initMobileMenu();
	});

	// ============================================================
	// Price Range Slider (Shop Sidebar)
	// ============================================================
	document.addEventListener('DOMContentLoaded', function() {
		const sliderMin = document.getElementById('elezone-slider-min');
		const sliderMax = document.getElementById('elezone-slider-max');
		const inputMin = document.getElementById('elezone-min-price');
		const inputMax = document.getElementById('elezone-max-price');
		const btnApply = document.getElementById('elezone-apply-price');

		if (!sliderMin || !sliderMax) return;

		const minBound = parseFloat(sliderMin.getAttribute('min'));
		const maxBound = parseFloat(sliderMin.getAttribute('max'));
		const step = (maxBound - minBound) / 100;

		function formatNumber(num) {
			return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		}

		function updateRange() {
			let minVal = parseFloat(sliderMin.value);
			let maxVal = parseFloat(sliderMax.value);

			if (minVal > maxVal - step) {
				minVal = maxVal - step;
				sliderMin.value = minVal;
			}

			const percentMin = ((minVal - minBound) / (maxBound - minBound)) * 100;
			const percentMax = ((maxVal - minBound) / (maxBound - minBound)) * 100;

			// Apply gradient to the track of the max slider to create the highlight effect
			if (sliderMax) {
				const activeColor = getComputedStyle(document.documentElement).getPropertyValue('--ez-arc-accent').trim() || '#fdb900';
				const inactiveColor = '#e0e0e0';
				const gradient = `linear-gradient(to right, ${inactiveColor} ${percentMin}%, ${activeColor} ${percentMin}%, ${activeColor} ${percentMax}%, ${inactiveColor} ${percentMax}%)`;
				sliderMax.style.background = 'transparent';
				// For Webkit
				sliderMax.style.setProperty('--track-bg', gradient);
			}

			if (inputMin) inputMin.value = formatNumber(Math.round(minVal));
			if (inputMax) inputMax.value = formatNumber(Math.round(maxVal));
		}

		sliderMin.addEventListener('input', updateRange);
		sliderMax.addEventListener('input', updateRange);

		if (inputMin) {
			inputMin.addEventListener('input', function() {
				let rawVal = this.value.replace(/,/g, '');
				let val = parseFloat(rawVal) || minBound;
				if (val < minBound) val = minBound;
				if (val > maxBound) val = maxBound;
				this.value = formatNumber(val);
				sliderMin.value = val;
				updateRange();
			});
		}

		if (inputMax) {
			inputMax.addEventListener('input', function() {
				let rawVal = this.value.replace(/,/g, '');
				let val = parseFloat(rawVal) || maxBound;
				if (val < minBound) val = minBound;
				if (val > maxBound) val = maxBound;
				this.value = formatNumber(val);
				sliderMax.value = val;
				updateRange();
			});
		}

		if (btnApply) {
			btnApply.addEventListener('click', function() {
				const url = new URL(window.location.href);
				const cleanMin = inputMin ? inputMin.value.replace(/,/g, '') : sliderMin.value;
				const cleanMax = inputMax ? inputMax.value.replace(/,/g, '') : sliderMax.value;
				url.searchParams.set('min_price', cleanMin);
				url.searchParams.set('max_price', cleanMax);
				url.searchParams.delete('paged');
				window.location.href = url.toString();
			});
		}

		// Initial setup
		updateRange();
	});
})(jQuery);
