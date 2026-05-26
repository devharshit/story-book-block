import { useBlockProps, InnerBlocks, InspectorControls, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { PanelBody, SelectControl, RangeControl, Button, BaseControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

export default function Edit({ attributes, setAttributes }) {
    const {
        backgroundType,
        backgroundColor,
        backgroundImage,
        backgroundVideo,
        overlayOpacity,
        overlayColor,
        backgroundSize
    } = attributes;

    const blockProps = useBlockProps({
        className: 'story-book-slide-edit',
        style: {
            backgroundColor: backgroundType === 'color' ? backgroundColor : '#111111',
            backgroundImage: backgroundType === 'image' && backgroundImage ? `url(${backgroundImage})` : 'none',
            backgroundSize: backgroundType === 'image' ? backgroundSize : 'cover',
            backgroundPosition: 'center',
            backgroundRepeat: 'no-repeat',
        }
    });

    const TEMPLATE = [
        [ 'core/heading', { 
            level: 2, 
            placeholder: __('Slide Heading', 'story-book-block'),
            content: __('Slide Title', 'story-book-block'),
            textColor: 'white',
            style: { typography: { fontSize: '26px', fontWeight: 'bold' } }
        } ],
        [ 'core/paragraph', { 
            placeholder: __('Write a brief caption or highlight here...', 'story-book-block'),
            content: __('Write a brief caption or highlight details here...', 'story-book-block'),
            textColor: 'white',
            style: { typography: { fontSize: '13px' } }
        } ],
        [ 'core/buttons', { layout: { type: 'flex', justify: 'center' } }, [
            [ 'core/button', { 
                text: __('Learn More', 'story-book-block'),
                style: { border: { radius: '30px' } } 
            } ]
        ] ]
    ];

    const selectImage = (media) => {
        setAttributes({
            backgroundImage: media.url,
            backgroundImageId: media.id,
        });
    };

    const selectVideo = (media) => {
        setAttributes({
            backgroundVideo: media.url,
            backgroundVideoId: media.id,
        });
    };

    const removeImage = () => {
        setAttributes({
            backgroundImage: '',
            backgroundImageId: 0
        });
    };

    const removeVideo = () => {
        setAttributes({
            backgroundVideo: '',
            backgroundVideoId: 0
        });
    };

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Slide Background Settings', 'story-book-block')} initialOpen={true}>
                    <SelectControl
                        label={__('Background Type', 'story-book-block')}
                        value={backgroundType}
                        options={[
                            { label: __('Solid Color', 'story-book-block'), value: 'color' },
                            { label: __('Image Background', 'story-book-block'), value: 'image' },
                            { label: __('Video Background', 'story-book-block'), value: 'video' },
                        ]}
                        onChange={(value) => setAttributes({ backgroundType: value })}
                    />

                    {(backgroundType === 'image' || backgroundType === 'video') && (
                        <SelectControl
                            label={__('Background Media Size', 'story-book-block')}
                            value={backgroundSize}
                            options={[
                                { label: __('Cover (Fill Screen)', 'story-book-block'), value: 'cover' },
                                { label: __('Contain (Fit Inside)', 'story-book-block'), value: 'contain' },
                                { label: __('Auto (Original Size)', 'story-book-block'), value: 'auto' },
                            ]}
                            onChange={(value) => setAttributes({ backgroundSize: value })}
                        />
                    )}

                    {backgroundType === 'color' && (
                        <div style={{ marginBottom: '15px' }}>
                            <label style={{ display: 'block', marginBottom: '5px', fontSize: '11px', fontWeight: 'bold' }}>Solid Background Color</label>
                            <input 
                                type="color" 
                                value={backgroundColor} 
                                onChange={(e) => setAttributes({ backgroundColor: e.target.value })}
                                style={{ width: '100%', height: '36px', border: '1px solid #ccc', borderRadius: '4px', cursor: 'pointer' }}
                            />
                        </div>
                    )}

                    {backgroundType === 'image' && (
                        <div style={{ marginBottom: '15px' }}>
                            <MediaUploadCheck>
                                <MediaUpload
                                    onSelect={selectImage}
                                    allowedTypes={['image']}
                                    value={attributes.backgroundImageId}
                                    render={({ open }) => (
                                        <BaseControl label={__('Background Image', 'story-book-block')}>
                                            {backgroundImage ? (
                                                <div className="sb-media-preview-container" style={{ margin: '8px 0' }}>
                                                    <img src={backgroundImage} style={{ width: '100%', maxHeight: '120px', objectFit: 'cover', borderRadius: '4px' }} alt="" />
                                                    <div style={{ display: 'flex', gap: '8px', marginTop: '8px' }}>
                                                        <Button isSecondary onClick={open}>{__('Replace Image', 'story-book-block')}</Button>
                                                        <Button isDestructive onClick={removeImage}>{__('Remove', 'story-book-block')}</Button>
                                                    </div>
                                                </div>
                                            ) : (
                                                <Button isPrimary onClick={open} style={{ width: '100%', justifyContent: 'center' }}>
                                                    {__('Select Image', 'story-book-block')}
                                                </Button>
                                            )}
                                        </BaseControl>
                                    )}
                                />
                            </MediaUploadCheck>
                        </div>
                    )}

                    {backgroundType === 'video' && (
                        <div style={{ marginBottom: '15px' }}>
                            <MediaUploadCheck>
                                <MediaUpload
                                    onSelect={selectVideo}
                                    allowedTypes={['video']}
                                    value={attributes.backgroundVideoId}
                                    render={({ open }) => (
                                        <BaseControl label={__('Background Video', 'story-book-block')}>
                                            {backgroundVideo ? (
                                                <div className="sb-media-preview-container" style={{ margin: '8px 0' }}>
                                                    <video src={backgroundVideo} style={{ width: '100%', maxHeight: '120px', objectFit: 'cover', borderRadius: '4px' }} muted autoplay playsinline />
                                                    <div style={{ display: 'flex', gap: '8px', marginTop: '8px' }}>
                                                        <Button isSecondary onClick={open}>{__('Replace Video', 'story-book-block')}</Button>
                                                        <Button isDestructive onClick={removeVideo}>{__('Remove', 'story-book-block')}</Button>
                                                    </div>
                                                </div>
                                            ) : (
                                                <Button isPrimary onClick={open} style={{ width: '100%', justifyContent: 'center' }}>
                                                    {__('Select Video', 'story-book-block')}
                                                </Button>
                                            )}
                                        </BaseControl>
                                    )}
                                />
                            </MediaUploadCheck>
                        </div>
                    )}

                    <hr style={{ border: 'none', borderBottom: '1px solid #ddd', margin: '20px 0' }} />

                    <div style={{ marginBottom: '15px' }}>
                        <label style={{ display: 'block', marginBottom: '5px', fontSize: '11px', fontWeight: 'bold' }}>Overlay Color</label>
                        <input 
                            type="color" 
                            value={overlayColor} 
                            onChange={(e) => setAttributes({ overlayColor: e.target.value })}
                            style={{ width: '100%', height: '36px', border: '1px solid #ccc', borderRadius: '4px', cursor: 'pointer' }}
                        />
                    </div>

                    <RangeControl
                        label={__('Overlay Opacity (%)', 'story-book-block')}
                        value={overlayOpacity}
                        onChange={(value) => setAttributes({ overlayOpacity: value })}
                        min={0}
                        max={100}
                    />
                </PanelBody>
            </InspectorControls>

            <div {...blockProps}>
                {/* Visual Video Background Preview in Editor */}
                {backgroundType === 'video' && backgroundVideo && (
                    <video src={backgroundVideo} className="story-book-bg-video-editor" muted autoPlay loop playsInline style={{ position: 'absolute', top: 0, left: 0, width: '100%', height: '100%', objectFit: backgroundSize === 'auto' ? 'none' : backgroundSize, zIndex: 1, pointerEvents: 'none' }} />
                )}

                {/* Dark Overlay Layer for readability */}
                <div 
                    className="story-book-slide-overlay-editor" 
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

                {/* Main Content Area */}
                <div className="story-book-slide-content-editor" style={{ position: 'relative', zIndex: 3, padding: '20px', height: '100%', display: 'flex', flexDirection: 'column', justifyContent: 'flex-end', width: '100%' }}>
                    <InnerBlocks
                        template={TEMPLATE}
                        templateLock={false}
                    />
                </div>
            </div>
        </>
    );
}
