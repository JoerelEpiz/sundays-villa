<?php
/**
 * Theme page (Appearance > About Tapas Restaurant) and a one-time welcome notice.
 * The notice only appears on the Themes screen, can be dismissed for good, and is shown
 * only to users who can change the theme. Nothing in the theme is locked or limited.
 *
 * @package Tapas_Restaurant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether this is the PRO edition (built from this theme); the PRO edition shows none of this.
 *
 * @return bool
 */
function tapas_restaurant_is_pro() {
	return function_exists( 'tapas_restaurant_pro_styles' );
}

/**
 * Address of the PRO product page, in Spanish for Spanish-speaking users.
 *
 * @return string
 */
function tapas_restaurant_pro_url() {
	$es = 0 === strpos( get_user_locale(), 'es' );
	return $es ? 'https://okmultimedia.com/tienda/tapas-restaurant-pro' : 'https://okmultimedia.com/en/tienda/tapas-restaurant-pro';
}

/**
 * Adds the theme page under Appearance.
 */
function tapas_restaurant_about_menu() {
	if ( tapas_restaurant_is_pro() ) {
		return;
	}
	add_theme_page(
		__( 'About Tapas Restaurant', 'tapas-restaurant' ),
		__( 'About Tapas Restaurant', 'tapas-restaurant' ),
		'edit_theme_options',
		'tapas-restaurant',
		'tapas_restaurant_about_page'
	);
}
add_action( 'admin_menu', 'tapas_restaurant_about_menu' );

/**
 * The theme page.
 */
function tapas_restaurant_about_page() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Welcome to Tapas Restaurant', 'tapas-restaurant' ); ?></h1>
		<p><?php esc_html_e( 'Thank you for using Tapas Restaurant. Here is how to make it yours in a few minutes.', 'tapas-restaurant' ); ?></p>

		<div class="card">
			<h2><?php esc_html_e( 'Get started', 'tapas-restaurant' ); ?></h2>
			<ol>
				<li><?php esc_html_e( 'Open the Site Editor and click any text, photo or price to change it.', 'tapas-restaurant' ); ?></li>
				<li><?php esc_html_e( 'Add sections from the Patterns tab: look for the Tapas Restaurant category.', 'tapas-restaurant' ); ?></li>
				<li><?php esc_html_e( 'Change the colours and fonts in Styles.', 'tapas-restaurant' ); ?></li>
			</ol>
			<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>"><?php esc_html_e( 'Open the Site Editor', 'tapas-restaurant' ); ?></a></p>
		</div>

		<div class="card">
			<h2><?php esc_html_e( 'Tapas Restaurant PRO', 'tapas-restaurant' ); ?></h2>
			<p><?php esc_html_e( 'Need more for your restaurant? The PRO version is a separate, paid theme by OK Multimedia that adds:', 'tapas-restaurant' ); ?></p>
			<ul style="list-style:disc;padding-left:20px">
				<li><?php esc_html_e( 'Colour styles: Greece, Portugal, Italy and Spain.', 'tapas-restaurant' ); ?></li>
				<li><?php esc_html_e( 'A wine list, events and group menus.', 'tapas-restaurant' ); ?></li>
				<li><?php esc_html_e( 'A QR menu for your tables (1000 QR WP plugin included).', 'tapas-restaurant' ); ?></li>
				<li><?php esc_html_e( 'Table bookings through WhatsApp (Toc Toc Pro plugin included).', 'tapas-restaurant' ); ?></li>
			</ul>
			<p><?php esc_html_e( 'This free theme stays fully functional: nothing is locked or limited.', 'tapas-restaurant' ); ?></p>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( tapas_restaurant_pro_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'See Tapas Restaurant PRO', 'tapas-restaurant' ); ?></a>
				<a class="button" href="https://tapasrestaurant.okmultimedia.com/free-vs-pro/" target="_blank" rel="noopener"><?php esc_html_e( 'Compare free and PRO', 'tapas-restaurant' ); ?></a>
			</p>
		</div>
	</div>
	<?php
}

/**
 * One welcome notice, only on the Themes screen, until the user dismisses it.
 */
function tapas_restaurant_welcome_notice() {
	if ( tapas_restaurant_is_pro() || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'themes' !== $screen->id || get_user_meta( get_current_user_id(), 'tapas_restaurant_notice_dismissed', true ) ) {
		return;
	}
	$dismiss = wp_nonce_url( add_query_arg( 'tapas-restaurant-dismiss', '1', admin_url( 'themes.php' ) ), 'tapas-restaurant-dismiss' );
	?>
	<div class="notice notice-info">
		<p><strong><?php esc_html_e( 'Thank you for choosing Tapas Restaurant!', 'tapas-restaurant' ); ?></strong> <?php esc_html_e( 'Follow a few short steps to make it yours.', 'tapas-restaurant' ); ?></p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'themes.php?page=tapas-restaurant' ) ); ?>"><?php esc_html_e( 'Get started', 'tapas-restaurant' ); ?></a>
			<a class="button-link" href="<?php echo esc_url( $dismiss ); ?>"><?php esc_html_e( 'Dismiss', 'tapas-restaurant' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'tapas_restaurant_welcome_notice' );

/**
 * Remembers the dismissal for this user.
 */
function tapas_restaurant_dismiss_notice() {
	if ( empty( $_GET['tapas-restaurant-dismiss'] ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	check_admin_referer( 'tapas-restaurant-dismiss' );
	update_user_meta( get_current_user_id(), 'tapas_restaurant_notice_dismissed', 1 );
	wp_safe_redirect( admin_url( 'themes.php' ) );
	exit;
}
add_action( 'admin_init', 'tapas_restaurant_dismiss_notice' );
