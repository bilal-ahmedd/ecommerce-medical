<?php
/**
 * Template for rendering AJAX search results dropdown.
 *
 * @var array $products
 * @var WP_Query $posts
 * @var string $highlighted_query
 */
?>

<div class="search-results-dropdown">
    <?php
    if ( ! empty( $products ) || $posts->have_posts() ) :
        echo '<ul>';

        if ( ! empty( $products ) ) :
            echo '<li class="section-title">' . esc_html__( 'Products', 'eon-customization' ) . '</li>';
            foreach ( $products as $product ) :
                $product_name = $product->get_name();
                $highlighted_name = preg_replace( "/($highlighted_query)/i", '<strong>$1</strong>', $product_name );
                ?>
                <li class="search-item">
                    <a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
                        <img src="<?php echo esc_url( wp_get_attachment_url( $product->get_image_id() ) ); ?>" alt="<?php esc_attr_e( 'Product', 'eon-customization' ); ?>">
                        <span><?php echo wp_kses_post( $highlighted_name ); ?></span>
                    </a>
                </li>
            <?php
            endforeach;
        endif;

        if ( $posts->have_posts() ) :
            echo '<li class="section-title">' . esc_html__( 'Eon News & Services', 'eon-customization' ) . '</li>';
            while ( $posts->have_posts() ) :
                $posts->the_post();
                $post_thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' );
                if ( ! $post_thumbnail ) {
                    $post_thumbnail = EON_ASSETS_URL . 'images/no-feature-image.jpg';
                }
                $post_title = get_the_title();
                $highlighted_title = preg_replace( "/($highlighted_query)/i", '<strong>$1</strong>', $post_title );
                ?>
                <li class="search-item">
                    <a href="<?php echo esc_url( home_url( '/' ) . '?s=' . urlencode( get_the_title() ) ); ?>">
                        <img src="<?php echo esc_url( $post_thumbnail ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
                        <span><?php echo wp_kses_post( $highlighted_title ); ?></span>
                    </a>
                </li>
            <?php
            endwhile;
        endif;

        echo '</ul>';
    else :
        echo '<div class="no-results">' . esc_html__( 'No results found.', 'eon-customization' ) . '</div>';
    endif;
    ?>
</div>
