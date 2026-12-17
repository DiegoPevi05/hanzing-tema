<?php
get_header();
$term = get_queried_object();
$ind  = hanzing_industria( $term );
?>
<?php
$extra = '<div class="actions"><a class="button button--accent" href="' . esc_url( hanzing_whatsapp( 'Hola, busco lona FIERAFLEX para ' . mb_strtolower( $ind['nombre'] ) . '.' ) ) . '" target="_blank" rel="noopener">' . hanzing_icon( 'whatsapp' ) . ' Cotizar para ' . esc_html( mb_strtolower( $ind['nombre'] ) ) . '</a></div>';
get_template_part( 'template-parts/page-hero', null, array(
	'foto'   => $ind['foto_id'],
	'titulo' => $ind['nombre'],
	'lead'   => $ind['texto'],
	'crumbs' => array( array( 'Industrias', home_url( '/industrias/' ) ) ),
	'extra'  => $extra,
) );
?>

<section class="section" aria-labelledby="recomendadas-title">
	<div class="wrap">
		<div class="bar">
			<h2 id="recomendadas-title" data-reveal>Lonas FIERAFLEX recomendadas</h2>
			<p class="lead" data-reveal style="--i:1">Las líneas que más se usan para <?php echo esc_html( mb_strtolower( $ind['nombre'] ) ); ?>. Si tu proyecto es distinto, te asesoramos.</p>
		</div>
		<?php if ( $ind['lonas'] ) : ?>
			<ul class="cards">
				<?php foreach ( $ind['lonas'] as $i => $l ) : ?>
					<?php get_template_part( 'template-parts/lona-card', null, array( 'lona' => $l, 'i' => $i ) ); ?>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="lead">Aún no hay lonas asignadas a esta industria. Escríbenos y te recomendamos la adecuada.</p>
		<?php endif; ?>
	</div>
</section>

<?php if ( ! empty( $ind['galeria'] ) || ! empty( $ind['videos'] ) ) : ?>
<section class="section section--steel" aria-labelledby="ind-galeria-title">
	<div class="wrap">
		<div class="head">
			<h2 id="ind-galeria-title" data-reveal>Proyectos y aplicaciones reales</h2>
			<p class="lead" data-reveal style="--i:1">Ejemplos de trabajo con lonas FIERAFLEX en <?php echo esc_html( mb_strtolower( $ind['nombre'] ) ); ?>.</p>
		</div>
		<?php if ( ! empty( $ind['galeria'] ) ) : ?>
			<ul class="galeria">
				<?php foreach ( $ind['galeria'] as $idx => $gid ) : ?>
					<?php $galt = get_post_meta( $gid, '_wp_attachment_image_alt', true ) ?: $ind['nombre']; ?>
					<li data-reveal style="--i:<?php echo (int) ( $idx % 3 ); ?>">
						<figure>
							<div class="galeria__img"><?php echo hanzing_img( $gid, '(min-width: 1000px) 30vw, (min-width: 600px) 48vw, 100vw', array( 'alt' => $galt ) ); ?></div>
							<figcaption><?php echo esc_html( $galt ); ?></figcaption>
						</figure>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( ! empty( $ind['videos'] ) ) : ?>
			<div class="reels" data-reels data-reveal>
				<div class="reels__head">
					<h3>Videos reales en obra</h3>
					<div class="reels__nav" aria-label="Navegar videos">
						<button type="button" class="reels__btn" data-reels-prev aria-label="Video anterior">←</button>
						<button type="button" class="reels__btn" data-reels-next aria-label="Siguiente video">→</button>
					</div>
				</div>
				<div class="reels__track" data-reels-track>
					<?php foreach ( $ind['videos'] as $idx => $v ) : ?>
						<?php
						$vurl = ! empty( $v['mp4'] ) ? wp_get_attachment_url( (int) $v['mp4'] ) : '';
						$vpos = ! empty( $v['poster'] ) ? wp_get_attachment_url( (int) $v['poster'] ) : '';
						if ( ! $vurl ) { continue; }
						?>
						<figure class="reel" data-vplay>
							<div class="reel__media">
								<video playsinline loop preload="none"<?php echo $vpos ? ' poster="' . esc_url( $vpos ) . '"' : ''; ?>>
									<source src="<?php echo esc_url( $vurl ); ?>" type="video/mp4">
								</video>
								<button type="button" class="reel__cover" aria-label="Reproducir <?php echo esc_attr( $v['titulo'] ?? $ind['nombre'] ); ?>">
									<?php if ( $vpos ) : ?><img src="<?php echo esc_url( $vpos ); ?>" alt="" loading="lazy"><?php endif; ?>
									<span class="vplay-btn vplay-btn--sm" aria-hidden="true"><?php echo hanzing_icon( 'play' ); ?></span>
									<?php if ( ! empty( $v['titulo'] ) ) : ?><span class="reel__title"><?php echo esc_html( $v['titulo'] ); ?></span><?php endif; ?>
								</button>
							</div>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<section class="section <?php echo ( ! empty( $ind['galeria'] ) || ! empty( $ind['videos'] ) ) ? '' : 'section--steel'; ?>" aria-labelledby="otras-ind-title">
	<div class="wrap">
		<div class="bar"><h2 id="otras-ind-title" data-reveal>Otras industrias</h2></div>
		<?php get_template_part( 'template-parts/industrias-grid', null, array( 'excluir' => $ind['id'] ) ); ?>
	</div>
</section>

<?php get_template_part( 'template-parts/contacto-banda' ); ?>
<?php
get_footer();
