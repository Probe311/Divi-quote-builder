/**
 * Divi Quote Builder - Formulaire de devis multi-étapes (barre de progression, validation, récap)
 */
(function ($) {
	'use strict';

	if (typeof $ === 'undefined') return;

	var EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	var PHONE_REGEX = /^\+?[\d\s-]{10,}$/;

	function parsePrice(val) {
		if (typeof val === 'number' && !isNaN(val)) return val;
		var n = parseFloat(String(val).replace(/[\s,]/g, '').replace(',', '.'));
		return isNaN(n) ? 0 : n;
	}

	function formatPrice(num) {
		return Number(num).toFixed(2).replace('.', ',') + ' €';
	}

	function getSteps($wrap) {
		var stepsStr = $wrap.attr('data-steps');
		if (!stepsStr) return ['products', 'contact'];
		return stepsStr.split(',').map(function (s) { return s.trim(); }).filter(Boolean);
	}

	function getTotal($container) {
		var total = 0;
		$container.find('.dqb-product-checkbox:checked').each(function () {
			var price = parsePrice($(this).data('price'));
			var $qty = $container.find('.dqb-product-qty[data-product-id="' + $(this).data('product-id') + '"]');
			var qty = 1;
			if ($qty.length) {
				var q = parseInt($qty.val(), 10);
				if (!isNaN(q) && q > 0) qty = q;
			}
			total += price * qty;
		});
		return total;
	}

	function updateTotal($formWrap) {
		var total = getTotal($formWrap);
		$formWrap.find('.dqb-total-value').text(formatPrice(total)).attr('data-total', total);
	}

	function showStepByIndex($wrap, stepIndex) {
		var steps = getSteps($wrap);
		if (stepIndex < 0 || stepIndex >= steps.length) return;
		var stepId = steps[stepIndex];
		$wrap.find('.dqb-step').addClass('dqb-step-hidden').attr('hidden', true);
		$wrap.find('.dqb-step[data-step="' + stepId + '"]').removeClass('dqb-step-hidden').attr('hidden', false);
		$wrap.attr('data-current-step', stepIndex);
		// Progress bar
		$wrap.find('.dqb-progress-step').removeClass('dqb-active dqb-completed');
		$wrap.find('.dqb-progress-step').each(function (i) {
			if (i < stepIndex) $(this).addClass('dqb-completed');
			else if (i === stepIndex) $(this).addClass('dqb-active');
		});
		var pct = steps.length > 1 ? (stepIndex / (steps.length - 1)) * 100 : 100;
		$wrap.find('.dqb-progress-bar-fill').css('width', pct + '%').attr('data-progress-width', pct);
	}

	function filterProductsByType($wrap, projectType) {
		if (!projectType) {
			$wrap.find('.dqb-product-card').show();
			return;
		}
		$wrap.find('.dqb-product-card').each(function () {
			var cat = $(this).attr('data-category') || '';
			var show = cat === projectType || cat === 'general' || cat === '';
			$(this).toggle(show);
		});
		// Uncheck products that are now hidden (incompatible)
		$wrap.find('.dqb-product-checkbox').each(function () {
			var $card = $(this).closest('.dqb-product-card');
			if ($card.length && $card.is(':hidden')) $(this).prop('checked', false);
		});
		updateTotal($wrap);
	}

	function validateContactStep($form) {
		var errors = [];
		var name = ($form.find('[name="dqb_name"]').val() || '').trim();
		var email = ($form.find('[name="dqb_email"]').val() || '').trim();
		var phone = ($form.find('[name="dqb_phone"]').val() || '').trim();
		$form.find('.dqb-field-error').remove();
		if (!name) errors.push({ name: 'dqb_name', msg: 'Le nom est requis.' });
		if (!email) errors.push({ name: 'dqb_email', msg: "L'email est requis." });
		else if (!EMAIL_REGEX.test(email)) errors.push({ name: 'dqb_email', msg: "Format d'email invalide." });
		if (phone && !PHONE_REGEX.test(phone)) errors.push({ name: 'dqb_phone', msg: "Format de téléphone invalide." });
		errors.forEach(function (e) {
			var $field = $form.find('[name="' + e.name + '"]').closest('.dqb-field');
			if ($field.length) $field.append('<span class="dqb-field-error">' + e.msg + '</span>');
		});
		return errors.length === 0;
	}

	function buildSummaryHtml($wrap, payload) {
		var steps = getSteps($wrap);
		var html = [];
		if (payload.projectType) {
			var typeLabel = $wrap.find('.dqb-project-type-radio[value="' + payload.projectType + '"]').closest('.dqb-selection-card').find('.dqb-card-label').text() || payload.projectType;
			html.push('<div class="dqb-summary-section"><h4>Type de projet</h4><p>' + typeLabel + '</p></div>');
		}
		if (payload.products && payload.products.length) {
			html.push('<div class="dqb-summary-section"><h4>Options sélectionnées</h4><ul>');
			payload.products.forEach(function (p) {
				html.push('<li>' + (p.label || p.id) + (p.qty > 1 ? ' × ' + p.qty : '') + ' — ' + formatPrice(p.price * p.qty) + '</li>');
			});
			html.push('</ul></div>');
		}
		if (payload.timeline) {
			var tlLabel = $wrap.find('.dqb-timeline-radio[value="' + payload.timeline + '"]').closest('.dqb-selection-card').find('.dqb-card-label').text() || payload.timeline;
			html.push('<div class="dqb-summary-section"><h4>Délai</h4><p>' + tlLabel + '</p></div>');
		}
		if (payload.budgetRange != null && payload.budgetRange > 0) {
			html.push('<div class="dqb-summary-section"><h4>Budget estimé</h4><p>' + Number(payload.budgetRange).toLocaleString('fr-FR') + ' €</p></div>');
		}
		html.push('<div class="dqb-summary-section"><h4>Total</h4><p><strong>' + formatPrice(payload.total || 0) + '</strong></p></div>');
		if (payload.name || payload.email || payload.company || payload.phone) {
			html.push('<div class="dqb-summary-section"><h4>Coordonnées</h4><ul>');
			if (payload.name) html.push('<li>Nom : ' + payload.name + '</li>');
			if (payload.company) html.push('<li>Entreprise : ' + payload.company + '</li>');
			if (payload.email) html.push('<li>Email : ' + payload.email + '</li>');
			if (payload.phone) html.push('<li>Téléphone : ' + payload.phone + '</li>');
			html.push('</ul></div>');
		}
		if (payload.projectDetails && payload.projectDetails.trim()) {
			html.push('<div class="dqb-summary-section"><h4>Détails du projet</h4><p class="dqb-summary-pre">' + payload.projectDetails.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</p></div>');
		}
		return html.join('');
	}

	function initForm($wrap) {
		var $form = $wrap.find('.dqb-form');
		if (!$form.length) return;

		var steps = getSteps($wrap);
		var currentIndex = 0;
		$wrap.attr('data-current-step', '0');
		showStepByIndex($wrap, 0);

		// Project type change: filter products and clear incompatible addons
		$wrap.on('change', '.dqb-project-type-radio', function () {
			var type = $(this).val();
			filterProductsByType($wrap, type);
		});
		// Initial filter if a type is already selected
		var $typeChecked = $wrap.find('.dqb-project-type-radio:checked');
		if ($typeChecked.length) filterProductsByType($wrap, $typeChecked.val());

		updateTotal($wrap);
		$wrap.on('change', '.dqb-product-checkbox', function () { updateTotal($wrap); });
		$wrap.on('input change', '.dqb-product-qty', function () { updateTotal($wrap); });

		// Budget slider
		$wrap.on('input change', '.dqb-budget-range', function () {
			var v = $(this).val();
			$wrap.find('.dqb-budget-value').text(Number(v).toLocaleString('fr-FR') + ' €').attr('data-value', v);
		});

		// Next
		$wrap.on('click', '.dqb-btn-next', function (e) {
			e.preventDefault();
			var stepId = steps[currentIndex];
			if (stepId === 'type') {
				if (!$wrap.find('.dqb-project-type-radio:checked').length) return;
			}
			if (stepId === 'products' && steps.indexOf('type') >= 0) {
				var pt = $wrap.find('.dqb-project-type-radio:checked').val();
				if (pt) filterProductsByType($wrap, pt);
			}
			currentIndex++;
			if (currentIndex >= steps.length) currentIndex = steps.length - 1;
			showStepByIndex($wrap, currentIndex);
		});

		// Prev
		$wrap.on('click', '.dqb-btn-prev', function (e) {
			e.preventDefault();
			currentIndex--;
			if (currentIndex < 0) currentIndex = 0;
			showStepByIndex($wrap, currentIndex);
		});

		// Submit
		$form.on('submit', function (e) {
			e.preventDefault();
			var $btn = $wrap.find('.dqb-btn-submit');
			var $success = $wrap.find('.dqb-success-message');
			var $error = $wrap.find('.dqb-error-message');
			$success.attr('hidden', true);
			$error.attr('hidden', true);

			if ($wrap.attr('data-show-contact') === '1' && !validateContactStep($form)) {
				return;
			}

			var projectType = $wrap.find('.dqb-project-type-radio:checked').val() || '';
			var timeline = $wrap.find('.dqb-timeline-radio:checked').val() || '';
			var budgetRange = parseInt($wrap.find('.dqb-budget-range').val(), 10) || 0;
			if (!budgetRange && $wrap.find('.dqb-budget-value').length) {
				budgetRange = parseInt($wrap.find('.dqb-budget-value').attr('data-value'), 10) || 0;
			}

			var data = {
				action: 'divi_quote_builder_submit',
				nonce: typeof diviQuoteBuilder !== 'undefined' ? diviQuoteBuilder.nonce : '',
				project_type: projectType,
				timeline: timeline,
				budget_range: budgetRange,
				project_details: $form.find('[name="dqb_project_details"]').val() || '',
				products: [],
				total: getTotal($wrap),
				name: $form.find('[name="dqb_name"]').val() || '',
				company: $form.find('[name="dqb_company"]').val() || '',
				email: $form.find('[name="dqb_email"]').val() || '',
				phone: $form.find('[name="dqb_phone"]').val() || '',
				message: $form.find('[name="dqb_message"]').val() || ''
			};

			$wrap.find('.dqb-product-checkbox:checked').each(function () {
				var id = $(this).data('product-id');
				var price = parsePrice($(this).data('price'));
				var $qty = $wrap.find('.dqb-product-qty[data-product-id="' + id + '"]');
				var qty = $qty.length ? (parseInt($qty.val(), 10) || 1) : 1;
				var label = $(this).closest('.dqb-product-card').find('.dqb-product-label').text() || id;
				data.products.push({ id: id, price: price, qty: qty, label: label });
			});

			$btn.prop('disabled', true);

			$.post(typeof diviQuoteBuilder !== 'undefined' ? diviQuoteBuilder.ajaxUrl : '', data)
				.done(function (r) {
					if (r && r.success) {
						$form[0].reset();
						$wrap.find('.dqb-product-checkbox').prop('checked', false);
						$wrap.find('.dqb-project-type-radio').prop('checked', false);
						$wrap.find('.dqb-timeline-radio').first().prop('checked', true);
						var minB = parseInt($wrap.attr('data-budget-min'), 10) || 1000;
						$wrap.find('.dqb-budget-range').val(minB);
						$wrap.find('.dqb-budget-value').text(Number(minB).toLocaleString('fr-FR') + ' €').attr('data-value', minB);
						updateTotal($wrap);
						filterProductsByType($wrap, null);
						// Show summary
						var payload = {
							projectType: projectType,
							timeline: timeline,
							budgetRange: budgetRange,
							projectDetails: data.project_details,
							products: data.products,
							total: data.total,
							name: data.name,
							company: data.company,
							email: data.email,
							phone: data.phone
						};
						$wrap.find('.dqb-summary-intro').text('Voici le récapitulatif de votre demande pour ' + (data.name || 'votre projet') + '.');
						$wrap.find('.dqb-summary-body').html(buildSummaryHtml($wrap, payload));
						$wrap.find('.dqb-form').addClass('dqb-form-hidden');
						$wrap.find('.dqb-progress-wrap').addClass('dqb-hidden');
						$wrap.find('.dqb-messages').addClass('dqb-hidden');
						$wrap.find('.dqb-summary-block').attr('hidden', false).removeClass('dqb-hidden');
					} else {
						$error.text((r && r.data && r.data.message) ? r.data.message : $error.attr('data-message')).attr('hidden', false);
					}
				})
				.fail(function () {
					$error.text($error.attr('data-message')).attr('hidden', false);
				})
				.always(function () {
					$btn.prop('disabled', false);
				});
		});

		// Nouvelle demande
		$wrap.on('click', '.dqb-btn-reset', function (e) {
			e.preventDefault();
			$wrap.find('.dqb-summary-block').attr('hidden', true).addClass('dqb-hidden');
			$wrap.find('.dqb-form').removeClass('dqb-form-hidden');
			$wrap.find('.dqb-progress-wrap').removeClass('dqb-hidden');
			$wrap.find('.dqb-messages').removeClass('dqb-hidden');
			$form[0].reset();
			$wrap.find('.dqb-product-checkbox').prop('checked', false);
			$wrap.find('.dqb-project-type-radio').prop('checked', false);
			$wrap.find('.dqb-timeline-radio').first().prop('checked', true);
			var minB = parseInt($wrap.attr('data-budget-min'), 10) || 1000;
			$wrap.find('.dqb-budget-range').val(minB);
			$wrap.find('.dqb-budget-value').text(Number(minB).toLocaleString('fr-FR') + ' €').attr('data-value', minB);
			updateTotal($wrap);
			filterProductsByType($wrap, null);
			currentIndex = 0;
			showStepByIndex($wrap, 0);
		});
	}

	function init() {
		$('.divi-quote-builder-form').each(function () {
			initForm($(this));
		});
	}

	$(function () {
		init();
	});

	if (typeof window.et_pb_custom !== 'undefined') {
		$(document).on('et_builder_after_layout_append', init);
	}
})(jQuery);
