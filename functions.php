<?php
/**
 * Laster inn foreldrestilarket og legger til eget.
 */
add_action('wp_enqueue_scripts', function () {
    // Parent theme stylesheet
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // Child theme stylesheet
    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        ['parent-style'],
        '1.0'
    );

    wp_enqueue_style('product-style', get_stylesheet_directory_uri() . '/assets/css/product.css', array('child-style'), '1.0');


    // Custom global styles
    wp_enqueue_style(
        'bling-style',
        get_stylesheet_directory_uri() . '/assets/css/custom.css',
        ['child-style'],
        '1.0'
    );

    // Hero styles (note: using get_stylesheet_directory_uri)
    wp_enqueue_style(
        'hero-style',
        get_stylesheet_directory_uri() . '/assets/css/hero.css',
        ['bling-style'], // load after custom.css
        '1.0'
    );

    // Topbar styles
    wp_enqueue_style(
        'topbar-style',
        get_stylesheet_directory_uri() . '/assets/css/topbar.css',
        ['bling-style'],
        '1.0'
    );

    wp_enqueue_script(
        'cart-refresh',
        get_stylesheet_directory_uri() . '/assets/js/cart-refresh.js',
        ['jquery'],
        '1.0',
        true
    );

    if ( class_exists( 'WC_AJAX' ) ) {
        $ajax_url = WC_AJAX::get_endpoint( 'baesj_cart_fragments' );
    } else {
        $ajax_url = admin_url( 'admin-ajax.php?action=baesj_cart_fragments' );
    }

    wp_localize_script(
        'cart-refresh',
        'baesjCartRefresh',
        [
            'fragmentsUrl' => $ajax_url,
        ]
    );
});

// Render topbar after the opening <body> tag so it's placed correctly across the site
add_action('wp_body_open', function() {
    // Use child theme partial
    get_template_part('partials/topbar');
});

// Remove Astra's default header markup entirely so only the custom topbar/nav renders.
add_action('init', function () {
    remove_action('astra_header', 'astra_header_markup');
});

add_action('wp', function() {
  remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_category_title', 5);
  remove_action('woocommerce_shop_loop_item_title', 'astra_woocommerce_shop_product_category', 8);
});

// Ensure cart fragments remain active on all pages so the cart icon updates everywhere.
add_filter('woocommerce_cart_fragments_enabled', '__return_true');

if ( ! function_exists( 'baesj_render_cart_icon' ) ) {
    /**
     * Output reusable cart icon markup.
     *
     * @param array $args Customization args.
     * @return string
     */
    function baesj_render_cart_icon( $args = [] ) {
        $defaults = [
            'location'   => 'main',
            'show_label' => false,
        ];
        $args       = wp_parse_args( $args, $defaults );

        $cart_url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '/handlekurv';
        $cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
        $classes    = 'cart-icon cart-icon--' . esc_attr( $args['location'] );

        ob_start();
        ?>
        <a class="<?php echo esc_attr( $classes ); ?>" href="<?php echo esc_url( $cart_url ); ?>" aria-label="<?php esc_attr_e( 'Handlekurv', 'baesjogbling' ); ?>">
            <span class="cart-svg" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 4h2l3.6 9.59a1 1 0 0 0 .93.65H17a1 1 0 0 0 .96-.74L20 6H6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="9" cy="20" r="1.6" fill="currentColor"/>
                    <circle cx="17" cy="20" r="1.6" fill="currentColor"/>
                </svg>
            </span>
            <?php if ( ! empty( $args['show_label'] ) ) : ?>
                <span class="cart-label"><?php esc_html_e( 'Handlekurv', 'baesjogbling' ); ?></span>
            <?php endif; ?>
            <span class="cart-count" <?php if ( 0 === (int) $cart_count ) echo 'data-empty="true"'; ?>>
                <?php echo esc_html( $cart_count ); ?>
            </span>
        </a>
        <?php
        return trim( ob_get_clean() );
    }
}

add_filter( 'woocommerce_add_to_cart_fragments', function( $fragments ) {
    if ( ! function_exists( 'baesj_render_cart_icon' ) ) {
        return $fragments;
    }

    $fragments['a.cart-icon--utility'] = baesj_render_cart_icon( ['location' => 'utility'] );
    $fragments['a.cart-icon--main']    = baesj_render_cart_icon( ['location' => 'main'] );

    return $fragments;
});

function baesj_ajax_cart_fragments() {
    if ( ! function_exists( 'baesj_render_cart_icon' ) ) {
        wp_send_json_error();
    }

    wp_send_json_success(
        [
            'utility' => baesj_render_cart_icon( [ 'location' => 'utility' ] ),
            'main'    => baesj_render_cart_icon( [ 'location' => 'main' ] ),
        ]
    );
}
add_action( 'wc_ajax_baesj_cart_fragments', 'baesj_ajax_cart_fragments' );
add_action( 'wc_ajax_nopriv_baesj_cart_fragments', 'baesj_ajax_cart_fragments' );


/**
 * WooCommerce + thumbnails support
 */
add_action('after_setup_theme', function () {
    add_theme_support('woocommerce');
    add_theme_support('post-thumbnails');
});
