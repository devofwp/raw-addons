import { useState, useMemo } from '@wordpress/element';
import { Search, X, Lock, SearchX, Power, PowerOff } from 'lucide-react';
import { useSettings } from '../context/SettingsContext';
import Card from './ui/Card';
import Button from './ui/Button';
import Badge from './ui/Badge';
import SegmentedControl from './ui/SegmentedControl';

const UPGRADE_URL = 'https://www.devofwp.com/downloads/raw-addons-pro-wordpress/';

/**
 * Toggle screen shared by Widgets and Extensions.
 *
 * groups: [{ label, description, items: [{ key, label, description, icon, pro? }] }]
 * Items default to enabled when their key has never been saved.
 * initialPlan: the plan filter to start on ('all', 'free' or 'pro').
 */
const ModuleManager = ({
	groups: allGroups,
	noun = 'widget',
	nounPlural = 'widgets',
	initialPlan = 'all',
}) => {
	const { v, hasPro, proTeasers, settings, setSettings } = useSettings();

	// Without Pro, locked Pro items are listed only while Pro teasers are on.
	const showLocked = hasPro || proTeasers;
	const groups = useMemo(
		() =>
			showLocked
				? allGroups
				: allGroups
						.map((g) => ({ ...g, items: g.items.filter((i) => !i.pro) }))
						.filter((g) => g.items.length > 0),
		[allGroups, showLocked]
	);
	const [plan, setPlan] = useState(initialPlan);
	const [status, setStatus] = useState('any');
	const [query, setQuery] = useState('');

	const isLocked = (item) => item.pro && !hasPro;
	const isOn = (item) => !isLocked(item) && v(item.key, '1') === '1';

	const allItems = useMemo(() => groups.flatMap((g) => g.items), [groups]);
	const available = allItems.filter((item) => !isLocked(item));
	const enabledCount = available.filter(isOn).length;
	const percent = available.length
		? Math.round((enabledCount / available.length) * 100)
		: 0;

	const setMany = (items, enabled) => {
		const updated = { ...settings };
		items
			.filter((item) => !isLocked(item))
			.forEach((item) => {
				updated[item.key] = enabled ? '1' : '';
			});
		setSettings(updated);
	};

	const toggle = (item) => {
		if (isLocked(item)) return;
		setSettings({ ...settings, [item.key]: isOn(item) ? '' : '1' });
	};

	const q = query.trim().toLowerCase();
	const matches = (item) =>
		(plan === 'all' || (plan === 'pro' ? item.pro : !item.pro)) &&
		(status === 'any' || (status === 'on' ? isOn(item) : !isOn(item))) &&
		(!q ||
			item.label.toLowerCase().includes(q) ||
			(item.description || '').toLowerCase().includes(q));

	const visibleGroups = groups
		.map((g) => ({ ...g, items: g.items.filter(matches) }))
		.filter((g) => g.items.length > 0);

	const freeCount = allItems.filter((i) => !i.pro).length;
	const proCount = allItems.length - freeCount;

	return (
		<div className="ra-stack">
			{/* Summary */}
			<div className="ra-summary">
				<div className="ra-summary-main">
					<div className="ra-summary-figure">
						<span className="ra-summary-value">{enabledCount}</span>
						<span className="ra-summary-total">
							/ {available.length} {nounPlural} enabled
						</span>
					</div>
					<div
						className="ra-progress"
						role="progressbar"
						aria-valuenow={percent}
						aria-valuemin={0}
						aria-valuemax={100}
						aria-label={`${percent}% of ${nounPlural} enabled`}
					>
						<span style={{ width: `${percent}%` }} />
					</div>
					<div className="ra-summary-meta">
						<span>{freeCount} free</span>
						{proCount > 0 && (
							<>
								<span className="ra-dot" />
								<span>{proCount} pro</span>
							</>
						)}
						{!hasPro && proCount > 0 && (
							<>
								<span className="ra-dot" />
								<a
									href={UPGRADE_URL}
									target="_blank"
									rel="noopener noreferrer"
									className="ra-link"
								>
									Unlock {proCount} pro {nounPlural}
								</a>
							</>
						)}
					</div>
				</div>
				<div className="ra-summary-actions">
					<Button
						icon={Power}
						onClick={() => setMany(allItems, true)}
					>
						Enable all
					</Button>
					<Button
						icon={PowerOff}
						variant="ghost"
						onClick={() => setMany(allItems, false)}
					>
						Disable all
					</Button>
				</div>
			</div>

			{/* Toolbar */}
			<div className="ra-toolbar">
				<div className="ra-search-field">
					<Search size={16} className="ra-search-field-icon" />
					<input
						type="search"
						value={query}
						onChange={(e) => setQuery(e.target.value)}
						placeholder={`Search ${nounPlural}…`}
						aria-label={`Search ${nounPlural}`}
					/>
					{query && (
						<button
							type="button"
							className="ra-search-field-clear"
							onClick={() => setQuery('')}
							aria-label="Clear search"
						>
							<X size={14} />
						</button>
					)}
				</div>
				{proCount > 0 && (
					<SegmentedControl
						label="Plan"
						value={plan}
						onChange={setPlan}
						options={[
							{ key: 'all', label: 'All', count: allItems.length },
							{ key: 'free', label: 'Free', count: freeCount },
							{ key: 'pro', label: 'Pro', count: proCount },
						]}
					/>
				)}
				<SegmentedControl
					label="Status"
					value={status}
					onChange={setStatus}
					options={[
						{ key: 'any', label: 'Any' },
						{ key: 'on', label: 'On' },
						{ key: 'off', label: 'Off' },
					]}
				/>
			</div>

			{visibleGroups.length === 0 && (
				<div className="ra-empty">
					<span className="ra-empty-icon">
						<SearchX size={22} />
					</span>
					<p className="ra-empty-title">No {nounPlural} match</p>
					<p className="ra-empty-desc">
						Try another search term or clear the filters.
					</p>
					<Button
						size="sm"
						onClick={() => {
							setQuery('');
							setPlan('all');
							setStatus('any');
						}}
					>
						Reset filters
					</Button>
				</div>
			)}

			{visibleGroups.map((group) => {
				const full = groups.find((g) => g.label === group.label);
				const groupAvailable = full.items.filter((i) => !isLocked(i));
				const groupOn = groupAvailable.filter(isOn).length;

				return (
					<Card
						key={group.label}
						title={
							<span className="ra-group-title">
								{group.label}
								<Badge>
									{groupOn}/{groupAvailable.length}
								</Badge>
							</span>
						}
						description={group.description}
						actions={
							groupAvailable.length > 0 && (
								<>
									<Button
										size="sm"
										variant="ghost"
										onClick={() => setMany(full.items, true)}
										disabled={groupOn === groupAvailable.length}
									>
										Enable group
									</Button>
									<Button
										size="sm"
										variant="ghost"
										onClick={() => setMany(full.items, false)}
										disabled={groupOn === 0}
									>
										Disable group
									</Button>
								</>
							)
						}
					>
						<div className="ra-tiles">
							{group.items.map((item) => (
								<ModuleTile
									key={item.key}
									item={item}
									on={isOn(item)}
									locked={isLocked(item)}
									noun={noun}
									onToggle={() => toggle(item)}
								/>
							))}
						</div>
					</Card>
				);
			})}
		</div>
	);
};

const ModuleTile = ({ item, on, locked, noun, onToggle }) => {
	const Icon = item.icon;

	// The whole tile is a click target; the switch inside stays the
	// keyboard / screen-reader control, so clicks on it are left to it.
	const onTileClick = (e) => {
		if (locked || e.target.closest('.ra-switch, a')) return;
		onToggle();
	};

	return (
		<div
			className={`ra-tile ${on ? 'is-on' : ''} ${locked ? 'is-locked' : ''}`}
			onClick={onTileClick}
		>
			<span className="ra-tile-icon" aria-hidden="true">
				{Icon && <Icon size={18} strokeWidth={1.75} />}
			</span>
			<div className="ra-tile-body">
				<div className="ra-tile-title">
					<span className="ra-tile-name">{item.label}</span>
					{item.pro && <Badge tone="pro">Pro</Badge>}
				</div>
				{item.description && (
					<p className="ra-tile-desc">{item.description}</p>
				)}
			</div>
			{locked ? (
				<a
					href={UPGRADE_URL}
					target="_blank"
					rel="noopener noreferrer"
					className="ra-tile-lock"
					title={`Upgrade to Pro to use this ${noun}`}
				>
					<Lock size={13} />
				</a>
			) : (
				<label className="ra-switch">
					<input
						type="checkbox"
						role="switch"
						id={item.key}
						checked={on}
						onChange={onToggle}
						aria-label={`${item.label} ${noun}`}
					/>
					<span className="ra-switch-track" />
				</label>
			)}
		</div>
	);
};

export default ModuleManager;
