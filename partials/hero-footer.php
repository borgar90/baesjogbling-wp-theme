<div class="hero-footer-wrapper">
  <div class="hero-footer">
    <div class="hero-categories">
      <?php
        $args = [
          'taxonomy'   => 'product_cat',
          'parent'     => 0,
          'hide_empty' => true,
          'orderby'    => 'menu_order',
          'order'      => 'ASC'
        ];
        $cats = get_terms($args);
        if (!empty($cats)) :
          foreach ($cats as $cat) :
            $thumb_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
            $img_url = $thumb_id
              ? wp_get_attachment_url($thumb_id)
              : get_template_directory_uri() . '/assets/icons/default-poop.svg';
      ?>
        <a href="<?php echo esc_url(get_term_link($cat)); ?>" class="hero-category">
          <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($cat->name); ?>">
          <span><?php echo esc_html($cat->name); ?></span>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div>
