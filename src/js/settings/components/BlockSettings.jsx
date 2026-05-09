import { useState, useEffect } from "react";
import BlockEnableDisable from "./BlockEnableDisable";
const allBlocks = rawaddonsAdminSettings.all_blocks;


const BlockSettings = (props) => {
	const [blocks, setBlocks] = useState({});

	useEffect(() => {
		setBlocks(allBlocks);
		console.log(allBlocks)
	}, []);

	const onSwitchChange = (val, blockName) => {
		const newBlocks = Object.assign({}, blocks);
		Object.keys(newBlocks).map((bname) => {
			return newBlocks[bname].value === blockName && (newBlocks[bname].visibility = String(val));
		})
		setBlocks(newBlocks)
	}

	const onClickEnableAllBlocks = () => {
		const newBlocks = Object.assign({}, blocks);
		Object.keys(newBlocks).map((name) => {
			return newBlocks[name].visibility = 'true';
		})
		setBlocks(newBlocks)
	}

	const onClickDisableAllBlocks = () => {
		const newBlocks = Object.assign({}, blocks);
		Object.keys(newBlocks).map((name) => {
			return newBlocks[name].visibility = 'false';
		})
		setBlocks(newBlocks)
	}

	return (
		<div className="raw-addons-block-settings-wrap">

			<div className="raw-addons-bs-header-area">
				<div className="raw-addons-bs-header">
					<h2 className="raw-addons-title">Enable/ Disable Blocks</h2>
					<p className="raw-addons-description">Disable unused blocks to minimize resources and optimize loading.</p>
				</div>
				<div className="raw-addons-button-wrapper">
					<button type="button" className="raw-addons-button raw-addons-enable-button" onClick={onClickEnableAllBlocks}>Enable all Blocks</button>
					<button type="button" className="raw-addons-button raw-addons-disable-button" onClick={onClickDisableAllBlocks}>Disable All Blocks</button>
				</div>
			</div>

			{Object.keys(blocks).length ?
				<div className="raw-addons-bs-content-area">
					{Object.values(blocks).map((item, index) => (<BlockEnableDisable key={index} item={item} onSwitchChange={onSwitchChange} />))}
				</div>
				: ''}

			<div id="raw-addons-admin-settings-save-btn" className="raw-addons-button-wrapper">
				<button type="button" className="raw-addons-button">Save</button>
			</div>

		</div>
	)
}

export default BlockSettings;