(function (window, document, $) {
    'use strict'

    var app = {

        initialize: function () {
            app.tabs()
            $(document).on('click', '#raw-addons-admin-settings-save-btn > button', app.saveSettings)
        },

        tabs: function () {
            $('.raw-addons-tab-list li a').on('click', function (e) {
                e.preventDefault()
                $('.raw-addons-tab-list li a').removeClass('active')
                $(this).addClass('active')
                var tab = $(this).attr('href')
                $('.raw-addons-settings-tab-content').removeClass('active')
                $('.raw-addons-settings-tabs-wrap').find(tab).addClass('active')
            })
        },

        saveSettings: function (e) {

            e.preventDefault()

            $.ajax({
                url: rawaddonsAdminSettings.ajaxurl,
                type: 'post',
                data: {
                    action: 'raw_addons_save_block_settings',
                    _wpnonce: rawaddonsAdminSettings.nonce,
                    all_blocks: rawaddonsAdminSettings.all_blocks,
                },
                success: function (data) {
                    swal({
                        text: 'Successfully saved!',
                        icon: 'success',
                        timer: 1000,
                        button: false,
                    })
                },
                error: function () {
                    swal({
                        title: 'Error!',
                        text: 'You clicked the Ok!',
                        icon: 'error',
                        timer: 1000,
                        buttons: 'Ok',
                    })
                },

            })
            return false
        },

    }

    $(document).ready(app.initialize)
    return app
})(window, document, jQuery)
