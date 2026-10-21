const Toggle = ({ id, checked, onChange, disabled = false, label }) => (
	<label className={`ra-switch ${disabled ? 'is-disabled' : ''}`}>
		<input
			type="checkbox"
			role="switch"
			id={id}
			checked={checked}
			onChange={(e) => onChange(e.target.checked)}
			disabled={disabled}
			aria-label={label}
		/>
		<span className="ra-switch-track" />
	</label>
);

export default Toggle;
