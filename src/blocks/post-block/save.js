import { useBlockProps } from '@wordpress/block-editor';

export default function Save({ attributes }) {
    const blockProps = useBlockProps.save(); // ✅ use .save() instead of default

    return <div {...blockProps}></div>; // ✅ no need for anything else
}