import React, { useState, useEffect } from 'react';
import axios from 'axios';
import {TabPanel} from "@wordpress/components";
import GeneralSettings from "./tab/GeneralSettings";
const MyPluginSettings = () => {
    const [primaryColor, setPrimaryColor] = useState('');
    const [secondaryColor, setSecondaryColor] = useState('');
    const [widgetEnabled, setWidgetEnabled] = useState(false);
    const [options, setOptions] = useState({
        option1: '',
        option2: ''
    });

    useEffect(() => {
        // Fetch current plugin settings from WordPress
        axios.get(ajaxurl, { params: { action: 'get_my_plugin_settings' } })
            .then(response => {
                setPrimaryColor(response.data.primary_color);
                setSecondaryColor(response.data.secondary_color);
                setWidgetEnabled(response.data.widget_enabled);
                setOptions(response.data.options);
            });
    }, []);

    const handleSave = () => {
        const settings = {
            primary_color: primaryColor,
            secondary_color: secondaryColor,
            widget_enabled: widgetEnabled,
            options
        };

        axios.post(ajaxurl, {
            action: 'save_my_plugin_settings',
            settings
        }).then(response => {
            alert('Settings saved successfully!');
        }).catch(error => {
            alert('Error saving settings.');
        });
    };

    return (
        <div>
            <h2>My Plugin Settings</h2>
            <div>
                <label>Primary Color</label>
                <input
                    type="color"
                    value={primaryColor}
                    onChange={(e) => setPrimaryColor(e.target.value)}
                />
            </div>

            <div>
                <label>Secondary Color</label>
                <input
                    type="color"
                    value={secondaryColor}
                    onChange={(e) => setSecondaryColor(e.target.value)}
                />
            </div>

            <div>
                <label>Enable Widget</label>
                <input
                    type="checkbox"
                    checked={widgetEnabled}
                    onChange={() => setWidgetEnabled(!widgetEnabled)}
                />
            </div>

            <div>
                <label>Option 1</label>
                <select
                    value={options.option1}
                    onChange={(e) => setOptions({ ...options, option1: e.target.value })}
                >
                    <option value="">Select an option</option>
                    <option value="optionA">Option A</option>
                    <option value="optionB">Option B</option>
                </select>
            </div>

            <div>
                <label>Option 2</label>
                <select
                    value={options.option2}
                    onChange={(e) => setOptions({ ...options, option2: e.target.value })}
                >
                    <option value="">Select an option</option>
                    <option value="optionX">Option X</option>
                    <option value="optionY">Option Y</option>
                </select>
            </div>





            <button onClick={handleSave}>Save Settings</button>




            <TabPanel className="rttpg-tab-panel" activeClass="active-tab" tabs={[
                {name: "content", title: "Content", className: "rttpg-tab-btn content"},
                {name: "settings", title: "Settings", className: "rttpg-tab-btn settings"},
                {name: "styles", title: "Styles", className: "rttpg-tab-btn styles"}
            ]}
            >
                {(tab) => (
                    <div className="rttpg-tab-content">

                        {/* Content Tab*/}
                        {tab.name === "content" && (
                            <>
                                <div>Content Tab</div>
                            </>
                        )}

                        {/* Settings Tab*/}
                        {tab.name === "settings" && (
                            <>
                               <div>My Content 2</div>
                            </>
                        )}

                        {/* Style Tab*/}
                        {tab.name === "styles" && (
                            <>
                                <div>My Content 3</div>
                            </>
                        )}
                    </div>
                )}
            </TabPanel>

        </div>
    );
};

export default MyPluginSettings;
