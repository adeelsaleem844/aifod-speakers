<?php
/**
 * Single speaker card, used by the front page grid and the AJAX filter response.
 *
 * @package AIFOD_Speakers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aifod_speaker_id   = get_the_ID();
$aifod_name         = get_the_title();
$aifod_job_title    = get_post_meta( $aifod_speaker_id, '_aifod_job_title', true );
$aifod_organization = get_post_meta( $aifod_speaker_id, '_aifod_organization', true );
?>
<article class="speaker-card">
	<div class="speaker-card__media">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php
			the_post_thumbnail(
				'aifod-portrait',
				array(
					'class'   => 'speaker-card__portrait',
					'alt'     => sprintf(
						/* translators: %s: speaker name. */
						esc_attr__( 'Portrait of %s', 'aifod-speakers' ),
						$aifod_name
					),
					'loading' => 'lazy',
				)
			);
			?>
		<?php else : ?>
			<div class="speaker-card__portrait speaker-card__portrait--placeholder" role="img"
				aria-label="<?php echo esc_attr( $aifod_name ? $aifod_name : __( 'Speaker portrait unavailable', 'aifod-speakers' ) ); ?>">
				<span aria-hidden="true"><?php echo esc_html( aifod_get_initials( $aifod_name ) ); ?></span>
			</div>
		<?php endif; ?>
	</div>

	<div class="speaker-card__body">
		<h3 class="speaker-card__name">
			<?php echo esc_html( $aifod_name ? $aifod_name : __( '(Unnamed speaker)', 'aifod-speakers' ) ); ?>
		</h3>

		<?php if ( $aifod_job_title ) : ?>
			<p class="speaker-card__job-title"><?php echo esc_html( $aifod_job_title ); ?></p>
		<?php endif; ?>

		<?php if ( $aifod_organization ) : ?>
			<p class="speaker-card__organization"><?php echo esc_html( $aifod_organization ); ?></p>
		<?php endif; ?>

		<div class="speaker-card__actions">
			<button type="button" class="speaker-card__book"
				data-speaker-id="<?php echo esc_attr( (string) $aifod_speaker_id ); ?>"
				data-speaker-name="<?php echo esc_attr( $aifod_name ); ?>">
				<?php esc_html_e( 'Book a Meeting', 'aifod-speakers' ); ?>
			</button>
		</div>
	</div>
</article>
