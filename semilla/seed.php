<?php
/**
 * Carga inicial de contenido de FIERAFLEX / Grupo Hanzing.
 * Local:    php wp-cli.phar --path=wordpress eval-file hanzing-tema/semilla/seed.php
 * Servidor: wp eval-file semilla/seed.php /ruta/a/semilla/img   (lo corre el despliegue)
 * Se puede correr varias veces: actualiza en lugar de duplicar.
 */

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

// eval-file no conserva __DIR__: la carpeta de imágenes llega como argumento o se busca desde la carpeta actual.
$hz_dir = ! empty( $args[0] ) ? $args[0] : '';
foreach ( array( getcwd() . '/hanzing-tema/semilla/img', getcwd() . '/semilla/img' ) as $hz_cand ) {
	if ( ! $hz_dir && is_dir( $hz_cand ) ) {
		$hz_dir = $hz_cand;
	}
}
if ( ! $hz_dir || ! is_dir( $hz_dir ) ) {
	WP_CLI::error( 'No encuentro la carpeta de imágenes de la semilla.' );
}
define( 'HZ_SEED_DIR', rtrim( $hz_dir, '/' ) );

/** Sube un archivo multimedia una sola vez (o lo reemplaza si cambió su contenido) y devuelve su ID. */
function hz_seed_image( $file, $alt ) {
	$path = HZ_SEED_DIR . "/$file";
	if ( ! is_readable( $path ) ) {
		WP_CLI::warning( "No existe el archivo: $file" );
		return 0;
	}
	$hash     = md5_file( $path );
	$slug     = 'hz-' . pathinfo( $file, PATHINFO_FILENAME );
	$existing = get_posts( array(
		'post_type'      => 'attachment',
		'name'           => $slug,
		'posts_per_page' => -1,
		'post_status'    => 'inherit',
	) );
	if ( $existing ) {
		$first = $existing[0];
		if ( get_post_meta( $first->ID, '_hz_hash', true ) === $hash ) {
			update_post_meta( $first->ID, '_wp_attachment_image_alt', $alt );
			return $first->ID;
		}
		foreach ( $existing as $old ) {
			wp_delete_attachment( $old->ID, true );
		}
	}
	$tmp = wp_tempnam( $file );
	copy( $path, $tmp );
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, null, array( 'post_name' => $slug, 'post_title' => $alt ) );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp );
		WP_CLI::warning( "$file: " . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_hz_hash', $hash );
	return $id;
}

/** Crea o actualiza un post por slug. */
function hz_seed_post( $type, $slug, $data ) {
	$found = get_page_by_path( $slug, OBJECT, $type );
	$args  = array_merge( array( 'post_type' => $type, 'post_name' => $slug, 'post_status' => 'publish' ), $data );
	if ( $found ) {
		$args['ID'] = $found->ID;
		return wp_update_post( $args );
	}
	return wp_insert_post( $args );
}

/* ---------- Lonas ---------- */

$lonas = array(
	array(
		'slug' => 'lona-traspaulin-610', 'title' => 'Traspaulín 610', 'order' => 1, 'gramaje' => 610, 'luz' => 'transparente',
		'excerpt' => 'Lona transparente para donde hace falta ver a través.',
		'content' => 'Lona con acabado transparente para aplicaciones donde la claridad y la visibilidad son fundamentales: ventanas en carpas, cerramientos y cubiertas que no deben quitar la vista.',
		'usos' => "Ventanas para carpas\nCerramientos\nCubiertas con visibilidad", 'colores' => 'Blanco',
		'muestra' => array( 'lona-traspaulin.webp', 'Muestra de lona Traspaulín 610 en blanco' ),
		'app' => array( 'carpa-traslucida.webp', 'Carpa con cerramientos transparentes en un jardín' ),
		'galeria' => array(
			array( 'carpa-traslucida.webp', 'Carpa con cerramientos transparentes en jardín' ),
			array( 'toldo-hule-cristal.webp', 'Carpa transparente iluminada para evento nocturno' ),
			array( 'arq-hule.webp', 'Cubierta tensada transparente sobre terraza' ),
		),
	),
	array(
		'slug' => 'lona-traslucida-610', 'specs' => "Material de revestimiento | PVC de alto peso molecular |\nPeso | 610 g/m² | DIN EN ISO 2286-2\nEspesor | 0.50 ± 0.02 mm | DIN EN ISO 2286-2\nTela base | Poliéster 1000D, 14×14 |\nResistencia a la tracción | Longitud ≥ 2,500 · Trama ≥ 2,300 N/5 cm | DIN EN ISO 1421\nFuerza de desgarro | Longitud ≥ 230 · Trama ≥ 110 N | DIN 53363\nResistencia de adherencia | ≥ 50 N/5 cm | DIN EN ISO 2411\nTemperatura de uso | −30 a 70 °C | DIN EN ISO 1876-1\nClasificación de resistencia al fuego | B2 | DIN 4102 / GB 8624", 'ficha' => 'ficha-traslucida-610.jpg', 'title' => 'Traslúcida 610', 'order' => 2, 'gramaje' => 610, 'luz' => 'traslucida',
		'excerpt' => 'Deja pasar la luz de forma controlada. 24 colores para escoger.',
		'content' => 'Lona resistente e impermeable que permite el paso controlado de la luz. Multifuncional, durable y disponible en varios colores para personalizar cada proyecto, en interior o exterior.',
		'usos' => "Toldos\nCarpas\nCubiertas\nCerramientos\nPublicidad", 'colores' => '24 colores',
		'muestra' => array( 'lona-verde.webp', 'Muestra de lona Traslúcida 610 en verde' ),
		'app' => array( 'toldo-terraza.webp', 'Toldo verde sobre la terraza de un restaurante' ),
		'colores_galeria' => array(
			array( 'muestra-610-negro.webp', 'Negro' ),
			array( 'muestra-blanca-610.webp', 'Blanco' ),
			array( 'muestra-610-beige.webp', 'Beige' ),
			array( 'muestra-610-amarillo.webp', 'Amarillo' ),
			array( 'muestra-610-naranja.webp', 'Naranja' ),
			array( 'muestra-610-rojo.webp', 'Rojo' ),
			array( 'muestra-610-magenta.webp', 'Magenta' ),
			array( 'muestra-610-azul.webp', 'Azul rey' ),
			array( 'muestra-610-turquesa.webp', 'Turquesa' ),
			array( 'lona-verde.webp', 'Verde' ),
		),
		'galeria' => array(
			array( 'lonas-610-rollos.webp', 'Rollos de lona Traslúcida 610 en varios colores' ),
			array( 'toldo-fachada.webp', 'Toldo verde en fachada comercial' ),
			array( 'carpa-traslucida-bo.webp', 'Instalación de carpa con lona Traslúcida y Black out 610' ),
		),
	),
	array(
		'slug' => 'lona-blackout-610', 'specs' => "Material de revestimiento | PVC de alto peso molecular |\nPeso | 610 g/m² | DIN EN ISO 2286-2\nEspesor | 0.50 ± 0.02 mm | DIN EN ISO 2286-2\nTela base | Poliéster 1000D, 14×14 |\nResistencia a la tracción | Longitud ≥ 2,500 · Trama ≥ 2,300 N/5 cm | DIN EN ISO 1421\nFuerza de desgarro | Longitud ≥ 230 · Trama ≥ 110 N | DIN 53363\nResistencia de adherencia | ≥ 50 N/5 cm | DIN EN ISO 2411\nTemperatura de uso | −30 a 70 °C | DIN EN ISO 1876-1\nClasificación de resistencia al fuego | B2 | DIN 4102 / GB 8624", 'ficha' => 'ficha-blackout-610.jpg', 'title' => 'Black out 610', 'order' => 3, 'gramaje' => 610, 'luz' => 'opaca',
		'excerpt' => 'La black out más versátil: publicidad, banners, fondos y cubiertas.',
		'content' => 'Lona opaca, resistente y de gran versatilidad que bloquea totalmente la luz. Funciona para múltiples proyectos en distintos sectores, en aplicaciones interiores y exteriores.',
		'usos' => "Publicidad y banners\nFondos\nCubiertas\nCarpas", 'colores' => 'Blanco',
		'muestra' => array( 'muestra-blanca-610.webp', 'Muestra de lona Black out 610 en blanco' ),
		'app' => array( 'blackout-610-app.webp', 'Carpa blanca de gran formato fabricada con lona Black out 610' ),
		'video' => array( 'video-blackout-610.mp4', 'video-blackout-610-poster.webp', 'Video de producto: Lona Black out 610 FIERAFLEX' ),
		'galeria' => array(
			array( 'blackout-610-app.webp', 'Carpa blanca de gran formato con Black out 610' ),
			array( 'carpa-traslucida-bo.webp', 'Montaje de carpa exterior con lona Black out 610' ),
			array( 'carpa-industrial.webp', 'Carpa industrial de lona blanca usada como almacén' ),
		),
	),
	array(
		'slug' => 'lona-brincolinera-610', 'title' => 'Brincolinera 610', 'order' => 4, 'gramaje' => 610, 'luz' => '',
		'excerpt' => 'Hecha para brincolines, inflables y lona camionera.',
		'content' => 'Lona resistente y flexible diseñada para brincolines e inflables. Soporta fricción, peso, uso continuo y condiciones exteriores. También se usa como lona camionera.',
		'usos' => "Brincolines\nInflables\nLona camionera", 'colores' => '9 colores en stock',
		'muestra' => array( 'muestra-amarilla.webp', 'Muestra real de lona Brincolinera 610 en amarillo' ),
		'app' => array( 'brincolin.webp', 'Brincolín inflable fabricado con lona Brincolinera 610 FIERAFLEX' ),
		'video' => array( 'video-inflables-1.mp4', 'video-inflables-1-poster.webp', 'Inflable fabricado con lona Brincolinera 610 FIERAFLEX' ),
		'colores_galeria' => array(
			array( 'muestra-amarilla.webp', 'Amarillo' ),
			array( 'brincolin-cielo.webp', 'Azul cielo' ),
			array( 'brincolin-marino.webp', 'Azul marino' ),
			array( 'brincolin-rojo.webp', 'Rojo' ),
			array( 'brincolin-naranja.webp', 'Naranja' ),
			array( 'brincolin-rosa.webp', 'Rosa' ),
			array( 'brincolin-verde.webp', 'Verde' ),
			array( 'brincolin-blanco.webp', 'Blanco' ),
			array( 'brincolin-negro.webp', 'Negro' ),
		),
		'galeria' => array(
			array( 'brincolin.webp', 'Brincolín inflable multicolor en jardín' ),
			array( 'inflable-rosa.webp', 'Castillo inflable rosa y azul cielo' ),
			array( 'inflable-verde-azul.webp', 'Inflable con resbaladilla verde y amarilla' ),
			array( 'inflable-naranja.webp', 'Resbaladilla inflable en naranja, azul y amarillo' ),
			array( 'inflable-azul.webp', 'Brincolín inflable azul rey con rojo' ),
			array( 'inflable-castillo-real.webp', 'Castillo inflable de uso rudo para renta' ),
			array( 'inflable-castillo-rosa.webp', 'Castillo inflable rosa y azul terminado en obra' ),
			array( 'camion-cobertor.webp', 'Tráiler protegido con lona amarilla de uso rudo' ),
			array( 'lona-camionera.webp', 'Camión con caja cubierta de lona amarilla' ),
		),
	),
	array(
		'slug' => 'lona-blackout-680', 'specs' => "Material de revestimiento | PVC de alto peso molecular |\nPeso | 680 g/m² | DIN EN ISO 2286-2\nEspesor | 0.60 ± 0.02 mm | DIN EN ISO 2286-2\nTela base | Poliéster 1000D, 14×14 |\nResistencia a la tracción | Longitud ≥ 2,500 · Trama ≥ 2,300 N/5 cm | DIN EN ISO 1421\nFuerza de desgarro | Longitud ≥ 230 · Trama ≥ 110 N | DIN 53363\nResistencia de adherencia | ≥ 50 N/5 cm | DIN EN ISO 2411\nTemperatura de uso | −30 a 70 °C | DIN EN ISO 1876-1\nClasificación de resistencia al fuego | B2 | DIN 4102 / GB 8624", 'ficha' => 'ficha-blackout-680.jpg', 'title' => 'Black out 680', 'order' => 5, 'gramaje' => 680, 'luz' => 'opaca',
		'excerpt' => 'Para carpas de eventos: flexible y rápida de instalar.',
		'content' => 'Lona opaca que marca la diferencia en carpas para eventos. Su flexibilidad y adaptabilidad hacen que la instalación sea sencilla y rápida.',
		'usos' => "Carpas para eventos\nVelarias\nCubiertas", 'colores' => 'Blanco',
		'muestra' => array( 'lona-blanca.webp', 'Muestra de lona Black out 680 en blanco' ),
		'app' => array( 'velaria-escuela.webp', 'Velaria blanca tensada sobre el patio de una escuela' ),
		'video' => array( 'video-blackout-680.mp4', 'video-blackout-680-poster.webp', 'Video de producto: Lona Black out 680 FIERAFLEX' ),
		'galeria' => array(
			array( 'carpa-boda.webp', 'Carpa blanca montada para boda en jardín' ),
			array( 'carpa-eventos-10x15.webp', 'Carpa blanca de 10 × 15 m para evento al aire libre' ),
			array( 'carpa-evento-interior.webp', 'Interior de carpa para eventos con sombra total' ),
		),
	),
	array(
		'slug' => 'lona-blackout-800', 'specs' => "Material de revestimiento | PVC de alto peso molecular |\nPeso | 800 g/m² | DIN EN ISO 2286-2\nEspesor | 0.80 ± 0.02 mm | DIN EN ISO 2286-2\nTela base | Poliéster 1000D, 14×14 |\nResistencia a la tracción | Longitud ≥ 2,500 · Trama ≥ 2,300 N/5 cm | DIN EN ISO 1421\nFuerza de desgarro | Longitud ≥ 230 · Trama ≥ 110 N | DIN 53363\nResistencia de adherencia | ≥ 50 N/5 cm | DIN EN ISO 2411\nTemperatura de uso | −30 a 70 °C | DIN EN ISO 1876-1\nClasificación de resistencia al fuego | B2 | DIN 4102 / GB 8624", 'ficha' => 'ficha-blackout-800.jpg', 'title' => 'Black out 800', 'order' => 6, 'gramaje' => 800, 'luz' => 'opaca',
		'excerpt' => 'Máxima cobertura para naves avícolas y proyectos arquitectónicos.',
		'content' => 'Nuestra lona más pesada. Totalmente opaca, pensada para proyectos avícolas, arquitectónicos y cualquier aplicación que requiera máxima cobertura y resistencia a la tensión.',
		'usos' => "Naves avícolas\nProyectos arquitectónicos\nCubiertas industriales", 'colores' => 'Blanco',
		'muestra' => array( 'muestra-blanca-800.webp', 'Muestra de lona Black out 800 en blanco' ),
		'app' => array( 'toldos-arq.webp', 'Cubierta arquitectónica tensada de gran claro con lona Black out 800' ),
		'video' => array( 'video-blackout-800.mp4', 'video-blackout-800-poster.webp', 'Video de producto: Lona Black out 800 FIERAFLEX' ),
		'galeria' => array(
			array( 'toldos-arq.webp', 'Cubierta arquitectónica tensada de gran formato' ),
			array( 'velaria-nave.webp', 'Nave techada con estructura de lona tensada' ),
			array( 'nave-agricola.webp', 'Nave agrícola techada con lona en campo de cultivo' ),
		),
	),
	array(
		'slug' => 'hule-cristal-060', 'title' => 'Hule Cristal 0.60 mm', 'order' => 7, 'gramaje' => 0, 'calibre' => '0.60 mm', 'luz' => 'transparente', 'rollo' => 'En rollo (consulta medidas)',
		'excerpt' => 'PVC transparente de 0.60 mm para ventanas de carpas y cerramientos.',
		'content' => 'Película de PVC transparente de 0.60 mm de espesor. Se usa para ventanas en carpas para eventos, cortinas, domos geodésicos y cerramientos donde hace falta ver a través y proteger del viento y la lluvia.',
		'usos' => "Ventanas para carpas\nDomos y cerramientos\nCortinas transparentes", 'colores' => 'Transparente',
		'muestra' => array( 'hule-cristal.webp', 'Hule Cristal de 0.60 mm, muestra real del PVC transparente' ),
		'app' => array( 'toldo-hule-cristal.webp', 'Carpa con cerramientos transparentes de Hule Cristal para evento nocturno' ),
		'galeria' => array(
			array( 'hule-cristal-2.webp', 'Rollo de Hule Cristal 0.60 mm vista de detalle' ),
			array( 'hule-cristal-domo.webp', 'Domo geodésico transparente con Hule Cristal' ),
			array( 'toldo-hule-cristal.webp', 'Carpa transparente con Hule Cristal en jardín' ),
			array( 'arq-hule.webp', 'Cubierta arquitectónica tensada en PVC transparente' ),
		),
	),
);

// La Traspaulín se publicó como «540»: se renombra la entrada (WordPress redirige la dirección vieja).
$hz_vieja = get_page_by_path( 'lona-traspaulin-540', OBJECT, 'lona' );
if ( $hz_vieja && ! get_page_by_path( 'lona-traspaulin-610', OBJECT, 'lona' ) ) {
	wp_update_post( array( 'ID' => $hz_vieja->ID, 'post_name' => 'lona-traspaulin-610' ) );
}

foreach ( $lonas as $l ) {
	$id = hz_seed_post( 'lona', $l['slug'], array(
		'post_title'   => $l['title'],
		'post_excerpt' => $l['excerpt'],
		'post_content' => "<!-- wp:paragraph -->\n<p>{$l['content']}</p>\n<!-- /wp:paragraph -->",
		'menu_order'   => $l['order'],
	) );
	update_post_meta( $id, 'gramaje', $l['gramaje'] );
	update_post_meta( $id, 'calibre', $l['calibre'] ?? '' );
	update_post_meta( $id, 'paso_luz', $l['luz'] );
	update_post_meta( $id, 'usos', $l['usos'] );
	update_post_meta( $id, 'colores', $l['colores'] );
	set_post_thumbnail( $id, hz_seed_image( $l['muestra'][0], $l['muestra'][1] ) );
	update_post_meta( $id, 'aplicacion_id', hz_seed_image( $l['app'][0], $l['app'][1] ) );
	update_post_meta( $id, 'aplicacion_alt', $l['app'][1] );
	update_post_meta( $id, 'rollo', $l['rollo'] ?? 'Rollo de 50 m' );
	update_post_meta( $id, 'especificaciones', $l['specs'] ?? '' );
	update_post_meta( $id, 'ficha_id', ! empty( $l['ficha'] ) ? hz_seed_image( $l['ficha'], 'Ficha técnica ' . $l['title'] ) : 0 );

	$colores_data = array();
	foreach ( $l['colores_galeria'] ?? array() as $cg ) {
		$cid = hz_seed_image( $cg[0], $l['title'] . ' color ' . $cg[1] );
		if ( $cid ) {
			$colores_data[] = array( 'id' => $cid, 'nombre' => $cg[1] );
		}
	}
	update_post_meta( $id, 'colores_galeria', $colores_data ? wp_json_encode( $colores_data, JSON_UNESCAPED_UNICODE ) : '' );

	$gal_ids = array();
	foreach ( $l['galeria'] ?? array() as $g ) {
		$gid = hz_seed_image( $g[0], $g[1] );
		if ( $gid ) {
			$gal_ids[] = $gid;
		}
	}
	update_post_meta( $id, 'galeria_ids', implode( ',', $gal_ids ) );

	if ( ! empty( $l['video'] ) ) {
		update_post_meta( $id, 'video_id', hz_seed_image( $l['video'][0], $l['video'][2] ) );
		update_post_meta( $id, 'video_poster_id', hz_seed_image( $l['video'][1], $l['video'][2] ) );
	} else {
		update_post_meta( $id, 'video_id', 0 );
		update_post_meta( $id, 'video_poster_id', 0 );
	}

	WP_CLI::log( "Lona: {$l['title']} ($id)" );
}

/* ---------- Fotos que usa el tema ---------- */

$fotos = array(
	'almacen-rollos'        => array( 'almacen-rollos.webp', 'Almacén de Grupo Hanzing con anaqueles de rollos de lona FIERAFLEX' ),
	'almacen-2'             => array( 'almacen-2.webp', 'Pasillo de anaqueles con rollos FIERAFLEX en stock' ),
	'almacen-3'             => array( 'almacen-3.webp', 'Inventario organizado por color y gramaje en León, Gto.' ),
	'fondo-rollos'          => array( 'fondo-rollos.webp', 'Anaqueles completos de rollos de lona de PVC FIERAFLEX' ),
	'equipo'                => array( 'equipo.webp', 'Equipo de Grupo Hanzing frente a los anaqueles de rollos de lona' ),
	'atencion-ventas'       => array( 'atencion-ventas.webp', 'Ejecutiva de ventas de Grupo Hanzing atendiendo una llamada frente al muestrario de rollos' ),
	'asesor'                => array( 'asesor.webp', 'Asesor de Grupo Hanzing en su escritorio con el muestrario de rollos al fondo' ),
	'rollos-colores'        => array( 'rollos-colores.webp', 'Rollos de lona FIERAFLEX de colores' ),
	'complementos'          => array( 'complementos.webp', 'Rollos de lona, lona azul doblada, soplador para inflables y cinta' ),
	'envios'                => array( 'envios.webp', 'Unidad de reparto cargada con rollos de lona FIERAFLEX' ),
	'fabrica-lonas'         => array( 'fabrica-lonas.webp', 'Línea de fabricación de lona de PVC FIERAFLEX' ),
	'vision-hanzing'        => array( 'vision-hanzing.webp', 'Operación y logística de Grupo Hanzing FIERAFLEX' ),
	'capas-lona'            => array( 'capas-lona.webp', 'Diagrama de capas de PVC sobre tejido base de poliéster' ),
	'stock-motores'         => array( 'stock-motores.webp', 'Stock de motores sopladores para inflables en almacén' ),
	'motor-soplador'        => array( 'motor-soplador.webp', 'Motor soplador naranja para inflables y brincolines' ),
	'motor-soplador-2'      => array( 'motor-soplador-2.webp', 'Motor soplador vista posterior' ),
	'motor-soplador-3'      => array( 'motor-soplador-3.webp', 'Motor soplador detalle de rejilla y cable' ),
	'motor-soplador-4'      => array( 'motor-soplador-4.webp', 'Motor soplador boca de aire' ),
	'rollo-amarillo'        => array( 'rollo-amarillo.webp', 'Rollo de 50 m de lona FIERAFLEX amarilla' ),
	'rollo-azul'            => array( 'rollo-azul.webp', 'Rollo de 50 m de lona FIERAFLEX azul rey' ),
	'rollo-blanco'          => array( 'rollo-blanco.webp', 'Rollo de 50 m de lona FIERAFLEX blanca' ),
	'rollo-verde'           => array( 'rollo-verde.webp', 'Rollo de 50 m de lona FIERAFLEX verde' ),
	'rollo-rojo'            => array( 'rollo-rojo.webp', 'Rollo de 50 m de lona FIERAFLEX roja' ),
	'cinta-mochilera'       => array( 'cinta-mochilera.webp', 'Rollo de cinta mochilera negra para confección' ),
	'cobertores-reforzados' => array( 'cobertores-reforzados.webp', 'Cobertores reforzados de lona en azul, rojo y negro' ),
	'camion-cobertor'       => array( 'camion-cobertor.webp', 'Tráiler protegido con cobertor de lona amarilla de uso rudo' ),
	'lona-ruda'             => array( 'lona-ruda.webp', 'Camión protegido con lona de uso rudo amarilla' ),
	'toldos-arq'            => array( 'toldos-arq.webp', 'Cubierta arquitectónica tensada de lona FIERAFLEX' ),
	'velaria-nave'          => array( 'velaria-nave.webp', 'Nave techada con estructura de lona blanca' ),
	'carpa-boda'            => array( 'carpa-boda.webp', 'Carpa blanca montada para una boda en jardín' ),
	'toldo-fachada'         => array( 'toldo-fachada.webp', 'Toldo verde sobre la entrada de un café' ),
	'cubierta-industrial'   => array( 'cubierta-industrial.webp', 'Cubierta industrial de lona sobre un patio de maniobras' ),
	'cancha-techada'        => array( 'cancha-techada.webp', 'Cancha de pádel cubierta con lona blanca' ),
	'lona-traspaulin'       => array( 'lona-traspaulin.webp', 'Trama de poliéster de una lona Traspaulín vista de cerca' ),
	'velaria-escuela'       => array( 'velaria-escuela.webp', 'Velaria de lona blanca tensada sobre el patio de una escuela' ),
);

// Borra fotos de archivo viejas que ya se sustituyeron por material real del cliente.
foreach ( array( 'hz-almacen-hanzing', 'hz-nave-rollos' ) as $viejo_slug ) {
	foreach ( get_posts( array( 'post_type' => 'attachment', 'name' => $viejo_slug, 'post_status' => 'inherit', 'posts_per_page' => -1 ) ) as $viejo ) {
		wp_delete_attachment( $viejo->ID, true );
	}
}

$ids = array();
foreach ( $fotos as $key => $info ) {
	$ids[ $key ] = hz_seed_image( $info[0], $info[1] );
}
update_option( 'hanzing_fotos', $ids );

/* ---------- Material de marca y videos ---------- */

update_option( 'hanzing_leon', hz_seed_image( 'logo-fieraflex-leon.png', 'León de FIERAFLEX' ) );
update_option( 'hanzing_og', hz_seed_image( 'og-fieraflex.jpg', 'Rollos de lona FIERAFLEX, de Grupo Hanzing' ) );
update_option( 'hanzing_video', array(
	'mp4'    => hz_seed_image( 'video-anaqueles.mp4', 'Anaqueles con rollos de lona de colores' ),
	'poster' => hz_seed_image( 'video-anaqueles-poster.webp', 'Anaqueles con rollos de lona de colores' ),
) );
update_option( 'hanzing_video_fabrica', array(
	'mp4'    => hz_seed_image( 'video-fabrica.mp4', 'Proceso de fabricación de lonas de PVC FIERAFLEX' ),
	'poster' => hz_seed_image( 'video-fabrica-poster.webp', 'Fábrica de lonas FIERAFLEX' ),
) );
update_option( 'hanzing_video_operacion', array(
	'mp4'    => hz_seed_image( 'video-operacion.mp4', 'Almacén, montacargas y despacho de rollos FIERAFLEX' ),
	'poster' => hz_seed_image( 'video-operacion-poster.webp', 'Operación en almacén FIERAFLEX' ),
) );
update_option( 'hanzing_videos_portada', array(
	array(
		'mp4'    => hz_seed_image( 'video-operacion.mp4', 'Almacén, montacargas y despacho de rollos FIERAFLEX' ),
		'poster' => hz_seed_image( 'video-operacion-poster.webp', 'Operación en almacén FIERAFLEX' ),
		'titulo' => 'Almacén y logística en operación',
		'nota'   => 'Inventario real, montacargas y despacho de rollos',
	),
	array(
		'mp4'    => hz_seed_image( 'video-fabrica.mp4', 'Proceso de fabricación de lonas de PVC FIERAFLEX' ),
		'poster' => hz_seed_image( 'video-fabrica-poster.webp', 'Fábrica de lonas FIERAFLEX' ),
		'titulo' => 'Fábrica de lonas de PVC',
		'nota'   => 'Línea de producción de alto peso molecular',
	),
	array(
		'mp4'    => hz_seed_image( 'video-blackout-610.mp4', 'Video de producto: Lona Black out 610 FIERAFLEX' ),
		'poster' => hz_seed_image( 'video-blackout-610-poster.webp', 'Lona Black out 610' ),
		'titulo' => 'Lona Black out 610',
		'nota'   => 'Opaca, versátil para carpas, cubiertas y banners',
	),
	array(
		'mp4'    => hz_seed_image( 'video-blackout-680.mp4', 'Video de producto: Lona Black out 680 FIERAFLEX' ),
		'poster' => hz_seed_image( 'video-blackout-680-poster.webp', 'Lona Black out 680' ),
		'titulo' => 'Lona Black out 680',
		'nota'   => 'Flexible y resistente para carpas de eventos',
	),
	array(
		'mp4'    => hz_seed_image( 'video-blackout-800.mp4', 'Video de producto: Lona Black out 800 FIERAFLEX' ),
		'poster' => hz_seed_image( 'video-blackout-800-poster.webp', 'Lona Black out 800' ),
		'titulo' => 'Lona Black out 800',
		'nota'   => 'Máxima tensión para velarias y naves',
	),
	array(
		'mp4'    => hz_seed_image( 'video-inflables-1.mp4', 'Brincolín inflable fabricado con Brincolinera 610' ),
		'poster' => hz_seed_image( 'video-inflables-1-poster.webp', 'Brincolín inflable en acción' ),
		'titulo' => 'Inflables con Brincolinera 610',
		'nota'   => 'Resistencia al uso rudo y colores vibrantes',
	),
) );

/* ---------- Logos ---------- */

$logo = hz_seed_image( 'logo-hanzing.png', 'Grupo Hanzing' );
set_theme_mod( 'custom_logo', $logo );
update_option( 'hanzing_logo_fieraflex', hz_seed_image( 'logo-fieraflex.png', 'FIERAFLEX' ) );
update_option( 'hanzing_logo_fieraflex_h', hz_seed_image( 'logo-fieraflex-horizontal.png', 'FIERAFLEX' ) );
// Ícono de la pestaña del navegador: el león de FIERAFLEX.
update_option( 'site_icon', (int) get_option( 'hanzing_leon' ) );

/* ---------- Páginas ---------- */

$paginas = array(
	'inicio'    => array( 'Inicio', '' ),
	'servicios' => array( 'Lona y asesoría técnica', 'Rollos de lona de PVC, accesorios y asesoría para elegir el material correcto. Atendemos desde un rollo hasta volumen de distribuidor.' ),
	'nosotros'  => array( 'FIERAFLEX y Grupo Hanzing', 'Dos marcas, una visión y un mismo respaldo: FIERAFLEX es la marca de lonas de PVC de Grupo Hanzing.' ),
	'terminos-y-condiciones' => array( 'Términos y condiciones', 'Condiciones de uso del sitio, cotizaciones, envíos y reclamos de FIERAFLEX.' ),
	'politica-de-privacidad' => array( 'Política de privacidad', 'Aviso de privacidad: qué datos recabamos, para qué los usamos y cómo ejercer tus derechos.' ),
	'contacto'  => array( 'Cotiza tu lona', 'Dinos qué lona buscas, cuántos rollos y para qué proyecto. Te contestamos casi de inmediato por WhatsApp en horario de atención.' ),
);
$page_ids = array();
foreach ( $paginas as $slug => $p ) {
	$page_ids[ $slug ] = hz_seed_post( 'page', $slug, array( 'post_title' => $p[0], 'post_excerpt' => $p[1] ) );
}
foreach ( array( 'terminos-y-condiciones', 'politica-de-privacidad' ) as $legal ) {
	update_post_meta( $page_ids[ $legal ], '_wp_page_template', 'page-legal.php' );
}
update_option( 'wp_page_for_privacy_policy', $page_ids['politica-de-privacidad'] );
$hz_libro = get_page_by_path( 'libro-de-reclamaciones' );
if ( $hz_libro ) {
	wp_update_post( array( 'ID' => $hz_libro->ID, 'post_status' => 'draft' ) );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $page_ids['inicio'] );

/* Contenido editable de las páginas, si el tema lo trae. */
$patterns = get_template_directory() . '/patterns-content';
foreach ( array( 'servicios', 'nosotros', 'contacto', 'terminos-y-condiciones', 'politica-de-privacidad' ) as $slug ) {
	if ( file_exists( "$patterns/$slug.html" ) ) {
		$html = str_replace( array_map( fn( $k ) => "{{foto:$k}}", array_keys( $ids ) ), array_map( 'wp_get_attachment_url', $ids ), file_get_contents( "$patterns/$slug.html" ) );
		$html = str_replace( array_map( fn( $k ) => "{{id:$k}}", array_keys( $ids ) ), array_values( $ids ), $html );
		wp_update_post( array( 'ID' => $page_ids[ $slug ], 'post_content' => $html ) );
	}
}

/* ---------- Industrias ---------- */

$industrias = array(
	'toldos'     => array(
		'Toldos y fachadas', 'toldo-fachada.webp', 'Toldo verde en la fachada de un café',
		'Toldos, cortinas y cubiertas con luz filtrada y color: Traslúcida en 24 colores.',
		array( 'lona-traslucida-610', 'lona-traspaulin-610' ),
		'galeria' => array(
			array( 'toldo-terraza.webp', 'Toldo verde sobre terraza comercial' ),
			array( 'arq-hule.webp', 'Cubierta transparente sobre terraza residencial' ),
			array( 'lonas-610-rollos.webp', 'Gama de colores en rollos de lona Traslúcida 610' ),
		),
	),
	'velarias'   => array(
		'Velarias y domos', 'toldos-arq.webp', 'Cubierta arquitectónica tensada con lona blanca',
		'Velarias y domos que piden resistencia a la tracción y estabilidad.',
		array( 'lona-blackout-800', 'hule-cristal-060' ),
		'galeria' => array(
			array( 'hule-cristal-domo.webp', 'Domo geodésico transparente con Hule Cristal' ),
			array( 'velaria-jardin.webp', 'Velaria blanca tensada en jardín' ),
			array( 'velaria-terraza.webp', 'Velarias tensadas sobre terraza exterior' ),
			array( 'velaria-padel.webp', 'Cubierta tensada sobre canchas de pádel' ),
			array( 'velaria-nave.webp', 'Estructura techada de gran claro con lona blanca' ),
			array( 'velaria-escuela.webp', 'Velaria escolar con sombra total' ),
		),
	),
	'carpas'     => array(
		'Carpas y eventos', 'carpa-boda.webp', 'Carpa blanca montada para una boda',
		'Carpas para eventos: lona opaca para sombra total y Hule Cristal para ventanas.',
		array( 'lona-blackout-610', 'lona-blackout-680', 'hule-cristal-060' ),
		'galeria' => array(
			array( 'blackout-610-app.webp', 'Carpa blanca de gran formato para eventos' ),
			array( 'toldo-hule-cristal.webp', 'Carpa transparente iluminada con Hule Cristal' ),
			array( 'carpa-traslucida-bo.webp', 'Montaje de carpa combinando Traslúcida y Black out' ),
			array( 'carpa-eventos-10x15.webp', 'Carpa blanca de 10 × 15 m en jardín' ),
			array( 'carpa-ceremonia.webp', 'Carpa elegante montada para ceremonia exterior' ),
			array( 'carpa-pagoda.webp', 'Carpa tipo pagoda con lona Black out' ),
		),
	),
	'inflables'  => array(
		'Inflables y brincolines', 'brincolin.webp', 'Brincolín inflable fabricado con lona FIERAFLEX',
		'Lona que soporta fricción, peso y uso continuo para fabricar brincolines e inflables.',
		array( 'lona-brincolinera-610' ),
		'galeria' => array(
			array( 'brincolin.webp', 'Brincolín inflable multicolor en jardín' ),
			array( 'inflable-rosa.webp', 'Castillo inflable rosa y azul cielo' ),
			array( 'inflable-verde-azul.webp', 'Inflable con resbaladilla verde y amarilla' ),
			array( 'inflable-naranja.webp', 'Resbaladilla inflable de uso rudo' ),
			array( 'inflable-azul.webp', 'Brincolín inflable azul rey con rojo' ),
			array( 'inflable-castillo-real.webp', 'Castillo inflable fabricado con Brincolinera 610' ),
			array( 'inflable-castillo-rosa.webp', 'Castillo inflable rosa y azul listo para renta' ),
			array( 'stock-motores.webp', 'Stock inmediato de motores sopladores para inflables' ),
			array( 'motor-soplador.webp', 'Motor soplador de aire para brincolines' ),
		),
		'videos' => array(
			array( 'video-inflables-1.mp4', 'video-inflables-1-poster.webp', 'Castillo inflable multicolor en acción' ),
			array( 'video-inflables-2.mp4', 'video-inflables-2-poster.webp', 'Resbaladilla inflable con Brincolinera 610' ),
			array( 'video-inflables-3.mp4', 'video-inflables-3-poster.webp', 'Montaje y prueba de brincolín inflable' ),
			array( 'video-inflables-4.mp4', 'video-inflables-4-poster.webp', 'Línea de inflables para renta en exterior' ),
			array( 'video-inflables-5.mp4', 'video-inflables-5-poster.webp', 'Castillo inflable azul rey y rojo' ),
			array( 'video-inflables-6.mp4', 'video-inflables-6-poster.webp', 'Resbaladilla acuática en azul cielo y amarillo' ),
			array( 'video-inflables-7.mp4', 'video-inflables-7-poster.webp', 'Brincolín gigante verde, azul y amarillo' ),
		),
	),
	'industrial' => array(
		'Industrial y naves', 'cubierta-industrial.webp', 'Cubierta industrial de lona',
		'Cubiertas industriales y proyectos que piden máxima cobertura.',
		array( 'lona-blackout-680', 'lona-blackout-800' ),
		'galeria' => array(
			array( 'velaria-nave.webp', 'Nave industrial techada con lona de alta resistencia' ),
			array( 'carpa-industrial.webp', 'Bodega temporal de lona blanca para almacenaje' ),
			array( 'nave-agricola.webp', 'Nave agrícola techada en campo de cultivo' ),
		),
	),
	'transporte' => array(
		'Transporte', 'camion-cobertor.webp', 'Tráiler protegido con cobertor de lona amarilla FIERAFLEX',
		'Cubiertas de uso rudo 100% impermeables para proteger tu carga en ruta contra lluvia, sol y fricción. Ideales para cajas, redilas y plataformas.',
		array( 'lona-traslucida-610', 'lona-brincolinera-610' ),
		'galeria' => array(
			array( 'camion-cobertor.webp', 'Tráiler protegido con cobertor amarillo de lona de uso rudo' ),
			array( 'lona-camionera.webp', 'Camión con caja cubierta de lona amarilla' ),
			array( 'lona-ruda.webp', 'Tráiler en ruta con lona impermeable de uso rudo' ),
			array( 'cobertores-reforzados.webp', 'Cobertores reforzados de lona listos para ruta' ),
		),
	),
);

// Industrias que ya no se usan.
foreach ( array( 'eventos', 'naves', 'publicidad' ) as $vieja ) {
	$t = get_term_by( 'slug', $vieja, 'industria' );
	if ( $t ) {
		wp_delete_term( $t->term_id, 'industria' );
	}
}
$asignar = array();
$orden   = 0;
foreach ( $industrias as $slug => $d ) {
	$term = term_exists( $slug, 'industria' );
	$term = $term ? $term : wp_insert_term( $d[0], 'industria', array( 'slug' => $slug ) );
	$tid  = (int) ( is_array( $term ) ? $term['term_id'] : $term );
	wp_update_term( $tid, 'industria', array( 'name' => $d[0], 'description' => $d[3] ) );
	update_term_meta( $tid, 'foto_id', hz_seed_image( $d[1], $d[2] ) );
	update_term_meta( $tid, 'orden', ++$orden );

	$ind_gal = array();
	foreach ( $d['galeria'] ?? array() as $g ) {
		$gid = hz_seed_image( $g[0], $g[1] );
		if ( $gid ) {
			$ind_gal[] = $gid;
		}
	}
	update_term_meta( $tid, 'galeria_ids', implode( ',', $ind_gal ) );

	$ind_vids = array();
	foreach ( $d['videos'] ?? array() as $v ) {
		$vid_id = hz_seed_image( $v[0], $v[2] );
		$pos_id = hz_seed_image( $v[1], $v[2] );
		if ( $vid_id ) {
			$ind_vids[] = array( 'mp4' => $vid_id, 'poster' => $pos_id, 'titulo' => $v[2] );
		}
	}
	update_term_meta( $tid, 'videos', $ind_vids ? wp_json_encode( $ind_vids, JSON_UNESCAPED_UNICODE ) : '' );

	foreach ( $d[4] as $lona_slug ) {
		$asignar[ $lona_slug ][] = $tid;
	}
}
foreach ( get_posts( array( 'post_type' => 'lona', 'posts_per_page' => -1, 'post_status' => 'any' ) ) as $hz_l ) {
	wp_set_object_terms( $hz_l->ID, array(), 'industria' );
}
foreach ( $asignar as $lona_slug => $tids ) {
	$p = get_page_by_path( $lona_slug, OBJECT, 'lona' );
	if ( $p ) {
		wp_set_object_terms( $p->ID, $tids, 'industria' );
	}
}
$page_ids['industrias'] = hz_seed_post( 'page', 'industrias', array(
	'post_title'   => 'Lona FIERAFLEX por industria',
	'post_excerpt' => 'Cada industria pide una lona distinta. Elige la tuya y te mostramos las líneas FIERAFLEX recomendadas.',
) );

/* ---------- Menú ---------- */

$menu = wp_get_nav_menu_object( 'Principal' ) ?: get_term( wp_create_nav_menu( 'Principal' ), 'nav_menu' );
foreach ( wp_get_nav_menu_items( $menu->term_id ) ?: array() as $item ) {
	wp_delete_post( $item->ID, true );
}
wp_update_nav_menu_item( $menu->term_id, 0, array( 'menu-item-title' => 'Lonas', 'menu-item-url' => home_url( '/productos/' ), 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ) );
wp_update_nav_menu_item( $menu->term_id, 0, array( 'menu-item-title' => 'Industrias', 'menu-item-object-id' => $page_ids['industrias'], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
foreach ( array( 'servicios', 'nosotros', 'contacto' ) as $slug ) {
	wp_update_nav_menu_item( $menu->term_id, 0, array(
		'menu-item-title'     => array( 'servicios' => 'Servicios', 'nosotros' => 'Empresa', 'contacto' => 'Contacto' )[ $slug ],
		'menu-item-object-id' => $page_ids[ $slug ],
		'menu-item-object'    => 'page',
		'menu-item-type'      => 'post_type',
		'menu-item-status'    => 'publish',
	) );
}
set_theme_mod( 'nav_menu_locations', array( 'principal' => $menu->term_id ) );

/* ---------- Ajustes ---------- */

update_option( 'blogname', 'FIERAFLEX' );
update_option( 'blogdescription', 'Rollos de lona de PVC · Una marca de Grupo Hanzing' );
wp_delete_post( 1, true ); // "Hola mundo"
wp_delete_post( 2, true ); // Página de ejemplo
flush_rewrite_rules();

WP_CLI::success( 'Contenido de Hanzing cargado.' );
