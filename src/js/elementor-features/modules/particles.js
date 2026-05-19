/**
 * Particles Background — renders an animated canvas behind a section /
 * container. Uses tsparticles-slim loaded on demand the first time a
 * particles element appears, so pages without the feature pay no cost.
 *
 * Settings come from a JSON `data-rawadd-particles` attribute emitted by
 * the PHP extension; this module translates the simplified preset into a
 * full tsparticles options object.
 */

const BOUND = '__rawaddParticlesBound';

let tsParticlesReady;

async function loadTsParticles() {
	if ( ! tsParticlesReady ) {
		tsParticlesReady = ( async () => {
			const [ engine, slim ] = await Promise.all( [
				import( 'tsparticles-engine' ),
				import( 'tsparticles-slim' ),
			] );
			await slim.loadSlim( engine.tsParticles );
			return engine.tsParticles;
		} )();
	}
	return tsParticlesReady;
}

function buildOptions( cfg ) {
	const preset = cfg.preset || 'network';
	const color = cfg.color || '#ffffff';
	const count = Number.isFinite( cfg.count ) ? cfg.count : 60;
	const speed = Number.isFinite( cfg.speed ) ? cfg.speed : 2;
	const opacity = Number.isFinite( cfg.opacity ) ? cfg.opacity : 0.6;
	const link = cfg.link !== false;

	const base = {
		fpsLimit: 60,
		fullScreen: { enable: false },
		detectRetina: true,
		background: { color: 'transparent' },
		particles: {
			number: {
				value: count,
				density: { enable: true, area: 800 },
			},
			color: { value: color },
			opacity: { value: opacity },
			size: { value: { min: 1, max: 3 } },
			move: {
				enable: true,
				speed,
				direction: 'none',
				random: false,
				straight: false,
				outModes: { default: 'out' },
			},
		},
	};

	if ( preset === 'network' ) {
		base.particles.links = {
			enable: link,
			distance: 130,
			color,
			opacity: 0.4,
			width: 1,
		};
	}

	if ( preset === 'snow' ) {
		base.particles.move.direction = 'bottom';
		base.particles.move.straight = false;
		base.particles.opacity = { value: { min: 0.3, max: 0.8 } };
		base.particles.size = { value: { min: 1, max: 4 } };
	}

	if ( preset === 'bubbles' ) {
		base.particles.move.direction = 'top';
		base.particles.size = { value: { min: 4, max: 12 } };
		base.particles.opacity = { value: { min: 0.2, max: 0.5 } };
	}

	return base;
}

export function initParticles( scope = document ) {
	const root = scope === document ? document : scope;
	const hosts = root.querySelectorAll( '[data-rawadd-particles]' );
	if ( hosts.length === 0 ) return;

	hosts.forEach( ( host ) => {
		if ( host[ BOUND ] ) return;
		host[ BOUND ] = true;

		let cfg;
		try {
			cfg = JSON.parse( host.getAttribute( 'data-rawadd-particles' ) );
		} catch ( _ ) {
			return;
		}

		if ( getComputedStyle( host ).position === 'static' ) {
			host.style.position = 'relative';
		}

		const id = `rawadd-particles-${ Math.random().toString( 36 ).slice( 2, 10 ) }`;
		const canvasHost = document.createElement( 'div' );
		canvasHost.id = id;
		canvasHost.className = 'rawadd-particles-canvas';
		host.prepend( canvasHost );

		loadTsParticles().then( ( ts ) => {
			ts.load( { id, element: canvasHost, options: buildOptions( cfg ) } );
		} );
	} );
}
