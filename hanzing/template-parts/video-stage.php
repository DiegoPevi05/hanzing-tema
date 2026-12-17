<?php
/**
 * Escenario de video con lista lateral (Cinema Stage + Playlist).
 * Respeta cualquier proporción (9:16, 1:1, 16:9) sin recortes y sin barras nativas hasta reproducir.
 *
 * $args:
 *  - videos: array de [ 'mp4' => id, 'poster' => id, 'titulo' => string, 'nota' => string ]
 *  - etiqueta: string opcional (encabezado de la lista)
 */
$items = array();
foreach ( (array) ( $args['videos'] ?? array() ) as $v ) {
	$mp4    = ! empty( $v['mp4'] ) ? wp_get_attachment_url( (int) $v['mp4'] ) : '';
	$poster = ! empty( $v['poster'] ) ? wp_get_attachment_url( (int) $v['poster'] ) : '';
	if ( ! $mp4 ) {
		continue;
	}
	$items[] = array(
		'mp4'    => $mp4,
		'poster' => $poster,
		'titulo' => $v['titulo'] ?? '',
		'nota'   => $v['nota'] ?? '',
	);
}
if ( ! $items ) {
	return;
}
$first    = $items[0];
$total    = count( $items );
$etiqueta = $args['etiqueta'] ?? 'Lista de videos';
?>
<div class="vstage" data-vstage data-reveal>
	<div class="vstage__main">
		<div class="vstage__screen">
			<?php if ( $first['poster'] ) : ?>
				<img class="vstage__blur" src="<?php echo esc_url( $first['poster'] ); ?>" alt="" aria-hidden="true" data-vs-blur>
			<?php else : ?>
				<img class="vstage__blur" src="" alt="" aria-hidden="true" data-vs-blur hidden>
			<?php endif; ?>
			<video class="vstage__video" playsinline preload="none"<?php echo $first['poster'] ? ' poster="' . esc_url( $first['poster'] ) . '"' : ''; ?> data-vs-video>
				<source src="<?php echo esc_url( $first['mp4'] ); ?>" type="video/mp4">
			</video>
			<button type="button" class="vstage__cover" aria-label="Reproducir <?php echo esc_attr( $first['titulo'] ); ?>" data-vs-play>
				<?php if ( $first['poster'] ) : ?>
					<img class="vstage__poster" src="<?php echo esc_url( $first['poster'] ); ?>" alt="<?php echo esc_attr( $first['titulo'] ); ?>" loading="lazy" data-vs-poster>
				<?php endif; ?>
				<span class="vplay-btn" aria-hidden="true"><?php echo hanzing_icon( 'play' ); ?></span>
			</button>
		</div>
		<div class="vstage__bar">
			<span class="vstage__count" data-vs-count>01 / <?php echo esc_html( sprintf( '%02d', $total ) ); ?></span>
			<div class="vstage__info">
				<strong data-vs-title><?php echo esc_html( $first['titulo'] ); ?></strong>
				<p data-vs-note><?php echo esc_html( $first['nota'] ); ?></p>
			</div>
		</div>
	</div>
	<?php if ( $total > 1 ) : ?>
		<div class="vstage__side">
			<p class="vstage__label"><?php echo esc_html( $etiqueta ); ?></p>
			<ul class="vstage__list" role="list">
				<?php foreach ( $items as $i => $it ) : ?>
					<li>
						<button type="button"
							class="vstage__item<?php echo 0 === $i ? ' is-active' : ''; ?>"
							aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>"
							data-vs-item
							data-index="<?php echo (int) $i; ?>"
							data-mp4="<?php echo esc_url( $it['mp4'] ); ?>"
							data-poster="<?php echo esc_url( $it['poster'] ); ?>"
							data-titulo="<?php echo esc_attr( $it['titulo'] ); ?>"
							data-nota="<?php echo esc_attr( $it['nota'] ); ?>">
							<span class="vstage__thumb">
								<?php if ( $it['poster'] ) : ?>
									<img src="<?php echo esc_url( $it['poster'] ); ?>" alt="" loading="lazy">
								<?php endif; ?>
								<span class="vstage__mini-play" aria-hidden="true"><?php echo hanzing_icon( 'play' ); ?></span>
							</span>
							<span class="vstage__meta">
								<small><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></small>
								<strong><?php echo esc_html( $it['titulo'] ); ?></strong>
								<?php if ( $it['nota'] ) : ?><span><?php echo esc_html( $it['nota'] ); ?></span><?php endif; ?>
							</span>
						</button>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
</div>
