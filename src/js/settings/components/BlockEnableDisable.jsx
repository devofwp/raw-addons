import Switch from "rc-switch";

const BlockEnableDisable = (props) => {
	const { item, onSwitchChange } = props;
	let blockName = item.value;
	return (
		<div className="rawadd-block-enable-disable-item">
			<div className="rawadd-block-enable-disable-box">
				<div className="rawadd-block-icon">
					<span className="rt-icon">
						IconName
					</span>
				</div>
				<div className="rawadd-block-content">
					<h3 className="rawadd-block-name">{item.label}</h3>
				</div>
				<div className="rawadd-switch-button">
					<Switch
						onChange={(val) => onSwitchChange(val, item.value)}
						checked={"true" == item.visibility}
						defaultChecked={"true" == item.visibility}
						checkedChildren="ON"
						unCheckedChildren="OFF"
						className="rawadd-toggle-switch"
					/>
				</div>
			</div>
		</div>
	);
};

export default BlockEnableDisable;
