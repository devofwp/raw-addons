(function(global, factory) {
    "use strict";

    // Check if module system is available
    if (typeof module === "object" && typeof module.exports === "object") {
        module.exports = global.document ? factory(global, true) : function(w) {
            if (!w.document) {
                throw new Error("jQuery requires a window with a document");
            }
            return factory(w);
        };
    }
})(typeof window !== "undefined" ? window : this, function(window, noGlobal) {
    "use strict";

    (function($) {
        $.breakingNews = function(element, options) {
            var defaults = {
                effect: "scroll",
                direction: "ltr",
                height: 40,
                fontSize: "default",
                themeColor: "default",
                background: "default",
                borderWidth: 1,
                radius: 2,
                source: "html",
                rss2jsonApiKey: "",
                play: true,
                delayTimer: 4000,
                scrollSpeed: 2,
                stopOnHover: true,
                position: "auto",
                zIndex: 99999
            };

            var plugin = this;
            plugin.settings = {};
            var $container = $(element);
            var $label = $container.children(".ticker-label");
            var $newsWrapper = $container.children(".ticker-news");
            var $newsList = $newsWrapper.children("ul");
            var $newsItems = $newsList.children("li");
            var $controls = $container.children(".ticker-controls");
            var $prevButton = $controls.find(".bn-prev").parent();
            var $playPauseButton = $controls.find(".ticker-action").parent();
            var $nextButton = $controls.find(".bn-next").parent();

            var isPaused = false;
            var isAnimating = true;
            var totalItems = $newsItems.length;
            var currentIndex = 0;
            var interval;

            var initializeStyles = function() {
                if ($label.length > 0) {
                    if (plugin.settings.direction === "rtl") {
                        $newsWrapper.css({ right: $label.outerWidth() });
                    } else {
                        $newsWrapper.css({ left: $label.outerWidth() });
                    }
                }
            };

            var startScrolling = function() {
                var marginLeft = parseFloat($newsList.css("marginLeft"));
                marginLeft -= plugin.settings.scrollSpeed / 2;
                $newsList.css({ marginLeft: marginLeft });

                if (marginLeft <= -$newsList.find("li:first-child").outerWidth()) {
                    $newsList.find("li:first-child").appendTo($newsList);
                    $newsList.css({ marginLeft: 0 });
                }

                if (!isPaused) {
                    requestAnimationFrame(startScrolling);
                }
            };

            var playTicker = function() {
                isPaused = false;
                if (plugin.settings.effect === "scroll") {
                    requestAnimationFrame(startScrolling);
                } else {
                    interval = setInterval(function() {
                        plugin.next();
                    }, plugin.settings.delayTimer);
                }
            };

            var pauseTicker = function() {
                isPaused = true;
                clearInterval(interval);
            };

            plugin.init = function() {
                plugin.settings = $.extend({}, defaults, options);

                initializeStyles();
                playTicker();

                // Hover event to pause on hover
                $container.on("mouseenter", function() {
                    if (plugin.settings.stopOnHover) {
                        pauseTicker();
                    }
                });

                $container.on("mouseleave", function() {
                    if (plugin.settings.play) {
                        playTicker();
                    }
                });

                $nextButton.on("click", function() {
                    pauseTicker();
                    plugin.next();
                });

                $prevButton.on("click", function() {
                    pauseTicker();
                    plugin.prev();
                });

                $playPauseButton.on("click", function() {
                    if (isPaused) {
                        playTicker();
                    } else {
                        pauseTicker();
                    }
                });
            };

            plugin.next = function() {
                if (plugin.settings.effect === "scroll") {
                    var firstItemWidth = $newsList.find("li:first-child").outerWidth();
                    $newsList.animate({ marginLeft: -firstItemWidth }, 300, function() {
                        $newsList.find("li:first-child").appendTo($newsList);
                        $newsList.css({ marginLeft: 0 });
                    });
                } else {
                    currentIndex++;
                    if (currentIndex >= totalItems) {
                        currentIndex = 0;
                    }
                    $newsItems.hide().eq(currentIndex).fadeIn();
                }
            };

            plugin.prev = function() {
                if (plugin.settings.effect === "scroll") {
                    var lastItemWidth = $newsList.find("li:last-child").outerWidth();
                    $newsList.css({ marginLeft: -lastItemWidth });
                    $newsList.find("li:last-child").prependTo($newsList);
                    $newsList.animate({ marginLeft: 0 }, 300);
                } else {
                    currentIndex--;
                    if (currentIndex < 0) {
                        currentIndex = totalItems - 1;
                    }
                    $newsItems.hide().eq(currentIndex).fadeIn();
                }
            };

            plugin.init();
        };

        $.fn.breakingNews = function(options) {
            return this.each(function() {
                if (!$.data(this, "breakingNews")) {
                    var instance = new $.breakingNews(this, options);
                    $.data(this, "breakingNews", instance);
                }
            });
        };
    })(jQuery);
});
