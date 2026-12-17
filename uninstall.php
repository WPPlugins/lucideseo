<?php
/**
 * Removes LucideSEO's own data when the plugin is deleted. Titles and descriptions already copied into an
 * SEO plugin stay there, and published pages stay published.
 *
 * @package LucideSEO
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'lucideseo_last_checked' );
delete_post_meta_by_key( '_lucideseo_seo_title' );
delete_post_meta_by_key( '_lucideseo_seo_description' );
delete_post_meta_by_key( '_lucideseo_json_ld' );
