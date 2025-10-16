<?php
/**
 * Elementor widget class for Test Nom Widget Final
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Ensure Elementor exists
if ( ! did_action( 'elementor/loaded' ) ) {
    return;
}

class Test_Nom_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'test_nom_widget';
    }

    public function get_title() {
        return __( 'Test Nom Widget', 'test-nom-widget-final' );
    }

    public function get_icon() {
        return 'eicon-person';
    }

    public function get_categories() {
        return array( 'general' );
    }

    public function get_script_depends() {
        return array( 'tnwf-widget-script' );
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            array(
                'label' => __( 'Content', 'test-nom-widget-final' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'label_text',
            array(
                'label' => __( 'Label', 'test-nom-widget-final' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Votre nom', 'test-nom-widget-final' ),
            )
        );

        $this->add_control(
            'placeholder_text',
            array(
                'label' => __( 'Placeholder', 'test-nom-widget-final' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Entrez votre nom', 'test-nom-widget-final' ),
            )
        );

        $this->add_control(
            'button_text',
            array(
                'label' => __( 'Button text', 'test-nom-widget-final' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Envoyer', 'test-nom-widget-final' ),
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $label = isset( $settings['label_text'] ) ? $settings['label_text'] : '';
        $placeholder = isset( $settings['placeholder_text'] ) ? $settings['placeholder_text'] : '';
        $button_text = isset( $settings['button_text'] ) ? $settings['button_text'] : '';

        // Escape output
        $label_esc = esc_html( $label );
        $placeholder_esc = esc_attr( $placeholder );
        $button_text_esc = esc_html( $button_text );

        $unique_id = 'tnwf-' . wp_generate_uuid4();

        ?>
        <div class="tnwf-widget" id="<?php echo esc_attr( $unique_id ); ?>">
            <label class="tnwf-label"><?php echo $label_esc; ?></label><br>
            <input class="tnwf-input" type="text" placeholder="<?php echo $placeholder_esc; ?>" aria-label="<?php echo $label_esc; ?>" />
            <button class="tnwf-button" type="button"><?php echo $button_text_esc; ?></button>
            <div class="tnwf-result" aria-live="polite"></div>
        </div>
        <?php
    }

    protected function _content_template() {
        // Render a simple template for live preview in Elementor editor
        ?>
        <#
        var label = settings.label_text;
        var placeholder = settings.placeholder_text;
        var button = settings.button_text;
        #>
        <div class="tnwf-widget">
            <label class="tnwf-label">{{{ label }}}</label><br>
            <input class="tnwf-input" type="text" placeholder="{{{ placeholder }}}" aria-label="{{{ label }}}" />
            <button class="tnwf-button" type="button">{{{ button }}}</button>
            <div class="tnwf-result" aria-live="polite"></div>
        </div>
        <?php
    }
}
