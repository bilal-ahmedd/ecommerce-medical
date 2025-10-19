<?php
/**
 * Template for rendering the filtered product articles list with pagination.
 *
 * @var WP_Query $query
 * @var int $paged
 * @var int $posts_per_page
 * @var string $orderby
 * @var array $attribute_filters
 * @var int $term_id
 */

if ( $query->have_posts() ) :
    echo '<div class="eon-articles-list">';
    while ( $query->have_posts() ) :
        $query->the_post();
        $product = wc_get_product( get_the_ID() );
        $product_id = get_the_ID();
        ?>
        <div class="eon-article-item" data-product-id="<?php echo esc_attr( $product_id ); ?>">
            <div class="eon-article-checkbox">
                <input type="checkbox" name="eon_select_product[]" value="<?php echo esc_attr( $product_id ); ?>">
            </div>
            <div class="eon-article-thumbnail">
                <a href="<?php the_permalink(); ?>"><?php echo $product->get_image(); ?></a>
            </div>
            <div class="eon-article-details">
                <strong><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></strong>
                <p class="eon-sku-number">
                    <?php esc_html_e( 'Article No:', 'eon-customization' ); ?>
                    <?php echo esc_html( $product->get_sku() ); ?>
                </p>
            </div>
            <div class="eon-article-cart">
                <div class="quantity">
                    <button type="button" class="minus">&#8722;</button>
                    <input type="number" name="quantity" value="1" min="1" max="100">
                    <button type="button" class="plus">+</button>
                </div>
                <a href="<?php the_permalink(); ?>" class="button view-product-button">
                    <span class="dashicons dashicons-arrow-right-alt2"></span> <?php esc_html_e( 'Proceed', 'eon-customization' ); ?>
                </a>
            </div>
        </div>
        <?php
    endwhile;
    echo '</div>';

    $total_items   = $query->found_posts;
    $total_pages   = $query->max_num_pages;
    $current_start = ( ( $paged - 1 ) * $posts_per_page ) + 1;
    $current_end   = min( $paged * $posts_per_page, $total_items );
    $limit_options = array( 10, 25, 50, 100 );

    if ( ! in_array( $posts_per_page, $limit_options ) ) {
        array_unshift( $limit_options, $posts_per_page );
        $limit_options = array_unique( $limit_options );
    }
    ?>

    <div class="eon-pagination-bar" data-total="<?php echo esc_attr( $total_pages ); ?>">
        <div class="eon-pagination-info">
            <label>
                <?php esc_html_e( 'Items per page:', 'eon-customization' ); ?>
                <select class="eon-items-per-page">
                    <?php foreach ( $limit_options as $option ) : ?>
                        <option value="<?php echo esc_attr( $option ); ?>" <?php selected( $posts_per_page, $option ); ?>>
                            <?php echo esc_html( $option ); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <span class="eon-range-display">
                <?php echo esc_html( $current_start ); ?> - <?php echo esc_html( $current_end ); ?> <?php esc_html_e( 'of', 'eon-customization' ); ?> <?php echo esc_html( $total_items ); ?>
            </span>
        </div>
        <div class="eon-pagination-controls">
            <?php if ( $paged > 1 ) : ?>
                <button class="eon-page-prev" data-page="<?php echo esc_attr( $paged - 1 ); ?>">&#10094;</button>
            <?php else : ?>
                <button class="eon-page-prev" disabled>&#10094;</button>
            <?php endif; ?>

            <?php if ( $paged < $total_pages ) : ?>
                <button class="eon-page-next" data-page="<?php echo esc_attr( $paged + 1 ); ?>">&#10095;</button>
            <?php else : ?>
                <button class="eon-page-next" disabled>&#10095;</button>
            <?php endif; ?>
        </div>
    </div>

<?php else : ?>

    <div class="eon-no-results">
        <div class="eon-no-icon dashicons dashicons-search"></div>
        <h2><?php esc_html_e( 'No Articles Found', 'eon-customization' ); ?></h2>
        <p><?php esc_html_e( 'Try adjusting your filters or browsing a different category.', 'eon-customization' ); ?></p>
    </div>

<?php endif; ?>
