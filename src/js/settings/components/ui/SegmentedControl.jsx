/**
 * Mutually exclusive options shown side by side (e.g. All / Free / Pro).
 *
 * options: [{ key, label, count? }]
 */
const SegmentedControl = ({ options, value, onChange, label }) => (
	<div className="ra-segmented" role="radiogroup" aria-label={label}>
		{options.map((opt) => {
			const active = value === opt.key;
			return (
				<button
					key={opt.key}
					type="button"
					role="radio"
					aria-checked={active}
					onClick={() => onChange(opt.key)}
					className={`ra-segmented-item ${active ? 'is-active' : ''}`}
				>
					{opt.label}
					{opt.count !== undefined && (
						<span className="ra-segmented-count">{opt.count}</span>
					)}
				</button>
			);
		})}
	</div>
);

export default SegmentedControl;
