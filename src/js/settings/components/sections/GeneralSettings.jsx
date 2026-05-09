import SettingsField from '../ui/SettingsField';
import Toggle from '../ui/Toggle';
import ColorPicker from '../ui/ColorPicker';
import { useSettings } from '../../context/SettingsContext';

const GeneralSettings = () => {
	const { settings, onChange, hasPro, v } = useSettings();

	return (
		<div className="space-y-6">
			<div className="bg-white rounded-xl border border-border p-6">
				<div className="section-heading">
					<h3 className="text-base font-semibold text-title mb-1">
						General
					</h3>
					<p className="text-sm text-body mb-4">
						Configure the basic settings for your raw addons.
					</p>
				</div>

				<SettingsField
					label="Raw Addons Slug"
					htmlFor="slug"
					description="Custom post type slug. After changes, re-save permalinks (Dashboard > Settings > Permalinks > Save)."
				>
					<input
						type="text"
						id="slug"
						value={v('slug', 'raw-addons')}
						onChange={(e) => onChange('slug', e.target.value)}
						className="!w-full max-w-xs !px-3 !py-2 rounded-lg border border-border text-sm"
					/>
				</SettingsField>

				<SettingsField
					label="Enable Preloader"
					htmlFor="fmp_preloader"
					description="Show a loading animation while content is being fetched."
				>
					<Toggle
						id="fmp_preloader"
						checked={v('fmp_preloader', '1') === '1'}
						onChange={(checked) =>
							onChange('fmp_preloader', checked ? '1' : '')
						}
					/>
				</SettingsField>
			</div>

			<div className="bg-white rounded-xl border border-border p-6">
				<div className="section-heading">
					<h3 className="text-base font-semibold text-title mb-1">
						Appearance
					</h3>
					<p className="text-sm text-body mb-4">
						Customize the look and feel of your raw addons and settings dashboard.
					</p>
				</div>

				<SettingsField
					label="Primary Color"
					htmlFor="fm_primary_color"
					description="Main accent color for the dashboard (buttons, active states, links). This color is applied across the entire settings UI."
				>
					<ColorPicker
						id="fm_primary_color"
						value={v('fm_primary_color', '#16a34a')}
						onChange={(val) =>
							onChange('fm_primary_color', val)
						}
					/>
				</SettingsField>
			</div>
		</div>
	);
};

export default GeneralSettings;
