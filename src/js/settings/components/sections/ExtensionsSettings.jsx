import ModuleManager from '../ModuleManager';
import {
	Code2,
	FileCode,
	Link2,
	Move3d,
	MountainSnow,
	Sparkles,
	MousePointer2,
	Layers,
	Wand2,
} from 'lucide-react';

const FEATURE_GROUPS = [
	{
		label: 'Element Extensions',
		description:
			'Extend every Elementor section, column and widget with extra capabilities.',
		features: [
			{
				key: 'rawadd_feature_custom_css',
				label: 'Custom CSS',
				description:
					'Add a Custom CSS control to every Elementor element.',
				icon: Code2,
			},
			{
				key: 'rawadd_feature_custom_js',
				label: 'Custom JS',
				description:
					'Run custom JavaScript scoped to a specific element.',
				icon: FileCode,
				pro: true,
			},
			{
				key: 'rawadd_feature_wrapper_link',
				label: 'Wrapper Link',
				description:
					'Make the entire section, column or widget clickable.',
				icon: Link2,
			},
		],
	},
	{
		label: 'Visual Effects',
		description:
			'Interactive effects you can layer on top of any Elementor element.',
		features: [
			{
				key: 'rawadd_feature_tilt',
				label: 'Tilt Effect',
				description: '3D mouse-tracking tilt on hover.',
				icon: Move3d,
				pro: true,
			},
			{
				key: 'rawadd_feature_parallax_bg',
				label: 'Parallax Background',
				description:
					'Animate background images on scroll for a parallax effect.',
				icon: MountainSnow,
				pro: true,
			},
			{
				key: 'rawadd_feature_particles_bg',
				label: 'Particles Background',
				description: 'Animated particle background for sections.',
				icon: Sparkles,
			},
			{
				key: 'rawadd_feature_cursor_effect',
				label: 'Cursor Effect',
				description:
					'Custom cursor effects when hovering over elements.',
				icon: MousePointer2,
				pro: true,
			},
		],
	},
	{
		label: 'Layout Helpers',
		description:
			'Utilities that make complex Elementor layouts easier to build.',
		features: [
			{
				key: 'rawadd_feature_sticky',
				label: 'Sticky Element',
				description:
					'Make any section or widget stick on scroll within its parent.',
				icon: Layers,
			},
			{
				key: 'rawadd_feature_animation',
				label: 'Entrance Animation+',
				description:
					'Additional entrance animations beyond the Elementor defaults.',
				icon: Wand2,
			},
		],
	},
];

export const EXTENSION_GROUPS = FEATURE_GROUPS.map((group) => ({
	...group,
	items: group.features,
}));

const ExtensionsSettings = () => (
	<ModuleManager
		groups={EXTENSION_GROUPS}
		noun="extension"
		nounPlural="extensions"
	/>
);

export default ExtensionsSettings;
