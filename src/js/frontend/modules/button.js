import $ from '../core/jq.js';

export function init() {
    $('.raw-addons-btn-ripple .raw-addons-btn').each(function () {
        const $btn = $(this);

        console.log('ripple')
        $btn.on('mouseenter', function (e) {
            const offset = $btn.offset();
            const x = e.pageX - offset.left;
            const y = e.pageY - offset.top;

            $btn.find('.ripple').remove();

            const $ripple = $("<span class='ripple'></span>").css({
                position: 'absolute',
                left: `${x}px`,
                top: `${y}px`,
            });

            $btn.append($ripple);

            setTimeout(() => $ripple.remove(), 1000);
        });

        $btn.on('mouseleave', function () {
            $btn.find('.ripple').remove();
        });
    });
}
