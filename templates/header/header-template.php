<header class="eon-header">
    <div class="eon-header-top">
        <div class="eon-logo">
            <a href="<?php echo home_url(); ?>">
                <img src="<?php echo EON_ASSETS_URL . 'images/eon-logo.png'; ?>" alt="<?php echo __( 'EON Medical', 'eon-customization' ); ?>">
            </a>
        </div>
        <div class="eon-contact">
            <div class="eon-header-num-wrapper">
                <span class="dashicons dashicons-phone eon-contact-item"></span>
                <div class="eon-contact-wrapper">
                    <span><?php echo __( 'Phone Number', 'eon-customization' ); ?></span><span>(650) 121-2132</span>
                </div>
            </div>
            <div class="eon-header-email-wrapper">
                <span class="dashicons dashicons-email eon-contact-item"></span>
                <div class="eon-contact-wrapper">
                    <span><?php echo __( 'Our Email Here', 'eon-customization' ); ?></span><span>example@gmail.com</span>
                </div>
            </div>
        </div>
        <div class="eon-search-container">
            <div class="eon-search-product-wrap">
                <span class="dashicons dashicons-search search-icon"></span>
                <input value="" type="text" class="search-input" id="eon_header_search" placeholder="<?php echo __( 'Search for products & News', 'eon-customization' ); ?>">
                <div class="eon-medical-search-results"></div>
            </div>
            <a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>">
                <div class="eon-icon-container">
                    <div class="eon-icon dashicons dashicons-editor-help"></div>
                </div>
            </a>
        </div>

        <button class="mobile-search-button">
            <span class="dashicons dashicons-search"></span>
        </button>
        
        <div class="eon-menu-toggle">
            <span class="dashicons dashicons-menu"></span>
        </div>
    </div>
    
    <nav class="eon-navigation desktop-menu">
        <ul class="eon-navigation-wrapper">
            <?php foreach ( $menu_items as $menu ) { ?>
                <li class="eon-list-item">
                    <a href="<?php echo esc_url( $menu['url'] ); ?>">
                        <?php echo esc_html( $menu['title'] ); ?>
                    </a>
                    <?php if ( ! empty( $menu['children'] ) ) { ?>
                        <span class="eon-arrow-main-menu dashicons dashicons-arrow-down"></span>
                        <ul class="eon-main-list-wrapper">
                            <div class="eon-sub-menu-list-wrapper">
                                <?php foreach ( $menu['children'] as $child ) { ?>
                                    <li class="eon-sub-list-item">
                                        <a class="eon-sub-menu-list" href="<?php echo esc_url( $child['url'] ); ?>"><?php echo esc_html( $child['title'] ); ?></a>
                                        <?php if ( ! empty( $child['children'] ) ) { ?>
                                            <span class="eon-arrow-sub-menu dashicons dashicons-arrow-right-alt"></span>
                                            <ul class="eon-sub-nest-menu">
                                                <?php foreach ( $child['children'] as $sub_child ) { ?>
                                                    <span class="sub-menu-header"><?php echo esc_html( $child['title'] ); ?></span>
                                                    <li>
                                                        <a href="<?php echo esc_url( $sub_child['url'] ); ?>"><?php echo esc_html( $sub_child['title'] ); ?></a>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        <?php } ?>
                                    </li>
                                <?php } ?>
                            </div>
                        </ul>
                    <?php } ?>
                </li>
            <?php } ?>
        </ul>
        <div class="eon-button-container">
            <a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>" class="eon-contact-button">
                <?php echo __( 'Contact Us', 'eon-customization'); ?>
                <span class="dashicons dashicons-phone"></span>
            </a>
        </div>
    </nav>

    <nav class="eon-navigation mobile-menu">
        <ul class="eon-mobile-navigation-wrapper">
            <?php foreach ( $menu_items as $menu ) { ?>
                <li class="eon-mobile-list-item">
                    <a href="<?php echo esc_url( $menu['url'] ); ?>">
                        <?php echo esc_html( $menu['title'] ); ?>
                    </a>
                    <?php if ( ! empty( $menu['children'] ) ) { ?>
                        <span class="eon-arrow-mobile-menu dashicons dashicons-arrow-down"></span>
                        <ul class="eon-mobile-main-list-wrapper">
                            <?php foreach ( $menu['children'] as $child ) { ?>
                                <li class="eon-mobile-sub-list-item">
                                    <a href="<?php echo esc_url( $child['url'] ); ?>"><?php echo esc_html( $child['title'] ); ?></a>
                                    <?php if ( ! empty( $child['children'] ) ) { ?>
                                        <span class="eon-arrow-mobile-sub-menu dashicons dashicons-arrow-down"></span>
                                        <ul class="eon-mobile-sub-nest-menu">
                                            <?php foreach ( $child['children'] as $sub_child ) { ?>
                                                <li>
                                                    <a href="<?php echo esc_url( $sub_child['url'] ); ?>"><?php echo esc_html( $sub_child['title'] ); ?></a>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    <?php } ?>
                                </li>
                            <?php } ?>
                        </ul>
                    <?php } ?>
                </li>
            <?php } ?>
            <li class="eon-mobile-list-item">
            <a href="<?php echo esc_url( home_url( '/contact-us' ) ); ?>" class="">
                <?php echo __( 'Contact Us', 'eon-customization'); ?>
            </a>
            </li>
        </ul>
    </nav>
</header>