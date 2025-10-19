<?php
/**
 * Template: Category Listing
 *
 * This template displays a grid of product categories,
 *
 * @package EON_Customization
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// These variables must be passed before including this template:
// $heading_html      - HTML for the discipline heading (optional).
// $product_categories - Array of WP_Term objects.
// $discipline_slug   - The current discipline slug.
?>

<?php if ( ! empty( $heading_html ) ) : ?>
    <?php echo $heading_html; ?>
<?php endif; ?>

<div class="eon-category-wrapper">
    <?php foreach ( $product_categories as $category ) :
        $thumbnail_id  = get_term_meta( $category->term_id, 'thumbnail_id', true );
        $image_url     = wp_get_attachment_url( $thumbnail_id );
        $category_link = add_query_arg(
            'discipline',
            esc_attr( $discipline_slug ),
            get_term_link( $category )
        );
        ?>
        <div class="eon-category-card">
            <a href="<?php echo esc_url( $category_link ); ?>">
                <img src="<?php echo esc_url( $image_url ? $image_url : wc_placeholder_img_src() ); ?>"
                     alt="<?php echo esc_attr( $category->name ); ?>" />
                <h4><?php echo esc_html( $category->name ); ?></h4>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<?php if ( empty( $product_categories ) ) : ?>
    <div class="eon-no-product-found">
        <?php esc_html_e( 'No categories found.', 'eon-customization' ); ?>
    </div>
<?php endif; ?>
