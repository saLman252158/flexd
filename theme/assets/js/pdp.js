/**
 * PDP size selector + quantity stepper.
 *
 * Selecting a size swaps the displayed price, the ADD TO CART amount, the
 * hidden variation_id that WooCommerce adds to the cart, and the gallery — the
 * tall hero shot always shows the chosen size (6 ml is the product image,
 * 3.5 ml and 10 ml are the first two gallery images).
 *
 * Progressive enhancement: without JS the radios still submit, Woo resolves the
 * variation from attribute_pa_size, and the server-rendered gallery is already
 * correct for the preselected size.
 */
(function () {
	'use strict';

	var form = document.querySelector('.pdp__form');
	if (!form) {
		return;
	}

	var priceEl    = document.querySelector('[data-pdp-price]');
	var wasEl      = document.querySelector('[data-pdp-was]');
	var wasAmount  = document.querySelector('[data-pdp-was-amount]');
	var offEl      = document.querySelector('[data-pdp-off]');
	var addPriceEl = document.querySelector('[data-pdp-add-price]');
	var sizeLabel  = document.querySelector('[data-pdp-size-label]');
	var variation  = form.querySelector('[data-pdp-variation]');
	var gallery    = document.querySelector('[data-pdp-shots]');
	var tester     = form.querySelector('[data-pdp-tester]');

	/*
	 * Every arrangement is rendered server-side into data-pdp-shots, so a swap
	 * is a markup substitution with no round trip. The same three files appear
	 * in every arrangement, so after first paint they are all in cache and the
	 * change is instant.
	 */
	var shots = null;

	if (gallery) {
		try {
			shots = JSON.parse(gallery.getAttribute('data-pdp-shots'));
		} catch (e) {
			shots = null;
		}
	}

	function swapGallery(sizeSlug) {
		if (!shots || !shots[sizeSlug]) {
			return;
		}

		gallery.innerHTML = shots[sizeSlug].join('');
	}

	form.addEventListener('change', function (event) {
		var input = event.target;
		if (input.name !== 'attribute_pa_size') {
			return;
		}

		if (priceEl) {
			priceEl.textContent = input.dataset.price;
		}
		/*
		 * The discount is a percentage, so the struck price differs per size —
		 * swap it with the rest, and hide both parts on a size that is not on
		 * sale rather than leaving the previous size's markdown showing.
		 */
		if (wasEl) {
			// Only the amount is rewritten — the "was" label beside it is for
			// screen readers and has to survive the swap.
			if (wasAmount) {
				wasAmount.textContent = input.dataset.was || '';
			}
			wasEl.hidden = !input.dataset.was;
		}
		if (offEl) {
			offEl.textContent = input.dataset.off ? input.dataset.off + '% OFF' : '';
			offEl.hidden = !input.dataset.off;
		}
		if (addPriceEl) {
			addPriceEl.textContent = '— ' + input.dataset.price;
		}
		if (sizeLabel) {
			sizeLabel.textContent = input.dataset.size;
		}
		if (variation) {
			variation.value = input.dataset.variation;
		}

		swapGallery(input.value);

		// The free tester comes with 10 ml only (inc/offers.php).
		if (tester) {
			tester.hidden = input.dataset.size !== '10 ml';
		}

		form.querySelectorAll('.size').forEach(function (label) {
			label.classList.toggle('size--on', label.contains(input));
		});
	});

	/*
	 * Build-your-own combo: count the filled dropdowns and hold both buy
	 * buttons until every bottle has an oil. The server refuses an incomplete
	 * box regardless (inc/combo-builder.php); this just says so before the trip.
	 */
	var picks = form.querySelector('[data-pdp-picks]');

	if (picks) {
		var bottles  = parseInt(picks.getAttribute('data-pdp-bottles'), 10) || 0;
		var countEl  = picks.querySelector('[data-pdp-picks-count]');
		var buttons  = form.querySelectorAll('.pdp__add, .pdp__cod');
		var template = countEl ? countEl.textContent.trim().replace(/^\d+/, '%d') : '';

		function updatePicks() {
			var filled = 0;

			picks.querySelectorAll('.pick__select').forEach(function (select) {
				var on = select.value !== '';
				filled += on ? 1 : 0;
				select.closest('.pick').classList.toggle('pick--on', on);
			});

			if (countEl) {
				countEl.textContent = template.replace('%d', filled);
			}

			picks.classList.toggle('picks--full', filled >= bottles);

			buttons.forEach(function (button) {
				button.disabled = filled < bottles;
			});
		}

		picks.addEventListener('change', updatePicks);
		updatePicks();
	}

	form.addEventListener('click', function (event) {
		var button = event.target.closest('[data-qty]');
		if (!button) {
			return;
		}

		var field = form.querySelector('.qty__value');
		var next  = parseInt(field.value, 10) + parseInt(button.dataset.qty, 10);
		field.value = next < 1 ? 1 : next;
	});
})();
