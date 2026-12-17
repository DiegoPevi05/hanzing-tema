<?php
get_header();
the_post();
get_template_part( 'template-parts/page-hero', null, array( 'foto' => get_post_thumbnail_id() ?: hanzing_foto_id( 'almacen-2' ) ?: hanzing_foto_id( 'rollos-colores' ) ) );
$almacen_fotos = array_filter( array(
	'almacen-rollos' => 'Anaqueles con stock disponible de lona FIERAFLEX',
	'almacen-3'      => 'Inventario organizado por color y gramaje en León, Gto.',
	'fabrica-lonas'  => 'Proceso de fabricación de lona de PVC de alto peso molecular',
	'stock-motores'  => 'Stock inmediato de motores sopladores para inflables',
	'envios'         => 'Despacho y envíos de rollos a todo México',
	'capas-lona'     => 'Estructura multicapa de PVC sobre tejido base de poliéster',
), fn( $alt, $key ) => hanzing_foto_id( $key ) > 0, ARRAY_FILTER_USE_BOTH );
$v_almacen   = get_option( 'hanzing_video', array() );
$v_fabrica   = get_option( 'hanzing_video_fabrica', array() );
$v_operacion = get_option( 'hanzing_video_operacion', array() );
?>
<section class="section">
	<div class="wrap prose"><?php the_content(); ?></div>
</section>
<?php if ( $almacen_fotos ) : ?>
<section class="section section--steel" aria-labelledby="almacen-title">
	<div class="wrap">
		<div class="head">
			<h2 id="almacen-title" data-reveal>Almacén, fabricación y operación</h2>
			<p class="lead" data-reveal style="--i:1">Inventario real listo para surtir desde un rollo hasta pedidos de distribuidor a todo México.</p>
		</div>
		<ul class="galeria">
			<?php $idx = 0; foreach ( $almacen_fotos as $key => $cap ) : ?>
				<li data-reveal style="--i:<?php echo (int) ( $idx++ % 3 ); ?>">
					<figure>
						<div class="galeria__img"><?php echo hanzing_img( hanzing_foto_id( $key ), '(min-width: 1000px) 30vw, (min-width: 600px) 48vw, 100vw', array( 'alt' => $cap ) ); ?></div>
						<figcaption><?php echo esc_html( $cap ); ?></figcaption>
					</figure>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>
<?php get_template_part( 'template-parts/equipo' ); ?>
<?php $yt = hanzing_contacto( 'youtube_id' ); ?>
<?php if ( $yt || ! empty( $v_fabrica['mp4'] ) || ! empty( $v_almacen['mp4'] ) || ! empty( $v_operacion['mp4'] ) ) : ?>
<section class="section section--steel" aria-labelledby="video-title">
	<div class="wrap">
		<div class="head">
			<h2 id="video-title" data-reveal>Míranos trabajar</h2>
			<p class="lead" data-reveal style="--i:1">Conoce nuestro almacén, carga de pedidos y proceso de fabricación. Más videos en <a class="link" href="<?php echo esc_url( hanzing_contacto( 'youtube' ) ); ?>" target="_blank" rel="noopener">nuestro canal de YouTube</a>.</p>
		</div>
		<?php if ( ! empty( $v_fabrica['mp4'] ) || ! empty( $v_almacen['mp4'] ) || ! empty( $v_operacion['mp4'] ) ) : ?>
			<div class="videos-grid videos-grid--three">
				<?php if ( ! empty( $v_operacion['mp4'] ) ) : ?>
					<figure class="video-card video-card--reel" data-reveal>
						<video controls playsinline preload="none" poster="<?php echo esc_url( wp_get_attachment_url( (int) ( $v_operacion['poster'] ?? 0 ) ) ); ?>">
							<source src="<?php echo esc_url( wp_get_attachment_url( (int) $v_operacion['mp4'] ) ); ?>" type="video/mp4">
						</video>
						<figcaption><strong>Almacén y logística en operación</strong><span>Montacargas, inventario y despacho de rollos</span></figcaption>
					</figure>
				<?php endif; ?>
				<?php if ( ! empty( $v_fabrica['mp4'] ) ) : ?>
					<figure class="video-card video-card--reel" data-reveal style="--i:1">
						<video controls playsinline preload="none" poster="<?php echo esc_url( wp_get_attachment_url( (int) ( $v_fabrica['poster'] ?? 0 ) ) ); ?>">
							<source src="<?php echo esc_url( wp_get_attachment_url( (int) $v_fabrica['mp4'] ) ); ?>" type="video/mp4">
						</video>
						<figcaption><strong>Fábrica de lonas de PVC</strong><span>Producción y control de calidad FIERAFLEX</span></figcaption>
					</figure>
				<?php endif; ?>
				<?php if ( ! empty( $v_almacen['mp4'] ) ) : ?>
					<figure class="video-card video-card--reel" data-reveal style="--i:2">
						<video controls playsinline muted loop preload="none" poster="<?php echo esc_url( wp_get_attachment_url( (int) ( $v_almacen['poster'] ?? 0 ) ) ); ?>">
							<source src="<?php echo esc_url( wp_get_attachment_url( (int) $v_almacen['mp4'] ) ); ?>" type="video/mp4">
						</video>
						<figcaption><strong>Anaqueles con stock disponible</strong><span>Rollos listos para envío a todo México</span></figcaption>
					</figure>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $yt ) : ?>
			<div class="yt" data-yt="<?php echo esc_attr( $yt ); ?>" data-reveal>
				<button type="button" class="yt__btn" aria-label="Reproducir video de Lonas FIERAFLEX">
					<img src="<?php echo esc_url( "https://i.ytimg.com/vi/$yt/hqdefault.jpg" ); ?>" alt="" width="480" height="360" loading="lazy">
					<span class="yt__play"><?php echo hanzing_icon( 'play' ); ?></span>
				</button>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>
<?php
get_template_part( 'template-parts/contacto-banda' );
get_footer();
