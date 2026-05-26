import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';

export default function Save({ attributes }) {
    const {
        autoplay,
        speed,
        transition,
        navigation,
        textColor,
        progressColor,
        fontFamily,
        borderRadius,
        desktopWidth,
        shadow
    } = attributes;

    const blockProps = useBlockProps.save({
        className: 'story-book-container swiper',
        'data-autoplay': autoplay,
        'data-speed': speed,
        'data-transition': transition,
        'data-navigation': navigation,
        'data-text-color': textColor,
        'data-progress-color': progressColor,
        'data-font-family': fontFamily,
        'data-border-radius': borderRadius,
        'data-desktop-width': desktopWidth,
        'data-shadow': shadow,
    });

    return (
        <div {...blockProps}>
            {/* Dynamic Progress Bars (Will be generated on the fly by frontend JS) */}
            <div className="story-book-progress-wrapper"></div>

            {/* Swiper Slides Wrapper */}
            <div className="swiper-wrapper">
                <InnerBlocks.Content />
            </div>

            {/* Side Tap Interaction Areas for Mobile Story Feel */}
            <div className="story-book-tap-left" title="Previous Slide"></div>
            <div className="story-book-tap-right" title="Next Slide"></div>

            {/* Navigation Elements (Optionally activated by Swiper init) */}
            <div className="swiper-button-prev story-book-prev-btn"></div>
            <div className="swiper-button-next story-book-next-btn"></div>
            
            {/* Pagination Bullet Elements */}
            <div className="swiper-pagination story-book-pagination"></div>
        </div>
    );
}
