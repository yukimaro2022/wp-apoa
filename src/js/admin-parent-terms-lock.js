/**
 * 投稿編集画面のタクソノミー選択で、子タームを持つ「親ターム」を
 * グレー表示にし、新規チェックを不可にする（地域・路線・買う・売る 等）。
 * 既にチェック済みの親は「外す」操作のみ許可する。
 */
(function () {
	'use strict';

	var STYLE_ID = 'apoa-parent-terms-lock-style';
	var LOCK_CLASS = 'apoa-parent-term-locked';

	function injectStyle() {
		if (document.getElementById(STYLE_ID)) return;
		var style = document.createElement('style');
		style.id = STYLE_ID;
		style.textContent =
			'.' + LOCK_CLASS + ' input[type="checkbox"]:not(:checked){opacity:.4;cursor:not-allowed;}' +
			'.' + LOCK_CLASS + ' > .components-base-control__field > label,' +
			'.' + LOCK_CLASS + ' > label,' +
			'.' + LOCK_CLASS + ' label.components-checkbox-control__label{color:#999;}';
		document.head.appendChild(style);
	}

	function markInput(input) {
		if (!input || input.dataset.apoaParentLock) return;
		input.dataset.apoaParentLock = '1';
		var control = input.closest('.components-checkbox-control') || input.closest('label') || input.parentElement;
		if (control) control.classList.add(LOCK_CLASS);
	}

	// ブロックエディタ: 子リストを持つ choice の直下チェックボックス
	function lockGutenbergParents(root) {
		var choices = root.querySelectorAll('.editor-post-taxonomies__hierarchical-terms-choice');
		choices.forEach(function (choice) {
			var hasChildren = choice.querySelector(':scope > .editor-post-taxonomies__hierarchical-terms-subchoices');
			if (!hasChildren) return;
			markInput(choice.querySelector('input[type="checkbox"]'));
		});
	}

	// クラシックメタボックス: ul.children を持つ li の直下チェックボックス
	function lockClassicParents(root) {
		var items = root.querySelectorAll('.categorychecklist li');
		items.forEach(function (li) {
			var hasChildren = li.querySelector(':scope > ul.children');
			if (!hasChildren) return;
			var label = li.querySelector(':scope > label');
			if (!label) return;
			markInput(label.querySelector('input[type="checkbox"]'));
			label.classList.add(LOCK_CLASS);
		});
	}

	function applyAll() {
		lockGutenbergParents(document);
		lockClassicParents(document);
	}

	function init() {
		injectStyle();
		applyAll();

		// チェックを入れる操作のみブロック（外す操作は許可）
		document.addEventListener('click', function (e) {
			var input = e.target;
			if (!input || !input.dataset || input.dataset.apoaParentLock !== '1') return;
			// クリック時点でトグル済み: checked=true は「入れる」操作なのでブロック、外す操作は許可
			if (!input.checked) return;
			e.preventDefault();
			e.stopPropagation();
		}, true);

		var observer = new MutationObserver(function () {
			applyAll();
		});
		observer.observe(document.body, { childList: true, subtree: true });
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
