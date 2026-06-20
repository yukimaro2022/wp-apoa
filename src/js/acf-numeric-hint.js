(function ($) {
	'use strict';

	var cfg =
		typeof apoaAcfNumericFields === 'undefined'
			? { message: '数字を入れてください。', keys: [], names: [] }
			: apoaAcfNumericFields;
	var message = cfg.message || '数字を入れてください。';
	var keys = cfg.keys || [];
	var names = cfg.names || [];

	function buildTargetSelector() {
		var parts = [];
		keys.forEach(function (key) {
			if (!key) {
				return;
			}
			var base = '.acf-field[data-key="' + key.replace(/\\/g, '\\\\').replace(/"/g, '\\"') + '"] ';
			parts.push(base + 'input[type="text"]');
			parts.push(base + 'input[type="number"]');
			parts.push(base + 'input:not([type])');
			parts.push(base + 'textarea');
		});
		names.forEach(function (name) {
			if (!name) {
				return;
			}
			var base =
				'.acf-field[data-name="' + name.replace(/\\/g, '\\\\').replace(/"/g, '\\"') + '"] ';
			parts.push(base + 'input[type="text"]');
			parts.push(base + 'input[type="number"]');
			parts.push(base + 'input:not([type])');
			parts.push(base + 'textarea');
		});
		if (!parts.length) {
			return '.apoa-acf-numeric-field .acf-input-wrap input';
		}
		return parts.join(', ');
	}

	var targetSel = buildTargetSelector();

	function isNumericValue(raw) {
		if (raw === '' || raw === null || raw === undefined) {
			return true;
		}
		var t = String(raw).trim().replace(/,/g, '');
		if (t === '') {
			return true;
		}
		var n = Number(t);
		return !isNaN(n) && isFinite(n);
	}

	/**
	 * ACF の number 型はブラウザが非数字を value に載せないことが多いため、
	 * validity.badInput と valueAsNumber で判定する。
	 */
	function isNumericInputOk($input) {
		var el = $input[0];
		if (!el) {
			return true;
		}

		if (el.type === 'number') {
			if (el.validity && el.validity.badInput) {
				return false;
			}
			var v = el.value;
			if (v === '' || v === null || v === undefined) {
				return true;
			}
			var vn = el.valueAsNumber;
			return typeof vn === 'number' && !isNaN(vn) && isFinite(vn);
		}

		return isNumericValue($input.val());
	}

	function ensureHint($input) {
		var $hint = $input.data('apoaNumericHint');
		if (!$hint || !$hint.length) {
			$hint = $(
				'<p class="apoa-acf-numeric-hint" role="alert" style="display:none;margin:6px 0 0;color:#d63638;font-size:13px;line-height:1.4;"></p>'
			);
			$hint.text(message);
			$input.after($hint);
			$input.data('apoaNumericHint', $hint);
		}
		return $hint;
	}

	function updateHint($input) {
		var $hint = ensureHint($input);
		if (!$hint.length) {
			return;
		}
		if (isNumericInputOk($input)) {
			$hint.hide();
		} else {
			$hint.show();
		}
	}

	$(document).on('input blur invalid keyup', targetSel, function () {
		updateHint($(this));
	});

	$(function () {
		$(targetSel).each(function () {
			updateHint($(this));
		});
	});

	if (typeof acf !== 'undefined' && typeof acf.addAction === 'function') {
		acf.addAction('append', function ($el) {
			$el.find(targetSel).each(function () {
				updateHint($(this));
			});
		});

		acf.addAction('ready_field', function (field) {
			var $el;
			var fk = '';
			var fn = '';
			if (field && field.$el && typeof field.get === 'function') {
				$el = field.$el;
				fk = field.get('key') || '';
				fn = field.get('name') || '';
			} else if (field && field.jquery) {
				$el = field;
				fk = $el.attr('data-key') || '';
				fn = $el.attr('data-name') || '';
			} else {
				return;
			}
			var matchKey = fk && keys.indexOf(fk) !== -1;
			var matchName = fn && names.indexOf(fn) !== -1;
			if (!matchKey && !matchName) {
				return;
			}
			$el.find(targetSel).each(function () {
				updateHint($(this));
			});
		});
	}
})(jQuery);
