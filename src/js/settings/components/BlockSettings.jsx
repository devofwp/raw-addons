import { useState, useEffect } from "react";
import BlockEnableDisable from "./BlockEnableDisable";
const allBlocks = rawaddAdminSettings.all_blocks;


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
		<div className="rawadd-block-settings-wrap">

			<div className="rawadd-bs-header-area">
				<div className="rawadd-bs-header">
					<h2 className="rawadd-title">Enable/ Disable Blocks</h2>
					<p className="rawadd-description">Disable unused blocks to minimize resources and optimize loading.</p>
				</div>
				<div className="rawadd-button-wrapper">
					<button type="button" className="rawadd-button rawadd-enable-button" onClick={onClickEnableAllBlocks}>Enable all Blocks</button>
					<button type="button" className="rawadd-button rawadd-disable-button" onClick={onClickDisableAllBlocks}>Disable All Blocks</button>
				</div>
			</div>

			{Object.keys(blocks).length ?
				<div className="rawadd-bs-content-area">
					{Object.values(blocks).map((item, index) => (<BlockEnableDisable key={index} item={item} onSwitchChange={onSwitchChange} />))}
				</div>
				: ''}

			<div id="rawadd-admin-settings-save-btn" className="rawadd-button-wrapper">
				<button type="button" className="rawadd-button">Save</button>
			</div>

		</div>
	)
}

export default BlockSettings;