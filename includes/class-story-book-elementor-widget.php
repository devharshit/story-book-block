<?php
/**
 * Elementor Widget for Story Book Block
 *
 * @package StoryBookBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Story_Book_Elementor_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'story_book_widget';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Story Book', 'story-book-block' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-slides';
    }

    /**
     * Get widget categories.
     *
     * @return array Widget categories.
     */
    public function get_categories() {
        return array( 'general' );
    }

    /**
     * Get widget keywords.
     *
     * @return array Widget keywords.
     */
    public function get_keywords() {
        return array( 'story', 'storybook', 'book', 'slider', 'instagram', 'block' );
    }

    /**
     * Get widget scripts.
     *
     * @return array
     */
    public function get_script_depends() {
        return array( 'story-book-block-config', 'story-book-block-view-manual', 'story-book-block-elementor-handler' );
    }

    /**
     * Get widget styles.
     *
     * @return array
     */
    public function get_style_depends() {
        return array( 'story-book-block-style-manual', 'story-book-block-slide-style-manual' );
    }

    /**
     * Register widget controls.
     */
    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            array(
                'label' => esc_html__( 'Content', 'story-book-block' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'storybook_id',
            array(
                'label'   => esc_html__( 'Select Story Book', 'story-book-block' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => $this->get_storybook_options(),
                'default' => '',
            )
        );

        $this->end_controls_section();
    }

    /**
     * Retrieve list of published storybooks for selection.
     *
     * @return array
     */
    private function get_storybook_options() {
        $options = array( '' => esc_html__( 'Select a Story Book', 'story-book-block' ) );
        
        $storybooks = get_posts(
            array(
                'post_type'      => 'storybook_cpt',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
            )
        );

        if ( ! empty( $storybooks ) && ! is_wp_error( $storybooks ) ) {
            foreach ( $storybooks as $storybook ) {
                $options[ $storybook->ID ] = $storybook->post_title;
            }
        }

        return $options;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings     = $this->get_settings_for_display();
        $storybook_id = ! empty( $settings['storybook_id'] ) ? intval( $settings['storybook_id'] ) : 0;

        if ( ! $storybook_id ) {
            echo '<p style="padding: 20px; background: #f1f5f9; border: 1px dashed #cbd5e1; border-radius: 8px; text-align: center; color: #64748b;">';
            echo esc_html__( 'Please select a Story Book in the widget settings.', 'story-book-block' );
            echo '</p>';
            return;
        }

        // Render using the shortcode handler.
        echo story_book_block_shortcode_handler( array( 'id' => $storybook_id ) );
    }
}
