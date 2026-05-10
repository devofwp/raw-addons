const Toggle = ({ id, checked, onChange, disabled = false }) => {
	return (
		<label className={`rawadd-toggle ${disabled ? 'opacity-50 pointer-events-none' : ''}`}>
			<input
				type="checkbox"
				id={id}
				checked={checked}
				onChange={(e) => onChange(e.target.checked)}
				disabled={disabled}
			/>
			<span className="slider" />
		</label>
	);
};

export default Toggle;
