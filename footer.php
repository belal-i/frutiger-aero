<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Frutiger_Aero
 */

?>

<?php get_sidebar(); ?>

</div>

	<?php if ( get_theme_mod( 'frutiger_aero_show_footer_credit', true) ): ?>

		<footer id="colophon" class="site-footer">
			<div class="site-info">
				<a href="<?php echo esc_url( __( 'https://wordpress.org/', 'frutiger-aero' ) ); ?>">
					<?php
					/* translators: %s: CMS name, i.e. WordPress. */
					printf( esc_html__( 'Proudly powered by %s', 'frutiger-aero' ), 'WordPress' );
					?>
				</a>
				<span class="sep"> | </span>
					<?php
					/* translators: 1: Theme name, 2: Theme author. */
					printf(
						esc_html__(
							'Theme: %1$s by %2$s.',
							'frutiger-aero'
						),
						'frutiger-aero v' . FRUTIGER_AERO_VERSION,
						'<a href="https://github.com/belal-i">Brian Robert Belal</a>'
					);
					?>
			</div><!-- .site-info -->
		</footer><!-- #colophon -->

	<?php endif; ?>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
