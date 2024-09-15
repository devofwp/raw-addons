'use strict';
(function ($) {
    jQuery(document).ready(function ($) {

        // ColorPicker, Datepicker, Timepicker
        $(".dowp-metabox-picker").each(function () {
            // Exclude first hidden repeater field
            if (!$(this).parents('.dowp-postmeta-repeater.repeater-init').length) {
                executePickers($(this));
            }
        });

        // Multi Select
        $(".dowp-multi-select").select2();
        $(document).on('widget-updated', function (event) {
            $(".dowp-multi-select").select2();
        });


        // initialize conditionals
        $(".dowp-postmeta-container .dowp-postmeta-dependent").each(function () {
            var name = $(this).data('required');
            var value = $(this).data('required-value');
            let newName = name.replace(/\[/g, '\\[').replace(/\]/g, '\\]');
            var fieldValue = $(".dowp-meta-field[name=" + newName + "]").val();
            //action
            if (value != fieldValue) {
                $(this).hide();
            }
        });

        // radio field onchange conditional
        $(".dowp-postmeta-container .has-condition .dowp-meta-field").on('change', function () {
            var name = $(this).attr('name');
            var value = $(this).val();

            // hide
            $('.dowp-postmeta-container tr[data-required="' + name + '"]')
                .filter(function () {
                    return $(this).data("required-value") != value;
                }).hide();

            // show
            $('.dowp-postmeta-container tr[data-required="' + name + '"]')
                .filter(function () {
                    return $(this).data("required-value") == value;
                }).show();

        });

        /*

 $(".dowp-postmeta-container .dowp-postmeta-dependent").each(function () {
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


        $(".dowp-postmeta-container input[type=radio]").on('change', function () {
            var name = $(this).attr('name');
            var value = $(this).val();

            // hide
            $('.dowp-postmeta-container tr[data-required="' + name + '"]')
                .filter(function () {
                    return $(this).data("required-value") != value;
                }).hide();

            // show
            $('.dowp-postmeta-container tr[data-required="' + name + '"]')
                .filter(function () {
                    return $(this).data("required-value") == value;
                }).show();

        });
*/
        /*Repeater*/

        // Generate close button
        var repeaterCloseHtml = '<a class="dowp-postmeta-repeater-close"></a>'
        $(".dowp-postmeta-repeater tr:last-child td").append(repeaterCloseHtml);

        // Close button action
        $(".dowp-postmeta-repeater-wrap").on('click', '.dowp-postmeta-repeater-close', function (event) {
            $(this).closest('.dowp-postmeta-repeater').fadeOut("fast", function () {
                $(this).remove();
            })
        });

        // Add more button action
        $(".dowp-postmeta-container .dowp-postmeta-repeater-addmore").on('click', 'button', function (event) {

            // Num Data
            var $wrapper = $(this).closest('.dowp-postmeta-repeater-wrap');
            var oldNum = $wrapper.data('num');
            var newNum = oldNum + 1;
            $wrapper.data('num', newNum);

            // Generate contents
            var $repeaterContent = $wrapper.find(".dowp-postmeta-repeater.repeater-init");

            var inputField = $wrapper.data('fieldname');
            ;

            inputField = inputField.split('[')[0];
            var replaceString = inputField + '\\[hidden\\]';
            var replaceWith = inputField + '[' + oldNum + ']';
            var replaceString = new RegExp(replaceString, "g");

            var repeaterHtml = $repeaterContent[0].innerHTML.replace(replaceString, replaceWith);

            var newElement = document.createElement('table');
            newElement.className = 'dowp-postmeta-repeater';
            newElement.innerHTML = repeaterHtml;

            // Execute contents
            $(this).closest('.dowp-postmeta-repeater-addmore').before(newElement);

            // Execute Pickers
            $(newElement).find(".dowp-metabox-picker").each(function () {
                executePickers($(this));
            });

            return false;
        });

        // Enable Sortable
        $(".dowp-postmeta-repeater-wrap").sortable({
            items: '.dowp-postmeta-repeater',
            cursor: "move"
        });

        // Image upload field
        $("body").on('click', '.dowp_upload_image', function (event) {
            var btnClicked = $(this);
            var custom_uploader = wp.media({
                multiple: false
            }).on("select", function () {
                var attachment = custom_uploader.state().get("selection").first().toJSON();
                btnClicked.closest(".dowp_metabox_image").find(".custom_upload_image").val(attachment.id).trigger('change');
                btnClicked.closest(".dowp_metabox_image").find(".custom_preview_image").attr("src", attachment.url).show();
                btnClicked.closest(".dowp_metabox_image").find(".dowp_remove_image_wrap").show();

            }).open();
        });
        $("body").on('click', '.dowp_remove_image', function (event) {
            event.preventDefault();
            remove_uploaded_image($(this).closest(".dowp_metabox_image"));
            return false;
        });

        // Gallery upload field
        var rtMetaGalleryFrame;
        var rtMetaGalleryBtn;

        $("body").on('click', '.dowp_upload_gallery', function (event) {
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
                var existing_ids = rtMetaGalleryBtn.closest(".dowp_metabox_gallery").find(".custom_upload_image").val();
                var ids = [];
                if(existing_ids) {
                    ids = rtMetaGalleryBtn.closest(".dowp_metabox_gallery").find(".custom_upload_image").val().split(',');
                }

                //rtMetaGalleryBtn.closest(".dowp_metabox_gallery").find(".custom_preview_images").html('');

                selection.map(function (attachment) {
                    attachment = attachment.toJSON();
                    ids.push(attachment.id);
                    rtMetaGalleryBtn.closest(".dowp_metabox_gallery").find(".custom_preview_images").append("<img src=" + attachment.sizes.thumbnail.url + ">");
                });

                rtMetaGalleryBtn.closest(".dowp_metabox_gallery").find(".custom_upload_image").val(ids);
                rtMetaGalleryBtn.closest(".dowp_metabox_gallery").find(".dowp_remove_gallery").show();
            });

            rtMetaGalleryFrame.open();
            return false;
        });


        /*
            rtMetaGalleryFrame.on('open', function (event) {
                var selection = rtMetaGalleryFrame.state().get('selection');
                var ids = rtMetaGalleryBtn.closest(".dowp_metabox_gallery").find(".custom_upload_image").val().split(',');

                ids.forEach(function (id) {
                    var attachment = wp.media.attachment(id);
                    attachment.fetch();
                    selection.add(attachment ? [attachment] : []);
                });
            });*/


        $("body").on('click', '.dowp_remove_gallery', function (event) {
            event.preventDefault();
            $(this).closest(".dowp_metabox_gallery").find(".custom_upload_image").val("");
            $(this).closest(".dowp_metabox_gallery").find(".custom_preview_images").html('');
            $(this).closest(".dowp_metabox_gallery").find(".dowp_remove_gallery").hide();
            return false;
        });


        // File upload field
        $("body").on('click', '.dowp_upload_file', function (event) {
            var btnClicked = $(this);
            var custom_uploader = wp.media({
                multiple: false
            }).on("select", function () {
                var attachment = custom_uploader.state().get("selection").first().toJSON();
                console.log(attachment);
                btnClicked.closest(".dowp_metabox_file").find(".custom_upload_file").val(attachment.id);
                btnClicked.closest(".dowp_metabox_file").find(".custom_preview_file").attr("href", attachment.url).html(attachment.title).show();
                btnClicked.closest(".dowp_metabox_file").find(".dowp_remove_file_wrap").show();
            }).open();

        });
        $("body").on('click', '.dowp_remove_file', function (event) {
            event.preventDefault();
            $(this).closest(".dowp_metabox_file").find(".custom_upload_file").val("");
            $(this).closest(".dowp_metabox_file").find(".custom_preview_file").attr("href", "#").html("").hide();
            $(this).closest(".dowp_metabox_file").find(".dowp_remove_file_wrap").hide();
            return false;
        });
    });

    function executePickers($item) {
        if ($item.hasClass('dowp-metabox-colorpicker')) {
            $item.wpColorPicker();
        } else if ($item.hasClass('dowp-metabox-datepicker')) {
            var options = $.extend(
                {},
                $.datepicker.regional["en-US"],
                {dateFormat: $item.data('format')}
            );
            $item.datepicker(options);
        } else if ($item.hasClass('dowp-metabox-timepicker')) {
            $item.timepicker();
        } else if ($item.hasClass('dowp-metabox-timepicker-24')) {
            $item.timepicker({'timeFormat': 'H:i'});
        }
    }

    function remove_uploaded_image($item) {
        $item.find(".custom_upload_image").val("").trigger('change');
        $item.find(".custom_preview_image").attr("src", "").hide();
        $item.find(".dowp_remove_image_wrap").hide();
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
            $("#addtag .dowp_metabox_image").each(function () {
                remove_uploaded_image($(this));
            });

            // Number
            $('#addtag input[type="number"]').val('');

            // Select
            $('#addtag select.dowp-meta-field').each(function () {
                var value = $(this).find('[selected="selected"]').val();
                if (value) {
                    $(this).val(value);
                }
            });


            return;
        }
    });


}(jQuery));