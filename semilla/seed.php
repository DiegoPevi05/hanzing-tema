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

/** Sube una imagen una sola vez y devuelve su ID. */
function hz_seed_image( $file, $alt ) {
	$slug     = 'hz-' . pathinfo( $file, PATHINFO_FILENAME );
	$existing = get_posts( array( 'post_type' => 'attachment', 'name' => $slug, 'posts_per_page' => 1, 'post_status' => 'inherit' ) );
	if ( $existing ) {
		update_post_meta( $existing[0]->ID, '_wp_attachment_image_alt', $alt );
		return $existing[0]->ID;
	}
	$tmp = wp_tempnam( $file );
	copy( HZ_SEED_DIR . "/$file", $tmp );
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, null, array( 'post_name' => $slug, 'post_title' => $alt ) );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "$file: " . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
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
		'muestra' => array( 'lona-traspaulin.jpg', 'Muestra de lona Traspaulín 610 en blanco' ),
		'app' => array( 'carpa-traslucida.jpg', 'Carpa con cerramientos transparentes en un jardín' ),
	),
	array(
		'slug' => 'lona-traslucida-610', 'specs' => "Material de revestimiento | PVC de alto peso molecular |\nPeso | 610 g/m² | DIN EN ISO 2286-2\nEspesor | 0.50 ± 0.02 mm | DIN EN ISO 2286-2\nTela base | Poliéster 1000D, 14×14 |\nResistencia a la tracción | Longitud ≥ 2,500 · Trama ≥ 2,300 N/5 cm | DIN EN ISO 1421\nFuerza de desgarro | Longitud ≥ 230 · Trama ≥ 110 N | DIN 53363\nResistencia de adherencia | ≥ 50 N/5 cm | DIN EN ISO 2411\nTemperatura de uso | −30 a 70 °C | DIN EN ISO 1876-1\nClasificación de resistencia al fuego | B2 | DIN 4102 / GB 8624", 'ficha' => 'ficha-traslucida-610.jpg', 'title' => 'Traslúcida 610', 'order' => 2, 'gramaje' => 610, 'luz' => 'traslucida',
		'excerpt' => 'Deja pasar la luz de forma controlada. 24 colores para escoger.',
		'content' => 'Lona resistente e impermeable que permite el paso controlado de la luz. Multifuncional, durable y disponible en varios colores para personalizar cada proyecto, en interior o exterior.',
		'usos' => "Toldos\nCarpas\nCubiertas\nCerramientos\nPublicidad", 'colores' => '24 colores',
		'muestra' => array( 'lona-verde.jpg', 'Muestra de lona Traslúcida 610 en verde' ),
		'app' => array( 'toldo-terraza.jpg', 'Toldo verde sobre la terraza de un restaurante' ),
	),
	array(
		'slug' => 'lona-blackout-610', 'specs' => "Material de revestimiento | PVC de alto peso molecular |\nPeso | 610 g/m² | DIN EN ISO 2286-2\nEspesor | 0.50 ± 0.02 mm | DIN EN ISO 2286-2\nTela base | Poliéster 1000D, 14×14 |\nResistencia a la tracción | Longitud ≥ 2,500 · Trama ≥ 2,300 N/5 cm | DIN EN ISO 1421\nFuerza de desgarro | Longitud ≥ 230 · Trama ≥ 110 N | DIN 53363\nResistencia de adherencia | ≥ 50 N/5 cm | DIN EN ISO 2411\nTemperatura de uso | −30 a 70 °C | DIN EN ISO 1876-1\nClasificación de resistencia al fuego | B2 | DIN 4102 / GB 8624", 'ficha' => 'ficha-blackout-610.jpg', 'title' => 'Black out 610', 'order' => 3, 'gramaje' => 610, 'luz' => 'opaca',
		'excerpt' => 'La black out más versátil: publicidad, banners, fondos y cubiertas.',
		'content' => 'Lona opaca, resistente y de gran versatilidad que bloquea totalmente la luz. Funciona para múltiples proyectos en distintos sectores, en aplicaciones interiores y exteriores.',
		'usos' => "Publicidad y banners\nFondos\nCubiertas\nCarpas", 'colores' => 'Blanco',
		'muestra' => array( 'muestra-blanca-610.jpg', 'Muestra de lona Black out 610 en blanco' ),
		'app' => array( 'carpa-industrial.jpg', 'Carpa industrial de lona blanca usada como almacén' ),
	),
	array(
		'slug' => 'lona-brincolinera-610', 'title' => 'Brincolinera 610', 'order' => 4, 'gramaje' => 610, 'luz' => '',
		'excerpt' => 'Hecha para brincolines, inflables y lona camionera.',
		'content' => 'Lona resistente y flexible diseñada para brincolines e inflables. Soporta fricción, peso, uso continuo y condiciones exteriores. También se usa como lona camionera.',
		'usos' => "Brincolines\nInflables\nLona camionera", 'colores' => 'Varios colores',
		'muestra' => array( 'muestra-amarilla.jpg', 'Lona Brincolinera 610, muestra del material en amarillo' ),
		'app' => array( 'lona-camionera.jpg', 'Camión con caja cubierta de lona amarilla' ),
	),
	array(
		'slug' => 'lona-blackout-680', 'specs' => "Material de revestimiento | PVC de alto peso molecular |\nPeso | 680 g/m² | DIN EN ISO 2286-2\nEspesor | 0.60 ± 0.02 mm | DIN EN ISO 2286-2\nTela base | Poliéster 1000D, 14×14 |\nResistencia a la tracción | Longitud ≥ 2,500 · Trama ≥ 2,300 N/5 cm | DIN EN ISO 1421\nFuerza de desgarro | Longitud ≥ 230 · Trama ≥ 110 N | DIN 53363\nResistencia de adherencia | ≥ 50 N/5 cm | DIN EN ISO 2411\nTemperatura de uso | −30 a 70 °C | DIN EN ISO 1876-1\nClasificación de resistencia al fuego | B2 | DIN 4102 / GB 8624", 'ficha' => 'ficha-blackout-680.jpg', 'title' => 'Black out 680', 'order' => 5, 'gramaje' => 680, 'luz' => 'opaca',
		'excerpt' => 'Para carpas de eventos: flexible y rápida de instalar.',
		'content' => 'Lona opaca que marca la diferencia en carpas para eventos. Su flexibilidad y adaptabilidad hacen que la instalación sea sencilla y rápida.',
		'usos' => "Carpas para eventos\nVelarias\nCubiertas", 'colores' => 'Blanco',
		'muestra' => array( 'lona-blanca.jpg', 'Muestra de lona Black out 680 en blanco' ),
		'app' => array( 'velaria-escuela.jpg', 'Velaria blanca tensada sobre el patio de una escuela' ),
	),
	array(
		'slug' => 'lona-blackout-800', 'specs' => "Material de revestimiento | PVC de alto peso molecular |\nPeso | 800 g/m² | DIN EN ISO 2286-2\nEspesor | 0.80 ± 0.02 mm | DIN EN ISO 2286-2\nTela base | Poliéster 1000D, 14×14 |\nResistencia a la tracción | Longitud ≥ 2,500 · Trama ≥ 2,300 N/5 cm | DIN EN ISO 1421\nFuerza de desgarro | Longitud ≥ 230 · Trama ≥ 110 N | DIN 53363\nResistencia de adherencia | ≥ 50 N/5 cm | DIN EN ISO 2411\nTemperatura de uso | −30 a 70 °C | DIN EN ISO 1876-1\nClasificación de resistencia al fuego | B2 | DIN 4102 / GB 8624", 'ficha' => 'ficha-blackout-800.jpg', 'title' => 'Black out 800', 'order' => 6, 'gramaje' => 800, 'luz' => 'opaca',
		'excerpt' => 'Máxima cobertura para naves avícolas y proyectos arquitectónicos.',
		'content' => 'Nuestra lona más pesada. Totalmente opaca, pensada para proyectos avícolas, arquitectónicos y cualquier aplicación que requiera máxima cobertura y resistencia a la tensión.',
		'usos' => "Naves avícolas\nProyectos arquitectónicos\nCubiertas industriales", 'colores' => 'Blanco',
		'muestra' => array( 'muestra-blanca-800.jpg', 'Muestra de lona Black out 800 en blanco' ),
		'app' => array( 'nave-agricola.jpg', 'Nave agrícola techada con lona en un campo de cultivo' ),
	),
	array(
		'slug' => 'hule-cristal-060', 'title' => 'Hule Cristal 0.60 mm', 'order' => 7, 'gramaje' => 0, 'calibre' => '0.60 mm', 'luz' => 'transparente', 'rollo' => 'En rollo (consulta medidas)',
		'excerpt' => 'PVC transparente de 0.60 mm para ventanas de carpas y cerramientos.',
		'content' => 'Película de PVC transparente de 0.60 mm de espesor. Se usa para ventanas en carpas para eventos, cortinas y cerramientos donde hace falta ver a través y proteger del viento y la lluvia.',
		'usos' => "Ventanas para carpas\nCortinas y cerramientos", 'colores' => 'Transparente',
		'muestra' => array( 'hule-cristal.jpg', 'Hule Cristal de 0.60 mm, muestra del material transparente' ),
		'app' => array( 'carpa-traslucida.jpg', 'Carpa con ventanas transparentes en un jardín' ),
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
	WP_CLI::log( "Lona: {$l['title']} ($id)" );
}

/* ---------- Fotos que usa el tema ---------- */

$fotos = array(
	'equipo'          => 'Equipo de Grupo Hanzing frente a los anaqueles de rollos de lona',
	'atencion-ventas' => 'Ejecutiva de ventas de Grupo Hanzing atendiendo una llamada frente al muestrario de rollos',
	'asesor'          => 'Asesor de Grupo Hanzing en su escritorio con el muestrario de rollos al fondo',
	'rollos-colores'  => 'Rollos de lona FIERAFLEX de colores',
	'complementos'    => 'Rollos de lona, lona azul doblada, soplador para inflables y cinta',
	'carpa-boda'      => 'Carpa blanca montada para una boda en jardín',
	'toldo-fachada'   => 'Toldo verde sobre la entrada de un café',
	'cubierta-industrial' => 'Cubierta industrial de lona sobre un patio de maniobras',
	'cancha-techada'  => 'Cancha de pádel cubierta con lona blanca',
	'lona-traspaulin' => 'Trama de poliéster de una lona Traspaulín vista de cerca',
	'velaria-escuela' => 'Velaria de lona blanca tensada sobre el patio de una escuela',
	// Foto de archivo (Unsplash, licencia libre): no es el almacén de Grupo Hanzing. Ver semilla/CREDITOS.md.
	'nave-rollos'     => 'Nave industrial con grandes rollos de material textil a ambos lados',
	'almacen-rollos'  => 'Anaqueles metálicos de almacén con rollos de material',
);
// Por seguridad no se publican fotos de la fachada del almacén: se borra si quedó de una carga anterior.
foreach ( get_posts( array( 'post_type' => 'attachment', 'name' => 'hz-almacen-hanzing', 'post_status' => 'inherit', 'posts_per_page' => -1 ) ) as $viejo ) {
	wp_delete_attachment( $viejo->ID, true );
}
$ids = array();
foreach ( $fotos as $file => $alt ) {
	$ids[ $file ] = hz_seed_image( "$file.jpg", $alt );
}
update_option( 'hanzing_fotos', $ids );

/* ---------- Material extraído de grupohanzing.com con Scrapling ---------- */

update_option( 'hanzing_leon', hz_seed_image( 'logo-fieraflex-leon.png', 'León de FIERAFLEX' ) );
update_option( 'hanzing_og', hz_seed_image( 'og-fieraflex.jpg', 'Rollos de lona FIERAFLEX, de Grupo Hanzing' ) );
update_option( 'hanzing_video', array(
	'mp4'    => hz_seed_image( 'video-anaqueles.mp4', 'Anaqueles con rollos de lona de colores' ),
	'poster' => hz_seed_image( 'video-anaqueles-poster.jpg', 'Anaqueles con rollos de lona de colores' ),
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
	'toldos'     => array( 'Toldos y fachadas', 'toldo-fachada.jpg', 'Toldo verde en la fachada de un café', 'Toldos, cortinas y cubiertas con luz filtrada y color: Traslúcida en 24 colores.', array( 'lona-traslucida-610', 'lona-traspaulin-610' ) ),
	'velarias'   => array( 'Velarias y domos', 'velaria-jardin.jpg', 'Velaria blanca tensada en un jardín', 'Velarias y domos que piden resistencia a la tracción y estabilidad.', array( 'lona-blackout-800' ) ),
	'carpas'     => array( 'Carpas y eventos', 'carpa-boda.jpg', 'Carpa blanca montada para una boda', 'Carpas para eventos: lona opaca para sombra total y Hule Cristal para ventanas.', array( 'lona-blackout-610', 'lona-blackout-680', 'hule-cristal-060' ) ),
	'inflables'  => array( 'Inflables y brincolines', 'brincolin.jpg', 'Brincolín inflable', 'Lona que soporta fricción, peso y uso continuo para fabricar brincolines e inflables.', array( 'lona-brincolinera-610' ) ),
	'industrial' => array( 'Industrial y naves', 'cubierta-industrial.jpg', 'Cubierta industrial de lona', 'Cubiertas industriales y proyectos que piden máxima cobertura.', array( 'lona-blackout-680', 'lona-blackout-800' ) ),
	'transporte' => array( 'Transporte', 'lona-camionera.jpg', 'Camión con caja cubierta de lona', 'Cubiertas de uso rudo 100% impermeables para proteger tu carga en ruta contra lluvia, sol y fricción. Ideales para cajas, redilas y plataformas.', array( 'lona-traslucida-610', 'lona-brincolinera-610' ) ),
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
