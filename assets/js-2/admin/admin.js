'use strict';
(function ($) {
    jQuery(document).ready(function ($) {

        // ColorPicker, Datepicker, Timepicker
        $(".raw-addons-metabox-picker").each(function () {
            // Exclude first hidden repeater field
            if (!$(this).parents('.raw-addons-postmeta-repeater.repeater-init').length) {
                executePickers($(this));
            }
        });

        // Multi Select
        $(".raw-addons-multi-select").select2();
        $(document).on('widget-updated', function (event) {
            $(".raw-addons-multi-select").select2();
        });


        // initialize conditionals
        $(".raw-addons-postmeta-container .raw-addons-postmeta-dependent").each(function () {
            var name = $(this).data('required');
            var value = $(this).data('required-value');
            let newName = name.replace(/\[/g, '\\[').replace(/\]/g, '\\]');
            var fieldValue = $(".raw-addons-meta-field[name=" + newName + "]").val();
            //action
            if (value != fieldValue) {
                $(this).hide();
            }
        });

        // radio field onchange conditional
        $(".raw-addons-postmeta-container .has-condition .raw-addons-meta-field").on('change', function () {
            var name = $(this).attr('name');
            var value = $(this).val();

            // hide
            $('.raw-addons-postmeta-container tr[data-required="' + name + '"]')
                .filter(function () {
                    return $(this).data("required-value") != value;
                }).hide();

            // show
            $('.raw-addons-postmeta-container tr[data-required="' + name + '"]')
                .filter(function () {
                    return $(this).data("required-value") == value;
                }).show();

        });

        /*

 $(".raw-addons-postmeta-container .raw-addons-postmeta-dependent").each(function () {
            var name = $(this).data('required');
            var value = $(this).data('required-value');

            var $input = $("input[name=" + name + "]");
            var inputType = $input.attr('type');

            var fieldValue = null;

            // radio
            if (inputType == 'radio') {
                fieldValue = $("input[name=" + name + "]:checked").val();
            }

            //action
            if (value != fieldValue) {
                $(this).hide();
            }
        });


        $(".raw-addons-postmeta-container input[type=radio]").on('change', function () {
            var name = $(this).attr('name');
            var value = $(this).val();

            // hide
            $('.raw-addons-postmeta-container tr[data-required="' + name + '"]')
                .filter(function () {
                    return $(this).data("required-value") != value;
                }).hide();

            // show
            $('.raw-addons-postmeta-container tr[data-required="' + name + '"]')
                .filter(function () {
                    return $(this).data("required-value") == value;
                }).show();

        });
*/
        /*Repeater*/

        // Generate close button
        var repeaterCloseHtml = '<a class="raw-addons-postmeta-repeater-close"></a>'
        $(".raw-addons-postmeta-repeater tr:last-child td").append(repeaterCloseHtml);

        // Close button action
        $(".raw-addons-postmeta-repeater-wrap").on('click', '.raw-addons-postmeta-repeater-close', function (event) {
            $(this).closest('.raw-addons-postmeta-repeater').fadeOut("fast", function () {
                $(this).remove();
            })
        });

        // Add more button action
        $(".raw-addons-postmeta-container .raw-addons-postmeta-repeater-addmore").on('click', 'button', function (event) {

            // Num Data
            var $wrapper = $(this).closest('.raw-addons-postmeta-repeater-wrap');
            var oldNum = $wrapper.data('num');
            var newNum = oldNum + 1;
            $wrapper.data('num', newNum);

            // Generate contents
            var $repeaterContent = $wrapper.find(".raw-addons-postmeta-repeater.repeater-init");

            var inputField = $wrapper.data('fieldname');
            ;

            inputField = inputField.split('[')[0];
            var replaceString = inputField + '\\[hidden\\]';
            var replaceWith = inputField + '[' + oldNum + ']';
            var replaceString = new RegExp(replaceString, "g");

            var repeaterHtml = $repeaterContent[0].innerHTML.replace(replaceString, replaceWith);

            var newElement = document.createElement('table');
            newElement.className = 'raw-addons-postmeta-repeater';
            newElement.innerHTML = repeaterHtml;

            // Execute contents
            $(this).closest('.raw-addons-postmeta-repeater-addmore').before(newElement);

            // Execute Pickers
            $(newElement).find(".raw-addons-metabox-picker").each(function () {
                executePickers($(this));
            });

            return false;
        });

        // Enable Sortable
        $(".raw-addons-postmeta-repeater-wrap").sortable({
            items: '.raw-addons-postmeta-repeater',
            cursor: "move"
        });

        // Image upload field
        $("body").on('click', '.raw_addons_upload_image', function (event) {
            var btnClicked = $(this);
            var custom_uploader = wp.media({
                multiple: false
            }).on("select", function () {
                var attachment = custom_uploader.state().get("selection").first().toJSON();
                btnClicked.closest(".raw_addons_metabox_image").find(".custom_upload_image").val(attachment.id).trigger('change');
                btnClicked.closest(".raw_addons_metabox_image").find(".custom_preview_image").attr("src", attachment.url).show();
                btnClicked.closest(".raw_addons_metabox_image").find(".raw_addons_remove_image_wrap").show();

            }).open();
        });
        $("body").on('click', '.raw_addons_remove_image', function (event) {
            event.preventDefault();
            remove_uploaded_image($(this).closest(".raw_addons_metabox_image"));
            return false;
        });

        // Gallery upload field
        var rtMetaGalleryFrame;
        var rtMetaGalleryBtn;

        $("body").on('click', '.raw_addons_upload_gallery', function (event) {
            rtMetaGalleryBtn = $(this);
            if (rtMetaGalleryFrame) {
                rtMetaGalleryFrame.open();
                return false;
            }

            rtMetaGalleryFrame = wp.media({
                title: "Select Image",
                button: {
                    text: "Insert Image"
                },
                multiple: true
            });

            rtMetaGalleryFrame.on("select", function () {
                var selection = rtMetaGalleryFrame.state().get('selection');
                var existing_ids = rtMetaGalleryBtn.closest(".raw_addons_metabox_gallery").find(".custom_upload_image").val();
                var ids = [];
                if(existing_ids) {
                    ids = rtMetaGalleryBtn.closest(".raw_addons_metabox_gallery").find(".custom_upload_image").val().split(',');
                }

                //rtMetaGalleryBtn.closest(".raw_addons_metabox_gallery").find(".custom_preview_images").html('');

                selection.map(function (attachment) {
                    attachment = attachment.toJSON();
                    ids.push(attachment.id);
                    rtMetaGalleryBtn.closest(".raw_addons_metabox_gallery").find(".custom_preview_images").append("<img src=" + attachment.sizes.thumbnail.url + ">");
                });

                rtMetaGalleryBtn.closest(".raw_addons_metabox_gallery").find(".custom_upload_image").val(ids);
                rtMetaGalleryBtn.closest(".raw_addons_metabox_gallery").find(".raw_addons_remove_gallery").show();
            });

            rtMetaGalleryFrame.open();
            return false;
        });


        /*
            rtMetaGalleryFrame.on('open', function (event) {
                var selection = rtMetaGalleryFrame.state().get('selection');
                var ids = rtMetaGalleryBtn.closest(".raw_addons_metabox_gallery").find(".custom_upload_image").val().split(',');

                ids.forEach(function (id) {
                    var attachment = wp.media.attachment(id);
                    attachment.fetch();
                    selection.add(attachment ? [attachment] : []);
                });
            });*/


        $("body").on('click', '.raw_addons_remove_gallery', function (event) {
            event.preventDefault();
            $(this).closest(".raw_addons_metabox_gallery").find(".custom_upload_image").val("");
            $(this).closest(".raw_addons_metabox_gallery").find(".custom_preview_images").html('');
            $(this).closest(".raw_addons_metabox_gallery").find(".raw_addons_remove_gallery").hide();
            return false;
        });


        // File upload field
        $("body").on('click', '.raw_addons_upload_file', function (event) {
            var btnClicked = $(this);
            var custom_uploader = wp.media({
                multiple: false
            }).on("select", function () {
                var attachment = custom_uploader.state().get("selection").first().toJSON();
                console.log(attachment);
                btnClicked.closest(".raw_addons_metabox_file").find(".custom_upload_file").val(attachment.id);
                btnClicked.closest(".raw_addons_metabox_file").find(".custom_preview_file").attr("href", attachment.url).html(attachment.title).show();
                btnClicked.closest(".raw_addons_metabox_file").find(".raw_addons_remove_file_wrap").show();
            }).open();

        });
        $("body").on('click', '.raw_addons_remove_file', function (event) {
            event.preventDefault();
            $(this).closest(".raw_addons_metabox_file").find(".custom_upload_file").val("");
            $(this).closest(".raw_addons_metabox_file").find(".custom_preview_file").attr("href", "#").html("").hide();
            $(this).closest(".raw_addons_metabox_file").find(".raw_addons_remove_file_wrap").hide();
            return false;
        });
    });

    function executePickers($item) {
        if ($item.hasClass('raw-addons-metabox-colorpicker')) {
            $item.wpColorPicker();
        } else if ($item.hasClass('raw-addons-metabox-datepicker')) {
            var options = $.extend(
                {},
                $.datepicker.regional["en-US"],
                {dateFormat: $item.data('format')}
            );
            $item.datepicker(options);
        } else if ($item.hasClass('raw-addons-metabox-timepicker')) {
            $item.timepicker();
        } else if ($item.hasClass('raw-addons-metabox-timepicker-24')) {
            $item.timepicker({'timeFormat': 'H:i'});
        }
    }

    function remove_uploaded_image($item) {
        $item.find(".custom_upload_image").val("").trigger('change');
        $item.find(".custom_preview_image").attr("src", "").hide();
        $item.find(".raw_addons_remove_image_wrap").hide();
    }

    /* Taxonomy Fields adding items ajax fix */
    $(document).ajaxComplete(function (event, request, options) {
        if (request && 4 === request.readyState && 200 === request.status
            && options.data) {

            if (typeof options.data.indexOf == 'undefined') {
                return;
            }

            if (options.data.indexOf('action=add-tag') < 0) {
                return;
            }

            if (typeof wpAjax == 'undefined') {
                return;
            }

            var res = wpAjax.parseAjaxResponse(request.responseXML, 'ajax-response');
            if (!res || res.errors) {
                return;
            }

            // Image upload field
            $("#addtag .raw_addons_metabox_image").each(function () {
                remove_uploaded_image($(this));
            });

            // Number
            $('#addtag input[type="number"]').val('');

            // Select
            $('#addtag select.raw-addons-meta-field').each(function () {
                var value = $(this).find('[selected="selected"]').val();
                if (value) {
                    $(this).val(value);
                }
            });


            return;
        }
    });


}(jQuery));