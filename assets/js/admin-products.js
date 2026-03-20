/**
 * Divi Quote Builder - Admin produits (repeater + upload image)
 */
(function ($) {
	'use strict';

	var $list = $('#divi-quote-builder-products-list');
	var $tpl = $('#divi-quote-builder-product-row-tpl');

	function getNextIndex() {
		var max = -1;
		$list.find('.dqb-product-row').each(function () {
			var idx = parseInt($(this).data('index'), 10);
			if (!isNaN(idx) && idx > max) max = idx;
		});
		return max + 1;
	}

	function addRow() {
		if (!$tpl.length) return;
		var nextIdx = getNextIndex();
		var html = $tpl.html().replace(/\{\{INDEX\}\}/g, nextIdx);
		var $row = $(html);
		$row.attr('data-index', nextIdx);
		$list.append($row);
		bindRow($row);
	}

	function bindRow($row) {
		$row.find('.dqb-remove-product').on('click', function () {
			$row.remove();
		});
		$row.find('.dqb-upload-image').on('click', function () {
			var $btn = $(this);
			var $preview = $btn.siblings('.dqb-image-preview');
			var $input = $row.find('.dqb-input-image');
			var frame = wp.media({
				library: { type: 'image' },
				multiple: false
			});
			frame.on('select', function () {
				var att = frame.state().get('selection').first().toJSON();
				var url = att.url || att.sizes?.full?.url || '';
				$input.val(url);
				$preview.html(url ? '<img src="' + url + '" alt="" style="max-width:80px;height:auto;" />' : '');
			});
			frame.open();
		});
	}

	$list.find('.dqb-product-row').each(function () {
		bindRow($(this));
	});

	$('#divi-quote-builder-add-product').on('click', addRow);

	// Types de projet
	var $ptList = $('#divi-quote-builder-project-types-list');
	var $ptTpl = $('#dqb-project-type-row-tpl');
	function getNextPtIndex() {
		var max = -1;
		$ptList.find('.dqb-repeater-row').each(function () {
			var idx = parseInt($(this).data('index'), 10);
			if (!isNaN(idx) && idx > max) max = idx;
		});
		return max + 1;
	}
	$('#dqb-add-project-type').on('click', function () {
		if (!$ptTpl.length) return;
		var nextIdx = getNextPtIndex();
		var html = $ptTpl.html().replace(/\{\{INDEX\}\}/g, nextIdx);
		var $row = $(html).attr('data-index', nextIdx);
		$ptList.append($row);
		$row.find('.dqb-remove-row').on('click', function () { $row.remove(); });
	});

	$ptList.find('.dqb-repeater-row .dqb-remove-row').on('click', function () {
		$(this).closest('.dqb-repeater-row').remove();
	});

	// Options de délai
	var $tlList = $('#divi-quote-builder-timeline-list');
	var $tlTpl = $('#dqb-timeline-row-tpl');
	function getNextTlIndex() {
		var max = -1;
		$tlList.find('.dqb-repeater-row').each(function () {
			var idx = parseInt($(this).data('index'), 10);
			if (!isNaN(idx) && idx > max) max = idx;
		});
		return max + 1;
	}
	$('#dqb-add-timeline').on('click', function () {
		if (!$tlTpl.length) return;
		var nextIdx = getNextTlIndex();
		var html = $tlTpl.html().replace(/\{\{INDEX\}\}/g, nextIdx);
		var $row = $(html).attr('data-index', nextIdx);
		$tlList.append($row);
		$row.find('.dqb-remove-row').on('click', function () { $row.remove(); });
	});

	$tlList.find('.dqb-repeater-row .dqb-remove-row').on('click', function () {
		$(this).closest('.dqb-repeater-row').remove();
	});
})(jQuery);
