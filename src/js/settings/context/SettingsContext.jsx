import { createContext, useContext, useState, useCallback, useMemo } from '@wordpress/element';
import { toast } from 'react-toastify';
import { buildFormData } from '../utils';

const SettingsContext = createContext(null);

export const useSettings = () => {
	const ctx = useContext(SettingsContext);
	if (!ctx) {
		throw new Error('useSettings must be used within SettingsProvider');
	}
	return ctx;
};

export const SettingsProvider = ({ children }) => {
	const {
		settings: initialSettings,
		hasPro,
		proTeasers,
		ajaxUrl,
		nonceId,
		nonce,
		assetsUrl,
		userName,
		version,
	} = typeof rawaddonsAdminSettings !== 'undefined' ? rawaddonsAdminSettings : {};

	const [settings, setSettings] = useState(initialSettings || {});
	// Last saved snapshot; held in state so the unsaved-changes UI re-renders
	// as soon as a save lands.
	const [savedSettings, setSavedSettings] = useState(initialSettings || {});
	const [saving, setSaving] = useState(false);
	const [refreshing, setRefreshing] = useState(false);

	const handleChange = useCallback((key, value) => {
		setSettings((prev) => ({ ...prev, [key]: value }));
	}, []);

	// Resolves true when the settings were saved, false otherwise.
	const handleSave = async () => {
		setSaving(true);
		let ok = false;

		try {
			const formData = buildFormData(settings, nonceId, nonce);
			const response = await fetch(ajaxUrl, {
				method: 'POST',
				body: formData,
			});

			const result = await response.json();

			if (result.error) {
				toast.error(result.msg || 'Failed to save settings');
			} else {
				ok = true;
				toast.success(result.msg || 'Settings saved successfully');

				if (result.should_refresh === 'YES') {
					setRefreshing(true);
					setTimeout(() => window.location.reload(), 1500);
				} else {
					setSavedSettings({ ...settings });
				}
			}
		} catch {
			toast.error('An error occurred while saving');
		} finally {
			setSaving(false);
		}

		return ok;
	};

	// Any value that differs from the last saved snapshot. Defaults are not
	// known here, so a never-saved key toggled off and on again still counts.
	const isDirty = useMemo(() => {
		const keys = new Set([
			...Object.keys(settings),
			...Object.keys(savedSettings),
		]);
		for (const key of keys) {
			if (
				JSON.stringify(settings[key] ?? null) !==
				JSON.stringify(savedSettings[key] ?? null)
			) {
				return true;
			}
		}
		return false;
	}, [settings, savedSettings]);

	const discardChanges = useCallback(() => {
		setSettings({ ...savedSettings });
	}, [savedSettings]);

	const v = useCallback(
		(key, fallback = '') => settings[key] ?? fallback,
		[settings]
	);

	return (
		<SettingsContext.Provider
			value={{
				settings,
				setSettings,
				onChange: handleChange,
				handleSave,
				saving,
				refreshing,
				hasPro: hasPro || false,
				// Locked Pro items and the License page are listed without Pro only when true.
				proTeasers: !!proTeasers,
				isDirty,
				discardChanges,
				version: version || '',
				assetsUrl: assetsUrl || '',
				userName: userName || 'A',
				ajaxUrl,
				v,
			}}
		>
			{children}
		</SettingsContext.Provider>
	);
};
