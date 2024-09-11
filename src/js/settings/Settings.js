import {Button, Checkbox, Space, Spin, Switch} from "antd";
import React, {useEffect, useState} from "react";
import {Tabs} from 'antd';
import {toast} from "sonner";

const GeneralSettings = () => {
    return (
        <div>
            This is General Settings
        </div>
    )
}


const initialItems = [
    {
        label: 'General Settings',
        children: <GeneralSettings/>,
        key: '1',
    },
    {
        label: 'Tab 2',
        children: 'Content of Tab 2',
        key: '2',
    },
    {
        label: 'Tab 3',
        children: 'Content of Tab 3',
        key: '3',
        closable: false,
    },
];
const Settings = () => {
    const [activeKey, setActiveKey] = useState(initialItems[0].key);
    const [loading, setLoading] = useState(false);
    const [options, setOptions] = useState(null);

    const opt = {
        'one': "One",
        'two': "Two",
        three: "Three"
    }
    const updateOptions = () => {

        jQuery.ajax({
            method: "post",
            url: rawParams.ajaxurl,
            data: {
                nonce: rawParams.nonce,
                options: opt,
                action: "raw_settings_update_action",
            },
            beforeSend: function () {
                setLoading(true);
            },
            success: function (res) {
                if (res.success) {
                    setOptions(res.data);
                    toast.success('Successfully saved.');
                } else {
                    toast.error(res.data);
                }
            },
            error: function (res) {
                console.log(res.responseText);
                toast.error(res.responseText);
            },
            complete: () => {
                setLoading(false);
            }
        });
    }
    const onChange = (newActiveKey) => {
        setActiveKey(newActiveKey);
    };

    return (
        <>
            <Tabs
                tabPosition="left"
                onChange={onChange}
                activeKey={activeKey}
                items={initialItems}
            />

            <Button
                onClick={updateOptions}
                type="primary"
            >Primary Button</Button>
        </>
    );
};
export default Settings;