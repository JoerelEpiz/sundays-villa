<?php
/**
 * Title: House specialties
 * Slug: tapas-restaurant/specialties
 * Categories: tapas-restaurant
 */

$tapas_restaurant_dishes = array(
	array( 'gambas-ajillo-terraza.webp', __( 'Gambas al ajillo', 'tapas-restaurant' ), __( 'Prawns sizzling in garlic, chilli and our own olive oil. Bring bread.', 'tapas-restaurant' ), 14 ),
	array( 'pulpo-terraza.webp', __( 'Pulpo a la gallega', 'tapas-restaurant' ), __( 'Tender octopus on potatoes with smoked paprika and sea salt.', 'tapas-restaurant' ), 19 ),
	array( 'jamon-terraza.webp', __( 'Jamón ibérico', 'tapas-restaurant' ), __( 'Acorn-fed Iberian ham, carved by hand to order.', 'tapas-restaurant' ), 24 ),
	array( 'croquetas-terraza.webp', __( 'Croquetas de jamón', 'tapas-restaurant' ), __( 'Six creamy ham croquettes, the grandmother\'s recipe.', 'tapas-restaurant' ), 10 ),
);
?>
<!-- wp:group {"metadata":{"name":"House specialties"},"anchor":"specialties","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"sand","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div id="specialties" class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:paragraph {"align":"center","className":"tr-kicker"} -->
<p class="has-text-align-center tr-kicker"><?php esc_html_e( 'From our kitchen', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'House specialties', 'tapas-restaurant' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<p class="has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--50)"><?php esc_html_e( 'The four dishes our regulars order before even looking at the menu.', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:columns {"align":"wide","className":"tr-dish-grid"} -->
<div class="wp-block-columns alignwide tr-dish-grid">
<?php foreach ( $tapas_restaurant_dishes as $tapas_restaurant_d ) : ?>
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"tr-card","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group tr-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tapas_restaurant_img( 'dishes/' . $tapas_restaurant_d[0] ); ?>" alt="<?php echo esc_attr( $tapas_restaurant_d[1] ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"tr-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group tr-card-body">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $tapas_restaurant_d[1] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html( $tapas_restaurant_d[2] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"tr-price"} -->
<p class="tr-price"><?php echo esc_html( tapas_restaurant_price( $tapas_restaurant_d[3] ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
