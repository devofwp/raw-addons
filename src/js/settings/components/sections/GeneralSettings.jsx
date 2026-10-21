import { SlidersHorizontal, Gauge, Palette } from 'lucide-react';
import SettingsField from '../ui/SettingsField';
import Toggle from '../ui/Toggle';
import ColorPicker from '../ui/ColorPicker';
import SearchableSelect from '../ui/SearchableSelect';
import Card from '../ui/Card';
import { useSettings } from '../../context/SettingsContext';

const ASSET_MODES = [
	{ value: 'merged', label: 'Merged — enabled widgets in one file' },
	{ value: 'separate', label: 'Separate — one file per widget' },
	{ value: 'full', label: 'Full — all widgets in one file' },
];

const GeneralSettings = () => {
	const { onChange, v } = useSettings();

	return (
		<div className="ra-stack">
			<Card
				title="General"
				description="Basic behaviour of Raw Addons on your site."
				icon={SlidersHorizontal}
			>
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
			</Card>

			<Card
				title="Performance"
				description="How the widgets' CSS and JS are delivered."
				icon={Gauge}
			>
				<SettingsField
					label="Asset Loading"
					htmlFor="rawadd_asset_mode"
					description="How widget CSS and JS files load on your site. Switch to Full if a widget looks unstyled or stops working with Merged."
				>
					<SearchableSelect
						id="rawadd_asset_mode"
						searchable={false}
						options={ASSET_MODES}
						value={v(
							'rawadd_asset_mode',
							v('rawadd_merge_assets', '1') === '' ? 'separate' : 'merged'
						)}
						onChange={(val) => onChange('rawadd_asset_mode', val)}
					/>
				</SettingsField>
			</Card>

			<Card
				title="Appearance"
				description="Brand color for Raw Addons elements and this dashboard."
				icon={Palette}
			>
				<SettingsField
					label="Primary Color"
					htmlFor="rawadd_primary_color"
					description="Accent for buttons, active states and links — on your site and in this dashboard."
				>
					<ColorPicker
						id="rawadd_primary_color"
						value={v('rawadd_primary_color', '#16a34a')}
						onChange={(val) => onChange('rawadd_primary_color', val)}
					/>
				</SettingsField>
			</Card>
		</div>
	);
};

export default GeneralSettings;
