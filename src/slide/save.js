import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';

export default function Save({ attributes }) {
    const {
        backgroundType,
        backgroundColor,
        backgroundImage,
        backgroundVideo,
        overlayOpacity,
        overlayColor,
        backgroundSize
    } = attributes;

    const styles = {};

    if (backgroundType === 'color') {
        styles.backgroundColor = backgroundColor;
    } else if (backgroundType === 'image' && backgroundImage) {
        styles.backgroundImage = `url(${backgroundImage})`;
        styles.backgroundSize = backgroundSize;
        styles.backgroundPosition = 'center';
        styles.backgroundRepeat = 'no-repeat';
    }

    const blockProps = useBlockProps.save({
        className: 'swiper-slide story-book-slide',
        style: styles
    });

    return (
        <div {...blockProps}>
            {/* Background Video Elements */}
            {backgroundType === 'video' && backgroundVideo && (
                <video 
                    className="story-book-bg-video" 
                    src={backgroundVideo} 
                    muted 
                    autoPlay 
                    loop 
                    playsInline 
                    style={{
                        position: 'absolute',
                        top: 0,
                        left: 0,
                        width: '100%',
                        height: '100%',
                        objectFit: backgroundSize === 'auto' ? 'none' : backgroundSize,
                        zIndex: 1,
                        pointerEvents: 'none'
                    }}
                />
            )}

            {/* Backdrop Visual Readable Overlay */}
            <div 
                className="story-book-slide-overlay" 
                style={{
                    position: 'absolute',
                    top: 0,
                    left: 0,
                    width: '100%',
                    height: '100%',
                    backgroundColor: overlayColor,
                    opacity: overlayOpacity / 100,
                    zIndex: 2,
                    pointerEvents: 'none'
                }}
            />

            {/* Text and Button Layer */}
            <div className="story-book-slide-content" style={{ position: 'relative', zIndex: 3 }}>
                <InnerBlocks.Content />
            </div>
        </div>
    );
}
