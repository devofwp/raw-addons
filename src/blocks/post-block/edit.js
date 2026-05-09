const {Spinner} = wp.components;
import {
    useBlockProps,
    RichText
} from '@wordpress/block-editor';

import {useEffect, useState} from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import Inspector from "./inspector";


export default function Edit({attributes, setAttributes}) {
    const {
        layout,
        postType,
        postsPerPage,
        orderBy,
        order,
        postId,
        quickQuery,
        imageSize,
        showThumbnail,
        showContent,
        showCategory,
        showMetaCat,
        contentLimit,
        showMetaDate,
        showMetaUser,
        showMetaIcon
    } = attributes;

    const blockProps = useBlockProps();
    const [htmlContent, setHtmlContent] = useState([]);

    const [isRender, setIsRender] = useState([]);
    const [allImgSizes, setAllImgSizes] = useState([]);
    const [loading, setLoading] = useState(true);

    const [signalController, setSignalController] = useState()
    const controller = typeof AbortController === 'undefined' ? undefined : new AbortController()


    const setAttributesRender = (value) => {
        setAttributes(value)
        setIsRender(!isRender);
    }

    const fetch_all_image_size = () => {
        apiFetch({path: '/rawaddons/v2/image-size', signal: controller?.signal}).then((imageSizes) => {
            setAllImgSizes(imageSizes)
        })
    }
    useEffect(() => {
        fetch_all_image_size();
    }, [])

    // Fetch posts when query attributes change
    useEffect(() => {
        signalController?.abort()
        setSignalController(controller)
        setLoading(true);

        apiFetch({
            path: 'rawaddons/v2/posts',
            method: 'POST',
            data: {
                postType: postType || 'post',
                postsPerPage: postsPerPage || 5,
                layout,
                orderBy,
                order,
                postId,
                quickQuery,
                imageSize,
                showThumbnail,
                showContent,
                showCategory,
                showMetaCat,
                contentLimit,
                showMetaDate,
                showMetaUser,
                showMetaIcon
            }
        })
            .then((data) => {
                setHtmlContent(data.html)
                setLoading(false)
            })
            .catch((err) => {
                console.error('API Fetch Error:', err)
                setLoading(false)
            });


    }, [isRender]);


    return (
        <div {...blockProps}>
            <Inspector
                attributes={attributes}
                setAttributes={setAttributes}
                setAttributesRender={setAttributesRender}
                allImgSizes={allImgSizes}
            />
            {
                loading || !htmlContent
                    ? <Spinner className={'raw-addons-spinner'}/>
                    : <div dangerouslySetInnerHTML={{__html: htmlContent}}/>
            }
        </div>
    );
}