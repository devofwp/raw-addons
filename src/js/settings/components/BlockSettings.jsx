import { useState, useEffect } from "react";
import BlockEnableDisable from "./BlockEnableDisable";
const allBlocks = foodmenuAdminSettings.all_blocks;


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
		<div className="foodmenu-block-settings-wrap">

			<div className="foodmenu-bs-header-area">
				<div className="foodmenu-bs-header">
					<h2 className="foodmenu-title">Enable/ Disable Blocks</h2>
					<p className="foodmenu-description">Disable unused blocks to minimize resources and optimize loading.</p>
				</div>
				<div className="foodmenu-button-wrapper">
					<button type="button" className="foodmenu-button foodmenu-enable-button" onClick={onClickEnableAllBlocks}>Enable all Blocks</button>
					<button type="button" className="foodmenu-button foodmenu-disable-button" onClick={onClickDisableAllBlocks}>Disable All Blocks</button>
				</div>
			</div>

			{Object.keys(blocks).length ?
				<div className="foodmenu-bs-content-area">
					{Object.values(blocks).map((item, index) => (<BlockEnableDisable key={index} item={item} onSwitchChange={onSwitchChange} />))}
				</div>
				: ''}

			<div id="foodmenu-admin-settings-save-btn" className="foodmenu-button-wrapper">
				<button type="button" className="foodmenu-button">Save</button>
			</div>

		</div>
	)
}

export default BlockSettings;