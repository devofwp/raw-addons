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
	Image,
	Users,
	MessageSquareQuote,
	DollarSign,
	Play,
	List,
	Newspaper,
} from 'lucide-react';

const MODULES = [
	{
		key: 'fmp_module_post_grid',
		label: 'Post Grid',
		description: 'Display food items in a responsive grid layout.',
		icon: Grid3X3,
	},
	{
		key: 'fmp_module_post_slider',
		label: 'Post Slider',
		description: 'Showcase food items in a sliding carousel.',
		icon: SlidersHorizontal,
	},
	{
		key: 'fmp_module_post_flex',
		label: 'Post Flex',
		description: 'Flexible layout for food item display.',
		icon: LayoutGrid,
	},
	{
		key: 'fmp_module_category_block',
		label: 'Category Block',
		description: 'Display food categories with images and links.',
		icon: Layers,
	},
	{
		key: 'fmp_module_ajax_search',
		label: 'Ajax Search',
		description: 'Live search functionality for food items.',
		icon: Search,
	},
	{
		key: 'fmp_module_section_title',
		label: 'Section Title',
		description: 'Styled section titles with subtitles.',
		icon: Type,
	},
	{
		key: 'fmp_module_marquee',
		label: 'Marquee',
		description: 'Scrolling text or image marquee effects.',
		icon: ArrowRightLeft,
	},
	{
		key: 'fmp_module_info_box',
		label: 'Info Box',
		description: 'Information boxes with icons and text.',
		icon: Star,
	},
	{
		key: 'fmp_module_team',
		label: 'Team',
		description: 'Display team members with photos and details.',
		icon: Users,
	},
	{
		key: 'fmp_module_testimonial',
		label: 'Testimonial',
		description: 'Customer testimonials and reviews.',
		icon: MessageSquareQuote,
	},
	{
		key: 'fmp_module_pricing_table',
		label: 'Pricing Table',
		description: 'Display pricing plans in a table format.',
		icon: DollarSign,
	},
	{
		key: 'fmp_module_video_icon',
		label: 'Video Icon',
		description: 'Video play button with lightbox popup.',
		icon: Play,
	},
	{
		key: 'fmp_module_list_item',
		label: 'List Item',
		description: 'Styled list items with icons.',
		icon: List,
	},
	{
		key: 'fmp_module_news_ticker',
		label: 'News Ticker',
		description: 'Scrolling news ticker for announcements.',
		icon: Newspaper,
	},
	{
		key: 'fmp_module_projects',
		label: 'Projects',
		description: 'Project showcase with filterable layouts.',
		icon: Image,
	},
];

const ModuleSettings = () => {
	const { onChange, v } = useSettings();

	return (
		<div className="space-y-6">
			<div className="bg-white rounded-xl border border-border p-6">
				<div className="section-heading">
					<h3 className="text-base font-semibold text-title mb-1">
						Elementor Widgets
					</h3>
					<p className="text-sm text-body mb-4">
						Enable or disable individual Elementor widget modules.
					</p>
				</div>

				<div className="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4">
					{MODULES.map((mod) => {
						const Icon = mod.icon;
						const isEnabled =
							v(mod.key, '1') === '1';

						return (
							<div
								key={mod.key}
								className={`flex items-start gap-4 p-4 rounded-xl border-2 transition-all ${
									isEnabled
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
										</span>
										<Toggle
											id={mod.key}
											checked={isEnabled}
											onChange={(checked) =>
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
										{mod.description}
									</p>
								</div>
							</div>
						);
					})}
				</div>
			</div>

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
					htmlFor="fmp_gutenberg_blocks"
					description="Toggle Gutenberg block editor support for food menu items."
				>
					<Toggle
						id="fmp_gutenberg_blocks"
						checked={
							v('fmp_gutenberg_blocks', '1') === '1'
						}
						onChange={(checked) =>
							onChange(
								'fmp_gutenberg_blocks',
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
