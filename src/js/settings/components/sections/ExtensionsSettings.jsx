import { useState } from 'react';
import { useSettings } from '../../context/SettingsContext';
import Toggle from '../ui/Toggle';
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
	CheckCircle2,
	XCircle,
	Search,
} from 'lucide-react';

const FILTER_OPTIONS = [
	{ key: 'all', label: 'All' },
	{ key: 'free', label: 'Free' },
	{ key: 'pro', label: 'Pro' },
];

const matchesFilter = (feature, filter) => {
	if (filter === 'free') return !feature.pro;
	if (filter === 'pro') return !!feature.pro;
	return true;
};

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

const ALL_FEATURES = FEATURE_GROUPS.flatMap((group) => group.features);

const matchesSearch = (feature, query) => {
	if (!query) return true;
	const q = query.toLowerCase();
	return (
		feature.label.toLowerCase().includes(q) ||
		feature.description.toLowerCase().includes(q)
	);
};

const ExtensionsSettings = () => {
	const { onChange, v, hasPro, settings, setSettings } = useSettings();
	const [filter, setFilter] = useState('all');
	const [search, setSearch] = useState('');

	const freeFeatures = ALL_FEATURES.filter((f) => !f.pro || hasPro);
	const enabledCount = freeFeatures.filter(
		(f) => v(f.key, '1') === '1'
	).length;

	const setAll = (enabled) => {
		const updated = { ...settings };
		freeFeatures.forEach((f) => {
			updated[f.key] = enabled ? '1' : '';
		});
		setSettings(updated);
	};

	const filteredGroups = FEATURE_GROUPS.map((group) => ({
		...group,
		features: group.features.filter(
			(f) => matchesFilter(f, filter) && matchesSearch(f, search)
		),
	})).filter((group) => group.features.length > 0);

	return (
		<div className="space-y-6">
			{/* Bulk Actions Bar */}
			<div className="bg-white rounded-xl border border-border overflow-hidden">
				<div className="flex items-center justify-between gap-4 px-6 py-4 border-b border-border bg-ink-50/40">
					<div>
						<h3 className="text-base font-semibold text-title mb-0.5">
							Manage Extensions
						</h3>
						<p className="text-xs text-body m-0">
							<span className="font-semibold text-primary">
								{enabledCount}
							</span>{' '}
							of {freeFeatures.length} enabled
						</p>
					</div>
					<div className="inline-flex items-center gap-1 p-1 rounded-lg bg-ink-100">
						{FILTER_OPTIONS.map((opt) => (
							<button
								key={opt.key}
								type="button"
								onClick={() => setFilter(opt.key)}
								className={`px-3 py-1.5 text-xs font-semibold rounded-md transition-all border-none ${
									filter === opt.key
										? 'bg-white text-title shadow-sm'
										: 'text-body hover:text-title'
								}`}
							>
								{opt.label}
							</button>
						))}
					</div>
				</div>
				<div className="flex items-center justify-between gap-3 px-6 py-3 flex-wrap">
					<div className="relative flex-1 min-w-[200px]">
						<Search
							size={16}
							className="absolute left-3 top-1/2 -translate-y-1/2 text-ink-400 pointer-events-none"
						/>
						<input
							type="text"
							value={search}
							onChange={(e) => setSearch(e.target.value)}
							placeholder="Search extensions..."
							className="w-full pl-9 pr-3 py-2 text-sm rounded-lg border border-border bg-white text-title placeholder:text-ink-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
						/>
					</div>
					<div className="inline-flex items-center gap-2">
						<button
							type="button"
							onClick={() => setAll(true)}
							className="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-lg bg-primary text-white hover:bg-primary/90 transition-colors border-none"
						>
							<CheckCircle2 size={16} />
							Enable All
						</button>
						<button
							type="button"
							onClick={() => setAll(false)}
							className="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-lg bg-ink-100 text-title hover:bg-ink-200 transition-colors border-none"
						>
							<XCircle size={16} />
							Disable All
						</button>
					</div>
				</div>
			</div>

			{/* Grouped Features */}
			{filteredGroups.map((group) => (
				<div
					key={group.label}
					className="bg-white rounded-xl border border-border p-6"
				>
					<div className="section-heading">
						<h3 className="text-base font-semibold text-title mb-1">
							{group.label}
						</h3>
						<p className="text-sm text-body mb-4">
							{group.description}
						</p>
					</div>

					<div className="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4">
						{group.features.map((feature) => {
							const Icon = feature.icon;
							const isPro = feature.pro && !hasPro;
							const isEnabled =
								!isPro && v(feature.key, '1') === '1';

							return (
								<div
									key={feature.key}
									className={`flex items-start gap-4 p-4 rounded-xl border-2 transition-all ${
										isPro
											? 'border-border bg-ink-50 opacity-70'
											: isEnabled
												? 'border-primary/20 bg-primary-soft'
												: 'border-border bg-white'
									}`}
								>
									<div
										className={`w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 ${
											isEnabled
												? 'bg-primary text-white'
												: 'bg-ink-100 text-ink-500'
										}`}
									>
										<Icon size={20} />
									</div>
									<div className="flex-1 min-w-0">
										<div className="flex items-center justify-between mb-1">
											<span className="text-sm font-semibold text-title">
												{feature.label}
												{feature.pro && (
													<span className="ml-2 text-[10px] font-bold uppercase bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded">
														Pro
													</span>
												)}
											</span>
											<Toggle
												id={feature.key}
												checked={isEnabled}
												disabled={isPro}
												onChange={(checked) =>
													onChange(
														feature.key,
														checked ? '1' : ''
													)
												}
											/>
										</div>
										<p className="text-xs text-body m-0">
											{feature.description}
										</p>
									</div>
								</div>
							);
						})}
					</div>
				</div>
			))}
		</div>
	);
};

export default ExtensionsSettings;
