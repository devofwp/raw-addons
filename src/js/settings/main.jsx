import { createRoot, render } from '@wordpress/element';
import { HashRouter } from 'react-router-dom';
import { SettingsProvider } from './context/SettingsContext';
import App from './components/App';
import SetupScreen from './components/SetupScreen';
import './styles.css';

document.addEventListener('DOMContentLoaded', () => {
	const container = document.getElementById('rawadd-settings-root');

	if (!container) {
		return;
	}

	const app = (
		<HashRouter>
			<SettingsProvider>
				{/* The first-run wizard page renders the wizard alone, full screen. */}
				{container.dataset.mode === 'setup' ? <SetupScreen /> : <App />}
			</SettingsProvider>
		</HashRouter>
	);

	// createRoot ships with WordPress 6.2+ (React 18); older installs only
	// have the legacy render().
	if (typeof createRoot === 'function') {
		createRoot(container).render(app);
	} else {
		render(app, container);
	}
});
