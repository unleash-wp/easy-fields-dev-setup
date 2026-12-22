( function ( wp ) {
	const el = wp.element.createElement;
	const { _n, sprintf } = wp.i18n;

	wp.hooks.addFilter( 'unleashwp.fields.component', 'acme/word-count', ( Component, name ) => {
		if ( 'textarea' !== name ) {
			return Component;
		}
		function WithWordCount( props ) {
			if ( ! props.field.options.word_count ) {
				return el( Component, props );
			}
			const text = String( props.data[ props.field.id ] || '' ).trim();
			const count = text ? text.split( /\s+/ ).length : 0;
			return el(
				wp.element.Fragment,
				null,
				el( Component, props ),
				/* translators: %d: number of words */
				el( 'p', null, sprintf( _n( '%d word', '%d words', count, 'acme-word-count' ), count ) )
			);
		}
		// The textarea prints its help itself. Without this line the help shows twice.
		WithWordCount.ownsHelp = Component.ownsHelp;
		return WithWordCount;
	} );
} )( window.wp );
