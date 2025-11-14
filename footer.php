<?php
/**
 * Custom footer for Bæsj & Bling child theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?>
<?php astra_content_bottom(); ?>
	</div> <!-- ast-container -->
	</div><!-- #content -->
<?php
	astra_content_after();

	astra_footer_before();
?>

<footer class="site-footer-custom">
	<div class="footer-inner">
		<div class="footer-brand">
			<div class="footer-logo">
				<?php
				if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
					the_custom_logo();
				} else {
					echo '<span class="footer-site-title">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
				}
				?>
			</div>
			<p class="footer-tagline"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
			<ul class="footer-contact">
				<li><strong>E-post:</strong> <a href="mailto:hei@baesjogbling.no">kontakt@baesjogbling.no</a></li>
				<li><strong>Telefon:</strong> <a href="tel:+4740000000">+47 975 01 753</a></li>
				<li><strong>Org.nr:</strong> 999 999 999 MVA</li>
			</ul>
		</div>

		<div class="footer-links">
			<h3>Kundeservice</h3>
			<ul>
				<li><a href="/kontakt">Kontakt oss</a></li>
				<li><a href="/personvern-informasjonskapsler">Personvern og informasjonskapsler</a></li>
				<li><a href="/retur-angrerett">Retur og angrerett</a></li>
				<li><a href="/salgs-og-leveringsvilkar">Salgs- og leveringsvilkår</a></li>
			</ul>
		</div>

		<div class="footer-social">
			<h3>Følg oss</h3>
			<ul>
				<li><a href="https://facebook.com/baesjogbling" target="_blank" rel="noopener">Facebook</a></li>
				<li><a href="https://twitter.com/baesjogbling" target="_blank" rel="noopener">Twitter</a></li>
				<li><a href="https://pinterest.com/baesjogbling" target="_blank" rel="noopener">Pinterest</a></li>
				<li><a href="https://instagram.com/baesjogbling" target="_blank" rel="noopener">Instagram</a></li>
			</ul>
		</div>
	</div>

	<div class="footer-bottom">
		<p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. Alle rettigheter reservert.</p>
		<div class="footer-credit">
			<span>Utviklet av</span>
			<a href="https://bfs-web.no" target="_blank" rel="noopener">
				<img  src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/bfslogo.png' ); ?>" alt="BFS Web" />
				
			</a>
		</div>
	</div>
</footer>

<?php
	astra_footer_after();
?>
	</div><!-- #page -->
<?php
	astra_body_bottom();
	wp_footer();
?>
	</body>
</html>
