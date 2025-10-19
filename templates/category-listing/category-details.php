<?php
/**
 * Template for the [eon_articles_listing] shortcode.
 *
 * @var EON_Customization $this
 */

if ( is_product_category() ) {
    $current_category = get_queried_object();
    $thumbnail_id     = get_term_meta( $current_category->term_id, 'thumbnail_id', true );
    $image_url        = wp_get_attachment_url( $thumbnail_id );
} else {
    echo '<p>' . __( 'No category selected.', 'eon-customization' ) . '</p>';
    return;
}

$discipline_slug = isset($_GET['discipline']) ? sanitize_title($_GET['discipline']) : '';

$subcategories = get_terms( array(
    'taxonomy'   => 'product_cat',
    'hide_empty' => false,
    'parent'     => $current_category->term_id,
) );

$per_page      = 4;
$paged         = 1;
$total_subs    = count( $subcategories );
$shown_counter = 0;
?>

<div class="eon-articles-container">
    <div class="eon-category-top">
        <div class="eon-product-image-handle">
            <div class="eon-category-image">
                <?php if ( $image_url ) : ?>
                    <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $current_category->name ); ?>">
                <?php else : ?>
                    <img src="<?php echo esc_url( wc_placeholder_img_src() ); ?>" alt="<?php esc_attr_e( 'No image', 'eon-customization' ); ?>">
                <?php endif; ?>
            </div>
        </div>
        <div class="eon-category-description">
            <h1><?php echo esc_html( $current_category->name ); ?></h1>
            <p><?php echo esc_html( $current_category->description ); ?></p>
        </div>
    </div>

    <div class="eon-category-wrapper eon-subcategories-wrap">
        <?php foreach ( $subcategories as $subcategory ) :
            $shown_counter++;
            if ( $shown_counter > $per_page ) break;

            $thumbnail_id = get_term_meta( $subcategory->term_id, 'thumbnail_id', true );
            $image_url    = wp_get_attachment_url( $thumbnail_id );
            $link         = get_term_link( $subcategory );
            ?>
            <div class="eon-category-card">
                <a href="<?php echo esc_url( $link ); ?>">
                    <img src="<?php echo esc_url( $image_url ? $image_url : wc_placeholder_img_src() ); ?>" alt="<?php echo esc_attr( $subcategory->name ); ?>" />
                    <h4><?php echo esc_html( $subcategory->name ); ?></h4>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ( $total_subs > $per_page ) : ?>
        <div class="eon-subcategory-loadmore-wrap">
            <button id="eon-load-more-subcategories"
                    class="eon-loadmore-button"
                    data-page="1"
                    data-category="<?php echo esc_attr( $current_category->term_id ); ?>">
                <?php esc_html_e( 'Load More', 'eon-customization' ); ?> <i class="fas fa-arrow-down"></i>
            </button>
        </div>
    <?php endif; ?>

    <div id="eon-articles-wrap" data-category-id="<?php echo esc_attr( $current_category->term_id ); ?>">
        <div class="eon-articles-toolbar">
            <button class="eon-filter-button">
                <span class="dashicons dashicons-filter"></span> <?php esc_html_e( 'Filter', 'eon-customization' ); ?>
            </button>
            <select class="eon-sort-dropdown">
                <option value="desc"><?php esc_html_e( 'Sort Article No Descending', 'eon-customization' ); ?></option>
                <option value="asc"><?php esc_html_e( 'Sort Article No Ascending', 'eon-customization' ); ?></option>
            </select>
        </div>

        <div class="eon-filter-sidebar-overlay"></div>

        <div id="eon-filter-sidebar" class="eon-filter-sidebar">
            <div class="eon-filter-header">
                <span><?php esc_html_e( 'Filter', 'eon-customization' ); ?></span>
                <button id="eon-filter-close">&times;</button>
            </div>
            <div class="eon-filter-content">
                <?php
                $attribute_taxonomies = wc_get_attribute_taxonomies();
                foreach ( $attribute_taxonomies as $attribute ) {
                    $taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );
                    $terms    = get_terms( $taxonomy, array( 'hide_empty' => true ) );

                    if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) :
                        ?>
                        <div class="eon-filter-group">
                            <div class="eon-filter-title" data-toggle="filter-<?php echo esc_attr( $taxonomy ); ?>">
                                <h4><?php echo esc_html( wc_attribute_label( $taxonomy ) ); ?></h4>
                                <span class="eon-toggle-icon">&#9660;</span>
                            </div>
                            <div class="eon-filter-options" id="filter-<?php echo esc_attr( $taxonomy ); ?>">
                                <?php
                                foreach ( $terms as $term ) {
                                    $product_query = new WP_Query( array(
                                        'post_type'      => 'product',
                                        'post_status'    => 'publish',
                                        'posts_per_page' => -1,
                                        'fields'         => 'ids',
                                        'tax_query'      => array(
                                            array(
                                                'taxonomy' => $taxonomy,
                                                'field'    => 'term_id',
                                                'terms'    => $term->term_id,
                                            ),
                                            array(
                                                'taxonomy' => 'product_cat',
                                                'field'    => 'term_id',
                                                'terms'    => $current_category->term_id,
                                            )
                                        )
                                    ) );
                                    $count = $product_query->found_posts;
                                    $is_checked = ( $taxonomy === 'pa_discipline' && $term->slug === $discipline_slug );
                                    ?>
                                    <label>
                                        <input type="checkbox"
                                               class="eon-attribute-filter"
                                               value="<?php echo esc_attr( $term->slug ); ?>"
                                               data-attribute="<?php echo esc_attr( $taxonomy ); ?>"
                                            <?php checked( $is_checked ); ?>>
                                        <?php echo esc_html( $term->name ); ?> (<?php echo intval( $count ); ?>)
                                    </label>
                                    <?php
                                    wp_reset_postdata();
                                }
                                ?>
                            </div>
                        </div>
                    <?php endif;
                }
                ?>
            </div>
        </div>

        <div id="eon-skeleton-loader" class="eon-skeleton-wrapper" style="display: none;">
            <?php for ( $i = 0; $i < 10; $i++ ) : ?>
                <div class="eon-skeleton-item">
                    <div class="eon-skeleton-thumbnail"></div>
                    <div class="eon-skeleton-content">
                        <div class="eon-skeleton-line short"></div>
                        <div class="eon-skeleton-line long"></div>
                        <div class="eon-skeleton-line short"></div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>

        <div id="eon-articles-response">
            <?php
            $initial_filters = [];
            if ( $discipline_slug ) {
                $initial_filters[] = array(
                    'taxonomy' => 'pa_discipline',
                    'field'    => 'slug',
                    'terms'    => $discipline_slug,
                );
            }
            echo $this->eon_render_articles( 1, 'desc', 10, $initial_filters, $current_category->term_id );
            ?>
        </div>
    </div>
</div>
