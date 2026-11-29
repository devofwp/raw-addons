import { useState } from '@wordpress/element';
import { useSettings } from '../../context/SettingsContext';
import Toggle from '../ui/Toggle';
import ColorPicker from '../ui/ColorPicker';
import SettingsField from '../ui/SettingsField';
import Button from '../ui/Button';
import ModuleManager from '../ModuleManager';
import { WIDGET_GROUPS } from './WidgetsSettings';
import {
	Check,
	ChevronRight,
	ChevronLeft,
	Sparkles,
	Settings,
	Palette,
	Rocket,
	LayoutGrid,
} from 'lucide-react';

const STEPS = [
	{ key: 'welcome', label: 'Welcome', icon: Sparkles },
	{ key: 'basics', label: 'Basics', icon: Settings },
	{ key: 'widgets', label: 'Widgets', icon: LayoutGrid },
	{ key: 'appearance', label: 'Appearance', icon: Palette },
	{ key: 'finish', label: 'Finish', icon: Rocket },
];

/**
 * @param {Object}   props
 * @param {Function} [props.onDone] Called after a successful "Save & finish" (the
 *                                 full-screen first-run wizard leaves for the settings page).
 */
const SetupWizard = ({ onDone } = {}) => {
	const { onChange, handleSave, saving, v, hasPro } = useSettings();
	const [step, setStep] = useState(0);
	const last = STEPS.length - 1;
	const current = STEPS[step].key;

	return (
		<div className="ra-card ra-wizard">
			<ol className="ra-stepper">
				{STEPS.map((s, idx) => {
					const Icon = s.icon;
					const state =
						idx < step ? 'is-done' : idx === step ? 'is-current' : '';
					return (
						<li key={s.key} className={`ra-step ${state}`}>
							<span className="ra-step-dot">
								{idx < step ? (
									<Check size={14} strokeWidth={3} />
								) : (
									<Icon size={14} />
								)}
							</span>
							<span className="ra-step-label">
								<span className="ra-step-index">
									Step {idx + 1}
								</span>
								{s.label}
							</span>
						</li>
					);
				})}
			</ol>

			<div className="ra-wizard-body">
				{step === 0 && (
					<div className="ra-hero">
						<span className="ra-hero-icon">
							<Sparkles size={26} />
						</span>
						<h2 className="ra-hero-title">Welcome to Raw Addons</h2>
						<p className="ra-hero-desc">
							A few quick choices and your site is ready. It takes
							about a minute, and you can change everything later.
						</p>
						<Button
							variant="primary"
							size="lg"
							iconRight={ChevronRight}
							onClick={() => setStep(1)}
						>
							Get started
						</Button>
					</div>
				)}

				{current === 'basics' && (
					<>
						<div className="ra-wizard-heading">
							<h3>Basic settings</h3>
							<p>The core options most sites set first.</p>
						</div>
						<div className="ra-fields">
							<SettingsField
								label="Raw Addons Slug"
								htmlFor="wizard_slug"
								description="URL slug for raw addons items."
							>
								<input
									type="text"
									id="wizard_slug"
									className="ra-input"
									value={v('slug', 'raw-addons')}
									onChange={(e) => onChange('slug', e.target.value)}
								/>
							</SettingsField>
							<SettingsField
								label="Enable Preloader"
								htmlFor="wizard_preloader"
								description="Show a loading animation."
							>
								<Toggle
									id="wizard_preloader"
									checked={v('rawadd_preloader', '1') === '1'}
									onChange={(checked) =>
										onChange('rawadd_preloader', checked ? '1' : '')
									}
								/>
							</SettingsField>
							<SettingsField
								label="Excerpt Length"
								htmlFor="wizard_excerpt"
								description="Number of words in excerpts."
							>
								<input
									type="number"
									id="wizard_excerpt"
									className="ra-input ra-input--narrow"
									value={v('rawadd_excerpt_length', '20')}
									onChange={(e) =>
										onChange('rawadd_excerpt_length', e.target.value)
									}
									min="5"
									max="100"
								/>
							</SettingsField>
						</div>
					</>
				)}

				{current === 'widgets' && (
					<>
						<div className="ra-wizard-heading">
							<h3>Choose your widgets</h3>
							<p>
								Turn off the widgets you will not use: they stay out
								of the Elementor panel and load no CSS or JS. You can
								change this any time under Widgets.
							</p>
						</div>
						<ModuleManager
							groups={WIDGET_GROUPS}
							noun="widget"
							nounPlural="widgets"
							// First run without Pro: start on the widgets they can use.
							initialPlan={hasPro ? 'all' : 'free'}
						/>
					</>
				)}

				{current === 'appearance' && (
					<>
						<div className="ra-wizard-heading">
							<h3>Appearance</h3>
							<p>Match Raw Addons to your brand.</p>
						</div>
						<div className="ra-fields">
							<SettingsField
								label="Primary Color"
								htmlFor="wizard_primary_color"
								description="Accent for buttons and active states on your site and here."
							>
								<ColorPicker
									id="wizard_primary_color"
									value={v('rawadd_primary_color', '#16a34a')}
									onChange={(val) =>
										onChange('rawadd_primary_color', val)
									}
								/>
							</SettingsField>
							<SettingsField
								label="Show Featured Image"
								htmlFor="wizard_featured_image"
								description="Display the featured image on detail pages."
							>
								<Toggle
									id="wizard_featured_image"
									checked={
										v('rawadd_detail_featured_image', '1') === '1'
									}
									onChange={(checked) =>
										onChange(
											'rawadd_detail_featured_image',
											checked ? '1' : ''
										)
									}
								/>
							</SettingsField>
						</div>
					</>
				)}

				{step === last && (
					<div className="ra-hero">
						<span className="ra-hero-icon ra-hero-icon--success">
							<Rocket size={26} />
						</span>
						<h2 className="ra-hero-title">You're all set</h2>
						<p className="ra-hero-desc">
							Save to apply your choices. Everything stays
							editable from these settings.
						</p>
						<Button
							variant="primary"
							size="lg"
							icon={Check}
							loading={saving}
							onClick={async () => {
								const saved = await handleSave();
								if (saved && onDone) onDone();
							}}
						>
							{saving ? 'Saving…' : 'Save & finish'}
						</Button>
					</div>
				)}
			</div>

			{step > 0 && step < last && (
				<footer className="ra-wizard-footer">
					<Button icon={ChevronLeft} onClick={() => setStep(step - 1)}>
						Back
					</Button>
					<span className="ra-wizard-progress">
						{step} of {last - 1}
					</span>
					<Button
						variant="primary"
						iconRight={ChevronRight}
						onClick={() => setStep(step + 1)}
					>
						Continue
					</Button>
				</footer>
			)}
		</div>
	);
};

export default SetupWizard;
