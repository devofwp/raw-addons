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
					label="Enable Preloader"
					htmlFor="rawadd_preloader"
					description="Show a loading animation while content is being fetched."
				>
					<Toggle
						id="rawadd_preloader"
						checked={v('rawadd_preloader', '1') === '1'}
						onChange={(checked) =>
							onChange('rawadd_preloader', checked ? '1' : '')
						}
					/>
				</SettingsField>
			</div>

			<div className="bg-white rounded-xl border border-border p-6">
				<div className="section-heading">
					<h3 className="text-base font-semibold text-title mb-1">
						Performance
					</h3>
					<p className="text-sm text-body mb-4">
						Control how the enabled widgets' CSS and JS are delivered.
					</p>
				</div>

				<SettingsField
					label="Merge Widget Assets"
					htmlFor="rawadd_merge_assets"
					description="Combine the CSS and JS of every enabled widget into one file each instead of loading them separately. The merged files rebuild automatically whenever you enable or disable a widget or update the plugin. Turn this off to load one file per widget."
				>
					<Toggle
						id="rawadd_merge_assets"
						checked={v('rawadd_merge_assets', '1') === '1'}
						onChange={(checked) =>
							onChange('rawadd_merge_assets', checked ? '1' : '')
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
					htmlFor="rawadd_primary_color"
					description="Main accent color for the dashboard (buttons, active states, links). This color is applied across the entire settings UI."
				>
					<ColorPicker
						id="rawadd_primary_color"
						value={v('rawadd_primary_color', '#16a34a')}
						onChange={(val) =>
							onChange('rawadd_primary_color', val)
						}
					/>
				</SettingsField>
			</div>
		</div>
	);
};

export default GeneralSettings;
