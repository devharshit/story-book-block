import { useBlockProps, InnerBlocks, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, SelectControl, RangeControl, PanelRow } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

export default function Edit({ attributes, setAttributes }) {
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

    // Retrieve global defaults loaded via wp_localize_script
    const globalDefaults = window.storyBookDefaults || {
        autoplay: true,
        speed: 5000,
        transition: 'cube',
        navigation: 'progress-arrows',
        textColor: '#ffffff',
        progressColor: '#3b82f6',
        fontFamily: 'Outfit',
        borderRadius: 16,
        desktopWidth: '400px',
        shadow: true,
    };

    const blockProps = useBlockProps({
        className: 'story-book-editor-container',
        style: {
            borderRadius: borderRadius === -1 ? `${globalDefaults.borderRadius}px` : `${borderRadius}px`,
            maxWidth: desktopWidth === 'default' ? globalDefaults.desktopWidth : desktopWidth,
            fontFamily: fontFamily === 'default' ? globalDefaults.fontFamily : fontFamily,
            color: textColor || globalDefaults.textColor,
        }
    });

    const ALLOWED_BLOCKS = [ 'story-book-block/slide' ];
    const TEMPLATE = [
        [ 'story-book-block/slide', { backgroundColor: '#1e1b4b' } ],
        [ 'story-book-block/slide', { backgroundColor: '#0f172a' } ]
    ];

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Story Performance Settings', 'story-book-block')} initialOpen={true}>
                    <SelectControl
                        label={__('Auto Play Stories', 'story-book-block')}
                        value={autoplay}
                        options={[
                            { label: `Inherit Default (${globalDefaults.autoplay ? 'On' : 'Off'})`, value: 'default' },
                            { label: __('Autoplay On', 'story-book-block'), value: 'yes' },
                            { label: __('Autoplay Off', 'story-book-block'), value: 'no' },
                        ]}
                        onChange={(value) => setAttributes({ autoplay: value })}
                    />
                    
                    <RangeControl
                        label={__('Slide Duration (ms)', 'story-book-block')}
                        help={__('0 means inherit global setting', 'story-book-block')}
                        value={speed || 0}
                        onChange={(value) => setAttributes({ speed: value })}
                        min={0}
                        max={20000}
                        step={500}
                    />
                </PanelBody>

                <PanelBody title={__('Visual Transitions & Navigation', 'story-book-block')} initialOpen={false}>
                    <SelectControl
                        label={__('Transition Effect', 'story-book-block')}
                        value={transition}
                        options={[
                            { label: `Inherit Default (${globalDefaults.transition})`, value: 'default' },
                            { label: __('Classic Slide', 'story-book-block'), value: 'slide' },
                            { label: __('Smooth Fade', 'story-book-block'), value: 'fade' },
                            { label: __('3D Cube Rotation', 'story-book-block'), value: 'cube' },
                            { label: __('3D Card Flip', 'story-book-block'), value: 'flip' },
                        ]}
                        onChange={(value) => setAttributes({ transition: value })}
                    />

                    <SelectControl
                        label={__('Navigation Layout', 'story-book-block')}
                        value={navigation}
                        options={[
                            { label: `Inherit Default (${globalDefaults.navigation})`, value: 'default' },
                            { label: __('Top Progress Lines Only', 'story-book-block'), value: 'progress' },
                            { label: __('Progress + Desktop Arrows', 'story-book-block'), value: 'progress-arrows' },
                            { label: __('Progress + Bullet Dots', 'story-book-block'), value: 'progress-dots' },
                            { label: __('Hidden (Swipe/Tap Only)', 'story-book-block'), value: 'none' },
                        ]}
                        onChange={(value) => setAttributes({ navigation: value })}
                    />
                </PanelBody>

                <PanelBody title={__('Layout & Dimensions', 'story-book-block')} initialOpen={false}>
                    <SelectControl
                        label={__('Desktop Container Layout', 'story-book-block')}
                        value={desktopWidth}
                        options={[
                            { label: `Inherit Default (${globalDefaults.desktopWidth})`, value: 'default' },
                            { label: __('Mobile Phone Simulator (400px Wide)', 'story-book-block'), value: '400px' },
                            { label: __('Tablet Layout (600px Wide)', 'story-book-block'), value: '600px' },
                            { label: __('Full Width Responsive', 'story-book-block'), value: '100%' },
                        ]}
                        onChange={(value) => setAttributes({ desktopWidth: value })}
                    />

                    <RangeControl
                        label={__('Container Rounded Edges (px)', 'story-book-block')}
                        help={__('-1 means inherit global default', 'story-book-block')}
                        value={borderRadius}
                        onChange={(value) => setAttributes({ borderRadius: value })}
                        min={-1}
                        max={60}
                    />

                    <SelectControl
                        label={__('Drop Shadow & Elevation', 'story-book-block')}
                        value={shadow}
                        options={[
                            { label: `Inherit Default (${globalDefaults.shadow ? 'Yes' : 'No'})`, value: 'default' },
                            { label: __('Enable Shadow', 'story-book-block'), value: 'yes' },
                            { label: __('Disable Shadow', 'story-book-block'), value: 'no' },
                        ]}
                        onChange={(value) => setAttributes({ shadow: value })}
                    />
                </PanelBody>

                <PanelBody title={__('Colors & Fonts Override', 'story-book-block')} initialOpen={false}>
                    <SelectControl
                        label={__('Typography Family', 'story-book-block')}
                        value={fontFamily}
                        options={[
                            { label: `Inherit Default (${globalDefaults.fontFamily})`, value: 'default' },
                            { label: __('Outfit (Modern)', 'story-book-block'), value: 'Outfit' },
                            { label: __('Inter (Clean)', 'story-book-block'), value: 'Inter' },
                            { label: __('Playfair Display (Classy Serif)', 'story-book-block'), value: 'Playfair Display' },
                            { label: __('Theme Fonts', 'story-book-block'), value: 'inherit' },
                        ]}
                        onChange={(value) => setAttributes({ fontFamily: value })}
                    />
                    
                    <RangeControl
                        label={__('Custom Text Color (Hex)', 'story-book-block')}
                        help={__('Input custom text color or leave empty for default', 'story-book-block')}
                        value={textColor ? 1 : 0}
                        max={1}
                        onChange={(val) => {
                            if (!val) setAttributes({ textColor: '' });
                        }}
                    />
                    { (textColor !== undefined) && (
                        <div style={{ marginBottom: '15px' }}>
                            <label style={{ display: 'block', marginBottom: '5px', fontSize: '11px', fontWeight: 'bold' }}>Text Color</label>
                            <input 
                                type="color" 
                                value={textColor || globalDefaults.textColor} 
                                onChange={(e) => setAttributes({ textColor: e.target.value })}
                                style={{ width: '100%', height: '36px', border: '1px solid #ccc', borderRadius: '4px', cursor: 'pointer' }}
                            />
                        </div>
                    )}

                    <RangeControl
                        label={__('Custom Progress Color (Hex)', 'story-book-block')}
                        help={__('Input custom progress line color or leave empty for default', 'story-book-block')}
                        value={progressColor ? 1 : 0}
                        max={1}
                        onChange={(val) => {
                            if (!val) setAttributes({ progressColor: '' });
                        }}
                    />
                    { (progressColor !== undefined) && (
                        <div>
                            <label style={{ display: 'block', marginBottom: '5px', fontSize: '11px', fontWeight: 'bold' }}>Progress Accent Color</label>
                            <input 
                                type="color" 
                                value={progressColor || globalDefaults.progressColor} 
                                onChange={(e) => setAttributes({ progressColor: e.target.value })}
                                style={{ width: '100%', height: '36px', border: '1px solid #ccc', borderRadius: '4px', cursor: 'pointer' }}
                            />
                        </div>
                    )}
                </PanelBody>
            </InspectorControls>

            <div {...blockProps}>
                <div className="story-book-editor-header">
                    <span className="story-book-badge">{__('Story Book Container Editor', 'story-book-block')}</span>
                    <span className="story-book-indicator">
                        {__('Configured Transition: ', 'story-book-block')} 
                        <strong>{transition === 'default' ? globalDefaults.transition : transition}</strong>
                    </span>
                </div>
                
                <div className="story-book-editor-slides">
                    <InnerBlocks
                        allowedBlocks={ALLOWED_BLOCKS}
                        template={TEMPLATE}
                        orientation="horizontal"
                    />
                </div>
                
                <div className="story-book-editor-footer">
                    {__('Swipe/Tap visual rotation is activated on the frontend public page.', 'story-book-block')}
                </div>
            </div>
        </>
    );
}
