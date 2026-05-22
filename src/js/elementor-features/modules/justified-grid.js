export function initJustifiedGrid( root ) {
	root.querySelectorAll( '.raw-addons-justified-grid[data-jg]' ).forEach( wrap => {
		if ( wrap._jgBound ) return;
		wrap._jgBound = true;

		const cfg      = JSON.parse( wrap.dataset.jg || '{}' );
		const rowH     = cfg.rowHeight || 200;
		const gap      = cfg.gap       || 6;
		const lastRow  = cfg.lastRow   || 'left';

		const layout = () => {
			const items    = Array.from( wrap.querySelectorAll( '.jg-item' ) );
			if ( ! items.length ) return;

			const totalW = wrap.getBoundingClientRect().width;
			if ( totalW <= 0 ) return;

			// Group items into rows by greedy fill
			const rows = [];
			let current = [];
			let currentRatioSum = 0;

			items.forEach( item => {
				const ratio = parseFloat( item.dataset.ratio ) || 1.5;
				current.push( { item, ratio } );
				currentRatioSum += ratio;

				// Each row's natural width at rowH = sum(ratio * rowH) + gaps
				const rowNaturalW = currentRatioSum * rowH + ( current.length - 1 ) * gap;

				if ( rowNaturalW >= totalW ) {
					rows.push( [ ...current ] );
					current = [];
					currentRatioSum = 0;
				}
			} );

			if ( current.length ) rows.push( current );

			rows.forEach( ( row, ri ) => {
				const isLast  = ri === rows.length - 1;
				const ratioSum = row.reduce( ( s, x ) => s + x.ratio, 0 );
				const totalGap = ( row.length - 1 ) * gap;
				const availW   = totalW - totalGap;

				row.forEach( ( { item, ratio } ) => {
					let w;
					if ( isLast && lastRow === 'left' ) {
						w = ratio * rowH;
					} else if ( isLast && lastRow === 'hide' && row.length < rows[ 0 ]?.length ) {
						item.style.display = 'none';
						return;
					} else {
						w = ( ratio / ratioSum ) * availW;
					}
					item.style.display  = '';
					item.style.width    = w + 'px';
					item.style.height   = rowH + 'px';
					item.style.flexGrow = isLast && lastRow === 'left' ? '0' : '1';
					item.style.marginBottom = gap + 'px';
					item.style.marginRight  = '';
				} );

				// Add gap between items
				row.slice( 0, -1 ).forEach( ( { item } ) => {
					item.style.marginRight = gap + 'px';
				} );
			} );

			wrap.style.gap = '0';
		};

		layout();

		const ro = new ResizeObserver( layout );
		ro.observe( wrap );
	} );
}
