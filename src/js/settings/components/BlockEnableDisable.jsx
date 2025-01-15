import Switch from "rc-switch";

const BlockEnableDisable = (props) => {
	const { item, onSwitchChange } = props;
	let blockName = item.value;
	return (
		<div className="rtrb-block-enable-disable-item">
			<div className="rtrb-block-enable-disable-box">
				<div className="rtrb-block-icon">
					<span className="rt-icon">
						IconName
					</span>
				</div>
				<div className="rtrb-block-content">
					<h3 className="rtrb-block-name">{item.label}</h3>
				</div>
				<div className="rtrb-switch-button">
					<Switch
						onChange={(val) => onSwitchChange(val, item.value)}
						checked={"true" == item.visibility}
						defaultChecked={"true" == item.visibility}
						checkedChildren="ON"
						unCheckedChildren="OFF"
						className="rtrb-toggle-switch"
					/>
				</div>
			</div>
		</div>
	);
};

export default BlockEnableDisable;
