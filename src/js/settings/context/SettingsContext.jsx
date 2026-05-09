import { createContext, useContext, useState, useCallback, useRef } from '@wordpress/element';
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
		ajaxUrl,
		nonceId,
		nonce,
		assetsUrl,
		userName,
	} = typeof rawaddonsAdminSettings !== 'undefined' ? rawaddonsAdminSettings : {};

	const [settings, setSettings] = useState(initialSettings || {});
	const savedSettingsRef = useRef(initialSettings || {});
	const [saving, setSaving] = useState(false);
	const [refreshing, setRefreshing] = useState(false);

	const handleChange = useCallback((key, value) => {
		setSettings((prev) => ({ ...prev, [key]: value }));
	}, []);

	const handleSave = async () => {
		setSaving(true);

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
				toast.success(result.msg || 'Settings saved successfully');

				if (result.should_refresh === 'YES') {
					setRefreshing(true);
					setTimeout(() => window.location.reload(), 1500);
				} else {
					savedSettingsRef.current = { ...settings };
				}
			}
		} catch {
			toast.error('An error occurred while saving');
		} finally {
			setSaving(false);
		}
	};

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
