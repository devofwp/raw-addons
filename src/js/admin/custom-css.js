/**
 * Raw Addons Custom CSS: live editor preview.
 *
 * The PHP side (app/Elementor/Extensions/CustomCss.php) adds the per-element
 * CSS to the saved post-{id}.css file through `elementor/element/parse_css`.
 * The editor preview never loads that file for the document being edited:
 * Elementor builds each element's CSS in JS from its live settings. This hooks
 * into that build so the same rules show in the editor, matching the frontend.
 */

/* global elementor */

const CONTROL = 'rawadd_custom_css';

let registered = false;

/**
 * Same clean-up as the PHP side: CSS never needs markup.
 *
 * @param {string} css Raw control value.
 * @return {string} Cleaned CSS.
 */
const clean = (css) => css.replace(/<[^>]*>/g, '').replace(/</g, '');

/**
 * `editor/style/styleText` filter: append the element's custom CSS.
 *
 * @param {string} css     CSS Elementor generated for the element.
 * @param {Object} context The element view.
 * @return {string} CSS with the custom rules appended.
 */
const addCustomCss = (css, context) => {
	const model = context?.model;
	const settings = model?.get?.('settings');
	const custom = settings?.get?.(CONTROL);

	if ('string' !== typeof custom || '' === custom.trim()) {
		return css;
	}

	const wrapper = '.elementor-element.elementor-element-' + model.get('id');

	return css + clean(custom.trim()).replace(/selector/g, wrapper);
};

export const initCustomCss = () => {
	if (registered || !window.elementor?.hooks) {
		return;
	}
	registered = true;
	elementor.hooks.addFilter('editor/style/styleText', addCustomCss);
};
