<?php
/**
 * Site footer.
 *
 * @package AIFOD_Speakers
 */
?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<p>
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
			<?php echo esc_html( get_bloginfo( 'name' ) ); ?> &mdash;
			<?php esc_html_e( 'AI for Developing Countries Forum', 'aifod-speakers' ); ?>
		</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
