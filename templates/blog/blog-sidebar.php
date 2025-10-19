<div class="eon-blog-sidebar">
    <!-- Recent News Section -->
    <div class="eon-recent-news">
        <ul class="eon-news-list">
            <?php
            $query = new WP_Query(array(
                'posts_per_page' => 4, 
                'post_status'    => 'publish',
                'post__not_in'   => array(get_the_ID()) 
            ));
            if ($query->have_posts()) {
                while ($query->have_posts()) {
                    $query->the_post(); ?>
                    <li class="eon-news-item">
                        <a href="<?php echo esc_url(get_permalink()); ?>" class="eon-news-link">
                            <div class="eon-news-thumb">
                                <?php if (has_post_thumbnail()) { 
                                    the_post_thumbnail('thumbnail'); 
                                } else { ?>
                                    <img src="<?php echo EON_ASSETS_URL . 'images/no-feature-image.jpg'; ?>" alt="<?php echo __('Default Image', 'eon-customization'); ?>">
                                <?php } ?>
                            </div>
                            <div class="eon-news-content">
                                <h5 class="eon-news-title"> <?php the_title(); ?> </h5>
                                <span class="eon-news-date"> <?php echo get_the_date('M d, Y'); ?> </span>
                            </div>
                        </a>
                    </li>
                <?php } 
            } else { ?>
                <li class="eon-news-item"><?php echo __('No recent news available.', 'eon-customization'); ?></li>
            <?php }
            wp_reset_postdata();
            ?>
        </ul>
    </div>

    <!-- Popular Tags Section -->
    <div class="eon-popular-tags">
        <h4 class="eon-heading"><?php echo __('POPULAR TAGS', 'eon-customization'); ?></h4>
        <div class="eon-tags">
            <?php
            $tags = get_tags();
            if (!empty($tags)) {
                foreach ($tags as $tag) {
                    ?>
                    <a href="<?php echo get_tag_link($tag->term_id); ?>" class="eon-tag">#<?php echo esc_html($tag->name); ?></a>
                <?php } 
            } else { ?>
                <span><?php echo __('No tags available.', 'eon-customization'); ?></span>
            <?php } ?>
        </div>
    </div>

    <!-- Post Categories Section -->
    <div class="eon-post-categories">
        <h4 class="eon-heading"><?php echo __('POST BY CATEGORY', 'eon-customization'); ?></h4>
        <ul class="eon-category-list">
            <?php
            $categories = get_categories();
            if (!empty($categories)) {
                foreach ($categories as $category) {
                    ?>
                    <li class="eon-category-item">
                        <a href="<?php echo get_category_link($category->term_id); ?>" class="eon-category-link">
                            <?php echo esc_html($category->name); ?> (<?php echo $category->count; ?>)
                        </a>
                    </li>
                <?php } 
            } else { ?>
                <li class="eon-category-item"><?php echo __('No categories available.', 'eon-customization'); ?></li>
            <?php } ?>
        </ul>
    </div>
</div>