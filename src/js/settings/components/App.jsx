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
	Lock,
	ExternalLink,
	Search,
	LifeBuoy,
	RefreshCw,
	PanelLeftClose,
	PanelLeftOpen,
	Sparkles,
	BookOpen,
	ShieldCheck,
	CornerDownLeft,
	Undo2,
} from 'lucide-react';
import { ToastContainer } from 'react-toastify';
import 'react-toastify/dist/ReactToastify.css';

import { useSettings } from '../context/SettingsContext';
import { NAV_ITEMS, NAV_GROUPS, PAGE_META, SEARCH_INDEX } from '../utils';

import GeneralSettings from './sections/GeneralSettings';
import WidgetsSettings, { WIDGET_GROUPS } from './sections/WidgetsSettings';
import ExtensionsSettings, { EXTENSION_GROUPS } from './sections/ExtensionsSettings';
import PluginSettings from './sections/PluginSettings';
import SetupWizard from './sections/SetupWizard';
import LicenseSettings from './sections/LicenseSettings';
import Button from './ui/Button';
import Badge from './ui/Badge';
import Logo from './ui/Logo';

const UPGRADE_URL = 'https://www.devofwp.com/downloads/raw-addons-pro-wordpress/';
const DOCS_URL = 'https://www.devofwp.com/docs/raw-addons/';
const SUPPORT_URL = 'https://www.devofwp.com/contact/';

const isMac =
	typeof navigator !== 'undefined' && /Mac|iPhone|iPad/.test(navigator.platform);

/** Converts `#rrggbb` to the `h, s%, l%` triple the CSS variables use. */
const hexToHsl = (hex) => {
	const r = parseInt(hex.slice(1, 3), 16) / 255;
	const g = parseInt(hex.slice(3, 5), 16) / 255;
	const b = parseInt(hex.slice(5, 7), 16) / 255;
	const max = Math.max(r, g, b);
	const min = Math.min(r, g, b);
	const delta = max - min;
	let h = 0;
	let s = 0;
	const l = (max + min) / 2;

	if (delta !== 0) {
		s = l > 0.5 ? delta / (2 - max - min) : delta / (max + min);
		if (max === r) h = ((g - b) / delta) % 6;
		else if (max === g) h = (b - r) / delta + 2;
		else h = (r - g) / delta + 4;
		h *= 60;
		if (h < 0) h += 360;
	}

	return [
		Math.round(h * 10) / 10,
		Math.round(s * 1000) / 10,
		Math.round(l * 1000) / 10,
	];
};

const App = () => {
	const navigate = useNavigate();
	const location = useLocation();
	const searchRef = useRef(null);
	const searchInputRef = useRef(null);

	const {
		settings,
		v,
		handleSave,
		saving,
		refreshing,
		hasPro,
		userName,
		version,
		isDirty,
		discardChanges,
	} = useSettings();

	const [sidebarCollapsed, setSidebarCollapsed] = useState(
		typeof window !== 'undefined' && window.innerWidth < 778
	);
	const [searchQuery, setSearchQuery] = useState('');
	const [searchOpen, setSearchOpen] = useState(false);
	const [searchHighlight, setSearchHighlight] = useState(-1);

	const currentPath = location.pathname.replace(/^\//, '');

	// Sync initial route.
	useEffect(() => {
		if (location.pathname === '/') {
			navigate('/general', { replace: true });
		}
	}, []); // eslint-disable-line react-hooks/exhaustive-deps

	// Scroll the content back to the top whenever the route changes.
	useEffect(() => {
		window.scrollTo({ top: 0 });
		document
			.querySelector('.settings-content-inner')
			?.scrollTo({ top: 0 });
	}, [location.pathname]);

	// Live-update CSS variables when the primary color changes.
	useEffect(() => {
		const hex = settings.rawadd_primary_color;
		const root = document.documentElement;
		const vars = ['--primary', '--primary-dark', '--primary-light', '--primary-soft', '--ring'];

		// No valid color (cleared, or discarded back to never-saved): drop the
		// overrides so the stylesheet defaults apply again.
		if (!hex || !/^#[0-9a-fA-F]{6}$/.test(hex)) {
			vars.forEach((name) => root.style.removeProperty(name));
			return;
		}

		const [h, s, l] = hexToHsl(hex);
		root.style.setProperty('--primary', `${h}, ${s}%, ${l}%`);
		root.style.setProperty('--primary-dark', `${h}, ${s}%, ${Math.max(0, l - 6)}%`);
		root.style.setProperty('--primary-light', `${h}, ${s}%, ${Math.min(100, l + 10)}%`);
		root.style.setProperty('--primary-soft', `${h}, ${s}%, 96%`);
		root.style.setProperty('--ring', `${h}, ${s}%, ${l}%`);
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

	// "/" focuses search (⌘K belongs to WordPress's command palette), ⌘S saves.
	useEffect(() => {
		const handleKeyDown = (e) => {
			if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 's') {
				e.preventDefault();
				if (!saving) handleSave();
				return;
			}

			const typing = e.target.closest?.(
				'input, textarea, select, [contenteditable="true"]'
			);
			if (e.key === '/' && !typing && !e.metaKey && !e.ctrlKey && !e.altKey) {
				e.preventDefault();
				setSearchOpen(true);
				// Focus now so the next keystrokes land in the field; a
				// collapsed sidebar has no field yet, so expand it first.
				if (searchInputRef.current) {
					searchInputRef.current.focus();
				} else {
					setSidebarCollapsed(false);
					setTimeout(() => searchInputRef.current?.focus(), 0);
				}
			}
		};
		document.addEventListener('keydown', handleKeyDown);
		return () => document.removeEventListener('keydown', handleKeyDown);
	}, [saving, handleSave]);

	// Warn before leaving the page with unsaved changes.
	useEffect(() => {
		if (!isDirty) return;
		const onBeforeUnload = (e) => {
			e.preventDefault();
			e.returnValue = '';
		};
		window.addEventListener('beforeunload', onBeforeUnload);
		return () => window.removeEventListener('beforeunload', onBeforeUnload);
	}, [isDirty]);

	// Auto-collapse sidebar when viewport drops below 778px.
	useEffect(() => {
		const onResize = () => {
			if (window.innerWidth < 778) setSidebarCollapsed(true);
		};
		window.addEventListener('resize', onResize);
		return () => window.removeEventListener('resize', onResize);
	}, []);

	// Enabled / available counts shown next to the toggle pages.
	const navCounts = useMemo(() => {
		const count = (groups) => {
			const items = groups
				.flatMap((g) => g.items)
				.filter((item) => !item.pro || hasPro);
			const on = items.filter((item) => v(item.key, '1') === '1').length;
			return `${on}/${items.length}`;
		};
		return {
			widgets: count(WIDGET_GROUPS),
			extensions: count(EXTENSION_GROUPS),
		};
	}, [v, hasPro]);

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
		searchInputRef.current?.blur();
	};

	const handleSearchKeyDown = (e) => {
		if (e.key === 'Escape') {
			setSearchOpen(false);
			setSearchHighlight(-1);
			e.currentTarget.blur();
			return;
		}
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
		} else if (e.key === 'Enter') {
			e.preventDefault();
			handleSearchSelect(
				searchResults[Math.max(0, searchHighlight)].tab
			);
		}
	};

	const currentNav = NAV_ITEMS.find((item) => item.key === currentPath);
	const pageMeta = PAGE_META[currentPath] || { title: 'Settings', description: '' };

	return (
		<div
			className={`rawadd-settings ${
				sidebarCollapsed ? 'is-sidebar-collapsed' : ''
			}`}
		>
			{/* ==================== SIDEBAR ==================== */}
			<aside className="ra-sidebar" aria-label="Raw Addons settings">
				<div className="ra-brand">
					<Logo size={sidebarCollapsed ? 34 : 36} />
					{!sidebarCollapsed && (
						<div className="ra-brand-text">
							<span className="ra-brand-name">Raw Addons</span>
							<span className="ra-brand-meta">
								<Badge tone={hasPro ? 'pro' : 'neutral'}>
									{hasPro ? 'Pro' : 'Free'}
								</Badge>
								{version && <span>v{version}</span>}
							</span>
						</div>
					)}
					<button
						type="button"
						onClick={() => setSidebarCollapsed(!sidebarCollapsed)}
						className="ra-icon-btn ra-collapse-btn"
						aria-label={sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'}
						title={sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'}
					>
						{sidebarCollapsed ? (
							<PanelLeftOpen size={16} />
						) : (
							<PanelLeftClose size={16} />
						)}
					</button>
				</div>

				{!sidebarCollapsed && (
					<div className="ra-sidebar-search" ref={searchRef}>
						<div className="ra-search-field ra-search-field--sidebar">
							<Search size={15} className="ra-search-field-icon" />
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
								placeholder="Search settings"
								aria-label="Search settings"
							/>
							<kbd className="ra-kbd">/</kbd>
						</div>

						{searchOpen && searchQuery.trim() && (
							<div className="ra-popover ra-search-results" role="listbox">
								{searchResults.length === 0 ? (
									<div className="ra-search-empty">
										No settings match “{searchQuery}”
									</div>
								) : (
									searchResults.map((item, idx) => (
										<button
											key={`${item.tab}-${idx}`}
											type="button"
											role="option"
											aria-selected={idx === searchHighlight}
											onMouseEnter={() => setSearchHighlight(idx)}
											onClick={() => handleSearchSelect(item.tab)}
											className={`ra-search-result ${
												idx === searchHighlight ? 'is-active' : ''
											}`}
										>
											<span className="truncate">{item.label}</span>
											<span className="ra-search-result-tab">
												{item.tabLabel}
												{idx === searchHighlight && (
													<CornerDownLeft size={12} />
												)}
											</span>
										</button>
									))
								)}
							</div>
						)}
					</div>
				)}

				<nav className="ra-nav">
					{NAV_GROUPS.map((group) => {
						const groupItems = NAV_ITEMS.filter((item) => item.group === group);
						if (groupItems.length === 0) return null;

						return (
							<div key={group} className="ra-nav-group">
								{!sidebarCollapsed && (
									<div className="ra-nav-group-label">{group}</div>
								)}
								{groupItems.map((tab) => {
									const Icon = tab.icon;
									const isActive = currentPath === tab.key;
									const count = navCounts[tab.key];

									return (
										<button
											key={tab.key}
											type="button"
											onClick={() => navigate(`/${tab.key}`)}
											title={sidebarCollapsed ? tab.label : undefined}
											aria-current={isActive ? 'page' : undefined}
											className={`ra-nav-item ${isActive ? 'is-active' : ''}`}
										>
											<Icon size={17} strokeWidth={1.85} className="ra-nav-icon" />
											{!sidebarCollapsed && (
												<>
													<span className="ra-nav-label">{tab.label}</span>
													{count && <span className="ra-nav-count">{count}</span>}
													{tab.pro && !hasPro && (
														<Lock size={12} className="ra-nav-lock" />
													)}
												</>
											)}
										</button>
									);
								})}
							</div>
						);
					})}
				</nav>

				{!sidebarCollapsed && (
					<div className="ra-sidebar-footer">
						{hasPro ? (
							<div className="ra-plan-card">
								<span className="ra-plan-icon ra-plan-icon--success">
									<ShieldCheck size={16} />
								</span>
								<div className="ra-plan-text">
									<span className="ra-plan-title">Pro license active</span>
									<span className="ra-plan-desc">All features unlocked</span>
								</div>
							</div>
						) : (
							<a
								href={UPGRADE_URL}
								target="_blank"
								rel="noopener noreferrer"
								className="ra-plan-card ra-plan-card--upgrade"
							>
								<span className="ra-plan-icon">
									<Sparkles size={16} />
								</span>
								<div className="ra-plan-text">
									<span className="ra-plan-title">Upgrade to Pro</span>
									<span className="ra-plan-desc">Unlock every widget</span>
								</div>
								<ExternalLink size={13} className="ra-plan-arrow" />
							</a>
						)}
					</div>
				)}
			</aside>

			{/* ==================== MAIN AREA ==================== */}
			<div className="rawadd-main-area">
				<header className="ra-topbar">
					<nav className="ra-breadcrumb" aria-label="Breadcrumb">
						<span>Raw Addons</span>
						<span className="ra-breadcrumb-sep">/</span>
						<span className="ra-breadcrumb-current">
							{currentNav?.label || pageMeta.title}
						</span>
					</nav>

					<div className="ra-topbar-actions">
						{isDirty && (
							<span className="ra-unsaved-pill">
								<span className="ra-unsaved-dot" />
								Unsaved changes
							</span>
						)}
						<a
							href={DOCS_URL}
							target="_blank"
							rel="noopener noreferrer"
							className="ra-icon-btn ra-hide-sm"
							title="Documentation"
							aria-label="Documentation"
						>
							<BookOpen size={16} />
						</a>
						<a
							href={SUPPORT_URL}
							target="_blank"
							rel="noopener noreferrer"
							className="ra-icon-btn ra-hide-sm"
							title="Support"
							aria-label="Support"
						>
							<LifeBuoy size={16} />
						</a>
						<span className="ra-topbar-divider ra-hide-sm" />
						<Button
							variant="primary"
							icon={Save}
							loading={saving}
							onClick={handleSave}
							title={`Save changes (${isMac ? '⌘' : 'Ctrl'}+S)`}
						>
							{saving ? 'Saving…' : 'Save changes'}
						</Button>
						<span className="ra-avatar" title={userName}>
							{(userName || 'A').charAt(0).toUpperCase()}
						</span>
					</div>
				</header>

				<div className="settings-content-inner">
					<div className="ra-page">
						<div className="ra-page-header">
							<h1 className="ra-page-title">{pageMeta.title}</h1>
							{pageMeta.description && (
								<p className="ra-page-desc">{pageMeta.description}</p>
							)}
						</div>

						<main className="ra-page-body">
							<Routes>
								<Route path="/general" element={<GeneralSettings />} />
								<Route path="/widgets" element={<WidgetsSettings />} />
								<Route path="/extensions" element={<ExtensionsSettings />} />
								<Route path="/plugin-settings" element={<PluginSettings />} />
								<Route path="/setup-wizard" element={<SetupWizard />} />
								<Route path="/license" element={<LicenseSettings />} />
								<Route path="*" element={<Navigate to="/general" replace />} />
							</Routes>
						</main>
					</div>

					{isDirty && (
						<div className="ra-savebar" role="status">
							<span className="ra-savebar-text">
								<span className="ra-unsaved-dot" />
								You have unsaved changes
							</span>
							<div className="ra-savebar-actions">
								<Button
									variant="ghost"
									icon={Undo2}
									onClick={discardChanges}
									disabled={saving}
								>
									Discard
								</Button>
								<Button
									variant="primary"
									icon={Save}
									loading={saving}
									onClick={handleSave}
								>
									{saving ? 'Saving…' : 'Save changes'}
								</Button>
							</div>
						</div>
					)}
				</div>
			</div>

			<ToastContainer
				position="bottom-right"
				autoClose={3000}
				hideProgressBar
				newestOnTop
				closeOnClick
				pauseOnHover
				className="ra-toasts"
			/>

			{refreshing && (
				<div className="ra-overlay">
					<div className="ra-overlay-card">
						<RefreshCw size={28} className="animate-spin ra-overlay-icon" />
						<p>Reloading to apply your changes…</p>
					</div>
				</div>
			)}
		</div>
	);
};

export default App;
