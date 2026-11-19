/**
 * Raw Addons Live Paste.
 *
 * Adds "Raw Addons Live Paste" to the editor's right-click menu. It reads a
 * block copied from the Raw Addons demo site (Elementor clipboard JSON:
 * { type: 'elementor', siteurl, elements }) and hands it to Elementor's own
 * paste command, which imports the images when the block came from another
 * site. Before pasting, it checks every widget in the block is available
 * here, so a Pro widget never lands as an empty "widget not found" box.
 *
 * Without clipboard access (plain-http sites, permission denied) it falls back
 * to Elementor's "Paste from other site" dialog, which takes the same data.
 */

/* global elementor, elementorCommon, $e, rawAddonsLivePaste */

const i18n = Object.assign(
	{
		title: 'Raw Addons Live Paste',
		empty: 'Your clipboard has no Elementor block. Press Copy on a Raw Addons demo block first.',
		missingTitle: 'Some widgets are not available',
		missing: 'This block uses widgets that are not active on this site:',
		missingHint: 'Activate Raw Addons Pro, or switch these widgets on in Raw Addons → Widgets, then paste again.',
		importing: 'Pasting the block and importing its images…',
		pasted: 'Block pasted. Its images are in your media library.',
	},
	window.rawAddonsLivePaste?.i18n || {}
);

/** Every widgetType in a list of Elementor elements. */
const widgetTypes = (elements, out = new Set()) => {
	(elements || []).forEach((el) => {
		if ('widget' === el?.elType && el.widgetType) {
			out.add(el.widgetType);
		}
		widgetTypes(el?.elements, out);
	});
	return out;
};

const toast = (message) => {
	if (elementor?.notifications?.showToast) {
		elementor.notifications.showToast({ message });
	}
};

const alertDialog = (header, message) => {
	elementorCommon.dialogsManager
		.createWidget('alert', {
			id: 'raw-addons-live-paste-alert',
			headerMessage: header,
			message,
		})
		.show();
};

const readClipboard = async () => {
	if (!navigator.clipboard?.readText || !window.isSecureContext) {
		return null;
	}
	try {
		return await navigator.clipboard.readText();
	} catch (e) {
		return null;
	}
};

/**
 * Where a block pasted on this element goes. A widget cannot hold a
 * container, so a right-clicked widget hands over to its parent, right
 * after itself.
 *
 * @param {Object} container Right-clicked Elementor container.
 * @return {{container: Object, options: Object}} Target and paste options.
 */
const resolveTarget = (container) => {
	if ('widget' === container.type && container.parent) {
		const at = container.parent.model.get('elements').indexOf(container.model) + 1;
		return { container: container.parent, options: { at } };
	}
	return { container, options: {} };
};

/**
 * Paste into the right-clicked element.
 *
 * @param {Object} clicked Elementor container.
 */
const livePaste = async (clicked) => {
	const { container, options } = resolveTarget(clicked);
	const text = await readClipboard();

	// No access to the clipboard: Elementor's own dialog accepts the same JSON.
	if (null === text) {
		$e.run('document/elements/paste-area', { container, options });
		return;
	}

	let data = null;
	try {
		data = JSON.parse(text);
	} catch (e) {
		data = null;
	}

	if (!data || 'elementor' !== data.type || !Array.isArray(data.elements) || !data.elements.length) {
		toast(i18n.empty);
		return;
	}

	const available = elementor.widgetsCache || elementor.config?.widgets || {};
	const missing = [...widgetTypes(data.elements)].filter((type) => !available[type]);

	if (missing.length) {
		const names = missing.map((type) => type.replace(/^raw-addons-/, '').replace(/-/g, ' ')).map((n) => '<li>' + n.charAt(0).toUpperCase() + n.slice(1) + '</li>');
		alertDialog(i18n.missingTitle, i18n.missing + '<ul style="margin:10px 0 10px 18px;list-style:disc">' + names.join('') + '</ul>' + i18n.missingHint);
		return;
	}

	const remote = data.siteurl !== elementorCommon?.config?.urls?.rest;
	// From another site Elementor downloads the images first, which takes a few seconds.
	if (remote) {
		toast(i18n.importing);
	}

	// Elementor accepts exactly { type, siteurl, elements }; anything extra makes it refuse.
	const result = await $e.run('document/ui/paste', {
		container,
		options,
		storageType: 'rawdata',
		data: JSON.stringify({ type: data.type, siteurl: data.siteurl, elements: data.elements }),
	});

	if (result && remote) {
		toast(i18n.pasted);
	}
};

const addGroup = (groups, view) => {
	if (!view?.getContainer) {
		return groups;
	}
	const group = {
		name: 'raw-addons-live-paste',
		actions: [
			{
				name: 'raw_addons_live_paste',
				icon: 'eicon-import-kit',
				title: i18n.title,
				isEnabled: () => !view.getContainer().isLocked?.(),
				callback: () => livePaste(view.getContainer()),
			},
		],
	};
	// Right after Elementor's Copy / Paste group, or at the end if it is missing.
	const at = groups.findIndex((g) => 'clipboard' === g.name);
	groups.splice(-1 === at ? groups.length : at + 1, 0, group);
	return groups;
};

let registered = false;

export const initLivePaste = () => {
	if (registered || !window.elementor?.hooks) {
		return;
	}
	registered = true;
	['container', 'section', 'column', 'widget'].forEach((type) => elementor.hooks.addFilter(`elements/${type}/contextMenuGroups`, addGroup));
};
