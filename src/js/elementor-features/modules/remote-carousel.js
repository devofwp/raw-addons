export function initRemoteCarousel( root ) {
	root.querySelectorAll( '.rc-wrap' ).forEach( ( wrap ) => {
		if ( wrap._bound ) return;
		wrap._bound = true;

		if ( typeof Swiper === 'undefined' ) return;

		let cfg = {};
		try { cfg = JSON.parse( wrap.dataset.rc || '{}' ); } catch ( e ) {}

		const layout    = cfg.layout || 'layout-1';
		const mainOpts  = cfg.mainOpts  || {};
		const thumbOpts = cfg.thumbOpts || null;

		const mainEl  = wrap.querySelector( '.rc-main-swiper' );
		const thumbEl = wrap.querySelector( '.rc-thumb-swiper' );

		if ( ! mainEl ) return;

		// Rebuild nav/pagination opts (rawadd-swiper pattern)
		const hasNav  = !! mainOpts.__navigation;
		const hasDots = !! mainOpts.__pagination;
		delete mainOpts.__navigation;
		delete mainOpts.__pagination;

		if ( hasNav ) {
			mainOpts.navigation = {
				nextEl: wrap.querySelector( '.swiper-button-next' ),
				prevEl: wrap.querySelector( '.swiper-button-prev' ),
			};
		}
		if ( hasDots ) {
			mainOpts.pagination = {
				el: wrap.querySelector( '.swiper-pagination' ),
				clickable: true,
			};
		}

		// -- Thumb Swiper layouts (1, 2, 3, 7, 9) --
		if ( thumbEl && thumbOpts ) {
			// Vertical direction for sidebar layouts
			// Vertical only while the thumbs sit beside the slide; the SCSS
			// stacks them under it at 768px and below.
			if ( layout === 'layout-2' || layout === 'layout-3' ) {
				thumbOpts.direction   = 'horizontal';
				thumbOpts.breakpoints = { 769: { direction: 'vertical' } };
			}

			const thumbSwiper = new Swiper( thumbEl, thumbOpts );
			mainOpts.thumbs = { swiper: thumbSwiper };

			const mainSwiper = new Swiper( mainEl, mainOpts );
			wrap._thumbSwiper = thumbSwiper;
			wrap._mainSwiper  = mainSwiper;

			// Progress bar for layout-6 if thumbs used
			syncProgress( wrap, mainSwiper );
			return;
		}

		// -- Custom nav layouts (4, 5, 6, 8, 10) --
		const mainSwiper = new Swiper( mainEl, mainOpts );
		wrap._mainSwiper = mainSwiper;

		const navItems = [ ...wrap.querySelectorAll( '[data-rc-idx]' ) ];

		const activateNav = ( idx ) => {
			navItems.forEach( ( item ) => {
				item.classList.toggle( 'is-active', parseInt( item.dataset.rcIdx ) === idx );
			} );

			// layout-8 accordion — close all bodies, open active
			if ( layout === 'layout-8' ) {
				navItems.forEach( ( item ) => {
					const body = item.querySelector( '.rc-accordion-body' );
					if ( body ) body.style.display = item.classList.contains( 'is-active' ) ? 'block' : 'none';
				} );
			}
		};

		// Click nav → slide
		navItems.forEach( ( item ) => {
			item.addEventListener( 'click', () => {
				const idx = parseInt( item.dataset.rcIdx );
				mainSwiper.slideToLoop ? mainSwiper.slideToLoop( idx ) : mainSwiper.slideTo( idx );
			} );
		} );

		// Slide change → activate nav
		mainSwiper.on( 'slideChange', () => {
			activateNav( mainSwiper.realIndex );
		} );

		activateNav( 0 );
		syncProgress( wrap, mainSwiper );
	} );
}

function syncProgress( wrap, swiper ) {
	const bar     = wrap.querySelector( '.rc-progress-bar' );
	const current = wrap.querySelector( '.rc-current' );
	if ( ! bar && ! current ) return;

	swiper.on( 'slideChange', () => {
		const total = swiper.slides.length - ( swiper.loopedSlides ? swiper.loopedSlides * 2 : 0 );
		const idx   = swiper.realIndex + 1;
		const pct   = total > 1 ? ( ( idx - 1 ) / ( total - 1 ) ) * 100 : 100;
		if ( bar )     bar.style.width = pct.toFixed( 1 ) + '%';
		if ( current ) current.textContent = idx;
	} );
}
