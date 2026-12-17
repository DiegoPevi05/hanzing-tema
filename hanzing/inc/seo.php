<?php
/**
 * SEO técnico y datos estructurados (Google Search Central / Schema.org).
 * - Títulos y meta descripciones únicas por tipo de página (portada, catálogo, lonas, industrias, páginas).
 * - URLs canónicas limpias (incluyendo archivos de CPT y taxonomías, sin parámetros query string).
 * - Open Graph y Twitter Cards completos.
 * - Datos estructurados JSON-LD (@graph): Store/Organization, WebSite, BreadcrumbList, Product e ItemList.
 * - Sitemap XML limpio (excluye archivos de autor vacíos) y robots.txt con referencia al sitemap.
 */

defined( 'ABSPATH' ) || exit;

/** URL canónica limpia de la vista actual (sin query strings como ?utm_*, ?fbclid, ?hz). */
function hanzing_canonical_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return (string) get_permalink();
	}
	if ( is_post_type_archive( 'lona' ) ) {
		return (string) get_post_type_archive_link( 'lona' );
	}
	if ( is_tax( 'industria' ) ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? home_url( '/' ) : (string) $link;
	}
	global $wp;
	return home_url( '/' . ltrim( (string) ( $wp->request ?? '' ), '/' ) . ( ! empty( $wp->request ) ? '/' : '' ) );
}

/** Meta descripción optimizada y única para la vista actual. */
function hanzing_meta_description() {
	if ( is_front_page() ) {
		return hanzing_portada( 'texto' );
	}
	if ( is_post_type_archive( 'lona' ) ) {
		return 'Catálogo de lonas de PVC FIERAFLEX en rollos de 50 m: Black out 610/680/800, Traslúcida 610, Brincolinera 610 y Hule Cristal. Envío a todo México.';
	}
	if ( is_tax( 'industria' ) ) {
		$term = get_queried_object();
		$desc = trim( wp_strip_all_tags( (string) ( $term->description ?? '' ) ) );
		if ( $desc ) {
			return $desc . ' Rollos de lona de PVC FIERAFLEX sin pedido mínimo y con envío a todo México.';
		}
		return 'Lonas de PVC FIERAFLEX para ' . mb_strtolower( (string) $term->name ) . '. Rollos de 50 m sin pedido mínimo y envío a todo México.';
	}
	if ( is_singular( 'lona' ) ) {
		$l   = hanzing_lona();
		$res = trim( wp_strip_all_tags( $l['resumen'] ) );
		$med = ( $l['medida'] && false === stripos( $l['titulo'], $l['medida'] ) ) ? ' (' . $l['medida'] . ')' : '';
		$ext = trim( $l['titulo'] . $med . ' FIERAFLEX. ' . $res . ' ' . $l['rollo'] . ', sin pedido mínimo y envío a todo México.' );
		return mb_strlen( $ext ) > 165 ? mb_substr( $ext, 0, 162 ) . '…' : $ext;
	}
	if ( is_singular() && has_excerpt() ) {
		return trim( wp_strip_all_tags( get_the_excerpt() ) );
	}
	return 'Rollos de lona de PVC FIERAFLEX de 50 m en México. Asesoría técnica, entrega ágil y sin pedido mínimo · Grupo Hanzing.';
}

/** Imagen principal de Open Graph / Twitter para la vista actual: [url, width, height, alt]. */
function hanzing_meta_image() {
	$id = 0;
	if ( is_singular( 'lona' ) ) {
		$id = (int) get_post_thumbnail_id();
	} elseif ( is_tax( 'industria' ) ) {
		$term = get_queried_object();
		$id   = $term ? (int) get_term_meta( $term->term_id, 'foto_id', true ) : 0;
	} elseif ( is_singular() && has_post_thumbnail() && ! is_page() ) {
		$id = (int) get_post_thumbnail_id();
	}
	if ( ! $id ) {
		$id = (int) get_option( 'hanzing_og' );
	}
	if ( ! $id ) {
		return array();
	}
	$src = wp_get_attachment_image_src( $id, 'full' );
	if ( ! $src ) {
		return array();
	}
	return array(
		'url'    => $src[0],
		'width'  => (int) $src[1],
		'height' => (int) $src[2],
		'alt'    => (string) ( get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: wp_get_document_title() ),
	);
}

/* ---------- Títulos SEO optimizados por tipo de página ---------- */
add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_front_page() ) {
		$parts['title']   = 'FIERAFLEX';
		$parts['tagline'] = 'Lonas de PVC en rollo de 50 m · Grupo Hanzing';
		return $parts;
	}
	if ( is_post_type_archive( 'lona' ) ) {
		$parts['title'] = 'Lonas de PVC en rollo de 50 m — Catálogo';
	} elseif ( is_singular( 'lona' ) ) {
		$l      = hanzing_lona();
		$titulo = $l['titulo'];
		if ( $l['gramaje'] > 0 && preg_match( '/\b' . preg_quote( (string) $l['gramaje'], '/' ) . '$/', $titulo ) ) {
			$titulo .= ' g/m²';
		} elseif ( $l['medida'] && false === stripos( $titulo, $l['medida'] ) ) {
			$titulo .= ' (' . $l['medida'] . ')';
		}
		$sufijo         = false !== stripos( $l['rollo'], '50 m' ) ? ' en rollo de 50 m' : ' en rollo';
		$parts['title'] = $titulo . $sufijo;
	} elseif ( is_tax( 'industria' ) ) {
		$term = get_queried_object();
		if ( $term ) {
			$parts['title'] = 'Lonas para ' . mb_strtolower( $term->name );
		}
	}
	return $parts;
} );

/* ---------- Canonical en archivos y taxonomías (WP core solo lo emite en singulares) ---------- */
add_action( 'wp_head', function () {
	if ( is_singular() || is_404() ) {
		return;
	}
	$canonical = hanzing_canonical_url();
	if ( $canonical ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
	}
}, 2 );

/* ---------- Meta description, Open Graph y Twitter Card ---------- */
add_action( 'wp_head', function () {
	if ( is_404() ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
		return;
	}
	$titulo = wp_get_document_title();
	$desc   = hanzing_meta_description();
	$url    = hanzing_canonical_url();
	$img    = hanzing_meta_image();
	$type   = is_singular( 'lona' ) ? 'product' : 'website';

	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	printf(
		'<meta property="og:type" content="%s"><meta property="og:locale" content="es_MX"><meta property="og:site_name" content="FIERAFLEX">' . "\n",
		esc_attr( $type )
	);
	printf(
		'<meta property="og:title" content="%s"><meta property="og:description" content="%s"><meta property="og:url" content="%s">' . "\n",
		esc_attr( $titulo ),
		esc_attr( $desc ),
		esc_url( $url )
	);
	printf(
		'<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="%s"><meta name="twitter:description" content="%s">' . "\n",
		esc_attr( $titulo ),
		esc_attr( $desc )
	);
	if ( $img ) {
		printf( '<meta property="og:image" content="%s">', esc_url( $img['url'] ) );
		if ( $img['width'] && $img['height'] ) {
			printf( '<meta property="og:image:width" content="%d"><meta property="og:image:height" content="%d">', $img['width'], $img['height'] );
		}
		printf( '<meta property="og:image:alt" content="%s"><meta name="twitter:image" content="%s">' . "\n", esc_attr( $img['alt'] ), esc_url( $img['url'] ) );
	}
}, 5 );

/* ---------- Datos estructurados JSON-LD (@graph) ---------- */
add_action( 'wp_head', function () {
	if ( is_404() ) {
		return;
	}
	$site_url = home_url( '/' );
	$org_id   = $site_url . '#organization';
	$web_id   = $site_url . '#website';
	$logo_url = wp_get_attachment_url( (int) get_option( 'hanzing_logo_fieraflex_h' ) ) ?: wp_get_attachment_url( (int) get_theme_mod( 'custom_logo' ) );
	$og_url   = wp_get_attachment_url( (int) get_option( 'hanzing_og' ) );

	$org = array(
		'@type'         => array( 'Store', 'Organization' ),
		'@id'           => $org_id,
		'name'          => 'FIERAFLEX · Grupo Hanzing',
		'alternateName' => array( 'FIERAFLEX', 'Lonas FIERAFLEX', 'Grupo Hanzing' ),
		'url'           => $site_url,
		'telephone'     => '+52 ' . hanzing_contacto( 'telefono' ),
		'email'         => hanzing_contacto( 'email' ),
		// Sin calle ni número: solo ciudad, por seguridad del almacén.
		'address'       => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'León',
			'addressRegion'   => 'Guanajuato',
			'addressCountry'  => 'MX',
		),
		'areaServed'    => array(
			'@type' => 'Country',
			'name'  => 'México',
		),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
				'opens'     => '09:00',
				'closes'    => '18:00',
			),
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => 'Saturday',
				'opens'     => '09:00',
				'closes'    => '13:00',
			),
		),
		'sameAs'        => array_values( array_filter( array(
			hanzing_contacto( 'facebook' ),
			hanzing_contacto( 'instagram' ),
			hanzing_contacto( 'youtube' ),
		) ) ),
	);
	if ( $logo_url ) {
		$org['logo'] = $logo_url;
	}
	if ( $og_url ) {
		$org['image'] = $og_url;
	}

	$website = array(
		'@type'      => 'WebSite',
		'@id'        => $web_id,
		'url'        => $site_url,
		'name'       => 'FIERAFLEX',
		'inLanguage' => 'es-MX',
		'publisher'  => array( '@id' => $org_id ),
	);

	$graph = array( $org, $website );

	/* Migas de pan (BreadcrumbList) en páginas interiores. */
	if ( ! is_front_page() ) {
		$crumbs = array( array( 'Inicio', $site_url ) );
		if ( is_post_type_archive( 'lona' ) ) {
			$crumbs[] = array( 'Lonas', get_post_type_archive_link( 'lona' ) );
		} elseif ( is_singular( 'lona' ) ) {
			$l        = hanzing_lona();
			$crumbs[] = array( 'Lonas', get_post_type_archive_link( 'lona' ) );
			$crumbs[] = array( $l['titulo'], $l['url'] );
		} elseif ( is_tax( 'industria' ) ) {
			$term     = get_queried_object();
			$crumbs[] = array( 'Industrias', home_url( '/industrias/' ) );
			if ( $term ) {
				$crumbs[] = array( $term->name, hanzing_canonical_url() );
			}
		} elseif ( is_page() ) {
			$crumbs[] = array( get_the_title(), get_permalink() );
		}

		if ( count( $crumbs ) > 1 ) {
			$list = array();
			foreach ( $crumbs as $pos => $c ) {
				$list[] = array(
					'@type'    => 'ListItem',
					'position' => $pos + 1,
					'name'     => $c[0],
					'item'     => $c[1],
				);
			}
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $list,
			);
		}
	}

	/* Schema Product completo en fichas individuales de lona. */
	if ( is_singular( 'lona' ) ) {
		$l    = hanzing_lona();
		$imgs = array_values( array_unique( array_filter( array_merge(
			array(
				$l['muestra_id'] ? wp_get_attachment_url( $l['muestra_id'] ) : '',
				$l['aplicacion_id'] ? wp_get_attachment_url( $l['aplicacion_id'] ) : '',
			),
			array_map( 'wp_get_attachment_url', array_slice( $l['galeria'], 0, 4 ) )
		) ) ) );

		$props = array();
		if ( $l['medida'] ) {
			$props[] = array( '@type' => 'PropertyValue', 'name' => $l['gramaje'] ? 'Gramaje' : 'Calibre', 'value' => $l['medida'] );
		}
		if ( $l['luz'] ) {
			$props[] = array( '@type' => 'PropertyValue', 'name' => 'Paso de luz', 'value' => $l['luz'] );
		}
		if ( $l['rollo'] ) {
			$props[] = array( '@type' => 'PropertyValue', 'name' => 'Presentación', 'value' => $l['rollo'] );
		}
		foreach ( $l['specs'] as $sp ) {
			$props[] = array( '@type' => 'PropertyValue', 'name' => $sp['nombre'], 'value' => $sp['valor'] );
		}

		$prod = array(
			'@type'        => 'Product',
			'name'         => $l['titulo'] . ' FIERAFLEX',
			'description'  => hanzing_meta_description(),
			'url'          => $l['url'],
			'category'     => 'Lonas de PVC en rollo',
			'material'     => $l['gramaje'] > 0 ? 'PVC de alto peso molecular sobre tejido de poliéster 1000D' : 'PVC transparente',
			'brand'        => array( '@type' => 'Brand', 'name' => 'FIERAFLEX' ),
			'manufacturer' => array( '@id' => $org_id ),
		);
		if ( $imgs ) {
			$prod['image'] = $imgs;
		}
		if ( $props ) {
			$prod['additionalProperty'] = $props;
		}
		$graph[] = $prod;
	}

	/* Schema CollectionPage + ItemList en catálogo de lonas y páginas de industria. */
	if ( is_post_type_archive( 'lona' ) || is_tax( 'industria' ) ) {
		$lista = is_tax( 'industria' ) ? hanzing_industria( get_queried_object() )['lonas'] : hanzing_lonas();
		$items = array();
		foreach ( $lista as $pos => $item ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $pos + 1,
				'name'     => $item['titulo'],
				'url'      => $item['url'],
			);
		}
		$graph[] = array(
			'@type'       => 'CollectionPage',
			'name'        => wp_get_document_title(),
			'description' => hanzing_meta_description(),
			'url'         => hanzing_canonical_url(),
			'inLanguage'  => 'es-MX',
			'isPartOf'    => array( '@id' => $web_id ),
			'mainEntity'  => array(
				'@type'           => 'ItemList',
				'itemListElement' => $items,
			),
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode(
		array( '@context' => 'https://schema.org', '@graph' => $graph ),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	) . "</script>\n";
}, 8 );

/* ---------- Sitemap XML y robots.txt limpios ---------- */
// Excluye el sitemap de usuarios/autores (no hay blog ni archivos de autor públicos).
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

// Excluye páginas legales o entradas no públicas si hiciera falta, y asegura Sitemap en robots.txt.
add_filter( 'robots_txt', function ( $output, $public ) {
	if ( '0' === (string) $public ) {
		return $output;
	}
	$sitemap = home_url( '/wp-sitemap.xml' );
	if ( false === stripos( $output, 'Sitemap:' ) ) {
		$output = rtrim( $output ) . "\n\nSitemap: " . esc_url_raw( $sitemap ) . "\n";
	}
	return $output;
}, 20, 2 );

/* ---------- Cache-Control corto para HTML (5 min); estáticos quedan en 7 días vía servidor ---------- */
add_action( 'send_headers', function () {
	if ( is_admin() || is_user_logged_in() || is_feed() || headers_sent() ) {
		return;
	}
	header( 'Cache-Control: public, max-age=300, must-revalidate' );
	header( 'Expires: ' . gmdate( 'D, d M Y H:i:s', time() + 300 ) . ' GMT' );
}, 99 );
