<?php
/**
 * Title: Daily menu card
 * Slug: tapas-restaurant/daily-menu
 * Categories: tapas-restaurant
 * Description: The menu of the day, written by hand. Change the dishes every morning in a few seconds.
 */
?>
<!-- wp:group {"metadata":{"name":"Daily menu"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"cream","layout":{"type":"constrained","contentSize":"1100px"}} -->
<div class="wp-block-group alignfull has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:paragraph {"className":"tr-kicker"} -->
<p class="tr-kicker"><?php esc_html_e( 'Menú del día', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Today\'s menu, written this morning', 'tapas-restaurant' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Every weekday at lunchtime: a starter, a main course and a dessert, chosen by the kitchen with what the market and the boats brought in. Bread and a glass of house wine or water included.', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"olive","fontSize":"small"} -->
<p class="has-olive-color has-text-color has-small-font-size"><?php esc_html_e( 'Monday to Friday, 13:00 to 16:00. Tell us about any allergy and we will adapt the dish.', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:group {"className":"tr-daily","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"0.3rem"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group tr-daily" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php esc_html_e( 'Menú del día', 'tapas-restaurant' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:heading {"textAlign":"center","level":4} -->
<h4 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'To start', 'tapas-restaurant' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","className":"tr-hand"} -->
<p class="has-text-align-center tr-hand"><?php esc_html_e( 'Salmorejo with egg and ham', 'tapas-restaurant' ); ?><br><?php esc_html_e( 'or warm octopus salad', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","level":4} -->
<h4 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Main course', 'tapas-restaurant' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","className":"tr-hand"} -->
<p class="has-text-align-center tr-hand"><?php esc_html_e( 'Grilled sea bream of the day', 'tapas-restaurant' ); ?><br><?php esc_html_e( 'or slow-cooked pork cheeks', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","level":4} -->
<h4 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Dessert', 'tapas-restaurant' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","className":"tr-hand"} -->
<p class="has-text-align-center tr-hand"><?php esc_html_e( 'Crema catalana or fresh fruit', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"align":"center","className":"tr-price","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}},"typography":{"fontSize":"2.2rem"}}} -->
<p class="has-text-align-center tr-price" style="margin-top:var(--wp--preset--spacing--40);font-size:2.2rem"><?php echo esc_html( tapas_restaurant_price( 19.5 ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
