<?php
/**
 * Plugin Name:       Story Book Block - Swipeable Presentations with Rotation
 * Plugin URI:        https://wordpress.org/plugins/story-book-block/
 * Description:       A block-based storybook presentation plugin with rotation. Inspired by Instagram Stories, optimized for mobile-first screens.
 * Version:           1.0.2
 * Author:            Harshit M Shingala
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
define( 'STORY_BOOK_BLOCK_VERSION', '1.0.2' );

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
    wp_register_script( 'story-book-block-config', '', array(), STORY_BOOK_BLOCK_VERSION, true );
    wp_enqueue_script( 'story-book-block-config' );
    wp_localize_script( 'story-book-block-config', 'storyBookDefaults', $settings );

    // Register front-end scripts & styles for use by shortcodes / Elementor
    wp_register_script(
        'story-book-block-view-manual',
        STORY_BOOK_BLOCK_URL . 'build/storybook/view.js',
        array( 'story-book-block-config' ),
        STORY_BOOK_BLOCK_VERSION,
        true
    );
    wp_localize_script( 'story-book-block-view-manual', 'storyBookDefaults', $settings );

    wp_register_style(
        'story-book-block-style-manual',
        STORY_BOOK_BLOCK_URL . 'build/storybook/style-index.css',
        array(),
        STORY_BOOK_BLOCK_VERSION
    );

    wp_register_style(
        'story-book-block-slide-style-manual',
        STORY_BOOK_BLOCK_URL . 'build/slide/style-index.css',
        array(),
        STORY_BOOK_BLOCK_VERSION
    );

    wp_register_script(
        'story-book-block-elementor-handler',
        STORY_BOOK_BLOCK_URL . 'admin/js/elementor-handler.js',
        array( 'jquery', 'story-book-block-view-manual' ),
        STORY_BOOK_BLOCK_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'story_book_block_enqueue_assets', 5 );
add_action( 'enqueue_block_editor_assets', 'story_book_block_enqueue_assets', 5 );

/**
 * Enqueue scripts and styles for Admin Settings Page
 */
function story_book_block_admin_assets( $hook_suffix ) {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $current_page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';

    if ( 'story-books_page_story-book-block-settings' === $hook_suffix || 'story-book-block-settings' === $current_page ) {
        wp_enqueue_style(
            'story-book-admin-settings-style',
            STORY_BOOK_BLOCK_URL . 'admin/css/admin-settings.css',
            array(),
            STORY_BOOK_BLOCK_VERSION
        );
        wp_enqueue_script(
            'story-book-admin-settings-script',
            STORY_BOOK_BLOCK_URL . 'admin/js/admin-settings.js',
            array(),
            STORY_BOOK_BLOCK_VERSION,
            true
        );
    }
}
add_action( 'admin_enqueue_scripts', 'story_book_block_admin_assets' );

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
    <div class="sb-wrap">
        <div class="sb-header">
            <div class="sb-title-group">
                <h1><?php echo esc_html__( 'Story Book Block Dashboard', 'story-book-block' ); ?></h1>
                <p><?php echo esc_html__( 'Configure beautiful, mobile-first visual storytelling defaults for your Gutenberg editor.', 'story-book-block' ); ?></p>
                <span class="plugin-author-tag">
                    <?php 
                    printf(
                        /* translators: %s: Developer link */
                        esc_html__( 'Developed By %s', 'story-book-block' ),
                        '<a href="https://hmshingala.com/" target="_blank" rel="noopener noreferrer">HMS Shingala</a>'
                    );
                    ?>
                </span>
            </div>
        </div>

        <form method="post" action="">
            <?php wp_nonce_field( 'story_book_block_settings_nonce', 'story_book_block_nonce' ); ?>
            
            <div class="sb-grid">
                <!-- Sidebar Nav -->
                <div class="sb-nav">
                    <div class="sb-nav-item active" data-tab="tab-general">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        <?php echo esc_html__( 'General Settings', 'story-book-block' ); ?>
                    </div>
                    <div class="sb-nav-item" data-tab="tab-aesthetics">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <?php echo esc_html__( 'Design & Aesthetics', 'story-book-block' ); ?>
                    </div>
                    <div class="sb-nav-item" data-tab="tab-typography">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <?php echo esc_html__( 'Colors & Typography', 'story-book-block' ); ?>
                    </div>
                    <div class="sb-nav-item" data-tab="tab-about">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <?php echo esc_html__( 'Help & Tutorial', 'story-book-block' ); ?>
                    </div>

                    <div class="sb-preview-card">
                        <div class="sb-phone-mock" id="live-phone-preview">
                            <div class="sb-phone-bar">
                                <div class="sb-phone-bar-fill" id="preview-progress-fill"></div>
                            </div>
                            <div class="sb-phone-title"><?php echo esc_html__( 'Visual Story', 'story-book-block' ); ?></div>
                            <button type="button" class="sb-phone-btn" id="preview-cta-btn"><?php echo esc_html__( 'Learn More', 'story-book-block' ); ?></button>
                        </div>
                        <div style="font-size: 11px; margin-top: 10px; color: var(--sb-text-muted);"><?php echo esc_html__( 'Interactive Live Preview', 'story-book-block' ); ?></div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="sb-content">
                    
                    <!-- Tab: General Defaults -->
                    <div id="tab-general" class="sb-tab-pane active">
                        <h2 class="sb-section-title"><?php echo esc_html__( 'General Settings', 'story-book-block' ); ?></h2>
                        
                        <div class="sb-form-group">
                            <label><?php echo esc_html__( 'Auto Play Stories', 'story-book-block' ); ?></label>
                            <label class="sb-switch">
                                <input type="checkbox" name="autoplay" id="field-autoplay" <?php checked( $settings['autoplay'], true ); ?>>
                                <span class="sb-slider"></span>
                            </label>
                            <div class="sb-desc"><?php echo esc_html__( 'Automatically advance from one story slide to the next.', 'story-book-block' ); ?></div>
                        </div>

                        <div class="sb-form-group">
                            <label for="field-speed"><?php echo esc_html__( 'Slide Duration (milliseconds)', 'story-book-block' ); ?></label>
                            <input type="number" name="speed" id="field-speed" class="sb-input" value="<?php echo esc_attr( $settings['speed'] ); ?>" min="1000" max="30000" step="500">
                            <div class="sb-desc"><?php echo esc_html__( 'Speed of stories (e.g. 5000 = 5 seconds per slide).', 'story-book-block' ); ?></div>
                        </div>

                        <div class="sb-form-group">
                            <label for="field-navigation"><?php echo esc_html__( 'Navigation & Interaction Style', 'story-book-block' ); ?></label>
                            <select name="navigation" id="field-navigation" class="sb-select">
                                <option value="progress" <?php selected( $settings['navigation'], 'progress' ); ?>><?php echo esc_html__( 'Top Progress Line Only', 'story-book-block' ); ?></option>
                                <option value="progress-arrows" <?php selected( $settings['navigation'], 'progress-arrows' ); ?>><?php echo esc_html__( 'Progress Line + Desktop Arrows', 'story-book-block' ); ?></option>
                                <option value="progress-dots" <?php selected( $settings['navigation'], 'progress-dots' ); ?>><?php echo esc_html__( 'Progress Line + Bullet Dots', 'story-book-block' ); ?></option>
                                <option value="none" <?php selected( $settings['navigation'], 'none' ); ?>><?php echo esc_html__( 'Hidden (Swipe/Tap Only)', 'story-book-block' ); ?></option>
                            </select>
                            <div class="sb-desc"><?php echo esc_html__( 'The visual overlay style for navigating between frames.', 'story-book-block' ); ?></div>
                        </div>
                    </div>

                    <!-- Tab: Design & Aesthetics -->
                    <div id="tab-aesthetics" class="sb-tab-pane">
                        <h2 class="sb-section-title"><?php echo esc_html__( 'Design & Layout Aesthetics', 'story-book-block' ); ?></h2>

                        <div class="sb-form-group">
                            <label for="field-transition"><?php echo esc_html__( 'Transition Effect', 'story-book-block' ); ?></label>
                            <select name="transition" id="field-transition" class="sb-select">
                                <option value="slide" <?php selected( $settings['transition'], 'slide' ); ?>><?php echo esc_html__( 'Classic Swipe Slide', 'story-book-block' ); ?></option>
                                <option value="fade" <?php selected( $settings['transition'], 'fade' ); ?>><?php echo esc_html__( 'Smooth Cross Fade', 'story-book-block' ); ?></option>
                                <option value="cube" <?php selected( $settings['transition'], 'cube' ); ?>><?php echo esc_html__( 'Premium 3D Cube Rotation', 'story-book-block' ); ?></option>
                                <option value="flip" <?php selected( $settings['transition'], 'flip' ); ?>><?php echo esc_html__( 'Premium 3D Flip Card', 'story-book-block' ); ?></option>
                            </select>
                            <div class="sb-desc"><?php echo esc_html__( 'Choose the animation used between visual frames.', 'story-book-block' ); ?></div>
                        </div>

                        <div class="sb-form-group">
                            <label for="field-desktopWidth"><?php echo esc_html__( 'Desktop Container Aspect Ratio Mode', 'story-book-block' ); ?></label>
                            <select name="desktopWidth" id="field-desktopWidth" class="sb-select">
                                <option value="400px" <?php selected( $settings['desktopWidth'], '400px' ); ?>><?php echo esc_html__( 'Mobile Phone Simulator (400px Max-Width)', 'story-book-block' ); ?></option>
                                <option value="600px" <?php selected( $settings['desktopWidth'], '600px' ); ?>><?php echo esc_html__( 'Tablet Width (600px Max-Width)', 'story-book-block' ); ?></option>
                                <option value="100%" <?php selected( $settings['desktopWidth'], '100%' ); ?>><?php echo esc_html__( 'Full Container Width (Responsive)', 'story-book-block' ); ?></option>
                            </select>
                            <div class="sb-desc"><?php echo esc_html__( 'Aspect ratio limits on wider screens. Keeps stories visually portrait-optimized.', 'story-book-block' ); ?></div>
                        </div>

                        <div class="sb-form-group">
                            <label for="field-borderRadius"><?php echo esc_html__( 'Container Border Radius (px)', 'story-book-block' ); ?></label>
                            <input type="number" name="borderRadius" id="field-borderRadius" class="sb-input" value="<?php echo esc_attr( $settings['borderRadius'] ); ?>" min="0" max="60" step="2">
                            <div class="sb-desc"><?php echo esc_html__( 'Renders rounded edges on the storybook viewer.', 'story-book-block' ); ?></div>
                        </div>

                        <div class="sb-form-group">
                            <label><?php echo esc_html__( 'Drop Shadow & Elevation', 'story-book-block' ); ?></label>
                            <label class="sb-switch">
                                <input type="checkbox" name="shadow" id="field-shadow" <?php checked( $settings['shadow'], true ); ?>>
                                <span class="sb-slider"></span>
                            </label>
                            <div class="sb-desc"><?php echo esc_html__( 'Enables a subtle premium glassmorphism drop shadow under desktop cards.', 'story-book-block' ); ?></div>
                        </div>
                    </div>

                    <!-- Tab: Colors & Typography -->
                    <div id="tab-typography" class="sb-tab-pane">
                        <h2 class="sb-section-title"><?php echo esc_html__( 'Color Scheme & Typography', 'story-book-block' ); ?></h2>

                        <div class="sb-form-group">
                            <label><?php echo esc_html__( 'Active Progress Accent Color', 'story-book-block' ); ?></label>
                            <div class="sb-color-input-container">
                                <input type="color" name="progressColor" id="field-progressColor" class="sb-color-picker" value="<?php echo esc_attr( $settings['progressColor'] ); ?>">
                                <input type="text" id="field-progressColor-text" class="sb-input" style="max-width: 120px;" value="<?php echo esc_attr( $settings['progressColor'] ); ?>" readonly>
                            </div>
                            <div class="sb-desc"><?php echo esc_html__( 'Colors the active progress line and call-to-actions.', 'story-book-block' ); ?></div>
                        </div>

                        <div class="sb-form-group">
                            <label><?php echo esc_html__( 'Slide Default Text Color', 'story-book-block' ); ?></label>
                            <div class="sb-color-input-container">
                                <input type="color" name="textColor" id="field-textColor" class="sb-color-picker" value="<?php echo esc_attr( $settings['textColor'] ); ?>">
                                <input type="text" id="field-textColor-text" class="sb-input" style="max-width: 120px;" value="<?php echo esc_attr( $settings['textColor'] ); ?>" readonly>
                            </div>
                            <div class="sb-desc"><?php echo esc_html__( 'Primary reading text and arrow colors.', 'story-book-block' ); ?></div>
                        </div>

                        <div class="sb-form-group">
                            <label for="field-fontFamily"><?php echo esc_html__( 'Primary Typography Family', 'story-book-block' ); ?></label>
                            <select name="fontFamily" id="field-fontFamily" class="sb-select">
                                <option value="Outfit" <?php selected( $settings['fontFamily'], 'Outfit' ); ?>><?php echo esc_html__( 'Outfit (Modern / Premium)', 'story-book-block' ); ?></option>
                                <option value="Inter" <?php selected( $settings['fontFamily'], 'Inter' ); ?>><?php echo esc_html__( 'Inter (Clean / Functional)', 'story-book-block' ); ?></option>
                                <option value="Playfair Display" <?php selected( $settings['fontFamily'], 'Playfair Display' ); ?>><?php echo esc_html__( 'Playfair Display (Classy Serif)', 'story-book-block' ); ?></option>
                                <option value="inherit" <?php selected( $settings['fontFamily'], 'inherit' ); ?>><?php echo esc_html__( 'Inherit Theme Fonts', 'story-book-block' ); ?></option>
                            </select>
                            <div class="sb-desc"><?php echo esc_html__( 'Select Google Fonts enqueued natively for your visual narratives.', 'story-book-block' ); ?></div>
                        </div>
                    </div>

                    <!-- Tab: About -->
                    <div id="tab-about" class="sb-tab-pane">
                        <h2 class="sb-section-title"><?php echo esc_html__( 'Help & Tutorials', 'story-book-block' ); ?></h2>
                        <div class="sb-about-banner">
                            <h3 style="margin-top:0; color:#ffffff;"><?php echo esc_html__( 'Welcome to the Future of Storytelling!', 'story-book-block' ); ?></h3>
                            <p style="margin-bottom:0;"><?php echo esc_html__( 'Story Book Block renders stories natively using standard Gutenberg components. Each slide is an editable frame containing headers, text, images, videos, or call-to-action buttons.', 'story-book-block' ); ?></p>
                        </div>
                        <div class="about-col" style="display:flex;justify-content:space-between;align-items: flex-start;">
                            <div class="col1" style="width: 50%;">
                            <h3 style="color:#ffffff;"><?php echo esc_html__( 'How to use:', 'story-book-block' ); ?></h3>
                            <ol style="color:var(--sb-text-muted); line-height:1.6; padding-left:20px;">
                                <li><?php echo esc_html__( 'Open the Gutenberg editor on any Post, Page, or Custom Post Type.', 'story-book-block' ); ?></li>
                                <li>
                                    <?php 
                                    printf(
                                        /* translators: 1: opening strong tag, 2: closing strong tag */
                                        esc_html__( 'Search for %1$s"Story Book Container"%2$s block and add it.', 'story-book-block' ),
                                        '<strong style="color:var(--sb-primary);">',
                                        '</strong>'
                                    );
                                    ?>
                                </li>
                                <li>
                                    <?php 
                                    printf(
                                        /* translators: 1: opening strong tag, 2: closing strong tag */
                                        esc_html__( 'Inside the container, select %1$s"Add Slide"%2$s. Customize each slide background in the sidebar (Color, Image, or Video).', 'story-book-block' ),
                                        '<strong style="color:var(--sb-primary);">',
                                        '</strong>'
                                    );
                                    ?>
                                </li>
                                <li><?php echo esc_html__( 'Add Gutenberg child blocks (Headings, buttons, overlays) inside each slide frame.', 'story-book-block' ); ?></li>
                                <li><?php echo esc_html__( 'Publish! The frontend will auto-compile touch-gestures, swiping, auto-advances, and gorgeous rotation effects.', 'story-book-block' ); ?></li>
                            </ol>
                            </div>
                            <div class="col2" style="width: 50%;">
                                <h3 style="color:#ffffff;"><?php echo esc_html__( 'Request for Customization:', 'story-book-block' ); ?></h3>
                                <ol style="color:var(--sb-text-muted); line-height:1.6; padding-left:20px;">
                                    <li>
                                        <?php 
                                        printf(
                                            /* translators: %s: support email link */
                                            esc_html__( 'Share your feedback on thus plugin via email %s.', 'story-book-block' ),
                                            '<a href="mailto:shingalaharshit@gmail.com">shingalaharshit@gmail.com</a>'
                                        );
                                        ?>
                                    </li>
                                    <li>
                                        <?php 
                                        printf(
                                            /* translators: %s: support email link */
                                            esc_html__( 'Contact us at %s for plugin customization.', 'story-book-block' ),
                                            '<a href="mailto:shingalaharshit@gmail.com">shingalaharshit@gmail.com</a>'
                                        );
                                        ?>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <!-- Save Actions -->
                    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid var(--sb-border); display:flex; justify-content:space-between; align-items:center;">
                        <button type="submit" name="story_book_block_save_settings" class="sb-submit-btn"><?php echo esc_html__( 'Save Configurations', 'story-book-block' ); ?></button>
                        <span style="font-size:12px; color:var(--sb-text-muted);">
                            <?php 
                            printf(
                                /* translators: %s: plugin version */
                                esc_html__( 'Plugin Version %s', 'story-book-block' ),
                                esc_html( STORY_BOOK_BLOCK_VERSION )
                            );
                            ?>
                        </span>
                    </div>

                </div>
            </div>
        </form>
    </div>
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
        wp_enqueue_script( 'story-book-block-view-manual' );
    }
    if ( ! wp_style_is( 'story-book-block-storybook-style', 'enqueued' ) ) {
        wp_enqueue_style( 'story-book-block-style-manual' );
    }
    if ( ! wp_style_is( 'story-book-block-slide-style', 'enqueued' ) ) {
        wp_enqueue_style( 'story-book-block-slide-style-manual' );
    }

    return '<div class="story-book-shortcode-wrapper">' . wp_kses_post( do_blocks( $post->post_content ) ) . '</div>';
}
add_shortcode( 'storybook', 'story_book_block_shortcode_handler' );

/**
 * Register Elementor Widget
 */
function story_book_block_register_elementor_widget( $widgets_manager ) {
    if ( defined( 'ELEMENTOR_PATH' ) && class_exists( '\Elementor\Widget_Base' ) ) {
        require_once STORY_BOOK_BLOCK_PATH . 'includes/class-story-book-elementor-widget.php';
        $widgets_manager->register( new \Story_Book_Elementor_Widget() );
    }
}
add_action( 'elementor/widgets/register', 'story_book_block_register_elementor_widget' );


