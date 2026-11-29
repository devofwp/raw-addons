import { useEffect } from '@wordpress/element';

/** Converts `#rrggbb` to the `h, s%, l%` triple the CSS variables use. */
const hexToHsl = (hex) => {
	const r = parseInt(hex.slice(1, 3), 16) / 255;
	const g = parseInt(hex.slice(3, 5), 16) / 255;
	const b = parseInt(hex.slice(5, 7), 16) / 255;
	const max = Math.max(r, g, b);
	const min = Math.min(r, g, b);
	const delta = max - min;
	let h = 0;
	let s = 0;
	const l = (max + min) / 2;

	if (delta !== 0) {
		s = l > 0.5 ? delta / (2 - max - min) : delta / (max + min);
		if (max === r) h = ((g - b) / delta) % 6;
		else if (max === g) h = (b - r) / delta + 2;
		else h = (r - g) / delta + 4;
		h *= 60;
		if (h < 0) h += 360;
	}

	return [
		Math.round(h * 10) / 10,
		Math.round(s * 1000) / 10,
		Math.round(l * 1000) / 10,
	];
};

const VARS = ['--primary', '--primary-dark', '--primary-light', '--primary-soft', '--ring'];

/**
 * Applies the dashboard's primary color to the CSS variables on <html>.
 * Shared by the settings app and the full-screen setup wizard.
 */
const usePrimaryColor = (hex) => {
	useEffect(() => {
		const root = document.documentElement;

		// No valid color (cleared, or discarded back to never-saved): drop the
		// overrides so the stylesheet defaults apply again.
		if (!hex || !/^#[0-9a-fA-F]{6}$/.test(hex)) {
			VARS.forEach((name) => root.style.removeProperty(name));
			return;
		}

		const [h, s, l] = hexToHsl(hex);
		root.style.setProperty('--primary', `${h}, ${s}%, ${l}%`);
		root.style.setProperty('--primary-dark', `${h}, ${s}%, ${Math.max(0, l - 6)}%`);
		root.style.setProperty('--primary-light', `${h}, ${s}%, ${Math.min(100, l + 10)}%`);
		root.style.setProperty('--primary-soft', `${h}, ${s}%, 96%`);
		root.style.setProperty('--ring', `${h}, ${s}%, ${l}%`);
	}, [hex]);
};

export default usePrimaryColor;
