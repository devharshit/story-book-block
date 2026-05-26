<?php
/**
 * Plugin Name:       Story Book Block - Swipeable Presentations with Rotation
 * Plugin URI:        https://github.com/story-book-block
 * Description:       A block-based storybook presentation plugin with rotation. Inspired by Instagram Stories, optimized for mobile-first screens.
 * Version:           1.0.0
 * Author:            harshitmshingala
 * Author URI:        https://profiles.wordpress.org/harshitmshingala/
 * Contributors:      harshitmshingala, shingalainfotech
 * Text Domain:       story-book-block
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Define Constants
define( 'STORY_BOOK_BLOCK_PATH', plugin_dir_path( __FILE__ ) );
define( 'STORY_BOOK_BLOCK_URL', plugin_dir_url( __FILE__ ) );

/**
 * Register Gutenberg Blocks
 */
function story_book_block_register_blocks() {
    // Check if build directories exist
    if ( file_exists( STORY_BOOK_BLOCK_PATH . 'build/storybook/block.json' ) ) {
        register_block_type_from_metadata( STORY_BOOK_BLOCK_PATH . 'build/storybook' );
    }
    if ( file_exists( STORY_BOOK_BLOCK_PATH . 'build/slide/block.json' ) ) {
        register_block_type_from_metadata( STORY_BOOK_BLOCK_PATH . 'build/slide' );
    }
}
add_action( 'init', 'story_book_block_register_blocks' );

/**
 * Get Default Options
 */
function story_book_block_get_defaults() {
    return array(
        'autoplay'       => true,
        'speed'          => 5000,
        'transition'     => 'cube', // Slide, Fade, Cube, Flip
        'navigation'     => 'progress-arrows', // progress, progress-arrows, progress-dots, none
        'textColor'      => '#ffffff',
        'progressColor'  => '#3b82f6', // Premium Indigo/Blue
        'fontFamily'     => 'Outfit',
        'borderRadius'   => 16,
        'desktopWidth'   => '400px',
        'shadow'         => true,
    );
}

/**
 * Get saved settings merged with defaults
 */
function story_book_block_get_settings() {
    $defaults = story_book_block_get_defaults();
    $saved    = get_option( 'story_book_block_settings', array() );
    return wp_parse_args( $saved, $defaults );
}

/**
 * Enqueue scripts for Frontend & Editor to localized settings
 */
function story_book_block_enqueue_assets() {
    $settings = story_book_block_get_settings();
    
    // Inject the settings as a global JS variable
    wp_register_script( 'story-book-block-config', '', array(), '1.0.0', true );
    wp_enqueue_script( 'story-book-block-config' );
    wp_localize_script( 'story-book-block-config', 'storyBookDefaults', $settings );
}
add_action( 'wp_enqueue_scripts', 'story_book_block_enqueue_assets', 5 );
add_action( 'enqueue_block_editor_assets', 'story_book_block_enqueue_assets', 5 );

/**
 * Add Admin Settings Menu
 */
function story_book_block_add_admin_menu() {
    add_submenu_page(
        'edit.php?post_type=storybook_cpt',
        __( 'Story Book Settings', 'story-book-block' ),
        __( 'Settings', 'story-book-block' ),
        'manage_options',
        'story-book-block-settings',
        'story_book_block_render_settings_page'
    );
}
add_action( 'admin_menu', 'story_book_block_add_admin_menu' );

/**
 * Render the premium Settings Page
 */
function story_book_block_render_settings_page() {
    // Process form submissions
    if ( isset( $_POST['story_book_block_save_settings'] ) && check_admin_referer( 'story_book_block_settings_nonce', 'story_book_block_nonce' ) ) {
        $settings = array(
            'autoplay'      => isset( $_POST['autoplay'] ) ? true : false,
            'speed'         => isset( $_POST['speed'] ) ? intval( wp_unslash( $_POST['speed'] ) ) : 5000,
            'transition'    => isset( $_POST['transition'] ) ? sanitize_text_field( wp_unslash( $_POST['transition'] ) ) : 'cube',
            'navigation'    => isset( $_POST['navigation'] ) ? sanitize_text_field( wp_unslash( $_POST['navigation'] ) ) : 'progress-arrows',
            'textColor'     => isset( $_POST['textColor'] ) ? sanitize_hex_color( wp_unslash( $_POST['textColor'] ) ) : '#ffffff',
            'progressColor' => isset( $_POST['progressColor'] ) ? sanitize_hex_color( wp_unslash( $_POST['progressColor'] ) ) : '#3b82f6',
            'fontFamily'    => isset( $_POST['fontFamily'] ) ? sanitize_text_field( wp_unslash( $_POST['fontFamily'] ) ) : 'Outfit',
            'borderRadius'  => isset( $_POST['borderRadius'] ) ? intval( wp_unslash( $_POST['borderRadius'] ) ) : 16,
            'desktopWidth'  => isset( $_POST['desktopWidth'] ) ? sanitize_text_field( wp_unslash( $_POST['desktopWidth'] ) ) : '400px',
            'shadow'        => isset( $_POST['shadow'] ) ? true : false,
        );
        
        update_option( 'story_book_block_settings', $settings );
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings saved successfully!', 'story-book-block' ) . '</p></div>';
    }

    $settings = story_book_block_get_settings();
    ?>
    <style>
        :root {
            --sb-primary: #3b82f6;
            --sb-primary-hover: #2563eb;
            --sb-bg: #0f172a;
            --sb-panel-bg: #1e293b;
            --sb-border: #334155;
            --sb-text: #f8fafc;
            --sb-text-muted: #94a3b8;
            --sb-accent: #10b981;
        }

        .sb-wrap {
            margin: 20px 20px 0 0;
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--sb-text);
            max-width: 1000px;
        }

        .sb-header {
            background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
            border: 1px solid var(--sb-border);
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }

        .sb-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .sb-title-group h1 {
            color: #ffffff;
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0 0 8px 0;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .sb-title-group p {
            color: var(--sb-text-muted);
            font-size: 1.1rem;
            margin: 0;
        }

        .sb-grid {
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 24px;
        }

        .sb-nav {
            background: var(--sb-panel-bg);
            border: 1px solid var(--sb-border);
            border-radius: 16px;
            padding: 16px;
            height: fit-content;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .sb-nav-item {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: var(--sb-text-muted);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .sb-nav-item:hover, .sb-nav-item.active {
            color: #ffffff;
            background: var(--sb-border);
        }

        .sb-nav-item.active {
            background: var(--sb-primary);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .sb-nav-item svg {
            margin-right: 12px;
            width: 20px;
            height: 20px;
        }

        .sb-content {
            background: var(--sb-panel-bg);
            border: 1px solid var(--sb-border);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .sb-tab-pane {
            display: none;
        }

        .sb-tab-pane.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .sb-section-title {
            font-size: 1.4rem;
            color: #ffffff;
            margin-top: 0;
            margin-bottom: 24px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--sb-border);
        }

        .sb-form-group {
            margin-bottom: 28px;
        }

        .sb-form-group label {
            display: block;
            font-size: 0.95rem;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .sb-form-group .sb-desc {
            font-size: 0.85rem;
            color: var(--sb-text-muted);
            margin-top: 4px;
        }

        .sb-input, .sb-select {
            background: #0f172a;
            border: 1px solid var(--sb-border);
            color: var(--sb-text);
            padding: 10px 14px;
            border-radius: 8px;
            width: 100%;
            max-width: 400px;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .sb-input:focus, .sb-select:focus {
            border-color: var(--sb-primary);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
        }

        /* Modern Toggle Switch */
        .sb-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
        }

        .sb-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .sb-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--sb-border);
            transition: .4s;
            border-radius: 34px;
        }

        .sb-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .sb-slider {
            background-color: var(--sb-primary);
        }

        input:checked + .sb-slider:before {
            transform: translateX(24px);
        }

        /* Mini Live Preview Container */
        .sb-preview-card {
            background: #0f172a;
            border: 1px solid var(--sb-border);
            border-radius: 12px;
            padding: 24px;
            margin-top: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sb-phone-mock {
            width: 160px;
            height: 260px;
            background: #1e1b4b;
            border: 6px solid #475569;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            transition: all 0.3s ease;
        }

        .sb-phone-bar {
            height: 3px;
            background: rgba(255,255,255,0.2);
            border-radius: 2px;
            width: 100%;
            overflow: hidden;
            position: relative;
        }

        .sb-phone-bar-fill {
            height: 100%;
            background: var(--sb-primary);
            width: 60%;
        }

        .sb-phone-title {
            font-size: 0.8rem;
            color: #ffffff;
            font-weight: 700;
            margin-top: 10px;
            text-align: center;
        }

        .sb-phone-btn {
            background: var(--sb-primary);
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 0.65rem;
            padding: 6px 12px;
            font-weight: 600;
            margin-bottom: 12px;
            align-self: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }

        .sb-submit-btn {
            background: var(--sb-primary);
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            transition: all 0.2s ease;
        }

        .sb-submit-btn:hover {
            background: var(--sb-primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        }

        .sb-color-input-container {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .sb-color-picker {
            border: none;
            width: 42px;
            height: 42px;
            padding: 0;
            background: none;
            cursor: pointer;
            border-radius: 50%;
            overflow: hidden;
        }

        .sb-color-picker::-webkit-color-swatch-wrapper {
            padding: 0;
        }

        .sb-color-picker::-webkit-color-swatch {
            border: 2px solid var(--sb-border);
            border-radius: 50%;
        }

        .sb-about-banner {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(16, 185, 129, 0.1) 100%);
            border: 1px solid var(--sb-border);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 24px;
        }
    </style>

    <div class="sb-wrap">
        <div class="sb-header">
            <div class="sb-title-group">
                <h1>Story Book Block Dashboard</h1>
                <p>Configure beautiful, mobile-first visual storytelling defaults for your Gutenberg editor.</p>
            </div>
        </div>

        <form method="post" action="">
            <?php wp_nonce_field( 'story_book_block_settings_nonce', 'story_book_block_nonce' ); ?>
            
            <div class="sb-grid">
                <!-- Sidebar Nav -->
                <div class="sb-nav">
                    <div class="sb-nav-item active" data-tab="tab-general">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        General Defaults
                    </div>
                    <div class="sb-nav-item" data-tab="tab-aesthetics">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Design & Aesthetics
                    </div>
                    <div class="sb-nav-item" data-tab="tab-typography">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Colors & Typography
                    </div>
                    <div class="sb-nav-item" data-tab="tab-about">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Help & Tutorial
                    </div>

                    <div class="sb-preview-card">
                        <div class="sb-phone-mock" id="live-phone-preview">
                            <div class="sb-phone-bar">
                                <div class="sb-phone-bar-fill" id="preview-progress-fill"></div>
                            </div>
                            <div class="sb-phone-title">Visual Story</div>
                            <button type="button" class="sb-phone-btn" id="preview-cta-btn">Learn More</button>
                        </div>
                        <div style="font-size: 11px; margin-top: 10px; color: var(--sb-text-muted);">Interactive Live Preview</div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="sb-content">
                    
                    <!-- Tab: General Defaults -->
                    <div id="tab-general" class="sb-tab-pane active">
                        <h2 class="sb-section-title">General Presentation Settings</h2>
                        
                        <div class="sb-form-group">
                            <label>Auto Play Stories</label>
                            <label class="sb-switch">
                                <input type="checkbox" name="autoplay" id="field-autoplay" <?php checked( $settings['autoplay'], true ); ?>>
                                <span class="sb-slider"></span>
                            </label>
                            <div class="sb-desc">Automatically advance from one story slide to the next.</div>
                        </div>

                        <div class="sb-form-group">
                            <label for="field-speed">Slide Duration (milliseconds)</label>
                            <input type="number" name="speed" id="field-speed" class="sb-input" value="<?php echo esc_attr( $settings['speed'] ); ?>" min="1000" max="30000" step="500">
                            <div class="sb-desc">Speed of stories (e.g. 5000 = 5 seconds per slide).</div>
                        </div>

                        <div class="sb-form-group">
                            <label for="field-navigation">Navigation & Interaction Style</label>
                            <select name="navigation" id="field-navigation" class="sb-select">
                                <option value="progress" <?php selected( $settings['navigation'], 'progress' ); ?>>Top Progress Line Only</option>
                                <option value="progress-arrows" <?php selected( $settings['navigation'], 'progress-arrows' ); ?>>Progress Line + Desktop Arrows</option>
                                <option value="progress-dots" <?php selected( $settings['navigation'], 'progress-dots' ); ?>>Progress Line + Bullet Dots</option>
                                <option value="none" <?php selected( $settings['navigation'], 'none' ); ?>>Hidden (Swipe/Tap Only)</option>
                            </select>
                            <div class="sb-desc">The visual overlay style for navigating between frames.</div>
                        </div>
                    </div>

                    <!-- Tab: Design & Aesthetics -->
                    <div id="tab-aesthetics" class="sb-tab-pane">
                        <h2 class="sb-section-title">Design & Layout Aesthetics</h2>

                        <div class="sb-form-group">
                            <label for="field-transition">Transition Effect</label>
                            <select name="transition" id="field-transition" class="sb-select">
                                <option value="slide" <?php selected( $settings['transition'], 'slide' ); ?>>Classic Swipe Slide</option>
                                <option value="fade" <?php selected( $settings['transition'], 'fade' ); ?>>Smooth Cross Fade</option>
                                <option value="cube" <?php selected( $settings['transition'], 'cube' ); ?>>Premium 3D Cube Rotation</option>
                                <option value="flip" <?php selected( $settings['transition'], 'flip' ); ?>>Premium 3D Flip Card</option>
                            </select>
                            <div class="sb-desc">Choose the animation used between visual frames.</div>
                        </div>

                        <div class="sb-form-group">
                            <label for="field-desktopWidth">Desktop Container Aspect Ratio Mode</label>
                            <select name="desktopWidth" id="field-desktopWidth" class="sb-select">
                                <option value="400px" <?php selected( $settings['desktopWidth'], '400px' ); ?>>Mobile Phone Simulator (400px Max-Width)</option>
                                <option value="600px" <?php selected( $settings['desktopWidth'], '600px' ); ?>>Tablet Width (600px Max-Width)</option>
                                <option value="100%" <?php selected( $settings['desktopWidth'], '100%' ); ?>>Full Container Width (Responsive)</option>
                            </select>
                            <div class="sb-desc">Aspect ratio limits on wider screens. Keeps stories visually portrait-optimized.</div>
                        </div>

                        <div class="sb-form-group">
                            <label for="field-borderRadius">Container Border Radius (px)</label>
                            <input type="number" name="borderRadius" id="field-borderRadius" class="sb-input" value="<?php echo esc_attr( $settings['borderRadius'] ); ?>" min="0" max="60" step="2">
                            <div class="sb-desc">Renders rounded edges on the storybook viewer.</div>
                        </div>

                        <div class="sb-form-group">
                            <label>Drop Shadow & Elevation</label>
                            <label class="sb-switch">
                                <input type="checkbox" name="shadow" id="field-shadow" <?php checked( $settings['shadow'], true ); ?>>
                                <span class="sb-slider"></span>
                            </label>
                            <div class="sb-desc">Enables a subtle premium glassmorphism drop shadow under desktop cards.</div>
                        </div>
                    </div>

                    <!-- Tab: Colors & Typography -->
                    <div id="tab-typography" class="sb-tab-pane">
                        <h2 class="sb-section-title">Color Scheme & Typography</h2>

                        <div class="sb-form-group">
                            <label>Active Progress Accent Color</label>
                            <div class="sb-color-input-container">
                                <input type="color" name="progressColor" id="field-progressColor" class="sb-color-picker" value="<?php echo esc_attr( $settings['progressColor'] ); ?>">
                                <input type="text" id="field-progressColor-text" class="sb-input" style="max-width: 120px;" value="<?php echo esc_attr( $settings['progressColor'] ); ?>" readonly>
                            </div>
                            <div class="sb-desc">Colors the active progress line and call-to-actions.</div>
                        </div>

                        <div class="sb-form-group">
                            <label>Slide Default Text Color</label>
                            <div class="sb-color-input-container">
                                <input type="color" name="textColor" id="field-textColor" class="sb-color-picker" value="<?php echo esc_attr( $settings['textColor'] ); ?>">
                                <input type="text" id="field-textColor-text" class="sb-input" style="max-width: 120px;" value="<?php echo esc_attr( $settings['textColor'] ); ?>" readonly>
                            </div>
                            <div class="sb-desc">Primary reading text and arrow colors.</div>
                        </div>

                        <div class="sb-form-group">
                            <label for="field-fontFamily">Primary Typography Family</label>
                            <select name="fontFamily" id="field-fontFamily" class="sb-select">
                                <option value="Outfit" <?php selected( $settings['fontFamily'], 'Outfit' ); ?>>Outfit (Modern / Premium)</option>
                                <option value="Inter" <?php selected( $settings['fontFamily'], 'Inter' ); ?>>Inter (Clean / Functional)</option>
                                <option value="Playfair Display" <?php selected( $settings['fontFamily'], 'Playfair Display' ); ?>>Playfair Display (Classy Serif)</option>
                                <option value="inherit" <?php selected( $settings['fontFamily'], 'inherit' ); ?>>Inherit Theme Fonts</option>
                            </select>
                            <div class="sb-desc">Select Google Fonts enqueued natively for your visual narratives.</div>
                        </div>
                    </div>

                    <!-- Tab: About -->
                    <div id="tab-about" class="sb-tab-pane">
                        <h2 class="sb-section-title">Help & Tutorials</h2>
                        <div class="sb-about-banner">
                            <h3 style="margin-top:0; color:#ffffff;">Welcome to the Future of Storytelling!</h3>
                            <p style="margin-bottom:0;">Story Book Block renders stories natively using standard Gutenberg components. Each slide is an editable frame containing headers, text, images, videos, or call-to-action buttons.</p>
                        </div>
                        
                        <h3 style="color:#ffffff;">How to use:</h3>
                        <ol style="color:var(--sb-text-muted); line-height:1.6; padding-left:20px;">
                            <li>Open the Gutenberg editor on any Post, Page, or Custom Post Type.</li>
                            <li>Search for <strong>"Story Book Container"</strong> block and add it.</li>
                            <li>Inside the container, select <strong>"Add Slide"</strong>. Customize each slide background in the sidebar (Color, Image, or Video).</li>
                            <li>Add Gutenberg child blocks (Headings, buttons, overlays) inside each slide frame.</li>
                            <li>Publish! The frontend will auto-compile touch-gestures, swiping, auto-advances, and gorgeous rotation effects.</li>
                        </ol>
                    </div>

                    <!-- Save Actions -->
                    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid var(--sb-border); display:flex; justify-content:space-between; align-items:center;">
                        <button type="submit" name="story_book_block_save_settings" class="sb-submit-btn">Save Configurations</button>
                        <span style="font-size:12px; color:var(--sb-text-muted);">Plugin Version 1.0.0</span>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab switching
            const tabs = document.querySelectorAll('.sb-nav-item[data-tab]');
            const panes = document.querySelectorAll('.sb-tab-pane');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    tabs.forEach(t => t.classList.remove('active'));
                    panes.forEach(p => p.classList.remove('active'));

                    this.classList.add('active');
                    const target = this.getAttribute('data-tab');
                    document.getElementById(target).classList.add('active');
                });
            });

            // Interactive Live Preview Controls
            const progressColor = document.getElementById('field-progressColor');
            const progressColorText = document.getElementById('field-progressColor-text');
            const textColor = document.getElementById('field-textColor');
            const textColorText = document.getElementById('field-textColor-text');
            const borderRadius = document.getElementById('field-borderRadius');
            const shadowToggle = document.getElementById('field-shadow');
            const transitionSelect = document.getElementById('field-transition');

            const phonePreview = document.getElementById('live-phone-preview');
            const progressFill = document.getElementById('preview-progress-fill');
            const ctaBtn = document.getElementById('preview-cta-btn');

            function updatePreview() {
                // Color updates
                progressColorText.value = progressColor.value;
                textColorText.value = textColor.value;

                progressFill.style.backgroundColor = progressColor.value;
                ctaBtn.style.backgroundColor = progressColor.value;
                ctaBtn.style.color = textColor.value;

                // Border radius
                phonePreview.style.borderRadius = borderRadius.value + 'px';

                // Box shadow
                if(shadowToggle.checked) {
                    phonePreview.style.boxShadow = '0 15px 30px rgba(0,0,0,0.6)';
                } else {
                    phonePreview.style.boxShadow = 'none';
                }

                // Visual transition representation (change layout colors for effects)
                if(transitionSelect.value === 'cube') {
                    phonePreview.style.transform = 'perspective(400px) rotateY(-10deg)';
                } else if(transitionSelect.value === 'flip') {
                    phonePreview.style.transform = 'perspective(400px) rotateX(15deg)';
                } else {
                    phonePreview.style.transform = 'none';
                }
            }

            progressColor.addEventListener('input', updatePreview);
            textColor.addEventListener('input', updatePreview);
            borderRadius.addEventListener('input', updatePreview);
            shadowToggle.addEventListener('change', updatePreview);
            transitionSelect.addEventListener('change', updatePreview);

            // Trigger once on init
            updatePreview();
        });
    </script>
    <?php
}

/**
 * Register Custom Post Type for Story Books
 */
function story_book_block_register_cpt() {
    register_post_type( 'storybook_cpt', array(
        'labels' => array(
            'name'                  => __( 'Story Books', 'story-book-block' ),
            'singular_name'         => __( 'Story Book', 'story-book-block' ),
            'menu_name'             => __( 'Story Books', 'story-book-block' ),
            'add_new'               => __( 'Add New', 'story-book-block' ),
            'add_new_item'          => __( 'Add New Story Book', 'story-book-block' ),
            'edit_item'             => __( 'Edit Story Book', 'story-book-block' ),
            'new_item'              => __( 'New Story Book', 'story-book-block' ),
            'view_item'             => __( 'View Story Book', 'story-book-block' ),
            'search_items'          => __( 'Search Story Books', 'story-book-block' ),
            'not_found'             => __( 'No Story Books found', 'story-book-block' ),
            'not_found_in_trash'    => __( 'No Story Books found in Trash', 'story-book-block' ),
        ),
        'public'             => true,
        'has_archive'        => false,
        'show_in_rest'       => true, // Required for Gutenberg Block Editor
        'supports'           => array( 'title', 'editor', 'revisions' ),
        'menu_icon'          => 'dashicons-book-alt',
        'menu_position'      => 82,
    ) );
}
add_action( 'init', 'story_book_block_register_cpt' );

/**
 * Add Shortcode column to Story Book CPT list view
 */
function story_book_block_cpt_columns( $columns ) {
    $columns['storybook_shortcode'] = __( 'Shortcode', 'story-book-block' );
    return $columns;
}
add_filter( 'manage_storybook_cpt_posts_columns', 'story_book_block_cpt_columns' );

function story_book_block_cpt_column_content( $column, $post_id ) {
    if ( 'storybook_shortcode' === $column ) {
        echo '<code style="background:#e2e8f0; color:#0f172a; padding:4px 8px; border-radius:4px; font-weight:600; font-family:monospace;">[storybook id="' . intval( $post_id ) . '"]</code>';
    }
}
add_action( 'manage_storybook_cpt_posts_custom_column', 'story_book_block_cpt_column_content', 10, 2 );

/**
 * Add Shortcode metabox to Story Book CPT editor sidebar
 */
function story_book_block_add_cpt_metabox() {
    add_meta_box(
        'storybook_shortcode_metabox',
        __( 'Story Book Shortcode', 'story-book-block' ),
        'story_book_block_render_cpt_metabox',
        'storybook_cpt',
        'side',
        'high'
    );
}
add_action( 'add_meta_boxes', 'story_book_block_add_cpt_metabox' );

function story_book_block_render_cpt_metabox( $post ) {
    ?>
    <p><?php esc_html_e( 'Copy and paste this shortcode to display this storybook anywhere on your site:', 'story-book-block' ); ?></p>
    <input type="text" value='[storybook id="<?php echo intval( $post->ID ); ?>"]' readonly="readonly" style="width:100%; background:#f1f5f9; border:1px solid #cbd5e1; padding:8px; border-radius:4px; font-family:monospace; font-weight:bold; cursor:pointer;" onclick="this.select();">
    <?php
}

/**
 * Render Story Book via Shortcode [storybook id="XX"]
 */
function story_book_block_shortcode_handler( $atts ) {
    $a = shortcode_atts( array(
        'id' => 0,
    ), $atts );

    $post_id = intval( $a['id'] );
    if ( ! $post_id ) {
        return '';
    }

    $post = get_post( $post_id );
    if ( ! $post || 'storybook_cpt' !== $post->post_type ) {
        return '';
    }

    // Load assets for block frontend since the page rendering the shortcode may not do so automatically!
    wp_enqueue_script( 'story-book-block-config' );
    
    wp_enqueue_style( 'story-book-block-storybook-style' );
    wp_enqueue_script( 'story-book-block-storybook-view-script' );

    // Build-specific CSS/JS enqueues manually if block assets registration is not loaded:
    if ( ! wp_script_is( 'story-book-block-storybook-view-script', 'enqueued' ) ) {
        wp_enqueue_script(
            'story-book-block-view-manual',
            STORY_BOOK_BLOCK_URL . 'build/storybook/view.js',
            array(),
            '1.0.0',
            true
        );
        wp_localize_script( 'story-book-block-view-manual', 'storyBookDefaults', story_book_block_get_settings() );
    }
    if ( ! wp_style_is( 'story-book-block-storybook-style', 'enqueued' ) ) {
        wp_enqueue_style(
            'story-book-block-style-manual',
            STORY_BOOK_BLOCK_URL . 'build/storybook/style-index.css',
            array(),
            '1.0.0'
        );
    }
    if ( ! wp_style_is( 'story-book-block-slide-style', 'enqueued' ) ) {
        wp_enqueue_style(
            'story-book-block-slide-style-manual',
            STORY_BOOK_BLOCK_URL . 'build/slide/style-index.css',
            array(),
            '1.0.0'
        );
    }

    return '<div class="story-book-shortcode-wrapper">' . do_blocks( $post->post_content ) . '</div>';
}
add_shortcode( 'storybook', 'story_book_block_shortcode_handler' );
