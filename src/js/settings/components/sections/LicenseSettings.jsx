import { useSettings } from '../../context/SettingsContext';
import { KeyRound, ExternalLink, Shield, CheckCircle2 } from 'lucide-react';

const LicenseSettings = () => {
	const { hasPro } = useSettings();

	if (!hasPro) {
		return (
			<div className="space-y-6">
				<div className="bg-white rounded-xl border border-border overflow-hidden">
					<div className="text-center py-12 px-8">
						<div className="w-16 h-16 rounded-2xl bg-amber-50 flex items-center justify-center mx-auto mb-6">
							<KeyRound
								size={32}
								className="text-amber-600"
							/>
						</div>
						<h2 className="text-xl font-bold text-title mb-3">
							Unlock Pro Features
						</h2>
						<p className="text-body text-sm leading-relaxed max-w-md mx-auto mb-6">
							Upgrade to Food Menu Pro to access premium
							features including online ordering, advanced
							layouts, and much more.
						</p>

						<div className="flex flex-wrap justify-center gap-3 mb-8">
							{[
								'Online Ordering',
								'20+ Layouts',
								'Product Addon',
								'Pickup & Delivery',
								'Table Reservation',
								'Priority Support',
							].map((feature) => (
								<span
									key={feature}
									className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200"
								>
									<CheckCircle2 size={12} />
									{feature}
								</span>
							))}
						</div>

						<a
							href="https://www.radiustheme.com/downloads/food-menu-pro-wordpress/"
							target="_blank"
							rel="noopener noreferrer"
							className="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary text-white font-semibold text-sm no-underline hover:bg-primary-dark transition-all"
							style={{
								boxShadow:
									'0 4px 12px -2px hsla(var(--primary), 0.35)',
							}}
						>
							Get Food Menu Pro
							<ExternalLink size={14} />
						</a>
					</div>
				</div>
			</div>
		);
	}

	return (
		<div className="space-y-6">
			<div className="bg-white rounded-xl border border-border p-6">
				<div className="section-heading">
					<h3 className="text-base font-semibold text-title mb-1">
						License Activation
					</h3>
					<p className="text-sm text-body mb-4">
						Enter your license key to activate pro features.
					</p>
				</div>

				<div className="py-4">
					<div className="flex items-center gap-3 p-4 rounded-lg bg-emerald-50 border border-emerald-200">
						<Shield
							size={20}
							className="text-emerald-600"
						/>
						<div>
							<div className="text-sm font-semibold text-emerald-800">
								Pro License Active
							</div>
							<div className="text-xs text-emerald-600">
								All pro features are unlocked.
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	);
};

export default LicenseSettings;
