export function initJustifiedGrid( root ) {
	root.querySelectorAll( '.raw-addons-justified-grid[data-jg]' ).forEach( wrap => {
		if ( wrap._jgBound ) return;
		wrap._jgBound = true;

		const cfg      = JSON.parse( wrap.dataset.jg || '{}' );
		const baseRowH = cfg.rowHeight || 200;
		const gap      = cfg.gap       || 6;
		const lastRow  = cfg.lastRow   || 'left';

		const layout = () => {
			const items    = Array.from( wrap.querySelectorAll( '.jg-item' ) );
			if ( ! items.length ) return;

			const totalW = wrap.getBoundingClientRect().width;
			if ( totalW <= 0 ) return;
			// On a narrow column the configured height leaves one image per
			// row; cap it so a phone still gets two or three.
			const rowH = Math.min( baseRowH, totalW / 2.5 );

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
				const isLast   = ri === rows.length - 1;
				const ratioSum = row.reduce( ( s, x ) => s + x.ratio, 0 );
				const totalGap = ( row.length - 1 ) * gap;
				const availW   = totalW - totalGap;
				// A full row takes the height that makes it exactly fill the
				// width at each image's own ratio (forcing rowH and stretching
				// the widths cropped every image). A left-aligned last row keeps
				// rowH, unless it would overfill.
				const leftLast = isLast && lastRow === 'left';
				const fillH    = availW / ratioSum;
				const h        = leftLast ? Math.min( rowH, fillH ) : fillH;

				row.forEach( ( { item, ratio }, i ) => {
					if ( isLast && lastRow === 'hide' && rows.length > 1 && fillH > rowH ) { // incomplete row
						item.style.display = 'none';
						return;
					}
					// Floor to 0.01px so rounding can never push the last item
					// onto a new line.
					item.style.display      = '';
					item.style.width        = Math.floor( ratio * h * 100 ) / 100 + 'px';
					item.style.height       = h + 'px';
					item.style.flexGrow     = '0';
					item.style.marginBottom = gap + 'px';
					item.style.marginRight  = i < row.length - 1 ? gap + 'px' : '';
				} );
			} );

			wrap.style.gap = '0';
		};

		layout();

		const ro = new ResizeObserver( layout );
		ro.observe( wrap );
	} );
}
