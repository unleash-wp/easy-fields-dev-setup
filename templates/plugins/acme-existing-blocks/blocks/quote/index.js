( function ( blocks, element, blockEditor ) {
	blocks.registerBlockType( 'acme/quote', {
		edit: function ( props ) {
			return element.createElement(
				'blockquote',
				blockEditor.useBlockProps(),
				element.createElement( blockEditor.PlainText, {
					value: props.attributes.text,
					onChange: function ( text ) {
						props.setAttributes( { text: text } );
					},
					placeholder: 'Write the quote',
					'aria-label': 'Quote',
				} )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor );
