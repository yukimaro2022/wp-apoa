wp.domReady(function () {
	wp.blocks.registerBlockVariation('core/list', {
		name: 'kajogaki',
		title: '箇条書き',
		description: 'テーマ標準スタイルの箇条書きリスト',
		icon: 'editor-ul',
		scope: ['inserter'],
		attributes: {
			className: 'p-list',
		},
		isActive: function (blockAttributes) {
			return (
				typeof blockAttributes.className === 'string' &&
				blockAttributes.className.split(' ').indexOf('p-list') !== -1
			);
		},
	});
});
