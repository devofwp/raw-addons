import { useState } from '@wordpress/element';
import { useSettings } from '../../context/SettingsContext';
import Toggle from '../ui/Toggle';
import ColorPicker from '../ui/ColorPicker';
import {
	Check,
	ChevronRight,
	ChevronLeft,
	Sparkles,
	Settings,
	Palette,
	Rocket,
} from 'lucide-react';

const STEPS = [
	{
		key: 'welcome',
		label: 'Welcome',
		icon: Sparkles,
		description: 'Get started with Raw Addons',
	},
	{
		key: 'basics',
		label: 'Basic Settings',
		icon: Settings,
		description: 'Configure core settings',
	},
	{
		key: 'appearance',
		label: 'Appearance',
		icon: Palette,
		description: 'Customize the look',
	},
	{
		key: 'finish',
		label: 'All Done!',
		icon: Rocket,
		description: 'You are ready to go',
	},
];

const SetupWizard = () => {
	const { settings, onChange, handleSave, saving, v } = useSettings();
	const [currentStep, setCurrentStep] = useState(0);

	const goNext = () => {
		if (currentStep < STEPS.length - 1) {
			setCurrentStep((prev) => prev + 1);
		}
	};

	const goPrev = () => {
		if (currentStep > 0) {
			setCurrentStep((prev) => prev - 1);
		}
	};

	const handleFinish = () => {
		handleSave();
	};

	return (
		<div className="space-y-6">
			{/* Steps indicator */}
			<div className="bg-white rounded-xl border border-border p-6">
				<div className="flex items-center justify-between mb-8">
					{STEPS.map((step, idx) => {
						const Icon = step.icon;
						const isDone = idx < currentStep;
						const isCurrent = idx === currentStep;

						return (
							<div
								key={step.key}
								className="flex items-center flex-1"
							>
								<div className="flex flex-col items-center gap-2">
									<div
										className={`w-10 h-10 rounded-full flex items-center justify-center transition-all ${
											isDone
												? 'bg-primary text-white'
												: isCurrent
													? 'bg-primary text-white ring-4 ring-primary/20'
													: 'bg-ink-100 text-ink-400'
										}`}
									>
										{isDone ? (
											<Check
												size={18}
												strokeWidth={3}
											/>
										) : (
											<Icon size={18} />
										)}
									</div>
									<span
										className={`text-xs font-medium hidden sm:block ${
											isCurrent
												? 'text-primary'
												: isDone
													? 'text-title'
													: 'text-ink-400'
										}`}
									>
										{step.label}
									</span>
								</div>
								{idx < STEPS.length - 1 && (
									<div
										className={`flex-1 h-0.5 mx-3 rounded ${
											idx < currentStep
												? 'bg-primary'
												: 'bg-ink-200'
										}`}
									/>
								)}
							</div>
						);
					})}
				</div>
			</div>

			{/* Step content */}
			<div className="bg-white rounded-xl border border-border p-6">
				{currentStep === 0 && (
					<div className="text-center py-8 max-w-lg mx-auto">
						<div className="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center mx-auto mb-6">
							<Sparkles
								size={32}
								className="text-primary"
							/>
						</div>
						<h2 className="text-2xl font-bold text-title mb-3">
							Welcome to Raw Addons
						</h2>
						<p className="text-body text-sm leading-relaxed mb-6">
							This wizard will help you configure the
							essential settings for your raw addons plugin.
							It only takes a minute to get started.
						</p>
						<button
							onClick={goNext}
							className="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary text-white font-semibold text-sm border-none cursor-pointer hover:bg-primary-dark transition-all"
							style={{
								boxShadow:
									'0 4px 12px -2px hsla(var(--primary), 0.35)',
							}}
						>
							Let's Get Started
							<ChevronRight size={16} />
						</button>
					</div>
				)}

				{currentStep === 1 && (
					<div>
						<h3 className="text-lg font-semibold text-title mb-1">
							Basic Settings
						</h3>
						<p className="text-sm text-body mb-6">
							Configure the core settings for your raw addons.
						</p>

						<div className="space-y-0 divide-y divide-border">
							<div className="flex flex-col sm:flex-row sm:items-start gap-2 sm:gap-0 py-4">
								<div className="sm:w-[220px] flex-shrink-0">
									<label className="text-sm font-medium text-title block">
										Raw Addons Slug
									</label>
								</div>
								<div className="flex-1 min-w-0">
									<input
										type="text"
										value={v(
											'slug',
											'raw-addons'
										)}
										onChange={(e) =>
											onChange(
												'slug',
												e.target.value
											)
										}
										className="!w-full max-w-xs !px-3 !py-2 rounded-lg border border-border text-sm"
									/>
									<p className="text-xs text-body mt-1">
										URL slug for raw addons items.
									</p>
								</div>
							</div>

							<div className="flex flex-col sm:flex-row sm:items-start gap-2 sm:gap-0 py-4">
								<div className="sm:w-[220px] flex-shrink-0">
									<label className="text-sm font-medium text-title block">
										Enable Preloader
									</label>
								</div>
								<div className="flex-1 min-w-0">
									<Toggle
										id="wizard_preloader"
										checked={
											v(
												'rawadd_preloader',
												'1'
											) === '1'
										}
										onChange={(checked) =>
											onChange(
												'rawadd_preloader',
												checked ? '1' : ''
											)
										}
									/>
									<p className="text-xs text-body mt-1">
										Show loading animation.
									</p>
								</div>
							</div>

							<div className="flex flex-col sm:flex-row sm:items-start gap-2 sm:gap-0 py-4">
								<div className="sm:w-[220px] flex-shrink-0">
									<label className="text-sm font-medium text-title block">
										Excerpt Length
									</label>
								</div>
								<div className="flex-1 min-w-0">
									<input
										type="number"
										value={v(
											'rawadd_excerpt_length',
											'20'
										)}
										onChange={(e) =>
											onChange(
												'rawadd_excerpt_length',
												e.target.value
											)
										}
										className="!w-20 !px-3 !py-2 rounded-lg border border-border text-sm text-center"
										min="5"
										max="100"
									/>
									<p className="text-xs text-body mt-1">
										Number of words in excerpts.
									</p>
								</div>
							</div>
						</div>
					</div>
				)}

				{currentStep === 2 && (
					<div>
						<h3 className="text-lg font-semibold text-title mb-1">
							Appearance
						</h3>
						<p className="text-sm text-body mb-6">
							Customize the visual appearance of your raw addons.
						</p>

						<div className="space-y-0 divide-y divide-border">
							<div className="flex flex-col sm:flex-row sm:items-start gap-2 sm:gap-0 py-4">
								<div className="sm:w-[220px] flex-shrink-0">
									<label className="text-sm font-medium text-title block">
										Primary Color
									</label>
								</div>
								<div className="flex-1 min-w-0">
									<ColorPicker
										id="wizard_primary_color"
										value={v(
											'rawadd_primary_color',
											'#16a34a'
										)}
										onChange={(val) =>
											onChange(
												'rawadd_primary_color',
												val
											)
										}
									/>
									<p className="text-xs text-body mt-1">
										Main accent color for the dashboard
										and frontend elements.
									</p>
								</div>
							</div>

							<div className="flex flex-col sm:flex-row sm:items-start gap-2 sm:gap-0 py-4">
								<div className="sm:w-[220px] flex-shrink-0">
									<label className="text-sm font-medium text-title block">
										Show Featured Image
									</label>
								</div>
								<div className="flex-1 min-w-0">
									<Toggle
										id="wizard_featured_image"
										checked={
											v(
												'rawadd_detail_featured_image',
												'1'
											) === '1'
										}
										onChange={(checked) =>
											onChange(
												'rawadd_detail_featured_image',
												checked ? '1' : ''
											)
										}
									/>
									<p className="text-xs text-body mt-1">
										Display featured image on detail
										page.
									</p>
								</div>
							</div>
						</div>
					</div>
				)}

				{currentStep === 3 && (
					<div className="text-center py-8 max-w-lg mx-auto">
						<div className="w-16 h-16 rounded-2xl bg-emerald-50 flex items-center justify-center mx-auto mb-6">
							<Rocket
								size={32}
								className="text-emerald-600"
							/>
						</div>
						<h2 className="text-2xl font-bold text-title mb-3">
							You're All Set!
						</h2>
						<p className="text-body text-sm leading-relaxed mb-6">
							Your raw addons plugin is configured and ready
							to use. You can always come back to these
							settings to fine-tune your configuration.
						</p>
						<button
							onClick={handleFinish}
							disabled={saving}
							className="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary text-white font-semibold text-sm border-none cursor-pointer hover:bg-primary-dark transition-all disabled:opacity-50"
							style={{
								boxShadow:
									'0 4px 12px -2px hsla(var(--primary), 0.35)',
							}}
						>
							{saving ? (
								<>Saving...</>
							) : (
								<>
									<Check size={16} />
									Save & Finish
								</>
							)}
						</button>
					</div>
				)}

				{/* Navigation buttons */}
				{currentStep > 0 && currentStep < 3 && (
					<div className="flex items-center justify-between mt-8 pt-6 border-t border-border">
						<button
							onClick={goPrev}
							className="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-border text-sm font-medium text-ink-700 bg-white cursor-pointer hover:bg-ink-50 transition-all"
						>
							<ChevronLeft size={14} />
							Previous
						</button>
						<button
							onClick={goNext}
							className="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-white text-sm font-semibold border-none cursor-pointer hover:bg-primary-dark transition-all"
						>
							Next Step
							<ChevronRight size={14} />
						</button>
					</div>
				)}
			</div>
		</div>
	);
};

export default SetupWizard;
