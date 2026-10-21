/**
 * Small status label. tone: neutral | primary | pro | success | warning
 */
const Badge = ({ tone = 'neutral', icon: Icon, children, className = '' }) => (
	<span className={`ra-badge ra-badge--${tone} ${className}`}>
		{Icon && <Icon size={11} strokeWidth={2.25} />}
		{children}
	</span>
);

export default Badge;
