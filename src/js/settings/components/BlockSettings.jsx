import { useState, useEffect } from "react";
import BlockEnableDisable from "./BlockEnableDisable";
const allBlocks = rtrbAdminSettings.all_blocks;


const BlockSettings = (props) => {
	const [blocks, setBlocks] = useState({});

	useEffect(() => {
		setBlocks(allBlocks);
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
		<div className="rtrb-block-settings-wrap">

			<div className="rtrb-bs-header-area">
				<div className="rtrb-bs-header">
					<h2 className="rtrb-title">Enable/ Disable Blocks</h2>
					<p className="rtrb-description">Disable unused blocks to minimize resources and optimize loading.</p>
				</div>
				<div className="rtrb-button-wrapper">
					<button type="button" className="rtrb-button rtrb-enable-button" onClick={onClickEnableAllBlocks}>Enable all Blocks</button>
					<button type="button" className="rtrb-button rtrb-disable-button" onClick={onClickDisableAllBlocks}>Disable All Blocks</button>
				</div>

			</div>

			{Object.keys(blocks).length ?
				<div className="rtrb-bs-content-area">
					{Object.values(blocks).map((item, index) => (<BlockEnableDisable key={index} item={item} onSwitchChange={onSwitchChange} />))}
				</div>
				: ''}

			<div id="rtrb-admin-settings-save-btn" className="rtrb-button-wrapper">
				<button type="button" className="rtrb-button">Save</button>
			</div>

		</div>
	)
}

export default BlockSettings;