import {Button, Checkbox, Space, Spin, Switch} from "antd";
import React, {useEffect, useState} from "react";
import {Tabs} from 'antd';
import {toast} from "sonner";

import GeneralSettings from './tab/GeneralSettings'


const Settings = () => {
    const opt = {
        'primary_color': "#FF0000",
        'secondary_color': "#000000",
    }

    const [activeKey, setActiveKey] = useState(1);
    const [loading, setLoading] = useState(false);
    const [options, setOptions] = useState(opt);



    useEffect(()=> {
        jQuery.ajax({
            method: "post",
            url: rawParams.ajaxurl,
            data: {
                nonce: rawParams.nonce,
                action: "raw_settings_fetch_action",
            },
            beforeSend: function () {
                setLoading(true);
            },
            success: function (res) {
                if (res.success && res.data) {
                    setOptions(res.data);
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

        console.log(options)
    }, []);
    const updateOptions = () => {

        jQuery.ajax({
            method: "post",
            url: rawParams.ajaxurl,
            data: {
                nonce: rawParams.nonce,
                options: options,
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
                items={[
                    {
                        label: 'General Settings',
                        children: <GeneralSettings options={options} setOptions={setOptions}/>,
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
                ]}
            />

            <Button
                onClick={updateOptions}
                type="primary"
            >Primary Button</Button>
        </>
    );
};
export default Settings;