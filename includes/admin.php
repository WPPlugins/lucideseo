<?php
/**
 * Settings → LucideSEO: whether the site is connected and what LucideSEO does on it. Nothing to save.
 *
 * @package LucideSEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds Settings → LucideSEO.
 */
function lucideseo_admin_menu() {
	add_options_page(
		__( 'LucideSEO', 'lucideseo' ),
		__( 'LucideSEO', 'lucideseo' ),
		'manage_options',
		'lucideseo',
		'lucideseo_render_settings_page'
	);
}
add_action( 'admin_menu', 'lucideseo_admin_menu' );

/**
 * Adds a Settings link next to Deactivate on the Plugins screen.
 *
 * @param string[] $links Action links.
 * @return string[]
 */
function lucideseo_plugin_action_links( $links ) {
	$settings = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=lucideseo' ) ),
		esc_html__( 'Settings', 'lucideseo' )
	);
	array_unshift( $links, $settings );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( dirname( __DIR__ ) . '/lucideseo.php' ), 'lucideseo_plugin_action_links' );

/**
 * The LucideSEO page where this site gets connected, with the site address filled in.
 *
 * @return string
 */
function lucideseo_connect_url() {
	return add_query_arg(
		array( 'site' => rawurlencode( home_url( '/' ) ) ),
		LUCIDESEO_APP_URL . '/settings/publishing'
	);
}

/**
 * Renders Settings → LucideSEO.
 */
function lucideseo_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$last_checked = (int) get_option( 'lucideseo_last_checked', 0 );
	$supported    = lucideseo_supported_seo_plugins();
	$active       = lucideseo_active_seo_plugins();
	$filled       = array();
	$unfilled     = array();
	$names        = lucideseo_active_seo_plugin_names();
	foreach ( $active as $index => $slug ) {
		if ( isset( $supported[ $slug ] ) ) {
			$filled[] = $names[ $index ];
		} else {
			$unfilled[] = $names[ $index ];
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'LucideSEO', 'lucideseo' ); ?></h1>

		<h2><?php esc_html_e( 'Connection', 'lucideseo' ); ?></h2>
		<?php if ( $last_checked > 0 ) : ?>
			<p>
				<?php
				printf(
					/* translators: %s: date and time LucideSEO last checked this site. */
					esc_html__( 'Connected. LucideSEO last checked this site on %s.', 'lucideseo' ),
					esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $last_checked ) )
				);
				?>
			</p>
			<p>
				<a class="button" href="<?php echo esc_url( LUCIDESEO_APP_URL . '/settings/publishing' ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Open LucideSEO', 'lucideseo' ); ?>
				</a>
			</p>
		<?php else : ?>
			<p><?php esc_html_e( 'Not connected yet. Connect this site in LucideSEO, then approve LucideSEO when WordPress asks.', 'lucideseo' ); ?></p>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( lucideseo_connect_url() ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Connect in LucideSEO', 'lucideseo' ); ?>
				</a>
			</p>
		<?php endif; ?>

		<h2><?php esc_html_e( 'SEO title, description and structured data', 'lucideseo' ); ?></h2>
		<?php if ( $filled ) : ?>
			<p>
				<?php
				printf(
					/* translators: %s: SEO plugin name, for example Yoast SEO. */
					esc_html__( 'LucideSEO fills in the SEO title and description in %s for each page it publishes. That plugin adds them to your pages, along with its own structured data.', 'lucideseo' ),
					esc_html( implode( ', ', $filled ) )
				);
				?>
			</p>
		<?php elseif ( $unfilled ) : ?>
			<p>
				<?php
				printf(
					/* translators: %s: SEO plugin name, for example All in One SEO. */
					esc_html__( '%s is active. LucideSEO can\'t fill in its fields yet, so pages LucideSEO publishes use its default title and description.', 'lucideseo' ),
					esc_html( implode( ', ', $unfilled ) )
				);
				?>
			</p>
		<?php else : ?>
			<p><?php esc_html_e( 'No SEO plugin found. LucideSEO adds the SEO title, description and structured data to each page it publishes.', 'lucideseo' ); ?></p>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Your data', 'lucideseo' ); ?></h2>
		<p><?php esc_html_e( 'This plugin doesn\'t send data anywhere. LucideSEO publishes pages through the WordPress REST API, using the Application Password you approved.', 'lucideseo' ); ?></p>
	</div>
	<?php
}
