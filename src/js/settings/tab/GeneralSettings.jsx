import React, {useState} from "react";
import {ColorPicker} from "antd";
import {TabPanel} from "@wordpress/components";

const GeneralSettings = ({options, setOptions}) => {

    const {primary_color, secondary_color} = options;
    return (
        <div>
            This is General Settings

            <div>
                Theme Color:
                <ColorPicker
                    value={primary_color}
                    allowClear
                    onChange={(c) => {
                        setOptions({
                            ...options,
                            primary_color: c.toHexString()
                        })
                    }}
                />

            </div>

            <div>
                Title Color:
                <ColorPicker
                    value={secondary_color}
                    allowClear
                    onChange={(c) => {
                        setOptions({
                            ...options,
                            secondary_color: c.toHexString()
                        })
                    }}
                />
            </div>
        </div>
    )
}

export default GeneralSettings;