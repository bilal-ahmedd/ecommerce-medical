<div class="eon-medical-wrap">
    <h1 class="wp-heading-inline"><?php echo __( 'Eon Medical Quotes', 'eon-customization' ); ?></h1>
    <table class="wp-list-table widefat fixed striped eon-medical-quotes-table">
        <thead>
            <tr>
                <th><?php echo __( 'S.no', 'eon-customization' ); ?></th>
                <th><?php echo __( 'Product ID', 'eon-customization' ); ?></th>
                <th><?php echo __( 'SKU', 'eon-customization' ); ?></th>
                <th><?php echo __( 'Quantity', 'eon-customization' ); ?></th>
                <th><?php echo __( 'Type', 'eon-customization' ); ?></th>
                <th><?php echo __( 'Name', 'eon-customization' ); ?></th>
                <th><?php echo __( 'Email', 'eon-customization' ); ?></th>
                <th><?php echo __( 'File', 'eon-customization' ); ?></th>
                <th><?php echo __( 'Submitted At', 'eon-customization' ); ?></th>
                <th><?php echo __( 'Actions', 'eon-customization' ); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if ( ! empty( $quotes ) ) {
                $sno = 1;
                foreach ( $quotes as $quote ) {
                    $product_id    = isset( $quote->product_id ) ? intval( $quote->product_id ) : 0;
                    $data_type     = isset( $quote->data_type ) ? $quote->data_type : '';
                    $quote_name    = isset( $quote->name ) ? $quote->name : '';
                    $email         = isset( $quote->email ) ? $quote->email : '';
                    $url           = isset( $quote->file_url ) ? $quote->file_url : '';
                    $submitted_at  = isset( $quote->submitted_at ) ? $quote->submitted_at : '';

                    // Meta values
                    $quantity      = get_post_meta( $product_id, '_quote_quantity', true );
                    $sku           = get_post_meta( $product_id, '_quote_sku_used', true );
                    ?>
                    <tr>
                        <td><?php echo $sno++; ?></td>
                        <td><?php echo $product_id; ?></td>
                        <td><?php echo esc_html( $sku ); ?></td>
                        <td><?php echo esc_html( $quantity ); ?></td>
                        <td><?php echo esc_html( $data_type ); ?></td>
                        <td><?php echo esc_html( $quote_name ); ?></td>
                        <td><?php echo esc_html( $email ); ?></td>
                        <td>
                            <a href="<?php echo esc_url( $url ); ?>" target="_blank"><?php echo __( 'View', 'eon-customization' ); ?></a>
                        </td>
                        <td><?php echo esc_html( $submitted_at ); ?></td>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="eon_delete_quote_id" value="<?php echo esc_attr( $quote->id ); ?>">
                                <button type="submit" class="button" onclick="return confirm('<?php echo esc_js( __( 'Are you sure you want to delete this quote?', 'eon-customization' ) ); ?>');"><?php echo __( 'Delete', 'eon-customization' ); ?></button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="11" class="eon-medical-no-quotes"><?php echo __( 'No quotes found.', 'eon-customization' ); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
