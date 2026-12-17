<?php
/**
 * Videos reales de FIERAFLEX en portada: escenario interactivo con selector lateral.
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
			<p class="lead" data-reveal style="--i:1">Recorre nuestro almacén, el proceso de fabricación y nuestras lonas trabajando en proyectos reales. Elige un video para verlo.</p>
		</div>
		<?php get_template_part( 'template-parts/video-stage', null, array( 'videos' => $videos, 'etiqueta' => 'Videos de FIERAFLEX' ) ); ?>
	</div>
</section>
