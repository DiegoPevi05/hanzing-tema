<?php
/**
 * Sección 50/50 en pantalla dividida:
 * Mitad de pantalla con video grande en loop encadenado (Almacén y logística → Fábrica de lonas de PVC → loop)
 * y la otra mitad con textos sincronizados explicando cada etapa.
 */
$v_op  = get_option( 'hanzing_video_operacion', array() );
$v_fab = get_option( 'hanzing_video_fabrica', array() );

$op_mp4  = ! empty( $v_op['mp4'] ) ? wp_get_attachment_url( (int) $v_op['mp4'] ) : '';
$op_pos  = ! empty( $v_op['poster'] ) ? wp_get_attachment_url( (int) $v_op['poster'] ) : '';
$fab_mp4 = ! empty( $v_fab['mp4'] ) ? wp_get_attachment_url( (int) $v_fab['mp4'] ) : '';
$fab_pos = ! empty( $v_fab['poster'] ) ? wp_get_attachment_url( (int) $v_fab['poster'] ) : '';

if ( ! $op_mp4 || ! $fab_mp4 ) {
	return;
}

$capitulos = array(
	array(
		'num'    => '01',
		'etq'    => 'Almacén y logística',
		'titulo' => 'Almacén activo y envíos a todo México',
		'texto'  => 'Contamos con inventario físico permanente en León, Guanajuato: movimiento con montacargas, rollos estibados por color y gramaje, y carga directa para despachar desde una unidad hasta volumen de distribuidor.',
		'puntos' => array(
			'Stock real y constante en colores y gramajes de alta rotación',
			'Preparación rápida y carga directa a unidad de despacho',
			'Sin pedido mínimo: enviamos desde 1 rollo de 50 m a todo México',
		),
		'mp4'    => $op_mp4,
		'poster' => $op_pos,
	),
	array(
		'num'    => '02',
		'etq'    => 'Fábrica de lonas de PVC',
		'titulo' => 'Así se fabrica cada rollo FIERAFLEX',
		'texto'  => 'Nuestras lonas se producen aplicando doble capa de PVC de alto peso molecular por cada lado de un tejido base de poliéster 1000D, logrando máxima resistencia a la tracción, impermeabilidad y larga vida útil en exterior.',
		'puntos' => array(
			'Recubrimiento impermeable, anti-UV, antibacteriano y antimoho',
			'Control continuo de espesor, adherencia y resistencia al desgarro',
			'Líneas de 610, 680 y 800 g/m² para carpas, toldos, velarias e inflables',
		),
		'mp4'    => $fab_mp4,
		'poster' => $fab_pos,
	),
);
?>
<section class="recorrido" aria-labelledby="recorrido-title" data-recorrido>
	<div class="recorrido__media">
		<?php foreach ( $capitulos as $i => $cap ) : ?>
			<video
				class="recorrido__video<?php echo 0 === $i ? ' is-active' : ''; ?>"
				muted
				playsinline
				preload="<?php echo 0 === $i ? 'auto' : 'metadata'; ?>"
				<?php echo $cap['poster'] ? 'poster="' . esc_url( $cap['poster'] ) . '"' : ''; ?>
				aria-hidden="<?php echo 0 === $i ? 'false' : 'true'; ?>"
				data-rec-video="<?php echo (int) $i; ?>">
				<source src="<?php echo esc_url( $cap['mp4'] ); ?>" type="video/mp4">
			</video>
		<?php endforeach; ?>
		<div class="recorrido__badge" aria-live="polite">
			<span class="recorrido__dot" aria-hidden="true"></span>
			<span data-rec-badge>01 / 02 · Almacén y logística</span>
		</div>
		<div class="recorrido__progress" aria-hidden="true"><span data-rec-progress></span></div>
	</div>

	<div class="recorrido__panel">
		<div class="recorrido__inner">
			<p class="recorrido__eyebrow" id="recorrido-title">Del almacén a la fábrica · Operación real FIERAFLEX</p>

			<div class="recorrido__slides">
				<?php foreach ( $capitulos as $i => $cap ) : ?>
					<article class="recorrido__slide<?php echo 0 === $i ? ' is-active' : ''; ?>" data-rec-slide="<?php echo (int) $i; ?>" <?php echo 0 === $i ? '' : 'aria-hidden="true"'; ?>>
						<h3><?php echo esc_html( $cap['titulo'] ); ?></h3>
						<p class="lead"><?php echo esc_html( $cap['texto'] ); ?></p>
						<ul class="recorrido__puntos">
							<?php foreach ( $cap['puntos'] as $pt ) : ?>
								<li><?php echo esc_html( $pt ); ?></li>
							<?php endforeach; ?>
						</ul>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="recorrido__controls">
				<div class="recorrido__tabs" role="tablist" aria-label="Etapas del recorrido en video">
					<?php foreach ( $capitulos as $i => $cap ) : ?>
						<button type="button"
							class="recorrido__tab<?php echo 0 === $i ? ' is-active' : ''; ?>"
							role="tab"
							aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
							data-rec-tab="<?php echo (int) $i; ?>"
							data-rec-label="<?php echo esc_attr( $cap['num'] . ' / 02 · ' . $cap['etq'] ); ?>">
							<small><?php echo esc_html( $cap['num'] ); ?></small>
							<span><?php echo esc_html( $cap['etq'] ); ?></span>
							<i class="recorrido__tab-bar" aria-hidden="true"></i>
						</button>
					<?php endforeach; ?>
				</div>
				<button type="button" class="recorrido__toggle" data-rec-toggle aria-pressed="false">Pausar</button>
			</div>
		</div>
	</div>
</section>
