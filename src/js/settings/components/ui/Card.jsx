/**
 * Surface for a group of settings: an optional header (icon, title,
 * description, actions) above a body. `flush` drops the body padding for
 * content that brings its own (lists, grids).
 */
const Card = ({
	title,
	description,
	icon: Icon,
	actions,
	children,
	flush = false,
	className = '',
}) => {
	const hasHeader = title || description || actions;

	return (
		<section className={`ra-card ${className}`}>
			{hasHeader && (
				<header className="ra-card-header">
					{Icon && (
						<span className="ra-card-icon" aria-hidden="true">
							<Icon size={18} strokeWidth={1.75} />
						</span>
					)}
					<div className="ra-card-heading">
						{title && <h3 className="ra-card-title">{title}</h3>}
						{description && (
							<p className="ra-card-desc">{description}</p>
						)}
					</div>
					{actions && <div className="ra-card-actions">{actions}</div>}
				</header>
			)}
			<div className={flush ? 'ra-card-body-flush' : 'ra-card-body'}>
				{children}
			</div>
		</section>
	);
};

export default Card;
