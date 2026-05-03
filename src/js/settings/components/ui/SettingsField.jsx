import { Lock } from 'lucide-react';

const SettingsField = ({
	label,
	description,
	children,
	htmlFor,
	className = '',
	pro = false,
	direction = 'horizontal',
}) => {
	const isVertical = direction === 'vertical';

	return (
		<div
			className={`flex flex-col ${
				isVertical ? 'gap-2' : 'sm:flex-row sm:items-start gap-2 sm:gap-0'
			} py-4 ${pro ? 'opacity-60' : ''} ${className}`}
		>
			<div className={isVertical ? '' : 'sm:w-[220px] 2xl:w-[260px] flex-shrink-0'}>
				<label
					htmlFor={htmlFor}
					className="text-sm font-medium text-title block"
				>
					<span className="flex items-center gap-2">
						{label}
						{pro && (
							<span className="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-600 border border-amber-200">
								<Lock size={10} />
								PRO
							</span>
						)}
					</span>
				</label>
			</div>
			<div className="flex-1 min-w-0">
				{pro ? (
					<div className="pointer-events-none">{children}</div>
				) : (
					children
				)}
				{description && (
					<p className="text-xs text-body mt-1">{description}</p>
				)}
			</div>
		</div>
	);
};

export default SettingsField;
