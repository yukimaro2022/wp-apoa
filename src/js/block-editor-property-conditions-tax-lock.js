(function (wp) {
	'use strict';

	if (
		typeof apoaPcTaxLock === 'undefined' ||
		!apoaPcTaxLock.lockEnabled
	) {
		return;
	}

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var useState = wp.element.useState;
	var useEffect = wp.element.useEffect;
	var registerPlugin = wp.plugins.registerPlugin;
	var PluginDocumentSettingPanel = wp.editPost.PluginDocumentSettingPanel;
	var Button = wp.components.Button;
	var TextControl = wp.components.TextControl;
	var apiFetch = wp.apiFetch;

	if (apoaPcTaxLock.pageUnlockNonce) {
		apiFetch.use(function (options, next) {
			var p = options.path || '';
			if (
				typeof p === 'string' &&
				/\/wp\/v2\/property(\/|\?|$)/.test(p)
			) {
				options.headers = options.headers || {};
				if (!options.headers['X-Apoa-Pc-Tax-Page-Nonce']) {
					options.headers['X-Apoa-Pc-Tax-Page-Nonce'] =
						apoaPcTaxLock.pageUnlockNonce;
				}
			}
			return next(options);
		});
	}

	function injectLockStyleOnce() {
		if (document.getElementById('apoa-pc-tax-lock-style')) {
			return;
		}
		var s = document.createElement('style');
		s.id = 'apoa-pc-tax-lock-style';
		var label = apoaPcTaxLock.taxonomyAriaLabel || '物件条件';
		s.textContent =
			'.apoa-pc-tax-locked .components-panel__body:has(.editor-post-taxonomies__hierarchical-terms-list[aria-label="' +
			label.replace(/\\/g, '\\\\').replace(/"/g, '\\"') +
			'"]){pointer-events:none!important;opacity:.55;}';
		document.head.appendChild(s);
	}

	function BodyLockSync(props) {
		useEffect(
			function () {
				injectLockStyleOnce();
				if (props.uiLocked) {
					document.body.classList.add('apoa-pc-tax-locked');
				} else {
					document.body.classList.remove('apoa-pc-tax-locked');
				}
				return function () {
					document.body.classList.remove('apoa-pc-tax-locked');
				};
			},
			[props.uiLocked]
		);
		return null;
	}

	function LockPanel(props) {
		var uiLocked = props.uiLocked;
		var setUiLocked = props.setUiLocked;
		var pwdState = useState('');
		var pwd = pwdState[0];
		var setPwd = pwdState[1];
		var msgState = useState('');
		var msg = msgState[0];
		var setMsg = msgState[1];
		var busyState = useState(false);
		var busy = busyState[0];
		var setBusy = busyState[1];

		var children = [
			el(
				'p',
				{
					key: 'desc',
					className: 'description',
					style: { fontSize: '12px', marginTop: 0 },
				},
				uiLocked
					? '「物件条件」を変更するには、下にパスワードを入力して解除してください。別の画面へ移動したりページを再読み込みすると、再度パスワードが必要です。'
					: 'この画面では物件条件を編集できます。ほかの画面に移る・ページを更新すると再度パスワードが必要です。'
			),
		];

		if (uiLocked) {
			children.push(
				el(TextControl, {
					key: 'pw',
					type: 'password',
					label: 'パスワード',
					value: pwd,
					onChange: setPwd,
				})
			);
			if (msg) {
				children.push(
					el(
						'p',
						{
							key: 'err',
							style: {
								color: '#b32d2e',
								fontSize: '12px',
								margin: '8px 0 0',
							},
						},
						msg
					)
				);
			}
			children.push(
				el(
					Button,
					{
						key: 'btn',
						variant: 'primary',
						isBusy: busy,
						style: { marginTop: '8px' },
						onClick: function () {
							setBusy(true);
							setMsg('');
							apiFetch({
								path: '/apoa/v1/unlock-property-conditions',
								method: 'POST',
								data: {
									password: pwd,
									page_nonce: apoaPcTaxLock.pageUnlockNonce,
								},
							})
								.then(function () {
									setUiLocked(false);
									setBusy(false);
								})
								.catch(function (e) {
									var m =
										(e && e.message) ||
										(e && e.data && e.data.message) ||
										'解除に失敗しました。';
									setMsg(m);
									setBusy(false);
								});
						},
					},
					'解除して物件条件を編集可能にする'
				)
			);
		}

		return el(
			PluginDocumentSettingPanel,
			{
				name: 'apoa-property-conditions-tax-lock',
				title: '物件条件ロック',
				className: 'apoa-pc-tax-lock-panel',
			},
			children
		);
	}

	function App() {
		var initLocked = !!apoaPcTaxLock.locked;
		var st = useState(initLocked);
		var uiLocked = st[0];
		var setUiLocked = st[1];

		return el(
			Fragment,
			null,
			el(BodyLockSync, { uiLocked: uiLocked }),
			el(LockPanel, {
				uiLocked: uiLocked,
				setUiLocked: setUiLocked,
			})
		);
	}

	registerPlugin('apoa-property-conditions-tax-lock', {
		render: App,
		icon: 'lock',
	});
})(window.wp);
