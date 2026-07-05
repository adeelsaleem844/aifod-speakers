<?php
/**
 * Front page: AIFOD speaker directory.
 *
 * @package AIFOD_Speakers
 */

get_header();
?>
<main class="site-main">

	<section class="hero">
		<div class="hero__inner">
			<p class="hero__eyebrow"><?php esc_html_e( 'AIFOD Forum', 'aifod-speakers' ); ?></p>
			<h1 class="hero__title"><?php esc_html_e( 'Speaker Directory', 'aifod-speakers' ); ?></h1>
			<p class="hero__subtitle">
				<?php esc_html_e( 'Ministers, executives and experts shaping artificial intelligence for the developing world.', 'aifod-speakers' ); ?>
			</p>
		</div>
	</section>

	<section class="speakers">
		<div class="speakers__inner">
			<?php
			$aifod_speakers_query = new WP_Query(
				array(
					'post_type'      => 'speaker',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'orderby'        => 'title',
					'order'          => 'ASC',
					'no_found_rows'  => true,
				)
			);
			?>

			<?php if ( $aifod_speakers_query->have_posts() ) : ?>

				<?php $aifod_organizations = aifod_get_speaker_organizations(); ?>
				<?php if ( $aifod_organizations ) : ?>
					<div class="speakers__toolbar">
						<label class="speakers__filter-label" for="aifod-org-filter">
							<?php esc_html_e( 'Filter by Organization', 'aifod-speakers' ); ?>
						</label>
						<select class="speakers__filter-select" id="aifod-org-filter">
							<option value=""><?php esc_html_e( 'All organizations', 'aifod-speakers' ); ?></option>
							<?php foreach ( $aifod_organizations as $aifod_org ) : ?>
								<option value="<?php echo esc_attr( $aifod_org ); ?>"><?php echo esc_html( $aifod_org ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				<?php endif; ?>

				<p class="speakers__status" id="aifod-filter-status" role="status" aria-live="polite"></p>

				<div class="speaker-grid" id="aifod-speaker-grid">
					<?php
					while ( $aifod_speakers_query->have_posts() ) {
						$aifod_speakers_query->the_post();
						get_template_part( 'template-parts/speaker-card' );
					}
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<div class="speakers__empty">
					<h2><?php esc_html_e( 'Speakers coming soon', 'aifod-speakers' ); ?></h2>
					<p><?php esc_html_e( 'Our speaker line-up has not been announced yet. Please check back shortly.', 'aifod-speakers' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>

</main>
<?php
get_footer();
