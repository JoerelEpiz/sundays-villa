<?php
/**
 * Title: Photo slider
 * Slug: tapas-restaurant/hero-slider
 * Categories: tapas-restaurant, banner
 * Description: Full-width fading slider. Each cover block inside is one slide: change its photo and text in the editor, duplicate it to add more.
 */

$tapas_restaurant_slides = array(
	array( 'village-arcade.webp', __( 'Bienvenidos', 'tapas-restaurant' ), __( 'Spanish cooking by the sea', 'tapas-restaurant' ), __( 'A family table in the old fishing village, open every day for lunch and dinner.', 'tapas-restaurant' ) ),
	array( 'olive-terrace.webp', __( 'The olive tree terrace', 'tapas-restaurant' ), __( 'Lunch in the shade', 'tapas-restaurant' ), __( 'Our century-old olive tree keeps you cool while you share a few tapas.', 'tapas-restaurant' ) ),
	array( 'pier-terrace.webp', __( 'The pier', 'tapas-restaurant' ), __( 'Dinner over the water', 'tapas-restaurant' ), __( 'Fresh fish from the morning boats, served a few steps from the sea.', 'tapas-restaurant' ) ),
	array( 'stone-patio.webp', __( 'The stone patio', 'tapas-restaurant' ), __( 'Where the family eats', 'tapas-restaurant' ), __( 'Long wooden tables, olive oil from home and recipes that never left the kitchen.', 'tapas-restaurant' ) ),
	array( 'sunset-terrace.webp', __( 'Every evening', 'tapas-restaurant' ), __( 'The best sunset on the coast', 'tapas-restaurant' ), __( 'Book a table by the water and let the evening go slowly.', 'tapas-restaurant' ) ),
);
?>
<!-- wp:group {"metadata":{"name":"Slider"},"align":"full","className":"tr-slider","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tr-slider" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
<?php foreach ( $tapas_restaurant_slides as $tapas_restaurant_i => $tapas_restaurant_s ) : ?>
<!-- wp:cover {"url":"<?php echo tapas_restaurant_img( 'slider/' . $tapas_restaurant_s[0] ); ?>","dimRatio":30,"minHeight":88,"minHeightUnit":"vh","contentPosition":"bottom left","align":"full","className":"tr-slide","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left tr-slide" style="min-height:88vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo tapas_restaurant_img( 'slider/' . $tapas_restaurant_s[0] ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:paragraph {"className":"tr-kicker"} -->
<p class="tr-kicker"><?php echo esc_html( $tapas_restaurant_s[1] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":<?php echo 0 === $tapas_restaurant_i ? 1 : 2; ?>,"fontSize":"display"} -->
<h<?php echo 0 === $tapas_restaurant_i ? 1 : 2; ?> class="wp-block-heading has-display-font-size"><?php echo esc_html( $tapas_restaurant_s[2] ); ?></h<?php echo 0 === $tapas_restaurant_i ? 1 : 2; ?>>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php echo esc_html( $tapas_restaurant_s[3] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#visit' ) ); ?>"><?php esc_html_e( 'Book a table', 'tapas-restaurant' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline","style":{"color":{"text":"#ffffff"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-text-color wp-element-button" href="<?php echo esc_url( home_url( '/#menu' ) ); ?>" style="color:#ffffff"><?php esc_html_e( 'See the menu', 'tapas-restaurant' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
