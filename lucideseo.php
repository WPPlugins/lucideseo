<?php
/**
 * Plugin Name:       LucideSEO
 * Description:       Saves the SEO title, description and structured data of every page LucideSEO publishes to your site.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            LucideSEO
 * Author URI:        https://lucideseo.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lucideseo
 *
 * @package LucideSEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LUCIDESEO_VERSION', '1.0.0' );
define( 'LUCIDESEO_APP_URL', 'https://app.lucideseo.com' );

require_once __DIR__ . '/includes/seo-plugins.php';
require_once __DIR__ . '/includes/meta.php';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/rest.php';

if ( is_admin() ) {
	require_once __DIR__ . '/includes/admin.php';
}
