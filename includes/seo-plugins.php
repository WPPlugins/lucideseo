<?php
/**
 * Finds the SEO plugins that are active on this site and where each one keeps a page's SEO title and description.
 *
 * @package LucideSEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SEO plugins whose title and description LucideSEO fills in, with their post meta keys.
 *
 * @return array<string, array{name: string, title: string, description: string}>
 */
function lucideseo_supported_seo_plugins() {
	return array(
		'yoast'     => array(
			'name'        => 'Yoast SEO',
			'title'       => '_yoast_wpseo_title',
			'description' => '_yoast_wpseo_metadesc',
		),
		'rank_math' => array(
			'name'        => 'Rank Math',
			'title'       => 'rank_math_title',
			'description' => 'rank_math_description',
		),
		'seopress'  => array(
			'name'        => 'SEOPress',
			'title'       => '_seopress_titles_title',
			'description' => '_seopress_titles_desc',
		),
	);
}

/**
 * The active SEO plugins, by slug. Includes ones LucideSEO doesn't fill in yet, so it never prints a second
 * title or description next to theirs.
 *
 * @return string[]
 */
function lucideseo_active_seo_plugins() {
	$active = array();
	if ( defined( 'WPSEO_VERSION' ) ) {
		$active[] = 'yoast';
	}
	if ( defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath' ) ) {
		$active[] = 'rank_math';
	}
	if ( defined( 'SEOPRESS_VERSION' ) ) {
		$active[] = 'seopress';
	}
	if ( defined( 'AIOSEO_VERSION' ) ) {
		$active[] = 'aioseo';
	}
	if ( defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
		$active[] = 'the_seo_framework';
	}
	if ( defined( 'SQ_VERSION' ) ) {
		$active[] = 'squirrly';
	}

	/**
	 * Filters the list of active SEO plugins LucideSEO detected.
	 *
	 * @param string[] $active SEO plugin slugs.
	 */
	return (array) apply_filters( 'lucideseo_active_seo_plugins', $active );
}

/**
 * Whether another plugin already prints the page title, description and structured data.
 *
 * @return bool
 */
function lucideseo_has_seo_plugin() {
	return count( lucideseo_active_seo_plugins() ) > 0;
}

/**
 * Display names for the active SEO plugins.
 *
 * @return string[]
 */
function lucideseo_active_seo_plugin_names() {
	$names = array(
		'yoast'             => 'Yoast SEO',
		'rank_math'         => 'Rank Math',
		'seopress'          => 'SEOPress',
		'aioseo'            => 'All in One SEO',
		'the_seo_framework' => 'The SEO Framework',
		'squirrly'          => 'Squirrly SEO',
	);
	$result = array();
	foreach ( lucideseo_active_seo_plugins() as $slug ) {
		$result[] = isset( $names[ $slug ] ) ? $names[ $slug ] : $slug;
	}
	return $result;
}
