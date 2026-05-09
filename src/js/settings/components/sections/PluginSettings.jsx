import { useSettings } from '../../context/SettingsContext';
import SettingsField from '../ui/SettingsField';
import Toggle from '../ui/Toggle';

const PluginSettings = () => {
	const { onChange, v, hasPro } = useSettings();

	return (
		<div className="space-y-6">
			<div className="bg-white rounded-xl border border-border p-6">
				<div className="section-heading">
					<h3 className="text-base font-semibold text-title mb-1">
						Post Type Settings
					</h3>
					<p className="text-sm text-body mb-4">
						Configure the raw addons custom post type behavior.
					</p>
				</div>

				<SettingsField
					label="Post Type Slug"
					htmlFor="fmp_post_type_slug"
					description="The URL slug for raw addons items. After changes, re-save permalinks."
				>
					<input
						type="text"
						id="fmp_post_type_slug"
						value={v('fmp_post_type_slug', 'raw-addons')}
						onChange={(e) =>
							onChange(
								'fmp_post_type_slug',
								e.target.value
							)
						}
						className="!w-full max-w-xs !px-3 !py-2 rounded-lg border border-border text-sm"
					/>
				</SettingsField>

				<SettingsField
					label="Category Slug"
					htmlFor="fmp_category_slug"
					description="The URL slug for raw addons categories."
				>
					<input
						type="text"
						id="fmp_category_slug"
						value={v('fmp_category_slug', 'rawaddons-category')}
						onChange={(e) =>
							onChange(
								'fmp_category_slug',
								e.target.value
							)
						}
						className="!w-full max-w-xs !px-3 !py-2 rounded-lg border border-border text-sm"
					/>
				</SettingsField>

				<SettingsField
					label="Excerpt Length"
					htmlFor="fmp_excerpt_length"
					description="Number of words to show in raw addons item excerpts."
				>
					<input
						type="number"
						id="fmp_excerpt_length"
						value={v('fmp_excerpt_length', '20')}
						onChange={(e) =>
							onChange(
								'fmp_excerpt_length',
								e.target.value
							)
						}
						className="!w-20 !px-3 !py-2 rounded-lg border border-border text-sm text-center"
						min="5"
						max="100"
					/>
				</SettingsField>
			</div>

			<div className="bg-white rounded-xl border border-border p-6">
				<div className="section-heading">
					<h3 className="text-base font-semibold text-title mb-1">
						Detail Page
					</h3>
					<p className="text-sm text-body mb-4">
						Configure what is shown on the single raw addons item page.
					</p>
				</div>

				<SettingsField
					label="Show Featured Image"
					htmlFor="fmp_detail_featured_image"
					description="Display the featured image on the single raw addons item page."
				>
					<Toggle
						id="fmp_detail_featured_image"
						checked={
							v('fmp_detail_featured_image', '1') ===
							'1'
						}
						onChange={(checked) =>
							onChange(
								'fmp_detail_featured_image',
								checked ? '1' : ''
							)
						}
					/>
				</SettingsField>

				<SettingsField
					label="Show Price"
					htmlFor="fmp_detail_price"
					description="Display the price on the single raw addons item page."
				>
					<Toggle
						id="fmp_detail_price"
						checked={
							v('fmp_detail_price', '1') === '1'
						}
						onChange={(checked) =>
							onChange(
								'fmp_detail_price',
								checked ? '1' : ''
							)
						}
					/>
				</SettingsField>

				<SettingsField
					label="Show Category"
					htmlFor="fmp_detail_category"
					description="Display the category on the single raw addons item page."
				>
					<Toggle
						id="fmp_detail_category"
						checked={
							v('fmp_detail_category', '1') === '1'
						}
						onChange={(checked) =>
							onChange(
								'fmp_detail_category',
								checked ? '1' : ''
							)
						}
					/>
				</SettingsField>

				<SettingsField
					label="Show Description"
					htmlFor="fmp_detail_description"
					description="Display the full description on the single raw addons item page."
				>
					<Toggle
						id="fmp_detail_description"
						checked={
							v('fmp_detail_description', '1') === '1'
						}
						onChange={(checked) =>
							onChange(
								'fmp_detail_description',
								checked ? '1' : ''
							)
						}
					/>
				</SettingsField>
			</div>

			<div className="bg-white rounded-xl border border-border p-6">
				<div className="section-heading">
					<h3 className="text-base font-semibold text-title mb-1">
						Advanced
					</h3>
					<p className="text-sm text-body mb-4">
						Advanced plugin configuration options.
					</p>
				</div>

				<SettingsField
					label="Custom CSS"
					htmlFor="fmp_custom_css"
					description="Add custom CSS rules to override plugin styles."
					direction="vertical"
				>
					<textarea
						id="fmp_custom_css"
						value={v('fmp_custom_css', '')}
						onChange={(e) =>
							onChange('fmp_custom_css', e.target.value)
						}
						rows={8}
						className="!w-full !px-3 !py-2 rounded-lg border border-border text-sm font-mono"
						placeholder=".raw-addons-item { /* your styles */ }"
					/>
				</SettingsField>
			</div>
		</div>
	);
};

export default PluginSettings;
