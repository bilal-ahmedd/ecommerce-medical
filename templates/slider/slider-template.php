<?php
$slides = get_option( 'eon_medical_slider', [] );

if ( ! empty( $slides ) ) : ?>
    <div class="eon-medical-slider-container">
        <div class="eon-medical-slider">
            <?php foreach ( $slides as $i => $slide ) : ?>
                <div class="eon-medical-slide">
                    <img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo esc_attr( $slide['title'] ); ?>" class="eon-slide-image">
                    <?php if ( ! empty( $slide['overlay'] ) ) : ?>
                        <div class="eon-triangle-overlay"></div>
                    <?php endif; ?>
                    <div class="eon-slide-content">
                        <h2><?php echo esc_html( $slide['title'] ); ?></h2>
                        <button class="eon-health-care-btn">
                            <?php echo esc_html( $slide['button'] ); ?>
                        </button>
                        <p><?php echo esc_html( $slide['description'] ); ?></p>
                        <a href="<?php echo esc_url( $slide['link'] ); ?>" class="eon-our-products-btn">
                            <?php echo esc_html( $slide['anchor_text'] ?? 'Learn More →' ); ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ( count( $slides ) > 1 ) : ?>
            <div class="eon-slider-bullets">
                <?php foreach ( $slides as $index => $_ ) : ?>
                    <span class="eon-bullet<?php echo ( $index === 0 ) ? ' active' : ''; ?>" onclick="eon_moveSlide(<?php echo $index; ?>)"></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
