=== Story Book Block - Swipeable Presentations with Rotation ===
Contributors: harshitmshingala, shingalainfotech
Tags: story-book, instagram-stories, mobile-slider, swiper-slider, visual-stories
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A block-based storybook presentation plugin with rotation. Inspired by Instagram Stories, optimized for mobile-first screens.

== Description ==

Story Book Block is a block-based storybook presentation plugin built for the way people actually browse today – vertically, quickly, and on mobile-first screens. Inspired by modern story experiences like Instagram and Web Stories, this plugin brings that same swipeable, immersive format directly into Gutenberg, but with native WordPress blocks and full editorial control. Instead of forcing users into sliders, page builders, or custom layouts, it turns storytelling into a simple block-based experience where each slide becomes a visual “story frame” made with familiar Gutenberg blocks.

Traditional posts are too static, sliders feel outdated, and page builders add unnecessary weight for something that should feel fast, lightweight, and touch-native. A dedicated Gutenberg storybook block solves that by giving creators a purpose-built format for announcements, product highlights, tutorials, portfolios, visual storytelling, and short-form content sequences – especially for users consuming content on phones and tablets.

Each story is built with blocks, stored as blocks, edited in the block editor, and reusable across the site without shortcode lock-in or builder dependency. Editors can build story slides using headings, images, videos, buttons, overlays, and CTA blocks – without learning a separate UI.

Instead of horizontal carousels, this plugin introduces rotating story sequences optimized for portrait interaction – tap, swipe, auto-advance, and loop – designed specifically for mobile and tablet attention patterns. It feels less like browsing a webpage and more like consuming a visual micro-story.

== Features ==
* Mobile-First Touch Interaction: Swipe to change slides, tap left 25% to go back, tap right 25% to go forward.
* Hold to Pause: Press and hold (mousedown/touchstart) to pause auto-advancement and active background videos instantly, release to resume.
* Multi-Media Backgrounds: Visual options to set slides with solid background colors, custom portrait images, or full vertical HTML5 MP4 videos.
* Background Sizing Layouts: Support for multiple media sizing modes: Cover (full screen), Contain (aspect fit), and Auto (original size).
* Story Books Custom Post Type (CPT): Create and manage multiple custom story books in a dedicated, distraction-free layout using native Gutenberg blocks.
* Generate Multiple Shortcodes: Automatically generates clean copy-pasteable shortcodes (e.g., `[storybook id="123"]`) displayed directly in your admin list view and sidebar, enabling you to render story books inside page builders, widgets, and posts.
* Top Progress Indicator Bars: Sleek, customizable visual timers indicating exact active story slide durations.
* Premium Gutenberg Inspector Settings: Full block controls for transitions (Classic Slide, Smooth Fade, 3D Cube Rotation, 3D Card Flip), border-radiuses, shadows, fonts, and colors.
* Slick & Modern Settings Panel: Fully custom dark-mode admin control panel with interactive live preview phone simulator to customize global defaults.

== Installation ==
1. Upload the `story-book-block` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Navigate to the "Story Book Block" menu in the sidebar to configure global default settings.
4. Add the "Story Book Container" block to any post or page, insert child slides, and publish!

== Screenshots ==
1. The Slick & Modern Options Panel in WordPress Admin with real-time phone simulator.
2. The Gutenberg Block Editor Interface showing container and slide frames side-by-side.
3. The Gorgeous Frontend Visual Story on Desktop showing custom mobile mockup aspect ratios.

== Changelog ==
= 1.0.2 =
* Add native Elementor Widget support to select and display story books.
* Refactor Swiper script initialization to support Elementor editor preview.
= 1.0.1 =
* Settings page secure escaping and localization compliance updates. Form query parameter sanitization.
= 1.0.0 =
* Initial release. Fully functional Gutenberg Story Book blocks with 3D transition effects, customizable admin defaults, and touch hold-to-pause scripts.
