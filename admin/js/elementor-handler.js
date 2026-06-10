/**
 * Elementor Editor/Frontend Initialization Script for Story Book Block
 */
(function($) {
    'use strict';

    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/story_book_widget.default', function($scope) {
            const container = $scope.find('.story-book-container')[0];
            if (container && typeof window.initStoryBookBlock === 'function') {
                window.initStoryBookBlock(container);
            }
        });
    });
})(jQuery);
