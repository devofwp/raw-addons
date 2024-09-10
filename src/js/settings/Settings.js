import {useState} from '@wordpress/element';
import {
    __experimentalNumberControl as NumberControl,
    SelectControl,
    TextControl,
    ToggleControl,
    PanelBody,
} from "@wordpress/components";

const {__} = wp.i18n;
const Settings = () => {
    // Component state
    const [enabled, setEnabled] = useState(false);
    const [option, setOption] = useState('option1');
    const [show_pagination, setShow_pagination] = useState(false);
    const [perPage, setPerPage] = useState(5);

    // Handle form submission
    const handleSubmit = (event) => {
        event.preventDefault();
        console.log('Form submitted with values:', {enabled, option});
    };

    return (
        <div className="settings-container">
            <h2>Settings</h2>
            <PanelBody title={__('Field Selection', 'the-post-grid')} initialOpen={true}>
            <ToggleControl
                label={__("Show Pagination", "the-post-grid")}
                className="rttpg-toggle-control-field"
                checked={show_pagination}
                onChange={(val) => {
                    setShow_pagination(val)
                    console.log(val)
                }}
            />
            <NumberControl
                isShiftStepEnabled
                label={__("Display Per Page", "the-post-grid")}
                max={100}
                min={0}
                value={perPage}
                onChange={(value) => {
                    setPerPage(value)
                }}
                shiftStep={10}
                step="1"
                className="rttpg-control-field label-inline"
            />
            </PanelBody>

            {/* Checkbox field */}
            <label>
                <input
                    type="checkbox"
                    checked={enabled}
                    onChange={() => setEnabled(!enabled)}
                />
                Enable feature
            </label>

            {/* Radio button fields */}
            <div className="options">
                <label>
                    <input
                        type="radio"
                        value="option1"
                        checked={option === 'option1'}
                        onChange={() => setOption('option1')}
                    />
                    Option 1
                </label>
                <label>
                    <input
                        type="radio"
                        value="option2"
                        checked={option === 'option2'}
                        onChange={() => setOption('option2')}
                    />
                    Option 2
                </label>
            </div>

            {/* Submit button */}
            <button type="submit" onClick={handleSubmit}>
                Save Settings
            </button>
        </div>
    );
};

export default Settings;
