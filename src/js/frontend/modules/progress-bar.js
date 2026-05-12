import $ from '../core/jq.js';

export function init() {
    let counter = true;

    $('.counter-appear').on('appear', function () {
        if (!counter) return;

        $('.skill-per').each(function () {
            const $this = $(this);
            const per = $this.attr('data-per');
            $this.css('width', `${per}%`);
            $({ animatedValue: 0 }).animate(
                { animatedValue: per },
                {
                    duration: 500,
                    step() {
                        $this.attr('data-per', `${Math.floor(this.animatedValue)}%`);
                    },
                    complete() {
                        $this.attr('data-per', `${Math.floor(this.animatedValue)}%`);
                    },
                }
            );
        });

        counter = false;
    });
}
