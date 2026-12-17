<?php
/**
 * The fields LucideSEO writes when it publishes a page, and copying them into the active SEO plugin.
 *
 * @package LucideSEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const LUCIDESEO_META_TITLE       = '_lucideseo_seo_title';
const LUCIDESEO_META_DESCRIPTION = '_lucideseo_seo_description';
const LUCIDESEO_META_JSON_LD     = '_lucideseo_json_ld';

/** Largest structured data block LucideSEO stores for one page, in bytes. */
const LUCIDESEO_JSON_LD_MAX_BYTES = 65536;

/** JSON flags for stored and printed structured data: "<" and ">" are escaped, so no script tag can close early. */
const LUCIDESEO_JSON_FLAGS = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;

/**
 * Post types LucideSEO publishes to.
 *
 * @return string[]
 */
function lucideseo_post_types() {
	/**
	 * Filters the post types that get LucideSEO's fields.
	 *
	 * @param string[] $post_types Post type names.
	 */
	return (array) apply_filters( 'lucideseo_post_types', array( 'post', 'page' ) );
}

/**
 * Registers the three fields in the REST API, writable only by people who can edit the post.
 */
function lucideseo_register_meta() {
	$auth = static function ( $allowed, $meta_key, $post_id ) {
		return current_user_can( 'edit_post', $post_id );
	};

	foreach ( lucideseo_post_types() as $post_type ) {
		register_post_meta(
			$post_type,
			LUCIDESEO_META_TITLE,
			array(
				'type'              => 'string',
				'description'       => __( 'SEO title set by LucideSEO.', 'lucideseo' ),
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'lucideseo_sanitize_title',
				'auth_callback'     => $auth,
			)
		);
		register_post_meta(
			$post_type,
			LUCIDESEO_META_DESCRIPTION,
			array(
				'type'              => 'string',
				'description'       => __( 'SEO description set by LucideSEO.', 'lucideseo' ),
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'lucideseo_sanitize_description',
				'auth_callback'     => $auth,
			)
		);
		register_post_meta(
			$post_type,
			LUCIDESEO_META_JSON_LD,
			array(
				'type'              => 'string',
				'description'       => __( 'Structured data (JSON-LD) set by LucideSEO.', 'lucideseo' ),
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'lucideseo_sanitize_json_ld',
				'auth_callback'     => $auth,
			)
		);
	}
}
add_action( 'init', 'lucideseo_register_meta' );

/**
 * Plain text, one line, at most 300 characters.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function lucideseo_sanitize_title( $value ) {
	return mb_substr( sanitize_text_field( (string) $value ), 0, 300 );
}

/**
 * Plain text, one line, at most 500 characters.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function lucideseo_sanitize_description( $value ) {
	return mb_substr( sanitize_text_field( (string) $value ), 0, 500 );
}

/**
 * Valid schema.org JSON only, re-encoded so it can't break out of its script tag. Anything else is dropped.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function lucideseo_sanitize_json_ld( $value ) {
	$value = (string) $value;
	if ( '' === $value || strlen( $value ) > LUCIDESEO_JSON_LD_MAX_BYTES ) {
		return '';
	}
	$data = json_decode( $value, true );
	if ( ! is_array( $data ) || ! isset( $data['@context'] ) || ! is_string( $data['@context'] ) ) {
		return '';
	}
	if ( ! preg_match( '#^https?://schema\.org/?$#', $data['@context'] ) ) {
		return '';
	}
	$encoded = wp_json_encode( $data, LUCIDESEO_JSON_FLAGS );
	return is_string( $encoded ) ? $encoded : '';
}

/**
 * When LucideSEO saves a page's title or description, copies it into each active SEO plugin, so it shows in
 * that plugin's own editor box and output.
 *
 * @param int    $meta_id    Meta row ID (unused).
 * @param int    $post_id    Post ID.
 * @param string $meta_key   Meta key.
 * @param mixed  $meta_value New value.
 */
function lucideseo_sync_to_seo_plugins( $meta_id, $post_id, $meta_key, $meta_value ) {
	if ( LUCIDESEO_META_TITLE === $meta_key ) {
		$field = 'title';
	} elseif ( LUCIDESEO_META_DESCRIPTION === $meta_key ) {
		$field = 'description';
	} else {
		return;
	}
	if ( ! is_string( $meta_value ) || '' === $meta_value ) {
		return;
	}

	$supported = lucideseo_supported_seo_plugins();
	foreach ( lucideseo_active_seo_plugins() as $slug ) {
		if ( isset( $supported[ $slug ] ) ) {
			update_post_meta( $post_id, $supported[ $slug ][ $field ], wp_slash( $meta_value ) );
		}
	}
}
add_action( 'added_post_meta', 'lucideseo_sync_to_seo_plugins', 10, 4 );
add_action( 'updated_post_meta', 'lucideseo_sync_to_seo_plugins', 10, 4 );

/**
 * Whether LucideSEO published this post.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function lucideseo_is_lucideseo_post( $post_id ) {
	return '' !== (string) get_post_meta( $post_id, LUCIDESEO_META_TITLE, true )
		|| '' !== (string) get_post_meta( $post_id, LUCIDESEO_META_JSON_LD, true );
}
