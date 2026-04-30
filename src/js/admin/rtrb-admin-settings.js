(function (window, document, $) {
    'use strict'

    var app = {

        initialize: function () {
            app.tabs()
            $(document).on('click', '#rawadd-admin-settings-save-btn > button', app.saveSettings)
        },

        tabs: function () {
            $('.rawadd-tab-list li a').on('click', function (e) {
                e.preventDefault()
                $('.rawadd-tab-list li a').removeClass('active')
                $(this).addClass('active')
                var tab = $(this).attr('href')
                $('.rawadd-settings-tab-content').removeClass('active')
                $('.rawadd-settings-tabs-wrap').find(tab).addClass('active')
            })
        },

        saveSettings: function (e) {

            e.preventDefault()

            $.ajax({
                url: rawaddAdminSettings.ajaxurl,
                type: 'post',
                data: {
                    action: 'rawadd_save_block_settings',
                    _wpnonce: rawaddAdminSettings.nonce,
                    all_blocks: rawaddAdminSettings.all_blocks,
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
