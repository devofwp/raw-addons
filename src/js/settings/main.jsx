import { render } from '@wordpress/element';
import { HashRouter } from 'react-router-dom';
import { SettingsProvider } from './context/SettingsContext';
import App from './components/App';
import './styles.css';

document.addEventListener('DOMContentLoaded', () => {
	const container = document.getElementById('rawadd-settings-root');

	if (container) {
		render(
			<HashRouter>
				<SettingsProvider>
					<App />
				</SettingsProvider>
			</HashRouter>,
			container
		);
	}
});
