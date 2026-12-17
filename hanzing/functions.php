<?php
/**
 * Tema Hanzing.
 */

defined( 'ABSPATH' ) || exit;

define( 'HANZING_VERSION', '1.0.0' );

require __DIR__ . '/inc/helpers.php';
require __DIR__ . '/inc/lonas.php';
require __DIR__ . '/inc/contacto.php';
require __DIR__ . '/inc/portada.php';
require __DIR__ . '/inc/marker.php';
require __DIR__ . '/inc/industrias.php';
require __DIR__ . '/inc/testimonios.php';
require __DIR__ . '/inc/medicion.php';
require __DIR__ . '/inc/otros.php';
require __DIR__ . '/inc/reclamos.php';
require __DIR__ . '/inc/seo.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'align-wide' );
	add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );
	register_nav_menus( array( 'principal' => 'Menú principal' ) );
	add_post_type_support( 'page', 'excerpt' );
} );

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri();
	$dir = get_template_directory();
	wp_enqueue_style( 'hanzing-fonts', "$uri/assets/css/fonts.css", array(), filemtime( "$dir/assets/css/fonts.css" ) );
	wp_enqueue_style( 'hanzing', "$uri/assets/css/main.css", array(), filemtime( "$dir/assets/css/main.css" ) );
	wp_enqueue_script( 'hanzing', "$uri/assets/js/main.js", array(), filemtime( "$dir/assets/js/main.js" ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	// Animaciones de la portada (titular, rollo de 50 m, mapa de envíos, proceso, cortinas).
	wp_enqueue_style( 'hanzing-animado', "$uri/assets/css/animado.css", array( 'hanzing' ), filemtime( "$dir/assets/css/animado.css" ) );
	wp_enqueue_script( 'hanzing-animado', "$uri/assets/js/animado.js", array(), filemtime( "$dir/assets/js/animado.js" ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	// El tema no usa los estilos de bloques de comentarios ni emojis.
	wp_dequeue_style( 'classic-theme-styles' );
} );

add_action( 'wp_head', function () {
	// Sello del despliegue (lo escribe GitHub Actions) para saber qué versión está publicada.
	$build = is_readable( __DIR__ . '/build.txt' ) ? trim( (string) file_get_contents( __DIR__ . '/build.txt' ) ) : 'local';
	echo '<meta name="hz-build" content="' . esc_attr( $build ) . '">' . "\n";
	echo "<script>document.documentElement.classList.add('js')</script>\n";
	echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/fonts/source-sans-3-latin-wght-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<meta name="theme-color" content="#ffffff">' . "\n";
}, 1 );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/* El archivo de lonas muestra todas, en el orden del admin. */
add_action( 'pre_get_posts', function ( WP_Query $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_post_type_archive( 'lona' ) ) {
		$q->set( 'posts_per_page', -1 );
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
} );

/* Títulos de documento con la marca. */
add_filter( 'document_title_separator', fn() => '|' );
