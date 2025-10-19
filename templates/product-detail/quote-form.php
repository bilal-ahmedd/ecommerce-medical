<div class="eon-medical-user-type">
    <button type="button" class="eon-medical-btn selected" data-type="practitioner">
        <i class="fas fa-user-md"></i>
        <?php _e( 'Practitioner', 'eon-customization' ); ?>
    </button>
    <button type="button" class="eon-medical-btn" data-type="hospital">
        <i class="fas fa-hospital"></i>
        <?php _e( 'Hospital', 'eon-customization' ); ?>
    </button>
    <button type="button" class="eon-medical-btn" data-type="distributor">
        <i class="fas fa-network-wired"></i>
        <?php _e( 'Distributor', 'eon-customization' ); ?>
    </button>
    <button type="button" class="eon-medical-btn" data-type="other">
        <i class="fas fa-user"></i>
        <?php _e( 'Other', 'eon-customization' ); ?>
    </button>
</div>
<form id="eon-medical-form" class="eon-medical-form" enctype="multipart/form-data">
    <input type="hidden" name="user_type" id="eon-medical-user-type" value="practitioner">
    <input type="hidden" id="product-id" name="product_id" value="<?php echo get_the_ID(); ?>">
    <input type="text" name="medical_center" class="eon-medical-input" placeholder="<?php esc_attr_e( 'Organizer Name', 'eon-customization' ); ?>" required>
    <input type="text" name="name" class="eon-medical-input" placeholder="<?php esc_attr_e( 'Name', 'eon-customization' ); ?>" required>
    <input type="email" name="email" class="eon-medical-input" placeholder="<?php esc_attr_e( 'Email Address', 'eon-customization' ); ?>" required>
    <div style="display: flex; gap: 10px;">
        <select name="country" class="eon-medical-select" required>
            <option value=""><?php _e( 'Select Country', 'eon-customization' ); ?></option>
            <?php
            $country_list = get_country_list(); 
            foreach ( $country_list as $country ) {
                echo '<option value="' . esc_attr( $country ) . '">' . esc_html( $country ) . '</option>';
            }
            ?>
        </select>
        <input type="text" name="phone" class="eon-medical-input" placeholder="<?php esc_attr_e( 'Phone Number', 'eon-customization' ); ?>" required>
    </div>
    <textarea name="message" class="eon-medical-textarea" placeholder="<?php esc_attr_e( 'Message', 'eon-customization' ); ?>" required></textarea>
    
    <div class="eon-medical-file-upload">
        <input type="file" id="file-upload" name="file" accept="image/*,application/pdf" hidden>
        <label for="file-upload" class="upload-label"><?php _e( 'Drag & drop files or', 'eon-customization' ); ?> <span><?php _e( 'Browse', 'eon-customization' ); ?></span></label>
        <div id="file-preview" class="file-preview" style="display: none;">
            <span id="file-name"></span>
            <button type="button" id="remove-file"><?php _e( 'Remove', 'eon-customization' ); ?></button>
        </div>
    </div>
    
    <input type="checkbox" name="updates"> <?php _e( 'I have read and accepted the <a style="color: #0A5694;" href="' . get_permalink( get_page_by_path( 'privacy-policy' ) ) . '" target="_blank">privacy policy</a>', 'eon-customization' ); ?>
    <button type="button" id="eon-medical-submit" class="eon-medical-button"><?php _e( 'Quick Quote', 'eon-customization' ); ?></button>
    <div id="eon-medical-response"></div>
</form>