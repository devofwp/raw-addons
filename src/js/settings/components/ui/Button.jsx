import { Loader2 } from 'lucide-react';

/**
 * Button with the dashboard's variants. Renders an <a> when `href` is set.
 *
 * variant: primary | secondary | ghost
 * size:    sm | md | lg
 */
const Button = ({
	variant = 'secondary',
	size = 'md',
	icon: Icon,
	iconRight: IconRight,
	loading = false,
	href,
	children,
	className = '',
	...rest
}) => {
	const classes = `ra-btn ra-btn--${variant} ra-btn--${size} ${className}`;
	const iconSize = size === 'sm' ? 14 : 16;
	const content = (
		<>
			{loading ? (
				<Loader2 size={iconSize} className="animate-spin" />
			) : (
				Icon && <Icon size={iconSize} />
			)}
			{children && <span>{children}</span>}
			{IconRight && <IconRight size={iconSize} />}
		</>
	);

	if (href) {
		return (
			<a href={href} className={classes} {...rest}>
				{content}
			</a>
		);
	}

	return (
		<button
			type="button"
			className={classes}
			{...rest}
			disabled={loading || rest.disabled}
		>
			{content}
		</button>
	);
};

export default Button;
