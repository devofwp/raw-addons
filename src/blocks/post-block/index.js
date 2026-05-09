import { registerBlockType } from '@wordpress/blocks';
import {__} from "@wordpress/i18n";
import Edit from './edit';

registerBlockType("rawaddons/post-block", {
    title: __("RawAdd: Blog Post", "raw-addons-core-pro"),
    category: "widgets",
    apiVersion: 2,
    description: "The post grid block, RawAdd: Blog Post",
    icon: "admin-post",
    supports: {
        align: ['center', 'wide', 'full']
    },
    keywords: [
        __("post grid"),
        __("the post grid"),
    ],
    save: () => null,
    edit: Edit
});