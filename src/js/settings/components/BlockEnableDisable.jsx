import Switch from "rc-switch";

const BlockEnableDisable = (props) => {
	const { item, onSwitchChange } = props;
	let blockName = item.value;
	return (
		<div className="foodmenu-block-enable-disable-item">
			<div className="foodmenu-block-enable-disable-box">
				<div className="foodmenu-block-icon">
					<span className="rt-icon">
						IconName
					</span>
				</div>
				<div className="foodmenu-block-content">
					<h3 className="foodmenu-block-name">{item.label}</h3>
				</div>
				<div className="foodmenu-switch-button">
					<Switch
						onChange={(val) => onSwitchChange(val, item.value)}
						checked={"true" == item.visibility}
						defaultChecked={"true" == item.visibility}
						checkedChildren="ON"
						unCheckedChildren="OFF"
						className="foodmenu-toggle-switch"
					/>
				</div>
			</div>
		</div>
	);
};

export default BlockEnableDisable;
