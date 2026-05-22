export function initImageHoverEffect( root ) {
	root.querySelectorAll( '.raw-addons-image-hover-effect .ihe-figure.layout-6' ).forEach( fig => {
		if ( fig._iheBound ) return;
		fig._iheBound = true;

		fig.addEventListener( 'mousemove', e => {
			const rect   = fig.getBoundingClientRect();
			const cx     = rect.width  / 2;
			const cy     = rect.height / 2;
			const x      = e.clientX - rect.left - cx;
			const y      = e.clientY - rect.top  - cy;
			const rotX   = ( -y / cy ) * 10;
			const rotY   = (  x / cx ) * 10;
			fig.style.transform = `perspective(600px) rotateX(${rotX}deg) rotateY(${rotY}deg)`;
		} );

		fig.addEventListener( 'mouseleave', () => {
			fig.style.transform = '';
		} );
	} );
}
