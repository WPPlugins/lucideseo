<?php
/**
 * On sites without an SEO plugin, prints the SEO title, description and structured data of pages LucideSEO
 * published. With an SEO plugin, that plugin prints them instead (LucideSEO fills in its fields).
 *
 * @package LucideSEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The current page's post ID when LucideSEO should print its head tags, or 0.
 *
 * @return int
 */
function lucideseo_head_post_id() {
	if ( ! is_singular( lucideseo_post_types() ) || lucideseo_has_seo_plugin() ) {
		return 0;
	}
	$post_id = (int) get_queried_object_id();
	return $post_id > 0 ? $post_id : 0;
}

/**
 * Uses LucideSEO's SEO title as the page's title tag.
 *
 * @param string $title Title from WordPress or the theme.
 * @return string
 */
function lucideseo_document_title( $title ) {
	$post_id = lucideseo_head_post_id();
	if ( ! $post_id ) {
		return $title;
	}
	$seo_title = (string) get_post_meta( $post_id, LUCIDESEO_META_TITLE, true );
	return '' !== $seo_title ? $seo_title : $title;
}
add_filter( 'pre_get_document_title', 'lucideseo_document_title', 20 );

/**
 * Prints the meta description and structured data.
 */
function lucideseo_print_head() {
	$post_id = lucideseo_head_post_id();
	if ( ! $post_id ) {
		return;
	}

	$description = (string) get_post_meta( $post_id, LUCIDESEO_META_DESCRIPTION, true );
	if ( '' !== $description ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $description ) );
	}

	$json_ld = lucideseo_json_ld_for_post( $post_id );
	if ( '' !== $json_ld ) {
		// Escaped by wp_json_encode() with JSON_HEX_TAG: no "<" or ">" can appear in the output.
		echo '<script type="application/ld+json">' . $json_ld . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'wp_head', 'lucideseo_print_head', 1 );

/**
 * The page's stored structured data, with the facts only WordPress knows filled in: its address, dates,
 * featured image and the site as publisher.
 *
 * @param int $post_id Post ID.
 * @return string JSON, or an empty string.
 */
function lucideseo_json_ld_for_post( $post_id ) {
	$stored = (string) get_post_meta( $post_id, LUCIDESEO_META_JSON_LD, true );
	if ( '' === $stored ) {
		return '';
	}
	$data = json_decode( $stored, true );
	if ( ! is_array( $data ) ) {
		return '';
	}

	$url       = get_permalink( $post_id );
	$site      = array(
		'@type' => 'Organization',
		'name'  => wp_strip_all_tags( get_bloginfo( 'name' ) ),
		'url'   => home_url( '/' ),
	);
	$image     = get_the_post_thumbnail_url( $post_id, 'full' );
	$published = get_post_time( 'c', true, $post_id );
	$modified  = get_post_modified_time( 'c', true, $post_id );

	$fill = static function ( array $node ) use ( $url, $site, $image, $published, $modified ) {
		$types = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( ! array_intersect( $types, array( 'Article', 'BlogPosting', 'WebPage' ) ) ) {
			return $node;
		}
		if ( $url ) {
			$node += array(
				'url'              => $url,
				'mainEntityOfPage' => $url,
			);
		}
		if ( $published ) {
			$node += array( 'datePublished' => $published );
		}
		if ( $modified ) {
			$node += array( 'dateModified' => $modified );
		}
		if ( $image ) {
			$node += array( 'image' => $image );
		}
		if ( '' !== $site['name'] ) {
			$node += array(
				'publisher' => $site,
				'author'    => $site,
			);
		}
		return $node;
	};

	if ( isset( $data['@graph'] ) && is_array( $data['@graph'] ) ) {
		$data['@graph'] = array_map(
			static function ( $node ) use ( $fill ) {
				return is_array( $node ) ? $fill( $node ) : $node;
			},
			$data['@graph']
		);
	} else {
		$data = $fill( $data );
	}

	$encoded = wp_json_encode( $data, LUCIDESEO_JSON_FLAGS );
	return is_string( $encoded ) ? $encoded : '';
}
