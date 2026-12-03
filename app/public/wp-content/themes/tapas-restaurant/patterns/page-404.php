<?php
/**
 * Title: Page not found
 * Slug: tapas-restaurant/page-404
 * Inserter: no
 */
?>
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'This table is not set', 'tapas-restaurant' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php esc_html_e( 'The page you are looking for is not here. Go back to the home page and have a look at the menu.', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'tapas-restaurant' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
