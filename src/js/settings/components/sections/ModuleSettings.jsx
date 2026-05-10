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
} from 'lucide-react';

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

const ModuleSettings = () => {
	const { onChange, v, hasPro, settings, setSettings } = useSettings();

	const freeModules = ALL_MODULES.filter((mod) => !mod.pro || hasPro);
	const allEnabled = freeModules.every(
		(mod) => v(mod.key, '1') === '1'
	);

	const handleEnableAll = (checked) => {
		const updated = { ...settings };
		freeModules.forEach((mod) => {
			updated[mod.key] = checked ? '1' : '';
		});
		setSettings(updated);
	};

	return (
		<div className="space-y-6">
			{/* Enable All Toggle */}
			<div className="bg-white rounded-xl border border-border p-6">
				<div className="flex items-center justify-between">
					<div>
						<h3 className="text-base font-semibold text-title mb-1">
							Enable All Widgets
						</h3>
						<p className="text-sm text-body m-0">
							Toggle all Elementor widgets on or off at
							once.
						</p>
					</div>
					<Toggle
						id="rawadd_enable_all_widgets"
						checked={allEnabled}
						onChange={handleEnableAll}
					/>
				</div>
			</div>

			{/* Grouped Widgets */}
			{MODULE_GROUPS.map((group) => (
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
												{mod.label}
												{mod.pro && (
													<span className="ml-2 text-[10px] font-bold uppercase bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded">
														Pro
													</span>
												)}
											</span>
											<Toggle
												id={
													mod.key
												}
												checked={
													isEnabled
												}
												disabled={
													isPro
												}
												onChange={(
													checked
												) =>
													onChange(
														mod.key,
														checked
															? '1'
															: ''
													)
												}
											/>
										</div>
										<p className="text-xs text-body m-0">
											{
												mod.description
											}
										</p>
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

export default ModuleSettings;
