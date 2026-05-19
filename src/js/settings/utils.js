import {
	Settings as SettingsIcon,
	Blocks,
	Palette,
	Wand2,
	ToggleLeft,
	Puzzle,
	FileText,
	KeyRound,
} from 'lucide-react';

export const NAV_ITEMS = [
	// Getting Started
	{
		key: 'general',
		label: 'General',
		icon: SettingsIcon,
		group: 'Getting Started',
	},
	{
		key: 'widgets',
		label: 'Widgets',
		icon: ToggleLeft,
		group: 'Getting Started',
	},
	{
		key: 'features',
		label: 'Features',
		icon: Puzzle,
		group: 'Getting Started',
	},
	// Configuration
	{
		key: 'plugin-settings',
		label: 'Plugin Settings',
		icon: Blocks,
		group: 'Configuration',
	},
	// Tools
	{
		key: 'setup-wizard',
		label: 'Setup Wizard',
		icon: Wand2,
		group: 'Tools',
	},
	// System
	{
		key: 'license',
		label: 'License',
		icon: KeyRound,
		pro: true,
		group: 'System',
	},
];

export const NAV_GROUPS = [...new Set(NAV_ITEMS.map((item) => item.group))];

export const PAGE_META = {
	general: {
		title: 'General Settings',
		description:
			'Configure the foundational preferences for your raw addons plugin — branding, colors and display options.',
	},
	widgets: {
		title: 'Widgets',
		description:
			'Enable or disable specific Elementor widgets to tailor the functionality to your needs.',
	},
	features: {
		title: 'Features',
		description:
			'Enable or disable Elementor-based features and extensions provided by Raw Addons.',
	},
	'plugin-settings': {
		title: 'Plugin Settings',
		description:
			'Configure plugin-wide settings including post type options and advanced features.',
	},
	'setup-wizard': {
		title: 'Setup Wizard',
		description:
			'Quickly configure the essential settings for your raw addons plugin.',
	},
	license: {
		title: 'License',
		description: 'Manage your Raw Addons Pro license activation and status.',
	},
};

const SEARCH_GROUPS = [
	{
		tab: 'general',
		label: 'General',
		items: [
			'Primary Color',
			'Enable Preloader',
			'Raw Addons Slug',
		],
	},
	{
		tab: 'widgets',
		label: 'Widgets',
		items: [
			'Elementor Widgets',
			'Gutenberg Blocks',
			'Post Grid',
			'Post Slider',
			'Category Block',
		],
	},
	{
		tab: 'features',
		label: 'Features',
		items: [
			'Custom CSS',
			'Custom JS',
			'Wrapper Link',
			'Tilt Effect',
			'Parallax Background',
			'Particles Background',
		],
	},
	{
		tab: 'plugin-settings',
		label: 'Plugin Settings',
		items: [
			'Post Type Slug',
			'Category Slug',
			'Excerpt Length',
			'Custom CSS',
		],
	},
	{
		tab: 'setup-wizard',
		label: 'Setup Wizard',
		items: ['Quick Setup', 'Welcome'],
	},
	{
		tab: 'license',
		label: 'License',
		items: ['License Status', 'License Key'],
	},
];

export const SEARCH_INDEX = SEARCH_GROUPS.flatMap(
	({ tab, label: tabLabel, items }) =>
		items.map((item) =>
			typeof item === 'string' ? { label: item, tab, tabLabel } : item
		)
);

export const PRO_FEATURES = [
	'Online Ordering',
	'Product Addon',
	'Pickup & Delivery',
	'Table Reservation',
	'20+ Menu Layouts',
	'Special Menu',
	'More Features...',
];

export const buildFormData = (data, nonceId, nonce) => {
	const formData = new FormData();
	formData.append('action', 'rawadd_save_settings');
	formData.append(nonceId, nonce);

	const appendToFormData = (formData, key, value) => {
		if (value === null || value === undefined) {
			formData.append(key, '');
		} else if (Array.isArray(value)) {
			if (value.length === 0) {
				formData.append(key, '');
			} else {
				value.forEach((item, index) => {
					if (item !== null && typeof item === 'object') {
						Object.entries(item).forEach(([subKey, subVal]) => {
							appendToFormData(
								formData,
								`${key}[${index}][${subKey}]`,
								subVal
							);
						});
					} else {
						formData.append(`${key}[]`, item ?? '');
					}
				});
			}
		} else if (typeof value === 'object') {
			Object.entries(value).forEach(([subKey, subVal]) => {
				appendToFormData(formData, `${key}[${subKey}]`, subVal);
			});
		} else {
			formData.append(key, value);
		}
	};

	Object.entries(data).forEach(([key, value]) => {
		if (value === null || value === undefined) {
			return;
		}
		appendToFormData(formData, key, value);
	});

	return formData;
};
