<?php
/**
 * Front Page Template with Animated Hero + Featured Products
 * @package BaesjOgBling
 */

get_header();

// Hent opptil 5 fremhevede produkter
$args = [
  'post_type'      => 'product',
  'posts_per_page' => 5,
  'tax_query'      => [
    [
      'taxonomy' => 'product_visibility',
      'field'    => 'name',
      'terms'    => 'featured',
      'operator' => 'IN',
    ],
  ],
];
$featured = new WP_Query($args);
?>

<main id="main" class="site-main">

  <!-- ================= HERO SECTION ================= -->
  <section class="hero">
    <div class="hero-baesj">
      <div class="hero-inner">
        <div class="hero-text">
          <h1>Morsom merch med bæsj & bling</h1>
          <p>Norsk nettbutikk med klær og tilbehør pyntet av søte og småfrekke bæsjefigurer.</p>
          <div class="hero-buttons">
            <a href="/butikk" class="hero-btn primary">Se produkter</a>
            <a href="/kategori/t-skjorter" class="hero-btn secondary">T-skjorter</a>
          </div>
        </div>
        <div class="hero-graphic">
          <?php get_template_part('partials/poop-hero'); ?>
        </div>
      </div>
    </div>
  </section>


  <!-- ================= FEATURED PRODUCTS ================= -->
  <section class="featured-products">
    <h2>Utvalgte produkter</h2>
    <?php echo do_shortcode('[products limit="4" columns="4" orderby="date"]'); ?>
  </section>

  <section class="hero-cta">
    <div class="hero-cta-inner">
      <div class="hero-cta-text">
        <h3>Bli med i bæsj & bling-klubben</h3>
        <p>Få tidlig tilgang til nye drops, eksklusive rabatter og småfrekke nyheter rett i innboksen.</p>
      </div>
      <a href="/kontakt" class="hero-cta-button">Meld meg på</a>
    </div>
  </section>

  <section class="extra-content">
    <div class="extra-cards">
      <article class="extra-card">
        <h4>Rask levering</h4>
        <p>Vi sender fra Norge med sporing slik at du får varene på døren uten stress.</p>
      </article>
      <article class="extra-card">
        <h4>Søte & tøffe design</h4>
        <p>Originale illustrasjoner og høy kvalitet på stoff og trykk.</p>
      </article>
      <article class="extra-card">
        <h4>Gaver som trigger latter</h4>
        <p>Perfekt for vennegjengen, bursdager og hverdagshumor.</p>
      </article>
    </div>
  </section>

</main>

<?php get_footer(); ?>
