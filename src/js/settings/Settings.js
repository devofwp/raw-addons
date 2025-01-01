import {Button, Checkbox, Space, Spin, Switch} from "antd";
import React, {useEffect, useState} from "react";
import {Tabs} from 'antd';
import {toast} from "sonner";
import {TabPanel} from "@wordpress/components";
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
                                <GeneralSettings options={options} setOptions={setOptions}/>
                            </>
                        )}

                        {/* Style Tab*/}
                        {tab.name === "styles" && (
                            <>
                                <GeneralSettings options={options} setOptions={setOptions}/>
                            </>
                        )}
                    </div>
                )}
            </TabPanel>



        </>
    );
};
export default Settings;