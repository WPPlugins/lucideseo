<?php
/**
 * The status endpoint LucideSEO reads to set up publishing: plugin version and which SEO plugin is active.
 *
 * GET /wp-json/lucideseo/v1/status, for signed-in users who can edit posts.
 *
 * @package LucideSEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the status route.
 */
function lucideseo_register_rest_routes() {
	register_rest_route(
		'lucideseo/v1',
		'/status',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'lucideseo_rest_status',
			'permission_callback' => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'rest_api_init', 'lucideseo_register_rest_routes' );

/**
 * Returns the plugin version, the active SEO plugins and the post types LucideSEO can publish to.
 *
 * @return WP_REST_Response
 */
function lucideseo_rest_status() {
	$active    = lucideseo_active_seo_plugins();
	$supported = lucideseo_supported_seo_plugins();
	$filled    = array_values( array_filter( $active, static function ( $slug ) use ( $supported ) {
		return isset( $supported[ $slug ] );
	} ) );

	// Shown on Settings → LucideSEO, so the site owner can see LucideSEO is connected.
	update_option( 'lucideseo_last_checked', time(), false );

	return new WP_REST_Response(
		array(
			'plugin'      => 'lucideseo',
			'version'     => LUCIDESEO_VERSION,
			'seoPlugins'  => array_values( $active ),
			// SEO plugins whose title and description fields LucideSEO fills in.
			'seoFields'   => $filled,
			// LucideSEO prints the title, description and structured data itself only when no SEO plugin is active.
			'printsHead'  => ! lucideseo_has_seo_plugin(),
			'postTypes'   => array_values( lucideseo_post_types() ),
			'metaKeys'    => array(
				'title'       => LUCIDESEO_META_TITLE,
				'description' => LUCIDESEO_META_DESCRIPTION,
				'jsonLd'      => LUCIDESEO_META_JSON_LD,
			),
		),
		200
	);
}
