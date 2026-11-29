import { ToastContainer } from 'react-toastify';
import 'react-toastify/dist/ReactToastify.css';
import { X } from 'lucide-react';
import { useSettings } from '../context/SettingsContext';
import usePrimaryColor from '../lib/usePrimaryColor';
import SetupWizard from './sections/SetupWizard';
import Logo from './ui/Logo';

/**
 * The first-run Setup Wizard, alone on the screen.
 *
 * Rendered on the hidden `raw-addons-setup` admin page that the first activation
 * redirects to. The WordPress admin chrome is hidden by that page's own CSS; this
 * component draws only the brand bar and the wizard. Finishing or skipping goes
 * to the normal settings page.
 */
const SetupScreen = () => {
	const { settings } = useSettings();
	usePrimaryColor(settings.rawadd_primary_color);

	const { settingsUrl = '' } =
		typeof rawaddonsAdminSettings !== 'undefined' ? rawaddonsAdminSettings : {};

	const leave = () => {
		window.location.assign(settingsUrl);
	};

	return (
		<div className="rawadd-settings ra-setup-screen">
			<header className="ra-setup-bar">
				<div className="ra-brand">
					<Logo size={34} />
					<span className="ra-brand-name">Raw Addons</span>
				</div>
				<a className="ra-setup-skip" href={settingsUrl}>
					Skip setup
					<X size={16} aria-hidden="true" />
				</a>
			</header>

			<main className="ra-setup-main">
				<SetupWizard onDone={leave} />
			</main>

			<ToastContainer
				position="bottom-right"
				autoClose={3000}
				hideProgressBar
				newestOnTop
				closeOnClick
				pauseOnHover
				className="ra-toasts"
			/>
		</div>
	);
};

export default SetupScreen;
