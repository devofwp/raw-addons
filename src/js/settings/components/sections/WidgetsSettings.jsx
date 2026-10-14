import { useState } from 'react';
import { useSettings } from '../../context/SettingsContext';
import Toggle from '../ui/Toggle';
import SettingsField from '../ui/SettingsField';
import {
	// Post & Blog
	Grid3X3, SlidersHorizontal, LayoutGrid, FolderOpen, Search,
	Telescope, Repeat2,
	// WooCommerce
	ShoppingBag, ShoppingCart, ShoppingBasket, ShoppingCartPlus, PanelRight, ListFilter, ScanEye, Heart, Columns3, Store,
	Receipt, Wallet, CircleUser, Tags, GalleryVerticalEnd, Star, PanelsTopLeft, Sparkle,
	// Forms
	LogIn,
	UserPlus,
	KeyRound,
	// Content
	Type, MousePointerClick, Info, List, Download, Film, Maximize2,
	Cpu, ShieldCheck, Calendar,
	// Typography
	Heading, Paintbrush, BadgeInfo, TrendingUp, Zap, Navigation2, TextQuote,
	UserRound, MessagesSquare,
	Trophy, Bold,
	// Cards & Info
	Box, ListChecks, LayoutList, MousePointer, GitFork, Megaphone,
	// Navigation & Interactive
	PanelLeft, Navigation, Timer, Rows4, LayoutTemplate, Repeat,
	Milestone, Crosshair, ToggleLeft, SplitSquareHorizontal,
	MessageSquare, Menu, ChevronsDown, CalendarDays,
	// Buttons & CTA
	Columns2, Wand2, Stars, Link,
	// Image & Gallery
	Images, LayoutPanelLeft, FlipVertical2, ImagePlay, ImagePlus, SwitchCamera,
	Layers3, Scroll, Layers, AlignJustify, Grid2X2, Rotate3D,
	// Sliders & Carousels
	GalleryHorizontalEnd, GalleryVertical, Flame, GalleryHorizontal,
	RadioTower, ArrowRightLeft,
	// Scroll & Animation
	Newspaper, Sparkles, ScrollText, Split, Rows2, ArrowUpDown, Pin,
	// Social Proof & Feeds
	Users, MessageSquareQuote, Play, Globe, Share2, Aperture, AtSign,
	Rss,
	// Pricing & Comparison
	DollarSign, CreditCard, BadgeDollarSign, Tag, Scale, Columns,
	// Charts
	BarChart2, ChartLine, ChartPie, Activity, ChartScatter,
	// Data & Utilities
	Table, Code2, FileText, BookOpen, MapPin, Table2, Clock, Flag,
	// ScrollTrigger
	Eye, Image, ImageOff, PanelLeftOpen, Hash, PenTool,
	// UI controls
	CheckCircle2, XCircle, Monitor,
} from 'lucide-react';

const FILTER_OPTIONS = [
	{ key: 'all', label: 'All' },
	{ key: 'free', label: 'Free' },
	{ key: 'pro', label: 'Pro' },
];

const matchesFilter = ( mod, filter ) => {
	if ( filter === 'free' ) return ! mod.pro;
	if ( filter === 'pro' ) return !! mod.pro;
	return true;
};

const matchesSearch = ( mod, query ) => {
	if ( ! query ) return true;
	const q = query.toLowerCase();
	return (
		mod.label.toLowerCase().includes( q ) ||
		mod.description.toLowerCase().includes( q )
	);
};

const MODULE_GROUPS = [
	{
		label: 'Post & Blog',
		description: 'Widgets for displaying posts, categories, and blog layouts.',
		modules: [
			{
				key: 'rawadd_module_post_grid',
				label: 'Post Grid',
				description: 'Display posts in a responsive grid layout.',
				icon: Grid3X3,
			},
			{
				key: 'rawadd_module_modern_post_grid',
				label: 'Modern Post Grid',
				description: 'A modern, stylized post grid with rich layouts.',
				icon: LayoutGrid,
			},
			{
				key: 'rawadd_module_category_block',
				label: 'Category Block',
				description: 'Display post categories with images and links.',
				icon: FolderOpen,
			},
			{
				key: 'rawadd_module_ajax_search',
				label: 'Ajax Search',
				description: 'Live search with real-time results.',
				icon: Search,
			},
			{
				key: 'rawadd_module_post_slider',
				label: 'Post Slider',
				description: 'Showcase posts in a sliding carousel.',
				icon: SlidersHorizontal,
				pro: true,
			},
			{
				key: 'rawadd_module_post_flex',
				label: 'Post Flex',
				description: 'Flexible layout for post display.',
				icon: LayoutGrid,
				pro: true,
			},
			{
				key: 'rawadd_module_advanced_search',
				label: 'Advanced Search',
				description: 'Powerful search with filters and suggestions.',
				icon: Telescope,
				pro: true,
			},
			{
				key: 'rawadd_module_loop_grid',
				label: 'Loop Grid',
				description: 'Customizable query loop grid with templates.',
				icon: Repeat2,
				pro: true,
			},
		],
	},
	{
		label: 'WooCommerce',
		description: 'Widgets for building shop, product and cart layouts.',
		modules: [
			{
				key: 'rawadd_module_product_grid',
				label: 'Product Grid',
				description: 'Display WooCommerce products in a responsive grid.',
				icon: ShoppingBag,
			},
			{
				key: 'rawadd_module_product_carousel',
				label: 'Product Carousel',
				description: 'Slide through WooCommerce products with arrows and dots.',
				icon: ShoppingCart,
			},
			{
				key: 'rawadd_module_product_category_grid',
				label: 'Product Category Grid',
				description: 'Show product categories as cards with image and count.',
				icon: Store,
			},
			{
				key: 'rawadd_module_product_add_to_cart',
				label: 'Add to Cart',
				description: 'Standalone add-to-cart button or form, with quantity and variations.',
				icon: ShoppingBasket,
			},
			{
				key: 'rawadd_module_mini_cart',
				label: 'Mini Cart',
				description: 'Cart icon with live item count, subtotal and a dropdown cart panel.',
				icon: ShoppingCartPlus,
			},
			{
				key: 'rawadd_module_side_cart',
				label: 'Side Cart',
				description: 'Cart toggle that slides the cart in from the edge of the screen.',
				icon: PanelRight,
				pro: true,
			},
			{
				key: 'rawadd_module_product_filters',
				label: 'Product Filters',
				description: 'Ajax category, attribute, price and rating filters over a product grid.',
				icon: ListFilter,
				pro: true,
			},
			{
				key: 'rawadd_module_product_quick_view',
				label: 'Product Quick View',
				description: 'Preview a product in a modal. Also powers the quick-view button on product cards.',
				icon: ScanEye,
				pro: true,
			},
			{
				key: 'rawadd_module_wishlist',
				label: 'Wishlist',
				description: 'Saved products page. Also powers the wishlist button on product cards.',
				icon: Heart,
				pro: true,
			},
			{
				key: 'rawadd_module_product_compare',
				label: 'Product Compare',
				description: 'Side-by-side comparison table. Also powers the compare button on product cards.',
				icon: Columns3,
				pro: true,
			},
			{
				key: 'rawadd_module_cart_page',
				label: 'Cart Page',
				description: 'The WooCommerce cart, with a two-column layout and full styling controls.',
				icon: Receipt,
				pro: true,
			},
			{
				key: 'rawadd_module_checkout',
				label: 'Checkout',
				description: 'The WooCommerce checkout, with a two-column layout and full styling controls.',
				icon: Wallet,
				pro: true,
			},
			{
				key: 'rawadd_module_my_account',
				label: 'My Account',
				description: 'The WooCommerce account pages and login form, with sidebar or tabbed menu layouts.',
				icon: CircleUser,
				pro: true,
			},
			{
				key: 'rawadd_module_product_data',
				label: 'Product Data',
				description: 'Title, price, short description, stock and meta for one product, in any order.',
				icon: Tags,
				pro: true,
			},
			{
				key: 'rawadd_module_product_images',
				label: 'Product Images',
				description: 'Product gallery with thumbnails, hover zoom and a lightbox.',
				icon: GalleryVerticalEnd,
				pro: true,
			},
			{
				key: 'rawadd_module_product_reviews',
				label: 'Product Reviews',
				description: 'Star rating summary, per-star breakdown, review list and review form.',
				icon: Star,
				pro: true,
			},
			{
				key: 'rawadd_module_product_tabs',
				label: 'Product Tabs',
				description: 'Description, attributes and reviews as tabs, vertical tabs or an accordion.',
				icon: PanelsTopLeft,
				pro: true,
			},
			{
				key: 'rawadd_module_product_related',
				label: 'Related Products',
				description: 'Related products, upsells or cross-sells for one product, using the shared card.',
				icon: Sparkle,
				pro: true,
			},
		],
	},
	{
		label: 'Forms',
		description: 'Account, search and third-party form widgets.',
		modules: [
			{
				key: 'rawadd_module_login_form',
				label: 'Login Form',
				description: 'Styleable WordPress login form, with optional sign-in without a page reload.',
				icon: LogIn,
			},
			{
				key: 'rawadd_module_registration_form',
				label: 'Registration Form',
				description: 'Styleable WordPress sign-up form, with optional password field and sign-in on success.',
				icon: UserPlus,
				pro: true,
			},
			{
				key: 'rawadd_module_password_reset',
				label: 'Password Reset Form',
				description: 'Request a reset link and choose a new password, both without leaving the site.',
				icon: KeyRound,
				pro: true,
			},
			{
				key: 'rawadd_module_search_form',
				label: 'Search Form',
				description: 'A plain WordPress search form: field and button, expanding icon, or full-screen overlay.',
				icon: Search,
			},
		],
	},
	{
		label: 'Theme Builder',
		description: 'Site and post parts for headers, footers and templates.',
		modules: [
			{
				key: 'rawadd_module_nav_menu',
				label: 'Nav Menu',
				description: 'A WordPress menu with dropdowns and a toggle for narrow screens.',
				icon: Menu,
			},
			{
				key: 'rawadd_module_mobile_menu',
				label: 'Mobile Menu',
				description: 'The site menu behind a hamburger, in a drawer that slides in over the page.',
				icon: PanelLeft,
				pro: true,
			},
			{
				key: 'rawadd_module_site_logo',
				label: 'Site Logo',
				description: 'The Site Identity logo or a chosen image, with optional site title and tagline.',
				icon: Image,
			},
			{
				key: 'rawadd_module_post_title',
				label: 'Post Title',
				description: 'The title of the current post, page or loop item, or of a chosen post.',
				icon: Heading,
				pro: true,
			},
			{
				key: 'rawadd_module_post_content',
				label: 'Post Content',
				description: 'The content of the current post or a chosen one, rendered as WordPress or Elementor would.',
				icon: FileText,
				pro: true,
			},
			{
				key: 'rawadd_module_post_excerpt',
				label: 'Post Excerpt',
				description: 'The excerpt of the current post or a chosen one, at your own length, with a Read More link.',
				icon: TextQuote,
				pro: true,
			},
			{
				key: 'rawadd_module_featured_image',
				label: 'Featured Image',
				description: 'The featured image of the current post or a chosen one, with a fallback and a caption.',
				icon: ImagePlus,
				pro: true,
			},
			{
				key: 'rawadd_module_post_meta',
				label: 'Post Meta',
				description: 'The byline: author, date, comments, terms and custom fields, each with its own icon.',
				icon: Info,
				pro: true,
			},
			{
				key: 'rawadd_module_author_box',
				label: 'Author Box',
				description: 'Who wrote this: avatar, name, bio, post count, website and profile links.',
				icon: UserRound,
				pro: true,
			},
			{
				key: 'rawadd_module_post_comments',
				label: 'Post Comments',
				description: 'The comment thread and reply form, in your own layout or the theme\'s.',
				icon: MessagesSquare,
				pro: true,
			},
		],
	},
	{
		label: 'Content',
		description: 'General-purpose content display and utility widgets.',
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
				icon: Info,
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
			{
				key: 'rawadd_module_video',
				label: 'Video',
				description: 'Embed videos with autoplay and controls.',
				icon: Film,
			},
			{
				key: 'rawadd_module_light_box',
				label: 'Light Box',
				description: 'Image and video lightbox overlay.',
				icon: Maximize2,
			},
			{
				key: 'rawadd_module_lord_icon',
				label: 'Lord Icon',
				description: 'Animated Lordicon lottie icons.',
				icon: Cpu,
			},
			{
				key: 'rawadd_module_age_gate',
				label: 'Age Gate',
				description: 'Age verification gate for restricted content.',
				icon: ShieldCheck,
			},
			{
				key: 'rawadd_module_calendly',
				label: 'Calendly',
				description: 'Embed Calendly scheduling widget.',
				icon: Calendar,
			},
		],
	},
	{
		label: 'Typography & Headings',
		description: 'Heading, text, and typographic display widgets.',
		modules: [
			{
				key: 'rawadd_module_advanced_heading',
				label: 'Advanced Heading',
				description: 'Heading with highlight and icon support.',
				icon: Heading,
			},
			{
				key: 'rawadd_module_gradient_heading',
				label: 'Gradient Heading',
				description: 'Headings with gradient color effects.',
				icon: Paintbrush,
			},
			{
				key: 'rawadd_module_title_tips',
				label: 'Title Tips',
				description: 'Heading with tooltip and badge labels.',
				icon: BadgeInfo,
			},
			{
				key: 'rawadd_module_skill_bars',
				label: 'Skill Bars',
				description: 'Animated progress bars for skills.',
				icon: TrendingUp,
			},
			{
				key: 'rawadd_module_fun_factor',
				label: 'Fun Factor',
				description: 'Animated statistics counter display.',
				icon: Zap,
			},
			{
				key: 'rawadd_module_breadcrumbs',
				label: 'Breadcrumbs',
				description: 'Breadcrumb navigation trail.',
				icon: Navigation2,
			},
			{
				key: 'rawadd_module_review',
				label: 'Review',
				description: 'Customer reviews with star ratings.',
				icon: Trophy,
			},
			{
				key: 'rawadd_module_animated_text',
				label: 'Animated Text',
				description: 'Text with typing and animation effects.',
				icon: Bold,
				pro: true,
			},
		],
	},
	{
		label: 'Cards & Info Boxes',
		description: 'Card layouts, feature lists, and information display.',
		modules: [
			{
				key: 'rawadd_module_card',
				label: 'Card',
				description: 'Flexible card widget with image and text.',
				icon: Box,
			},
			{
				key: 'rawadd_module_feature_list',
				label: 'Feature List',
				description: 'Checklist-style feature highlights.',
				icon: ListChecks,
			},
			{
				key: 'rawadd_module_list_group',
				label: 'List Group',
				description: 'Grouped list with icons and badges.',
				icon: LayoutList,
			},
			{
				key: 'rawadd_module_hover_box',
				label: 'Hover Box',
				description: 'Box with hover reveal content.',
				icon: MousePointer,
			},
			{
				key: 'rawadd_module_step_flow',
				label: 'Step Flow',
				description: 'Step-by-step process flow display.',
				icon: GitFork,
			},
			{
				key: 'rawadd_module_promo_box',
				label: 'Promo Box',
				description: 'Promotional highlight box with CTA.',
				icon: Megaphone,
			},
		],
	},
	{
		label: 'Navigation & Interactive',
		description: 'Tabs, accordions, navigation, and interactive elements.',
		modules: [
			{
				key: 'rawadd_module_off_canvas',
				label: 'Off Canvas',
				description: 'Slide-in off-canvas sidebar panel.',
				icon: PanelLeft,
			},
			{
				key: 'rawadd_module_one_page_nav',
				label: 'One Page Nav',
				description: 'Sticky one-page scroll navigation dots.',
				icon: Navigation,
			},
			{
				key: 'rawadd_module_countdown',
				label: 'Countdown',
				description: 'Countdown timer to a target date.',
				icon: Timer,
			},
			{
				key: 'rawadd_module_advanced_accordion',
				label: 'Advanced Accordion',
				description: 'Accordion with icons and rich content.',
				icon: Rows4,
			},
			{
				key: 'rawadd_module_advanced_tab',
				label: 'Advanced Tab',
				description: 'Tabbed content with icons and animations.',
				icon: LayoutTemplate,
			},
			{
				key: 'rawadd_module_loop_tab',
				label: 'Loop Tab',
				description: 'Auto-rotating tab content loops.',
				icon: Repeat,
			},
			{
				key: 'rawadd_module_timeline',
				label: 'Timeline',
				description: 'Vertical or horizontal timeline events.',
				icon: Milestone,
			},
			{
				key: 'rawadd_module_hot_spot',
				label: 'Hot Spot',
				description: 'Image with interactive hotspot markers.',
				icon: Crosshair,
			},
			{
				key: 'rawadd_module_advanced_toggle',
				label: 'Advanced Toggle',
				description: 'Toggle switch with dual content panels.',
				icon: ToggleLeft,
				pro: true,
			},
			{
				key: 'rawadd_module_content_switcher',
				label: 'Content Switcher',
				description: 'Switch between two content sections.',
				icon: SplitSquareHorizontal,
				pro: true,
			},
			{
				key: 'rawadd_module_modal_popup',
				label: 'Modal Popup',
				description: 'Trigger-based modal popup overlay.',
				icon: MessageSquare,
				pro: true,
			},
			{
				key: 'rawadd_module_mega_menu',
				label: 'Mega Menu',
				description: 'Full-featured mega menu builder.',
				icon: Menu,
				pro: true,
			},
			{
				key: 'rawadd_module_unfold',
				label: 'Unfold',
				description: 'Expandable content with read-more toggle.',
				icon: ChevronsDown,
				pro: true,
			},
			{
				key: 'rawadd_module_event_calendar',
				label: 'Event Calendar',
				description: 'Interactive calendar with event display.',
				icon: CalendarDays,
				pro: true,
			},
		],
	},
	{
		label: 'Buttons & CTA',
		description: 'Advanced buttons, links, and call-to-action widgets.',
		modules: [
			{
				key: 'rawadd_module_dual_button',
				label: 'Dual Button',
				description: 'Two side-by-side buttons with divider.',
				icon: Columns2,
			},
			{
				key: 'rawadd_module_creative_button',
				label: 'Creative Button',
				description: 'Buttons with creative hover effects.',
				icon: Wand2,
			},
			{
				key: 'rawadd_module_super_button',
				label: 'Super Button',
				description: 'Feature-rich button with sub-text.',
				icon: Stars,
			},
			{
				key: 'rawadd_module_animated_link',
				label: 'Animated Link',
				description: 'Stylish animated text links.',
				icon: Link,
			},
		],
	},
	{
		label: 'Image & Gallery',
		description: 'Image display, galleries, and visual effect widgets.',
		modules: [
			{
				key: 'rawadd_module_image_accordion',
				label: 'Image Accordion',
				description: 'Expandable image accordion panels.',
				icon: Images,
			},
			{
				key: 'rawadd_module_image_grid',
				label: 'Image Grid',
				description: 'Responsive image grid gallery.',
				icon: LayoutPanelLeft,
			},
			{
				key: 'rawadd_module_flip_box',
				label: 'Flip Box',
				description: 'Card with 3D flip reveal on hover.',
				icon: FlipVertical2,
			},
			{
				key: 'rawadd_module_image_hover_effect',
				label: 'Image Hover Effect',
				description: 'Images with overlay hover effects.',
				icon: ImagePlay,
			},
			{
				key: 'rawadd_module_image_swap',
				label: 'Image Swap',
				description: 'Swap between two images on hover.',
				icon: SwitchCamera,
			},
			{
				key: 'rawadd_module_photo_stack',
				label: 'Photo Stack',
				description: 'Stacked photo cards with hover spread.',
				icon: Layers3,
			},
			{
				key: 'rawadd_module_single_image_scroll',
				label: 'Single Image Scroll',
				description: 'Long image that scrolls on hover.',
				icon: Scroll,
			},
			{
				key: 'rawadd_module_image_stack_group',
				label: 'Image Stack Group',
				description: 'Layered grouped image composition.',
				icon: Layers,
			},
			{
				key: 'rawadd_module_justified_grid',
				label: 'Justified Grid',
				description: 'Masonry-style justified image grid.',
				icon: AlignJustify,
			},
			{
				key: 'rawadd_module_metro_grid',
				label: 'Metro Grid',
				description: 'Metro-style tiles image layout.',
				icon: Grid2X2,
			},
			{
				key: 'rawadd_module_rotation_360',
				label: 'Rotation 360',
				description: '360-degree product image viewer.',
				icon: Rotate3D,
				pro: true,
			},
		],
	},
	{
		label: 'Sliders & Carousels',
		description: 'Sliders, carousels, and scrolling display widgets.',
		modules: [
			{
				key: 'rawadd_module_slider',
				label: 'Slider',
				description: 'General-purpose content slider.',
				icon: GalleryHorizontalEnd,
			},
			{
				key: 'rawadd_module_advanced_slider',
				label: 'Advanced Slider',
				description: 'Feature-rich slider with animations.',
				icon: GalleryVertical,
			},
			{
				key: 'rawadd_module_creative_slider',
				label: 'Creative Slider',
				description: 'Slider with creative transition effects.',
				icon: Flame,
			},
			{
				key: 'rawadd_module_image_carousel',
				label: 'Image Carousel',
				description: 'Responsive image carousel.',
				icon: GalleryHorizontal,
			},
			{
				key: 'rawadd_module_team_carousel',
				label: 'Team Carousel',
				description: 'Team members in a sliding carousel.',
				icon: Users,
			},
			{
				key: 'rawadd_module_testimonial_carousel',
				label: 'Testimonial Carousel',
				description: 'Testimonials in a sliding carousel.',
				icon: MessageSquareQuote,
			},
			{
				key: 'rawadd_module_remote_carousel',
				label: 'Remote Carousel',
				description: 'Carousel controlled by an external trigger.',
				icon: RadioTower,
			},
			{
				key: 'rawadd_module_marquee',
				label: 'Marquee',
				description: 'Continuously scrolling text or images.',
				icon: ArrowRightLeft,
			},
		],
	},
	{
		label: 'Scroll & Animation Effects',
		description: 'Scrolling, animation, and motion-based widgets.',
		modules: [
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
			{
				key: 'rawadd_module_text_scroll',
				label: 'Text Scroll',
				description: 'Scrolling text marquee with styles.',
				icon: ScrollText,
			},
			{
				key: 'rawadd_module_scrolling_image',
				label: 'Scrolling Image',
				description: 'Continuously scrolling image strip.',
				icon: Scroll,
			},
			{
				key: 'rawadd_module_multi_scroll',
				label: 'Multi Scroll',
				description: 'Split-screen multi-panel scroll sections.',
				icon: Split,
			},
			{
				key: 'rawadd_module_scroll_tabs',
				label: 'Scroll Tabs',
				description: 'Scroll-driven tab navigation.',
				icon: Rows2,
			},
			{
				key: 'rawadd_module_scroll_sequence',
				label: 'Scroll Sequence',
				description: 'Frame-by-frame scroll sequence animation.',
				icon: ArrowUpDown,
			},
			{
				key: 'rawadd_module_sticky_video',
				label: 'Sticky Video',
				description: 'Video that sticks while scrolling the page.',
				icon: Pin,
				pro: true,
			},
		],
	},
	{
		label: 'Social Proof & Feeds',
		description: 'Team, testimonials, social icons, and social media feeds.',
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
			{
				key: 'rawadd_module_social_icon',
				label: 'Social Icon',
				description: 'Social media icon links.',
				icon: Globe,
			},
			{
				key: 'rawadd_module_social_share',
				label: 'Social Share',
				description: 'Social sharing buttons for posts.',
				icon: Share2,
			},
			{
				key: 'rawadd_module_instagram_feed',
				label: 'Instagram Feed',
				description: 'Display your Instagram photo feed.',
				icon: Aperture,
				pro: true,
			},
			{
				key: 'rawadd_module_twitter_x_feed',
				label: 'Twitter / X Feed',
				description: 'Display your Twitter / X posts.',
				icon: AtSign,
			},
			{
				key: 'rawadd_module_facebook_feed',
				label: 'Facebook Feed',
				description: 'Display your Facebook page feed.',
				icon: Rss,
				pro: true,
			},
			{
				key: 'rawadd_module_twitter_carousel',
				label: 'Twitter Carousel',
				description: 'Twitter posts in a sliding carousel.',
				icon: GalleryHorizontal,
				pro: true,
			},
		],
	},
	{
		label: 'Pricing & Comparison',
		description: 'Pricing tables, menus, and comparison widgets.',
		modules: [
			{
				key: 'rawadd_module_pricing_table',
				label: 'Pricing Table',
				description: 'Display pricing plans in a table format.',
				icon: DollarSign,
			},
			{
				key: 'rawadd_module_advanced_pricing_table',
				label: 'Advanced Pricing Table',
				description: 'Feature-rich pricing table with toggles.',
				icon: CreditCard,
				pro: true,
			},
			{
				key: 'rawadd_module_pricing_table_pro',
				label: 'Pricing Table Pro',
				description: 'Pro-style pricing table layout.',
				icon: BadgeDollarSign,
			},
			{
				key: 'rawadd_module_price_menu',
				label: 'Price Menu',
				description: 'Restaurant-style price menu list.',
				icon: Tag,
			},
			{
				key: 'rawadd_module_comparison_table',
				label: 'Comparison Table',
				description: 'Side-by-side feature comparison table.',
				icon: Scale,
			},
			{
				key: 'rawadd_module_advanced_comparison_table',
				label: 'Advanced Comparison Table',
				description: 'Advanced multi-column comparison table.',
				icon: Columns,
			},
		],
	},
	{
		label: 'Charts',
		description: 'Data visualization and chart widgets.',
		modules: [
			{
				key: 'rawadd_module_bar_chart',
				label: 'Bar Chart',
				description: 'Animated bar chart from custom data.',
				icon: BarChart2,
			},
			{
				key: 'rawadd_module_line_chart',
				label: 'Line Chart',
				description: 'Line chart for trends and data series.',
				icon: ChartLine,
				pro: true,
			},
			{
				key: 'rawadd_module_pie_doughnut_chart',
				label: 'Pie / Doughnut Chart',
				description: 'Pie and doughnut chart visualizations.',
				icon: ChartPie,
			},
			{
				key: 'rawadd_module_polar_area_chart',
				label: 'Polar Area Chart',
				description: 'Polar area chart for categorical data.',
				icon: Activity,
				pro: true,
			},
			{
				key: 'rawadd_module_radar_chart',
				label: 'Radar Chart',
				description: 'Radar / spider chart for multi-axis data.',
				icon: ChartScatter,
				pro: true,
			},
		],
	},
	{
		label: 'Data & Utilities',
		description: 'Data tables, maps, document viewers, and utility widgets.',
		modules: [
			{
				key: 'rawadd_module_data_table',
				label: 'Data Table',
				description: 'Responsive data table from custom content.',
				icon: Table,
			},
			{
				key: 'rawadd_module_source_code',
				label: 'Source Code',
				description: 'Syntax-highlighted code block.',
				icon: Code2,
			},
			{
				key: 'rawadd_module_pdf_viewer',
				label: 'PDF Viewer',
				description: 'Embed and display PDF documents.',
				icon: FileText,
			},
			{
				key: 'rawadd_module_table_of_content',
				label: 'Table of Content',
				description: 'Auto-generated table of contents.',
				icon: BookOpen,
			},
			{
				key: 'rawadd_module_advanced_google_map',
				label: 'Advanced Google Map',
				description: 'Google Map with custom markers and styles.',
				icon: MapPin,
			},
			{
				key: 'rawadd_module_logo_grid',
				label: 'Logo Grid',
				description: 'Client and partner logo grid display.',
				icon: Grid2X2,
			},
			{
				key: 'rawadd_module_advanced_data_table',
				label: 'Advanced Data Table',
				description: 'Sortable, filterable advanced data table.',
				icon: Table2,
				pro: true,
			},
			{
				key: 'rawadd_module_business_hour',
				label: 'Business Hour',
				description: 'Display business opening hours.',
				icon: Clock,
				pro: true,
			},
			{
				key: 'rawadd_module_horizontal_timeline',
				label: 'Horizontal Timeline',
				description: 'Horizontal scrolling timeline events.',
				icon: Flag,
				pro: true,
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
				description: 'Text reveal animations with split text on scroll.',
				icon: Heading,
				pro: true,
			},
			{
				key: 'rawadd_module_scroll_reveal',
				label: 'Scroll Reveal',
				description: 'Reveal content with scroll-triggered animations.',
				icon: Eye,
				pro: true,
			},
			{
				key: 'rawadd_module_parallax_image',
				label: 'Parallax Image',
				description: 'Multi-layer parallax scrolling images.',
				icon: Image,
				pro: true,
			},
			{
				key: 'rawadd_module_image_reveal',
				label: 'Image Reveal',
				description: 'Curtain/mask image reveal animations.',
				icon: ImageOff,
				pro: true,
			},
			{
				key: 'rawadd_module_horizontal_scroll',
				label: 'Horizontal Scroll',
				description: 'Pinned horizontal scrolling section panels.',
				icon: PanelLeftOpen,
				pro: true,
			},
			{
				key: 'rawadd_module_animated_counter',
				label: 'Animated Counter',
				description: 'Number counting animation triggered on scroll.',
				icon: Hash,
				pro: true,
			},
			{
				key: 'rawadd_module_before_after',
				label: 'Before After',
				description: 'Image comparison slider with drag handle.',
				icon: Columns,
				pro: true,
			},
			{
				key: 'rawadd_module_svg_drawing',
				label: 'SVG Drawing',
				description: 'SVG stroke path drawing animation on scroll.',
				icon: PenTool,
				pro: true,
			},
		],
	},
];

// Flatten all modules for enable/disable all logic
const ALL_MODULES = MODULE_GROUPS.flatMap( ( group ) => group.modules );

const WidgetsSettings = () => {
	const { onChange, v, hasPro, settings, setSettings } = useSettings();
	const [ filter, setFilter ] = useState( 'all' );
	const [ search, setSearch ] = useState( '' );

	const availableModules = ALL_MODULES.filter( ( mod ) => ! mod.pro || hasPro );
	const enabledCount = availableModules.filter(
		( mod ) => v( mod.key, '1' ) === '1'
	).length;

	const setAll = ( enabled ) => {
		const updated = { ...settings };
		availableModules.forEach( ( mod ) => {
			updated[ mod.key ] = enabled ? '1' : '';
		} );
		setSettings( updated );
	};

	const filteredGroups = MODULE_GROUPS.map( ( group ) => ( {
		...group,
		modules: group.modules.filter(
			( mod ) => matchesFilter( mod, filter ) && matchesSearch( mod, search )
		),
	} ) ).filter( ( group ) => group.modules.length > 0 );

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
								{ enabledCount }
							</span>{ ' ' }
							of { availableModules.length } enabled
						</p>
					</div>
					<div className="inline-flex items-center gap-1 p-1 rounded-lg bg-ink-100">
						{ FILTER_OPTIONS.map( ( opt ) => (
							<button
								key={ opt.key }
								type="button"
								onClick={ () => setFilter( opt.key ) }
								className={ `px-3 py-1.5 text-xs font-semibold rounded-md transition-all border-none ${ filter === opt.key
									? 'bg-white text-title shadow-sm'
									: 'text-body hover:text-title'
								}` }
							>
								{ opt.label }
							</button>
						) ) }
					</div>
				</div>
				<div className="flex items-center justify-between gap-3 px-6 py-3 flex-wrap">
					<div className="relative flex-1 min-w-[200px]">
						<Search
							size={ 16 }
							className="absolute left-3 top-1/2 -translate-y-1/2 text-ink-400 pointer-events-none"
						/>
						<input
							type="text"
							value={ search }
							onChange={ ( e ) => setSearch( e.target.value ) }
							placeholder="Search widgets..."
							className="w-full !pl-9 pr-3 py-2 text-sm rounded-lg border border-border bg-white text-title placeholder:text-ink-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
						/>
					</div>
					<div className="inline-flex items-center gap-2">
						<button
							type="button"
							onClick={ () => setAll( true ) }
							className="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-md bg-primary text-white hover:bg-primary/90 transition-colors border-none"
						>
							<CheckCircle2 size={ 16 } />
							Enable All
						</button>
						<button
							type="button"
							onClick={ () => setAll( false ) }
							className="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-md bg-ink-100 text-title hover:bg-ink-200 transition-colors border-none"
						>
							<XCircle size={ 16 } />
							Disable All
						</button>
					</div>
				</div>
			</div>

			{/* Grouped Widgets */}
			{ filteredGroups.map( ( group ) => (
				<div
					key={ group.label }
					className="bg-white rounded-xl border border-border p-6"
				>
					<div className="section-heading">
						<h3 className="text-base font-semibold text-title mb-1">
							{ group.label }
						</h3>
						<p className="text-sm text-body mb-4">
							{ group.description }
						</p>
					</div>

					<div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 pt-4">
						{ group.modules.map( ( mod ) => {
							const Icon = mod.icon;
							const isPro = mod.pro && ! hasPro;
							const isEnabled = ! isPro && v( mod.key, '1' ) === '1';

							return (
								<div
									key={ mod.key }
									className={ `group flex items-center gap-4 px-5 py-4 rounded-2xl border transition-all ${ isPro
										? 'border-border bg-white opacity-60'
										: 'border-border bg-white hover:border-ink-300 hover:shadow-sm'
									}` }
								>
									<div className="flex-shrink-0 text-ink-400 group-hover:text-ink-600 transition-colors">
										<Icon size={ 36 } strokeWidth={ 1.4 } />
									</div>
									<div className="flex-1 min-w-0 flex items-center gap-1.5">
										<span className="text-sm font-semibold text-title leading-tight">
											{ mod.label }
										</span>
										{ mod.pro && (
											<span className="text-[10px] font-bold uppercase bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full leading-none">
												Pro
											</span>
										) }
										<Monitor size={ 13 } className="text-ink-300 flex-shrink-0 ml-0.5" />
									</div>
									<div className="flex-shrink-0">
										<Toggle
											id={ mod.key }
											checked={ isEnabled }
											disabled={ isPro }
											onChange={ ( checked ) =>
												onChange( mod.key, checked ? '1' : '' )
											}
										/>
									</div>
								</div>
							);
						} ) }
					</div>
				</div>
			) ) }

			{/* Gutenberg Blocks */}
			<div className="bg-white rounded-xl border border-border p-6">
				<div className="section-heading">
					<h3 className="text-base font-semibold text-title mb-1">
						Gutenberg Blocks
					</h3>
					<p className="text-sm text-body mb-4">
						Enable or disable Gutenberg block editor support.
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
							v( 'rawadd_gutenberg_blocks', '1' ) === '1'
						}
						onChange={ ( checked ) =>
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
