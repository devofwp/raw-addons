import { useSettings } from '../../context/SettingsContext';
import {
	ShieldCheck,
	ExternalLink,
	Check,
	Sparkles,
	LifeBuoy,
	BookOpen,
} from 'lucide-react';
import Card from '../ui/Card';
import Badge from '../ui/Badge';
import Button from '../ui/Button';

const UPGRADE_URL = 'https://www.devofwp.com/downloads/raw-addons-pro-wordpress/';

const PRO_FEATURES = [
	'Pro Elementor widgets',
	'WooCommerce shop & checkout builders',
	'Header & footer template builder',
	'Scroll-driven animation widgets',
	'Tilt, parallax & cursor extensions',
	'Priority support',
];

const LicenseSettings = () => {
	const { hasPro } = useSettings();

	if (!hasPro) {
		return (
			<div className="ra-upgrade">
				<div className="ra-upgrade-copy">
					<Badge tone="pro" icon={Sparkles}>
						Raw Addons Pro
					</Badge>
					<h2 className="ra-upgrade-title">
						Build more with every pro widget unlocked
					</h2>
					<p className="ra-upgrade-desc">
						Pro adds the advanced widgets, WooCommerce builders and
						extensions on top of everything in the free plugin.
					</p>
					<Button
						variant="primary"
						size="lg"
						href={UPGRADE_URL}
						target="_blank"
						rel="noopener noreferrer"
						iconRight={ExternalLink}
					>
						Get Raw Addons Pro
					</Button>
				</div>
				<ul className="ra-checklist">
					{PRO_FEATURES.map((feature) => (
						<li key={feature}>
							<span className="ra-checklist-icon">
								<Check size={12} strokeWidth={3} />
							</span>
							{feature}
						</li>
					))}
				</ul>
			</div>
		);
	}

	return (
		<div className="ra-stack">
			<Card
				title="License"
				description="Status of your Raw Addons Pro license."
				icon={ShieldCheck}
				actions={<Badge tone="success">Active</Badge>}
			>
				<div className="ra-status">
					<span className="ra-status-icon">
						<ShieldCheck size={20} />
					</span>
					<div>
						<p className="ra-status-title">Pro license active</p>
						<p className="ra-status-desc">
							Every pro widget and extension is unlocked on this
							site.
						</p>
					</div>
				</div>
			</Card>

			<Card title="Help" description="Guides and support for Raw Addons Pro.">
				<div className="ra-link-list">
					<a
						href="https://www.devofwp.com/docs/raw-addons/"
						target="_blank"
						rel="noopener noreferrer"
					>
						<BookOpen size={16} />
						Documentation
						<ExternalLink size={13} />
					</a>
					<a
						href="https://www.devofwp.com/contact/"
						target="_blank"
						rel="noopener noreferrer"
					>
						<LifeBuoy size={16} />
						Priority support
						<ExternalLink size={13} />
					</a>
				</div>
			</Card>
		</div>
	);
};

export default LicenseSettings;
