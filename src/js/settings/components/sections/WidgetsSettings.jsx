import { useState } from 'react';
import { useSettings } from '../../context/SettingsContext';
import Toggle from '../ui/Toggle';
import SettingsField from '../ui/SettingsField';
import {
	Grid3X3,
	SlidersHorizontal,
	LayoutGrid,
	Search,
	Type,
	ArrowRightLeft,
	Layers,
	Star,
	Users,
	MessageSquareQuote,
	DollarSign,
	Play,
	List,
	Newspaper,
	MousePointerClick,
	Download,
	Sparkles,
	GalleryHorizontalEnd,
	Heading,
	Eye,
	Image,
	ImageOff,
	PanelLeftOpen,
	Hash,
	Columns,
	PenTool,
	CheckCircle2,
	XCircle,
} from 'lucide-react';

const FILTER_OPTIONS = [
	{ key: 'all', label: 'All' },
	{ key: 'free', label: 'Free' },
	{ key: 'pro', label: 'Pro' },
];

const matchesFilter = (mod, filter) => {
	if (filter === 'free') return !mod.pro;
	if (filter === 'pro') return !!mod.pro;
	return true;
};

const matchesSearch = (mod, query) => {
	if (!query) return true;
	const q = query.toLowerCase();
	return (
		mod.label.toLowerCase().includes(q) ||
		mod.description.toLowerCase().includes(q)
	);
};

const MODULE_GROUPS = [
	{
		label: 'Post Widgets',
		description: 'Widgets for displaying raw addons posts and categories.',
		modules: [
			{
				key: 'rawadd_module_post_grid',
				label: 'Post Grid',
				description: 'Display raw addons items in a responsive grid layout.',
				icon: Grid3X3,
			},
			{
				key: 'rawadd_module_post_slider',
				label: 'Post Slider',
				description: 'Showcase raw addons items in a sliding carousel.',
				icon: SlidersHorizontal,
				pro: true,
			},
			{
				key: 'rawadd_module_post_flex',
				label: 'Post Flex',
				description: 'Flexible layout for raw addons item display.',
				icon: LayoutGrid,
				pro: true,
			},
			{
				key: 'rawadd_module_category_block',
				label: 'Category Block',
				description: 'Display raw addons categories with images and links.',
				icon: Layers,
			},
			{
				key: 'rawadd_module_ajax_search',
				label: 'Ajax Search',
				description: 'Live search functionality for raw addons items.',
				icon: Search,
			},
		],
	},
	{
		label: 'Content Widgets',
		description: 'General-purpose content display widgets.',
		modules: [
			{
				key: 'rawadd_module_section_title',
				label: 'Section Title',
				description: 'Styled section titles with subtitles.',
				icon: Type,
			},
			{
				key: 'rawadd_module_button',
				label: 'Button',
				description: 'Customizable button with multiple styles.',
				icon: MousePointerClick,
			},
			{
				key: 'rawadd_module_info_box',
				label: 'Info Box',
				description: 'Information boxes with icons and text.',
				icon: Star,
			},
			{
				key: 'rawadd_module_pricing_table',
				label: 'Pricing Table',
				description: 'Display pricing plans in a table format.',
				icon: DollarSign,
			},
			{
				key: 'rawadd_module_list_item',
				label: 'List Item',
				description: 'Styled list items with icons.',
				icon: List,
			},
			{
				key: 'rawadd_module_download',
				label: 'Download',
				description: 'Download button with file attachments.',
				icon: Download,
			},
		],
	},
	{
		label: 'Slider & Animation',
		description: 'Sliders, carousels, and animated effects.',
		modules: [
			{
				key: 'rawadd_module_slider',
				label: 'Slider',
				description: 'General-purpose slider widget.',
				icon: GalleryHorizontalEnd,
			},
			{
				key: 'rawadd_module_marquee',
				label: 'Marquee',
				description: 'Scrolling text or image marquee effects.',
				icon: ArrowRightLeft,
			},
			{
				key: 'rawadd_module_news_ticker',
				label: 'News Ticker',
				description: 'Scrolling news ticker for announcements.',
				icon: Newspaper,
			},
			{
				key: 'rawadd_module_particles',
				label: 'Particles',
				description: 'Animated particle background effects.',
				icon: Sparkles,
			},
		],
	},
	{
		label: 'ScrollTrigger (GSAP)',
		description:
			'Advanced scroll-driven animations powered by GSAP ScrollTrigger.',
		modules: [
			{
				key: 'rawadd_module_animated_heading',
				label: 'Animated Heading',
				description:
					'Text reveal animations with split text on scroll.',
				icon: Heading,
			},
			{
				key: 'rawadd_module_scroll_reveal',
				label: 'Scroll Reveal',
				description:
					'Reveal content with scroll-triggered animations.',
				icon: Eye,
			},
			{
				key: 'rawadd_module_parallax_image',
				label: 'Parallax Image',
				description:
					'Multi-layer parallax scrolling images.',
				icon: Image,
				pro: true,
			},
			{
				key: 'rawadd_module_image_reveal',
				label: 'Image Reveal',
				description:
					'Curtain/mask image reveal animations.',
				icon: ImageOff,
				pro: true,
			},
			{
				key: 'rawadd_module_horizontal_scroll',
				label: 'Horizontal Scroll',
				description:
					'Pinned horizontal scrolling section panels.',
				icon: PanelLeftOpen,
				pro: true,
			},
			{
				key: 'rawadd_module_animated_counter',
				label: 'Animated Counter',
				description:
					'Number counting animation triggered on scroll.',
				icon: Hash,
				pro: true,
			},
			{
				key: 'rawadd_module_before_after',
				label: 'Before After',
				description:
					'Image comparison slider with drag handle.',
				icon: Columns,
				pro: true,
			},
			{
				key: 'rawadd_module_svg_drawing',
				label: 'SVG Drawing',
				description:
					'SVG stroke path drawing animation on scroll.',
				icon: PenTool,
				pro: true,
			},
		],
	},
	{
		label: 'Social Proof',
		description: 'Team, testimonials, and media widgets.',
		modules: [
			{
				key: 'rawadd_module_team',
				label: 'Team',
				description: 'Display team members with photos and details.',
				icon: Users,
			},
			{
				key: 'rawadd_module_testimonial',
				label: 'Testimonial',
				description: 'Customer testimonials and reviews.',
				icon: MessageSquareQuote,
			},
			{
				key: 'rawadd_module_video_icon',
				label: 'Video Icon',
				description: 'Video play button with lightbox popup.',
				icon: Play,
			},
		],
	},
];

// Flatten all modules for enable/disable all logic
const ALL_MODULES = MODULE_GROUPS.flatMap((group) => group.modules);

const WidgetsSettings = () => {
	const { onChange, v, hasPro, settings, setSettings } = useSettings();
	const [filter, setFilter] = useState('all');
	const [search, setSearch] = useState('');

	const freeModules = ALL_MODULES.filter((mod) => !mod.pro || hasPro);
	const enabledCount = freeModules.filter(
		(mod) => v(mod.key, '1') === '1'
	).length;

	const setAll = (enabled) => {
		const updated = { ...settings };
		freeModules.forEach((mod) => {
			updated[mod.key] = enabled ? '1' : '';
		});
		setSettings(updated);
	};

	const filteredGroups = MODULE_GROUPS.map((group) => ({
		...group,
		modules: group.modules.filter(
			(mod) => matchesFilter(mod, filter) && matchesSearch(mod, search)
		),
	})).filter((group) => group.modules.length > 0);

	return (
		<div className="space-y-6">
			{/* Bulk Actions Bar */}
			<div className="bg-white rounded-xl border border-border overflow-hidden">
				<div className="flex items-center justify-between gap-4 px-6 py-4 border-b border-border bg-ink-50/40">
					<div>
						<h3 className="text-base font-semibold text-title mb-0.5">
							Manage Widgets
						</h3>
						<p className="text-xs text-body m-0">
							<span className="font-semibold text-primary">
								{enabledCount}
							</span>{' '}
							of {freeModules.length} enabled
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
							placeholder="Search widgets..."
							className="w-full !pl-9 pr-3 py-2 text-sm rounded-lg border border-border bg-white text-title placeholder:text-ink-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
						/>
					</div>
					<div className="inline-flex items-center gap-2">
						<button
							type="button"
							onClick={() => setAll(true)}
							className="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-md bg-primary text-white hover:bg-primary/90 transition-colors border-none"
						>
							<CheckCircle2 size={16} />
							Enable All
						</button>
						<button
							type="button"
							onClick={() => setAll(false)}
							className="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-md bg-ink-100 text-title hover:bg-ink-200 transition-colors border-none"
						>
							<XCircle size={16} />
							Disable All
						</button>
					</div>
				</div>
			</div>

			{/* Grouped Widgets */}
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
						{group.modules.map((mod) => {
							const Icon = mod.icon;
							const isPro =
								mod.pro && !hasPro;
							const isEnabled =
								!isPro &&
								v(mod.key, '1') === '1';

							return (
								<div
									key={mod.key}
									className={`group flex items-center gap-3 p-4 rounded-xl border-2 transition-all ${
										isPro
											? 'border-border bg-ink-50/60 opacity-60'
											: isEnabled
												? 'border-primary/30 bg-primary-soft'
												: 'border-border bg-white hover:border-ink-200 hover:bg-ink-50/50'
									}`}
								>
									<div
										className={`w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors ${
											isEnabled
												? 'bg-primary text-white'
												: 'bg-ink-100 text-ink-400 group-hover:bg-ink-200'
										}`}
									>
										<Icon size={18} />
									</div>
									<div className="flex-1 min-w-0">
										<div className="flex items-center gap-2 mb-0.5">
											<span className="text-sm font-semibold text-title leading-tight">
												{mod.label}
											</span>
											{mod.pro && (
												<span className="text-[10px] font-bold uppercase bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full leading-none">
													Pro
												</span>
											)}
										</div>
										<p className="text-xs text-body m-0 leading-relaxed">
											{mod.description}
										</p>
									</div>
									<div className="flex-shrink-0 ml-2">
										<Toggle
											id={mod.key}
											checked={isEnabled}
											disabled={isPro}
											onChange={(checked) =>
												onChange(
													mod.key,
													checked ? '1' : ''
												)
											}
										/>
									</div>
								</div>
							);
						})}
					</div>
				</div>
			))}

			{/* Gutenberg Blocks */}
			<div className="bg-white rounded-xl border border-border p-6">
				<div className="section-heading">
					<h3 className="text-base font-semibold text-title mb-1">
						Gutenberg Blocks
					</h3>
					<p className="text-sm text-body mb-4">
						Enable or disable Gutenberg block support.
					</p>
				</div>

				<SettingsField
					label="Enable Gutenberg Blocks"
					htmlFor="rawadd_gutenberg_blocks"
					description="Toggle Gutenberg block editor support for raw addons items."
				>
					<Toggle
						id="rawadd_gutenberg_blocks"
						checked={
							v('rawadd_gutenberg_blocks', '1') === '1'
						}
						onChange={(checked) =>
							onChange(
								'rawadd_gutenberg_blocks',
								checked ? '1' : ''
							)
						}
					/>
				</SettingsField>
			</div>
		</div>
	);
};

export default WidgetsSettings;
