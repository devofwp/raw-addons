import { useSettings } from '../../context/SettingsContext';
import SettingsField from '../ui/SettingsField';
import Toggle from '../ui/Toggle';
import Card from '../ui/Card';
import { Link2, FileText, Code2 } from 'lucide-react';

const PluginSettings = () => {
	const { onChange, v } = useSettings();

	return (
		<div className="ra-stack">
			<Card
				title="Post Type Settings"
				description="Configure the raw addons custom post type behavior."
				icon={Link2}
			>

				<SettingsField
					label="Post Type Slug"
					htmlFor="rawadd_post_type_slug"
					description="The URL slug for raw addons items. After changes, re-save permalinks."
				>
					<input
						type="text"
						id="rawadd_post_type_slug"
						value={v('rawadd_post_type_slug', 'raw-addons')}
						onChange={(e) =>
							onChange(
								'rawadd_post_type_slug',
								e.target.value
							)
						}
						className="ra-input"
					/>
				</SettingsField>

				<SettingsField
					label="Category Slug"
					htmlFor="rawadd_category_slug"
					description="The URL slug for raw addons categories."
				>
					<input
						type="text"
						id="rawadd_category_slug"
						value={v('rawadd_category_slug', 'rawaddons-category')}
						onChange={(e) =>
							onChange(
								'rawadd_category_slug',
								e.target.value
							)
						}
						className="ra-input"
					/>
				</SettingsField>

				<SettingsField
					label="Excerpt Length"
					htmlFor="rawadd_excerpt_length"
					description="Number of words to show in raw addons item excerpts."
				>
					<input
						type="number"
						id="rawadd_excerpt_length"
						value={v('rawadd_excerpt_length', '20')}
						onChange={(e) =>
							onChange(
								'rawadd_excerpt_length',
								e.target.value
							)
						}
						className="ra-input ra-input--narrow"
						min="5"
						max="100"
					/>
				</SettingsField>
			</Card>

			<Card
				title="Detail Page"
				description="Configure what is shown on the single raw addons item page."
				icon={FileText}
			>

				<SettingsField
					label="Show Featured Image"
					htmlFor="rawadd_detail_featured_image"
					description="Display the featured image on the single raw addons item page."
				>
					<Toggle
						id="rawadd_detail_featured_image"
						checked={
							v('rawadd_detail_featured_image', '1') ===
							'1'
						}
						onChange={(checked) =>
							onChange(
								'rawadd_detail_featured_image',
								checked ? '1' : ''
							)
						}
					/>
				</SettingsField>

				<SettingsField
					label="Show Price"
					htmlFor="rawadd_detail_price"
					description="Display the price on the single raw addons item page."
				>
					<Toggle
						id="rawadd_detail_price"
						checked={
							v('rawadd_detail_price', '1') === '1'
						}
						onChange={(checked) =>
							onChange(
								'rawadd_detail_price',
								checked ? '1' : ''
							)
						}
					/>
				</SettingsField>

				<SettingsField
					label="Show Category"
					htmlFor="rawadd_detail_category"
					description="Display the category on the single raw addons item page."
				>
					<Toggle
						id="rawadd_detail_category"
						checked={
							v('rawadd_detail_category', '1') === '1'
						}
						onChange={(checked) =>
							onChange(
								'rawadd_detail_category',
								checked ? '1' : ''
							)
						}
					/>
				</SettingsField>

				<SettingsField
					label="Show Description"
					htmlFor="rawadd_detail_description"
					description="Display the full description on the single raw addons item page."
				>
					<Toggle
						id="rawadd_detail_description"
						checked={
							v('rawadd_detail_description', '1') === '1'
						}
						onChange={(checked) =>
							onChange(
								'rawadd_detail_description',
								checked ? '1' : ''
							)
						}
					/>
				</SettingsField>
			</Card>

			<Card
				title="Advanced"
				description="Advanced plugin configuration options."
				icon={Code2}
			>

				<SettingsField
					label="Custom CSS"
					htmlFor="rawadd_custom_css"
					description="Add custom CSS rules to override plugin styles."
					direction="vertical"
				>
					<textarea
						id="rawadd_custom_css"
						value={v('rawadd_custom_css', '')}
						onChange={(e) =>
							onChange('rawadd_custom_css', e.target.value)
						}
						rows={8}
						className="ra-input ra-input--code"
						placeholder=".raw-addons-item { /* your styles */ }"
					/>
				</SettingsField>
			</Card>
		</div>
	);
};

export default PluginSettings;
