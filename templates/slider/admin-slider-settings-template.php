<?php
/**
 * Template: Medical Slider Settings Form
 *
 * @package EON Customization
 */

?>

<div class="wrap">
    <h1><?php esc_html_e( 'Medical Slider Settings', 'eon-customization' ); ?></h1>

    <form method="post" action="">
        <?php wp_nonce_field( 'eon_save_slider_settings', 'eon_slider_nonce' ); ?>

        <div id="eon-slider-wrapper">
            <?php if ( ! empty( $slides ) ) :
                foreach ( $slides as $index => $slide ) : ?>
                    <div class="eon-slide-group">
                        <h3><?php printf( esc_html__( 'Slide %d', 'eon-customization' ), ( $index + 1 ) ); ?></h3>

                        <label><?php esc_html_e( 'Slide Title', 'eon-customization' ); ?></label>
                        <input type="text" name="slides[<?php echo esc_attr( $index ); ?>][title]" value="<?php echo esc_attr( $slide['title'] ); ?>" class="regular-text" />

                        <label><?php esc_html_e( 'Tagline Button Text', 'eon-customization' ); ?></label>
                        <input type="text" name="slides[<?php echo esc_attr( $index ); ?>][button]" value="<?php echo esc_attr( $slide['button'] ); ?>" class="regular-text" />

                        <label><?php esc_html_e( 'Paragraph Text', 'eon-customization' ); ?></label>
                        <textarea name="slides[<?php echo esc_attr( $index ); ?>][description]" rows="3" class="large-text"><?php echo esc_textarea( $slide['description'] ); ?></textarea>

                        <label><?php esc_html_e( 'Anchor Button Title', 'eon-customization' ); ?></label>
                        <input type="text" name="slides[<?php echo esc_attr( $index ); ?>][anchor_text]" value="<?php echo esc_attr( $slide['anchor_text'] ?? '' ); ?>" class="regular-text" />

                        <label><?php esc_html_e( 'Anchor Button URL', 'eon-customization' ); ?></label>
                        <input type="text" name="slides[<?php echo esc_attr( $index ); ?>][link]" value="<?php echo esc_attr( $slide['link'] ); ?>" class="regular-text" />

                        <label><?php esc_html_e( 'Slide Image URL', 'eon-customization' ); ?></label>
                        <input type="text" name="slides[<?php echo esc_attr( $index ); ?>][image]" value="<?php echo esc_attr( $slide['image'] ); ?>" class="regular-text" />

                        <label>
                            <input type="checkbox" name="slides[<?php echo esc_attr( $index ); ?>][overlay]" value="1" <?php checked( $slide['overlay'], 1 ); ?> />
                            <?php esc_html_e( 'Show Triangle Overlay', 'eon-customization' ); ?>
                        </label>

                        <button type="button" class="button eon-remove-slide"><?php esc_html_e( 'Remove Slide', 'eon-customization' ); ?></button>
                        <hr>
                    </div>
                <?php endforeach;
            endif; ?>
        </div>

        <button type="button" class="button" id="eon-add-slide"><?php esc_html_e( 'Add New Slide', 'eon-customization' ); ?></button>
        <p class="submit">
            <input type="submit" name="eon_save_slider" class="button-primary" value="<?php esc_attr_e( 'Save Changes', 'eon-customization' ); ?>" />
        </p>
    </form>
</div>
