<?php
// Simple topbar partial inspired by Amazon's two-row top navigation.
// Use your theme's colors by editing the CSS in assets/custom.css
?>

<?php /* Topbar partial - styles are enqueued via functions.php */ ?>

<!-- Utility topbar -->
<div class="site-topbar">
  <div class="ast-container topbar-inner">
    <div class="topbar-left">
      <a href="#" class="topbar-link">Tilbud i dag</a>
      <a href="#" class="topbar-link">Hjelp</a>
    </div>
    <div class="topbar-right">
      <a href="/min-konto" class="topbar-link">Min konto</a>
    </div>
  </div>
</div>

<!-- Main top navigation with logo, search and actions -->
<nav class="topnav" aria-label="Hovednavigasjon">
  <div class="ast-container topnav-inner">
    <div class="topnav-left">
      <div class="site-brand">
        <a href="<?php echo esc_url( home_url('/') ); ?>" class="site-logo-link">
          <?php
          // Output custom logo if present
          if ( function_exists('the_custom_logo') && has_custom_logo() ) {
            the_custom_logo();
          } else {
            // fallback small logo image from theme (if you have one, adjust path)
            // echo '<img src="' . esc_url( get_stylesheet_directory_uri() . '/assets/img/logo-small.png' ) . '" alt="' . esc_attr( get_bloginfo('name') ) . '" />';
          }
          ?>
        </a>

        <div class="site-text">
          <div class="site-title"><?php echo esc_html( get_bloginfo('name') ); ?></div>
          <div class="site-subtitle"><?php echo esc_html( get_bloginfo('description') ); ?></div>
        </div>
      </div>
    </div>

    <div class="topnav-center">
      <?php
      $product_cats = get_terms([
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'parent'     => 0,
        'orderby'    => 'name'
      ]);
      if (!is_wp_error($product_cats) && !empty($product_cats)) : ?>
        <nav class="topnav-cats" aria-label="Produktkategorier">
          <ul>
            <?php foreach ($product_cats as $cat) : ?>
              <li><a href="<?php echo esc_url(get_term_link($cat)); ?>"><?php echo esc_html($cat->name); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
      <?php endif; ?>
    </div>

    <div class="topnav-right">
      <?php echo baesj_render_cart_icon(['location' => 'main']); ?>
    </div>
  </div>
</nav>
