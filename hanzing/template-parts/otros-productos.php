<?php
/**
 * Otros rollos y accesorios FIERAFLEX.
 */
$otros = hanzing_otros();
if ( ! $otros ) {
	return;
}
?>
<section class="otros section section--steel" aria-labelledby="otros-title">
	<div class="wrap otros__grid">
		<div class="otros__copy">
			<h2 id="otros-title" data-reveal>También surtimos</h2>
			<p class="lead" data-reveal style="--i:1">Otros rollos y accesorios para completar tu pedido en un solo envío.</p>
			<figure class="otros__foto" data-reveal style="--i:2"><?php echo hanzing_img( hanzing_foto_id( 'complementos' ), '(min-width: 900px) 40vw, 100vw', array( 'alt' => 'Lona azul doblada, soplador para inflables y cinta' ) ); ?></figure>
		</div>
		<ul class="otros__lista">
			<?php foreach ( $otros as $n => $o ) : ?>
				<?php $thumb_id = ! empty( $o[2] ) ? hanzing_foto_id( $o[2] ) : 0; ?>
				<li data-reveal style="--i:<?php echo (int) $n; ?>">
					<div class="otros__item">
						<?php if ( $thumb_id ) : ?><span class="otros__thumb"><?php echo hanzing_img( $thumb_id, '88px', array( 'alt' => $o[0] ) ); ?></span><?php endif; ?>
						<div><strong><?php echo esc_html( $o[0] ); ?></strong><?php if ( $o[1] ) : ?><span><?php echo esc_html( $o[1] ); ?></span><?php endif; ?></div>
					</div>
					<a class="link" href="<?php echo esc_url( hanzing_whatsapp( 'Hola, quiero cotizar ' . $o[0] . ' FIERAFLEX.' ) ); ?>" target="_blank" rel="noopener">Cotizar<span class="visually-hidden"> <?php echo esc_html( $o[0] ); ?></span></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
	$motores_gal = array_filter( array(
		'motor-soplador'   => 'Motor soplador vista lateral',
		'motor-soplador-2' => 'Motor soplador vista posterior',
		'motor-soplador-3' => 'Motor soplador detalle de rejilla y cable',
		'motor-soplador-4' => 'Motor soplador boca de aire',
		'stock-motores'    => 'Stock disponible de motores sopladores en almacén',
	), fn( $a, $k ) => hanzing_foto_id( $k ) > 0, ARRAY_FILTER_USE_BOTH );
	if ( $motores_gal ) :
	?>
		<div class="wrap otros__gal">
			<h3 data-reveal>Motores sopladores y stock en almacén</h3>
			<ul class="muestrario">
				<?php $mi = 0; foreach ( $motores_gal as $mk => $malt ) : ?>
					<li data-reveal style="--i:<?php echo (int) $mi++; ?>">
						<figure>
							<div class="muestrario__img"><?php echo hanzing_img( hanzing_foto_id( $mk ), '(min-width: 1000px) 18vw, 45vw', array( 'alt' => $malt ) ); ?></div>
							<figcaption><?php echo esc_html( $malt ); ?></figcaption>
						</figure>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
</section>
