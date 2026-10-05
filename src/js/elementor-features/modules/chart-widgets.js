export function initChartWidgets( root ) {
	const canvases = root.querySelectorAll( '[data-raw-chart]' );
	if ( ! canvases.length ) return;

	function mountCanvas( canvas ) {
		if ( canvas._chartInstance ) canvas._chartInstance.destroy();
		try {
			const config = JSON.parse( canvas.dataset.chart );
			applyGradients( canvas, config );
			applyNeon( config );
			applyCenterText( canvas, config );
			canvas._chartInstance = new window.Chart( canvas, config );
		} catch ( e ) {
			// silent: canvas may not be in DOM yet
		}
	}

	function initAll() {
		if ( typeof window.Chart === 'undefined' ) return;

		if ( typeof IntersectionObserver !== 'undefined' ) {
			const io = new IntersectionObserver( ( entries, obs ) => {
				entries.forEach( ( entry ) => {
					if ( ! entry.isIntersecting ) return;
					obs.unobserve( entry.target );
					mountCanvas( entry.target );
				} );
			}, { threshold: 0.1 } );

			canvases.forEach( ( c ) => {
				if ( ! c._chartInstance ) io.observe( c );
			} );
		} else {
			canvases.forEach( mountCanvas );
		}
	}

	if ( typeof window.Chart !== 'undefined' ) {
		initAll();
	} else {
		// Chart.js not ready yet — wait for it.
		window.addEventListener( 'load', () => {
			if ( typeof window.Chart !== 'undefined' ) initAll();
		}, { once: true } );
	}
}

// Apply canvas-context gradients for line-chart layout-9.
function applyGradients( canvas, config ) {
	const datasets = config?.data?.datasets;
	if ( ! datasets ) return;

	datasets.forEach( ( ds ) => {
		if ( ! ds._gradientFill ) return;
		delete ds._gradientFill;

		const color = ds._gradientColor || ds.borderColor || '#3b82f6';
		delete ds._gradientColor;

		// Gradient created after canvas has layout; use 300px as fallback height.
		const h = canvas.parentElement?.offsetHeight || 300;
		const ctx = canvas.getContext( '2d' );
		if ( ! ctx ) return;

		// Opacity at the top and bottom: line fills fade out (0.4 → 0); bar
		// gradients pass their own stops.
		const [ top, bottom ] = ds._gradientStops || [ 0.4, 0 ];
		delete ds._gradientStops;

		const gradient = ctx.createLinearGradient( 0, 0, 0, h );
		gradient.addColorStop( 0, hexToRgba( color, top ) );
		gradient.addColorStop( 1, hexToRgba( color, bottom ) );
		ds.backgroundColor = gradient;
		if ( config.type === 'line' ) ds.fill = true;
	} );
}

function hexToRgba( hex, alpha ) {
	hex = hex.replace( '#', '' );
	if ( hex.length === 3 ) {
		hex = hex[0]+hex[0]+hex[1]+hex[1]+hex[2]+hex[2];
	}
	const r = parseInt( hex.substr(0,2), 16 );
	const g = parseInt( hex.substr(2,2), 16 );
	const b = parseInt( hex.substr(4,2), 16 );
	return `rgba(${ r },${ g },${ b },${ alpha })`;
}

// Neon layouts flag their datasets with _neon: draw each one with a glow in
// its own colour (the flag used to reach Chart.js and do nothing).
function applyNeon( config ) {
	const datasets = config?.data?.datasets;
	if ( ! datasets || ! datasets.some( ( ds ) => ds._neon ) ) return;
	datasets.forEach( ( ds ) => delete ds._neon );

	config.plugins = ( config.plugins || [] ).concat( {
		id: 'rawNeonGlow',
		beforeDatasetDraw( chart, args ) {
			const ds  = chart.data.datasets[ args.index ];
			const ctx = chart.ctx;
			ctx.save();
			ctx.shadowColor = typeof ds.borderColor === 'string' ? ds.borderColor : '#00f5ff';
			ctx.shadowBlur  = 18;
		},
		afterDatasetDraw( chart ) {
			chart.ctx.restore();
		},
	} );
}

// A doughnut's HTML centre label (.pdc-center-text) is centred on the
// doughnut itself, not the canvas box — the legend under it shifted the ring
// up and left the label low.
function applyCenterText( canvas, config ) {
	const label = canvas.parentElement?.querySelector( '.pdc-center-text' );
	if ( ! label ) return;

	config.plugins = ( config.plugins || [] ).concat( {
		id: 'rawCenterText',
		afterLayout( chart ) {
			const area = chart.chartArea;
			if ( ! area ) return;
			label.style.top  = ( area.top + area.bottom ) / 2 + 'px';
			label.style.left = ( area.left + area.right ) / 2 + 'px';
		},
	} );
}
