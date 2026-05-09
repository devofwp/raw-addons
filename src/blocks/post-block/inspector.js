import {__} from '@wordpress/i18n';
import {
    InspectorControls,
} from '@wordpress/block-editor';
import {
    PanelBody,
    SelectControl,
    TextControl,
    ToggleControl,
    RangeControl
} from '@wordpress/components';

export default function Inspector({attributes, setAttributes, setAttributesRender, allImgSizes}) {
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


    return <InspectorControls>
        <PanelBody title={__('Query Settings', 'raw-addons-core')}>


            <SelectControl
                label={__('Style', 'raw-addons-core')}
                value={layout}
                options={[
                    {label: 'Default', value: 'default'},
                    {label: 'Circle Image', value: 'circle-image'},
                ]}
                onChange={(val) => setAttributesRender({layout: val})}
            />


            <SelectControl
                label={__('Post Type', 'raw-addons-core')}
                value={postType}
                options={[
                    {label: 'Post', value: 'post'},
                    {label: 'Page', value: 'page'}
                ]}
                onChange={(val) => setAttributesRender({postType: val})}
            />
            <TextControl
                label={__('Posts Per Page', 'raw-addons-core')}
                type="number"
                value={postsPerPage}
                onChange={(val) => setAttributesRender({postsPerPage: parseInt(val) || 4})}
            />
            <SelectControl
                label={__('Quick Query', 'raw-addons-core')}
                value={quickQuery}
                options={[
                    {label: __("--Quick Query--"), value: 'default'},
                    {label: __("Popular Post (1 Day View)"), value: 'popular_post_1_day_view'},
                    {label: __("Popular Post (7 Days View)"), value: 'popular_post_7_days_view'},
                    {label: __("Popular Post (30 Days View)"), value: 'popular_post_30_days_view'},
                    {label: __("Popular Post (All time View)"), value: 'popular_post_all_times_view'},
                    {label: __("Most Comment (1 Day)"), value: 'most_comment_1_day'},
                    {label: __("Most Comment (7 Days)"), value: 'most_comment_7_days'},
                    {label: __("Most Comment (30 Days)"), value: 'most_comment_30_days'},
                    {label: __("Random Posts (7 Days)"), value: 'random_post_7_days'},
                    {label: __("Random Post (30 Days)"), value: 'random_post_30_days'},
                    {label: __("Related Posts (Category)"), value: 'related_category'},
                    {label: __("Related Posts (Tag)"), value: 'related_tag'},
                    {label: __("Related Posts (Tag and Category)"), value: 'related_cat_tag'},
                ]}
                onChange={(quickQuery) => setAttributesRender({quickQuery})}
            />
            <SelectControl
                label={__('Order By', 'raw-addons-core')}
                value={orderBy}
                options={[
                    {label: 'Date', value: 'date'},
                    {label: 'Title', value: 'title'},
                    {label: 'Author', value: 'author'},
                    {label: 'Random', value: 'rand'}
                ]}
                onChange={(val) => setAttributesRender({orderBy: val})}
            />
            <SelectControl
                label={__('Order', 'raw-addons-core')}
                value={order}
                options={[
                    {label: 'DESC', value: 'DESC'},
                    {label: 'ASC', value: 'ASC'}
                ]}
                onChange={(val) => setAttributesRender({order: val})}
            />
            <TextControl
                label={__('Post IDs (comma separated)', 'raw-addons-core')}
                value={postId}
                onChange={(val) => setAttributesRender({postId: val})}
            />

            <hr/>

            <SelectControl
                label={__("Image Size", "raw-addons-core")}
                options={allImgSizes}
                value={imageSize}
                onChange={(imageSize) => {
                    setAttributesRender({imageSize})
                }}
            />
            <h5>{__('Visibility Section', 'raw-addons-core')}</h5>

            <ToggleControl
                label={__("Show Thumbnail", "raw-addons-core")}
                checked={showThumbnail}
                onChange={(val) => setAttributesRender({showThumbnail: val ? 'on' : ''})}
            />

            <ToggleControl
                label={__("Show Excerpt", "raw-addons-core")}
                checked={showContent}
                onChange={(val) => setAttributesRender({showContent: val ? 'on' : ''})}
            />

            <ToggleControl
                label={__("Show Above Category", "raw-addons-core")}
                checked={showCategory}
                onChange={(val) => setAttributesRender({showCategory: val ? 'on' : ''})}
            />
            <ToggleControl
                label={__("Show Meta Category", "raw-addons-core")}
                checked={showMetaCat}
                onChange={(val) => setAttributesRender({showMetaCat: val ? 'on' : ''})}
            />

            <ToggleControl
                label={__("Show Meta Date", "raw-addons-core")}
                checked={showMetaDate}
                onChange={(val) => setAttributesRender({showMetaDate: val ? 'on' : ''})}
            />


            <ToggleControl
                label={__("Show Meta User", "raw-addons-core")}
                checked={showMetaUser}
                onChange={(val) => setAttributesRender({showMetaUser: val ? 'on' : ''})}
            />

            <ToggleControl
                label={__("Allow Meta Icon", "raw-addons-core")}
                checked={showMetaIcon}
                onChange={(val) => setAttributesRender({showMetaIcon: val ? 'on' : ''})}
            />


            <h5>{__('Others Settings', 'raw-addons-core')}</h5>

            {showContent &&
                <TextControl
                    label={__('Content Limit', 'raw-addons-core')}
                    type="number"
                    value={contentLimit}
                    onChange={(val) => setAttributesRender({contentLimit: parseInt(val) || ''})}
                />
            }


        </PanelBody>
    </InspectorControls>
}