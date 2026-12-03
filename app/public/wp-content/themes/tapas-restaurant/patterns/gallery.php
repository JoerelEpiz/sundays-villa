<?php
/**
 * Title: Dish gallery
 * Slug: tapas-restaurant/gallery
 * Categories: tapas-restaurant, gallery
 */

$tapas_restaurant_photos = array(
	array( 'cecina-queso-zamorano.webp', __( 'Cecina de León with Zamorano cheese', 'tapas-restaurant' ) ),
	array( 'paella-mesa.webp', __( 'Seafood paella to share', 'tapas-restaurant' ) ),
	array( 'pulpo-puerto.webp', __( 'Octopus by the harbour', 'tapas-restaurant' ) ),
	array( 'boquerones-puerto.webp', __( 'White anchovies in vinegar', 'tapas-restaurant' ) ),
	array( 'patatas-bravas-barra.webp', __( 'Patatas bravas at the bar', 'tapas-restaurant' ) ),
	array( 'tortilla-cocina.webp', __( 'Spanish potato omelette', 'tapas-restaurant' ) ),
	array( 'pimientos-padron.webp', __( 'Padrón peppers with sea salt', 'tapas-restaurant' ) ),
	array( 'crema-catalana.webp', __( 'Crema catalana', 'tapas-restaurant' ) ),
);
?>
<!-- wp:group {"metadata":{"name":"Gallery"},"anchor":"gallery","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"cream","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div id="gallery" class="wp-block-group alignfull has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:paragraph {"align":"center","className":"tr-kicker"} -->
<p class="has-text-align-center tr-kicker"><?php esc_html_e( 'A taste of Spain', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--50)"><?php esc_html_e( 'From our tables', 'tapas-restaurant' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:gallery {"columns":4,"linkTo":"none","sizeSlug":"full","align":"wide","className":"tr-gallery"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-4 is-cropped tr-gallery">
<?php foreach ( $tapas_restaurant_photos as $tapas_restaurant_p ) : ?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tapas_restaurant_img( 'dishes/' . $tapas_restaurant_p[0] ); ?>" alt="<?php echo esc_attr( $tapas_restaurant_p[1] ); ?>"/></figure>
<!-- /wp:image -->
<?php endforeach; ?>
</figure>
<!-- /wp:gallery -->
</div>
<!-- /wp:group -->
