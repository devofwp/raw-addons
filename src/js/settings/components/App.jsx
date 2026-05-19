import { useState, useEffect, useRef, useMemo } from '@wordpress/element';
import {
	useNavigate,
	useLocation,
	Routes,
	Route,
	Navigate,
} from 'react-router-dom';
import {
	Save,
	Loader2,
	Lock,
	ExternalLink,
	CheckCircle2,
	Search,
	LifeBuoy,
	RefreshCw,
	ChevronRight,
	PanelLeftClose,
	PanelLeftOpen,
	Sparkles,
	HelpCircle,
	Home,
} from 'lucide-react';
import { ToastContainer } from 'react-toastify';
import 'react-toastify/dist/ReactToastify.css';

import { useSettings } from '../context/SettingsContext';
import {
	NAV_ITEMS,
	NAV_GROUPS,
	PAGE_META,
	SEARCH_INDEX,
	PRO_FEATURES,
} from '../utils';

import GeneralSettings from './sections/GeneralSettings';
import ModuleSettings from './sections/ModuleSettings';
import FeatureSettings from './sections/FeatureSettings';
import PluginSettings from './sections/PluginSettings';
import SetupWizard from './sections/SetupWizard';
import LicenseSettings from './sections/LicenseSettings';

const App = () => {
	const navigate = useNavigate();
	const location = useLocation();
	const searchRef = useRef(null);
	const searchInputRef = useRef(null);

	const { settings, onChange, handleSave, saving, refreshing, hasPro, assetsUrl, userName } =
		useSettings();

	const [sidebarCollapsed, setSidebarCollapsed] = useState(
		typeof window !== 'undefined' && window.innerWidth < 778
	);
	const [searchQuery, setSearchQuery] = useState('');
	const [searchOpen, setSearchOpen] = useState(false);
	const [searchHighlight, setSearchHighlight] = useState(-1);

	// Sync initial route.
	useEffect(() => {
		if (location.pathname === '/') {
			navigate('/general', { replace: true });
		}
	}, []); // eslint-disable-line react-hooks/exhaustive-deps

	// Scroll to top whenever the route changes.
	useEffect(() => {
		window.scrollTo({ top: 0 });
	}, [location.pathname]);

	// Live-update CSS variables when primary color changes.
	useEffect(() => {
		const hex = settings.rawadd_primary_color;
		if (!hex || !/^#[0-9a-fA-F]{6}$/.test(hex)) return;

		const r = parseInt(hex.slice(1, 3), 16) / 255;
		const g = parseInt(hex.slice(3, 5), 16) / 255;
		const b = parseInt(hex.slice(5, 7), 16) / 255;
		const max = Math.max(r, g, b),
			min = Math.min(r, g, b);
		const delta = max - min;
		let h = 0,
			s = 0;
		const l = (max + min) / 2;

		if (delta !== 0) {
			s = l > 0.5 ? delta / (2 - max - min) : delta / (max + min);
			if (max === r) h = ((g - b) / delta) % 6;
			else if (max === g) h = (b - r) / delta + 2;
			else h = (r - g) / delta + 4;
			h *= 60;
			if (h < 0) h += 360;
		}

		const hR = Math.round(h * 10) / 10;
		const sR = Math.round(s * 1000) / 10;
		const lR = Math.round(l * 1000) / 10;
		const root = document.documentElement;
		root.style.setProperty('--primary', `${hR}, ${sR}%, ${lR}%`);
		root.style.setProperty(
			'--primary-dark',
			`${hR}, ${sR}%, ${Math.max(0, lR - 5)}%`
		);
		root.style.setProperty(
			'--primary-light',
			`${hR}, ${sR}%, ${Math.min(100, lR + 10)}%`
		);
		root.style.setProperty('--primary-soft', `${hR}, ${sR}%, 97%`);
		root.style.setProperty('--ring', `${hR}, ${sR}%, ${lR}%`);
	}, [settings.rawadd_primary_color]);

	// Close search on outside click.
	useEffect(() => {
		const handleClick = (e) => {
			if (searchRef.current && !searchRef.current.contains(e.target)) {
				setSearchOpen(false);
			}
		};
		document.addEventListener('mousedown', handleClick);
		return () => document.removeEventListener('mousedown', handleClick);
	}, []);

	// Cmd+K keyboard shortcut to focus search.
	useEffect(() => {
		const handleKeyDown = (e) => {
			if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
				e.preventDefault();
				if (searchInputRef.current) {
					searchInputRef.current.focus();
					setSearchOpen(true);
				}
			}
		};
		document.addEventListener('keydown', handleKeyDown);
		return () => document.removeEventListener('keydown', handleKeyDown);
	}, []);

	// Auto-collapse sidebar when viewport drops below 778px.
	useEffect(() => {
		const onResize = () => {
			if (window.innerWidth < 778) setSidebarCollapsed(true);
		};
		window.addEventListener('resize', onResize);
		return () => window.removeEventListener('resize', onResize);
	}, []);

	const searchResults = searchQuery.trim()
		? SEARCH_INDEX.filter((item) =>
				item.label.toLowerCase().includes(searchQuery.toLowerCase())
		  ).slice(0, 10)
		: [];

	const handleSearchSelect = (tab) => {
		navigate(`/${tab}`);
		setSearchQuery('');
		setSearchOpen(false);
		setSearchHighlight(-1);
	};

	const handleSearchKeyDown = (e) => {
		if (!searchOpen || searchResults.length === 0) return;

		if (e.key === 'ArrowDown') {
			e.preventDefault();
			setSearchHighlight((prev) =>
				prev < searchResults.length - 1 ? prev + 1 : 0
			);
		} else if (e.key === 'ArrowUp') {
			e.preventDefault();
			setSearchHighlight((prev) =>
				prev > 0 ? prev - 1 : searchResults.length - 1
			);
		} else if (e.key === 'Enter' && searchHighlight >= 0) {
			e.preventDefault();
			handleSearchSelect(searchResults[searchHighlight].tab);
		} else if (e.key === 'Escape') {
			setSearchOpen(false);
			setSearchHighlight(-1);
		}
	};

	// Derive breadcrumb from current route.
	const breadcrumbs = useMemo(() => {
		const currentPath = location.pathname.replace(/^\//, '');
		const segments = [{ label: 'Raw Addons' }, { label: 'Settings' }];

		for (const item of NAV_ITEMS) {
			if (item.key === currentPath) {
				segments.push({ label: item.label, active: true });
				return segments;
			}
		}

		const meta = PAGE_META[currentPath];
		if (meta) {
			segments.push({ label: meta.title, active: true });
		}
		return segments;
	}, [location.pathname]);

	// Derive page title and description.
	const currentPageMeta = useMemo(() => {
		const currentPath = location.pathname.replace(/^\//, '');
		return PAGE_META[currentPath] || { title: 'Settings', description: '' };
	}, [location.pathname]);

	const SaveButton = () => (
		<button
			onClick={handleSave}
			disabled={saving}
			className="rawadd-save-btn inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-white text-[14px] font-bold hover:bg-primary-dark transition-all disabled:opacity-50 border-none cursor-pointer flex-shrink-0"
			style={{
				boxShadow:
					'0 1px 0 rgba(255,255,255,.15) inset, 0 4px 12px -2px hsla(var(--primary), 0.35)',
			}}
		>
			{saving ? (
				<Loader2 size={15} className="animate-spin" />
			) : (
				<Save size={15} />
			)}
			{saving ? 'Saving...' : 'Save Changes'}
		</button>
	);

	return (
		<div className="rawadd-settings min-h-screen bg-background">
			{/* ==================== SIDEBAR ==================== */}
			<aside
				className={`rawadd-sidebar ${sidebarCollapsed ? 'rawadd-sidebar--collapsed' : ''}`}
			>
				{/* Brand Header */}
				{!sidebarCollapsed ? (
					<div className="rawadd-brand">
						<div
							className="rawadd-brand-logo"
							aria-hidden="true"
						>
							<div className="w-[40px] h-[40px] rounded-[10px] bg-primary flex items-center justify-center text-white font-bold text-lg">
								F
							</div>
						</div>
						<div className="min-w-0 flex-1">
							<div className="text-[15px] font-bold text-ink-900 leading-tight tracking-tight">
								Raw Addons
							</div>
							<div className="text-[12px] text-ink-400 font-medium mt-0.5">
								Settings
							</div>
						</div>
						<button
							type="button"
							onClick={() => setSidebarCollapsed(true)}
							className="w-8 h-8 rounded-lg border border-ink-200 bg-white grid place-items-center cursor-pointer text-ink-500 hover:bg-ink-50 hover:text-ink-800 hover:border-ink-300 transition-all flex-shrink-0"
							style={{
								transitionTimingFunction: 'var(--ease)',
							}}
							aria-label="Collapse sidebar"
							title="Collapse sidebar"
						>
							<PanelLeftClose size={16} />
						</button>
					</div>
				) : (
					<div className="flex flex-col items-center gap-2 py-4 border-b border-border flex-shrink-0">
						<div className="w-9 h-9 rounded-[8px] bg-primary flex items-center justify-center text-white font-bold text-base">
							F
						</div>
						<button
							type="button"
							onClick={() => setSidebarCollapsed(false)}
							className="w-8 h-8 rounded-lg text-ink-700 hover:bg-ink-50 hover:text-ink-900 bg-transparent border-none cursor-pointer grid place-items-center transition-colors"
							aria-label="Expand sidebar"
							title="Expand sidebar"
						>
							<PanelLeftOpen size={16} />
						</button>
					</div>
				)}

				{/* Sidebar Search */}
				{!sidebarCollapsed && (
					<div className="rawadd-search" ref={searchRef}>
						<div className="relative">
							<Search
								size={15}
								className="absolute left-3 top-1/2 -translate-y-1/2 text-ink-400 pointer-events-none"
							/>
							<input
								ref={searchInputRef}
								type="text"
								value={searchQuery}
								onChange={(e) => {
									setSearchQuery(e.target.value);
									setSearchOpen(true);
									setSearchHighlight(-1);
								}}
								onFocus={() => setSearchOpen(true)}
								onKeyDown={handleSearchKeyDown}
								placeholder="Search settings..."
								className="rawadd-search-input !pl-[36px] !min-h-[36px] !rounded-[10px]"
							/>
							<span className="rawadd-search-kbd">
								&#8984;K
							</span>
						</div>

						{/* Search Dropdown */}
						{searchOpen && searchQuery.trim() && (
							<div className="absolute left-4 right-4 mt-1 bg-white rounded-lg border border-border shadow-lg z-50 overflow-hidden max-h-[360px] overflow-y-auto">
								{searchResults.length === 0 ? (
									<div className="px-4 py-3 text-[14px] text-ink-400">
										No settings found
									</div>
								) : (
									searchResults.map((item, idx) => (
										<button
											key={`${item.tab}-${idx}`}
											onClick={() =>
												handleSearchSelect(
													item.tab
												)
											}
											className={`w-full flex items-center justify-between px-4 py-2.5 text-left text-[14px] transition-colors border-none cursor-pointer ${
												idx === searchHighlight
													? 'bg-primary-soft text-primary'
													: 'text-ink-700 hover:bg-ink-50 bg-transparent'
											}`}
										>
											<span className="truncate">
												{item.label}
											</span>
											<span className="text-[11px] text-ink-400 ml-3 flex-shrink-0">
												{item.tabLabel}
											</span>
										</button>
									))
								)}
							</div>
						)}
					</div>
				)}

				{/* Grouped Navigation */}
				<nav
					className={`flex-1 overflow-y-auto py-2 ${sidebarCollapsed ? 'px-2' : 'px-2.5'}`}
				>
					{NAV_GROUPS.map((group) => {
						const groupItems = NAV_ITEMS.filter(
							(item) => item.group === group
						);
						if (groupItems.length === 0) return null;

						return (
							<div key={group} className="rawadd-nav-group">
								{!sidebarCollapsed && (
									<div className="rawadd-nav-group-label">
										{group}
									</div>
								)}

								{groupItems.map((tab) => {
									const Icon = tab.icon;
									const currentPath =
										location.pathname.replace(
											/^\//,
											''
										);
									const isActive =
										currentPath === tab.key;

									return (
										<div key={tab.key}>
											<button
												onClick={() =>
													navigate(
														`/${tab.key}`
													)
												}
												title={
													sidebarCollapsed
														? tab.label
														: undefined
												}
												className={`rawadd-nav-item w-full flex items-center font-medium h-[38px] text-left text-[14px] border-none rounded-lg mb-0.5 transition-all ${
													sidebarCollapsed
														? 'justify-center px-0'
														: 'gap-[11px] px-3'
												} cursor-pointer ${
													isActive
														? 'rawadd-nav-active bg-primary-soft text-primary'
														: 'text-ink-700 hover:bg-ink-50 hover:text-ink-900 bg-transparent'
												}`}
												style={{
													transitionTimingFunction:
														'var(--ease)',
												}}
											>
												<Icon
													size={18}
													className="flex-shrink-0"
													style={{
														opacity: isActive
															? 1
															: 0.85,
													}}
												/>
												{!sidebarCollapsed && (
													<>
														<span className="flex-1 truncate">
															{tab.label}
														</span>
														{tab.pro &&
															!hasPro && (
																<Lock
																	size={
																		12
																	}
																	className="text-amber-600 flex-shrink-0"
																/>
															)}
													</>
												)}
											</button>
										</div>
									);
								})}
							</div>
						);
					})}
				</nav>

				{/* Sidebar Footer -- Upgrade CTA */}
				{!sidebarCollapsed && !hasPro && (
					<div
						className="px-3.5 py-3 border-t border-border flex-shrink-0"
						style={{
							background:
								'linear-gradient(180deg, white, hsl(var(--muted)))',
						}}
					>
						<a
							href="https://www.devofwp.com/downloads/raw-addons-pro-wordpress/"
							target="_blank"
							rel="noopener noreferrer"
							className="rawadd-license-card no-underline"
						>
							<div className="rawadd-license-icon">
								<Sparkles size={16} />
							</div>
							<div className="flex-1 min-w-0 relative z-[1]">
								<div className="text-[12.5px] font-bold text-ink-900">
									Upgrade to Pro
								</div>
								<div className="text-[11px] text-ink-500 font-medium mt-0.5">
									Unlock all features
								</div>
							</div>
							<ExternalLink
								size={13}
								className="text-ink-400 relative z-[1] flex-shrink-0"
							/>
						</a>
					</div>
				)}
			</aside>

			{/* ==================== MAIN AREA ==================== */}
			<div className="rawadd-main-area">
				{/* Header / Topbar */}
				<header className="rawadd-header bg-white border-b border-border sticky z-50 !shadow-none">
					<div className="flex items-center justify-between px-8 h-[63px]">
						{/* Breadcrumb */}
						<div className="rawadd-breadcrumb">
							<Home size={14} />
							{breadcrumbs.map((crumb, idx) => (
								<span
									key={idx}
									className="flex items-center gap-2"
								>
									<ChevronRight
										size={12}
										className="text-ink-300"
									/>
									<span
										className={
											crumb.active ? 'here' : ''
										}
									>
										{crumb.label}
									</span>
								</span>
							))}
						</div>

						{/* Right Actions */}
						<div className="flex items-center gap-2.5 ml-4 flex-shrink-0 ml-auto">
							<a
								href="https://www.devofwp.com/docs/raw-addons/"
								target="_blank"
								rel="noopener noreferrer"
								className="rawadd-icon-btn no-underline hidden md:grid"
								title="Documentation"
							>
								<HelpCircle size={17} />
							</a>

							<a
								href="https://www.devofwp.com/contact/"
								target="_blank"
								rel="noopener noreferrer"
								className="rawadd-icon-btn no-underline hidden md:grid"
								title="Support"
							>
								<LifeBuoy size={17} />
							</a>

							<div className="rawadd-avatar">
								{userName.charAt(0).toUpperCase()}
							</div>
						</div>
					</div>
				</header>

				{/* Content Body */}
				<div className="px-8 py-8 settings-content-inner">
					{/* Page Header */}
					<div className="rawadd-page-header">
						<div>
							<h1 className="rawadd-page-title">
								{currentPageMeta.title}
							</h1>
							{currentPageMeta.description && (
								<p className="rawadd-page-desc">
									{currentPageMeta.description}
								</p>
							)}
						</div>
						<SaveButton />
					</div>

					{/* Main Content */}
					<div className="flex gap-8">
						<main className="flex-1 min-w-0">
							<Routes>
								<Route
									path="/general"
									element={<GeneralSettings />}
								/>
								<Route
									path="/widgets"
									element={<ModuleSettings />}
								/>
								<Route
									path="/features"
									element={<FeatureSettings />}
								/>
								<Route
									path="/plugin-settings"
									element={<PluginSettings />}
								/>
								<Route
									path="/setup-wizard"
									element={<SetupWizard />}
								/>
								<Route
									path="/license"
									element={<LicenseSettings />}
								/>
								<Route
									path="*"
									element={
										<Navigate
											to="/general"
											replace
										/>
									}
								/>
							</Routes>

							{/* Bottom save button */}
							<div className="mt-8 flex justify-end">
								<SaveButton />
							</div>
						</main>

						{/* Right Sidebar -- Pro Promo (only for free users) */}
						{!hasPro && (
							<aside className="w-[260px] hidden xl:flex flex-shrink-0">
								<div className="sticky top-[88px]">
									<div className="bg-white rounded-xl border border-border overflow-hidden">
										<div className="p-5">
											<h3 className="text-[15px] font-semibold text-title m-0 mb-3">
												Pro Features
											</h3>
											<ul className="space-y-2.5 m-0 p-0 list-none">
												{PRO_FEATURES.map(
													(feature) => (
														<li
															key={
																feature
															}
															className="flex items-center gap-2.5 text-[14px] text-gray-600 m-0"
														>
															<CheckCircle2
																size={
																	15
																}
																className="text-emerald-500 flex-shrink-0"
															/>
															{feature}
														</li>
													)
												)}
											</ul>
											<a
												href="https://www.devofwp.com/downloads/raw-addons-pro-wordpress/"
												target="_blank"
												rel="noopener noreferrer"
												className="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-white text-[14px] font-medium hover:bg-primary-light transition-all no-underline shadow-sm"
											>
												Get The Deal!
												<ExternalLink
													size={13}
												/>
											</a>
										</div>
									</div>
								</div>
							</aside>
						)}
					</div>
				</div>
			</div>

			<ToastContainer
				position="bottom-right"
				autoClose={3000}
				hideProgressBar={false}
				newestOnTop
				closeOnClick
				pauseOnHover
			/>

			{refreshing && (
				<div className="fixed inset-0 z-[9999] flex items-center justify-center bg-black/40">
					<div className="bg-white rounded-2xl shadow-xl px-10 py-8 flex flex-col items-center gap-4 max-w-sm text-center">
						<RefreshCw
							size={36}
							className="text-primary animate-spin"
						/>
						<p className="text-base font-medium text-title m-0">
							Refreshing page to enable all features
							properly...
						</p>
					</div>
				</div>
			)}
		</div>
	);
};

export default App;
