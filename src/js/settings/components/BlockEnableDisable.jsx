import Switch from "rc-switch";

const BlockEnableDisable = (props) => {
	const { item, onSwitchChange } = props;
	let blockName = item.value;
	return (
		<div className="raw-addons-block-enable-disable-item">
			<div className="raw-addons-block-enable-disable-box">
				<div className="raw-addons-block-icon">
					<span className="rt-icon">
						IconName
					</span>
				</div>
				<div className="raw-addons-block-content">
					<h3 className="raw-addons-block-name">{item.label}</h3>
				</div>
				<div className="raw-addons-switch-button">
					<Switch
						onChange={(val) => onSwitchChange(val, item.value)}
						checked={"true" == item.visibility}
						defaultChecked={"true" == item.visibility}
						checkedChildren="ON"
						unCheckedChildren="OFF"
						className="raw-addons-toggle-switch"
					/>
				</div>
			</div>
		</div>
	);
};

export default BlockEnableDisable;
