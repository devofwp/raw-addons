(function (window, document, $) {
    'use strict'

    var app = {

        initialize: function () {
            app.tabs()
            $(document).on('click', '#foodmenu-admin-settings-save-btn > button', app.saveSettings)
        },

        tabs: function () {
            $('.foodmenu-tab-list li a').on('click', function (e) {
                e.preventDefault()
                $('.foodmenu-tab-list li a').removeClass('active')
                $(this).addClass('active')
                var tab = $(this).attr('href')
                $('.foodmenu-settings-tab-content').removeClass('active')
                $('.foodmenu-settings-tabs-wrap').find(tab).addClass('active')
            })
        },

        saveSettings: function (e) {

            e.preventDefault()

            $.ajax({
                url: foodmenuAdminSettings.ajaxurl,
                type: 'post',
                data: {
                    action: 'foodmenu_save_block_settings',
                    _wpnonce: foodmenuAdminSettings.nonce,
                    all_blocks: foodmenuAdminSettings.all_blocks,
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
