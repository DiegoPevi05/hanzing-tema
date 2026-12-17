<?php
/**
 * Videos reales de FIERAFLEX en portada: almacén, fabricación, líneas Black out e inflables.
 * Usa preload="none" con poster WebP para no penalizar la velocidad inicial de la portada.
 */
$videos = get_option( 'hanzing_videos_portada', array() );
if ( empty( $videos ) || ! is_array( $videos ) ) {
	return;
}
?>
<section class="section section--steel videos-home" aria-labelledby="videos-home-title">
	<div class="wrap">
		<div class="head">
			<h2 id="videos-home-title" data-reveal>FIERAFLEX en acción</h2>
			<p class="lead" data-reveal style="--i:1">Recorre nuestro almacén, el proceso de fabricación y nuestras lonas trabajando en proyectos reales.</p>
		</div>
		<div class="videos-grid videos-grid--three">
			<?php foreach ( $videos as $idx => $v ) : ?>
				<?php
				$mp4    = ! empty( $v['mp4'] ) ? wp_get_attachment_url( (int) $v['mp4'] ) : '';
				$poster = ! empty( $v['poster'] ) ? wp_get_attachment_url( (int) $v['poster'] ) : '';
				if ( ! $mp4 ) {
					continue;
				}
				?>
				<figure class="video-card video-card--reel" data-reveal style="--i:<?php echo (int) ( $idx % 3 ); ?>">
					<video controls playsinline preload="none"<?php echo $poster ? ' poster="' . esc_url( $poster ) . '"' : ''; ?>>
						<source src="<?php echo esc_url( $mp4 ); ?>" type="video/mp4">
					</video>
					<figcaption>
						<strong><?php echo esc_html( $v['titulo'] ?? '' ); ?></strong>
						<?php if ( ! empty( $v['nota'] ) ) : ?><span><?php echo esc_html( $v['nota'] ); ?></span><?php endif; ?>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
