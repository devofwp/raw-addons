import { Lock } from 'lucide-react';
import Badge from './Badge';

/**
 * One setting row: label and description on the left, control on the right.
 * `direction="vertical"` stacks them for wide controls (textareas). Rows
 * inside a Card are separated by a hairline.
 */
const SettingsField = ({
	label,
	description,
	children,
	htmlFor,
	className = '',
	pro = false,
	direction = 'horizontal',
}) => (
	<div
		className={`ra-field ${
			direction === 'vertical' ? 'ra-field--vertical' : ''
		} ${pro ? 'is-locked' : ''} ${className}`}
	>
		<div className="ra-field-meta">
			<label htmlFor={htmlFor} className="ra-field-label">
				{label}
				{pro && (
					<Badge tone="pro" icon={Lock}>
						Pro
					</Badge>
				)}
			</label>
			{description && <p className="ra-field-desc">{description}</p>}
		</div>
		<div className="ra-field-control">
			{pro ? <div className="pointer-events-none">{children}</div> : children}
		</div>
	</div>
);

export default SettingsField;
