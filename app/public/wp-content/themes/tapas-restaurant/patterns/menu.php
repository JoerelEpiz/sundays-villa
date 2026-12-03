<?php
/**
 * Title: Menu with prices
 * Slug: tapas-restaurant/menu
 * Categories: tapas-restaurant
 * Description: A printed-style menu in two columns. Each dish is one line: name, dotted leader and price. Duplicate a line to add a dish.
 */

$tapas_restaurant_menu = array(
	array(
		__( 'From the sea', 'tapas-restaurant' ),
		array(
			array( __( 'Gambas al ajillo', 'tapas-restaurant' ), __( 'Prawns in garlic and chilli oil', 'tapas-restaurant' ), 14 ),
			array( __( 'Pulpo a la gallega', 'tapas-restaurant' ), __( 'Octopus, potato, paprika', 'tapas-restaurant' ), 19 ),
			array( __( 'Boquerones en vinagre', 'tapas-restaurant' ), __( 'White anchovies, garlic, parsley', 'tapas-restaurant' ), 9.5 ),
			array( __( 'Paella de marisco', 'tapas-restaurant' ), __( 'Seafood rice, per person, minimum two', 'tapas-restaurant' ), 22 ),
		),
	),
	array(
		__( 'From the land', 'tapas-restaurant' ),
		array(
			array( __( 'Jamón ibérico de bellota', 'tapas-restaurant' ), __( 'Hand-carved acorn-fed ham', 'tapas-restaurant' ), 24 ),
			array( __( 'Cecina de León con queso zamorano', 'tapas-restaurant' ), __( 'Cured beef and sheep cheese from the north', 'tapas-restaurant' ), 18 ),
			array( __( 'Croquetas de jamón', 'tapas-restaurant' ), __( 'Six homemade croquettes', 'tapas-restaurant' ), 10 ),
			array( __( 'Tortilla española', 'tapas-restaurant' ), __( 'Potato omelette, slightly runny', 'tapas-restaurant' ), 9 ),
		),
	),
	array(
		__( 'From the garden', 'tapas-restaurant' ),
		array(
			array( __( 'Patatas bravas', 'tapas-restaurant' ), __( 'Spicy sauce and garlic aioli', 'tapas-restaurant' ), 7.5 ),
			array( __( 'Pimientos de Padrón', 'tapas-restaurant' ), __( 'Some are hot, some are not', 'tapas-restaurant' ), 8 ),
			array( __( 'Pan con tomate', 'tapas-restaurant' ), __( 'Toasted bread, tomato, olive oil', 'tapas-restaurant' ), 4.5 ),
		),
	),
	array(
		__( 'Desserts', 'tapas-restaurant' ),
		array(
			array( __( 'Crema catalana', 'tapas-restaurant' ), __( 'Burnt sugar custard', 'tapas-restaurant' ), 6.5 ),
			array( __( 'Tarta de queso', 'tapas-restaurant' ), __( 'Creamy baked cheesecake', 'tapas-restaurant' ), 7 ),
			array( __( 'Churros con chocolate', 'tapas-restaurant' ), __( 'For two, to share', 'tapas-restaurant' ), 6 ),
		),
	),
);
$tapas_restaurant_columns = array_chunk( $tapas_restaurant_menu, 2 );
?>
<!-- wp:group {"metadata":{"name":"Menu"},"anchor":"menu","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"paper","layout":{"type":"constrained","contentSize":"1100px"}} -->
<div id="menu" class="wp-block-group alignfull has-paper-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:paragraph {"align":"center","className":"tr-kicker"} -->
<p class="has-text-align-center tr-kicker"><?php esc_html_e( 'La carta', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--50)"><?php esc_html_e( 'Our menu', 'tapas-restaurant' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns">
<?php foreach ( $tapas_restaurant_columns as $tapas_restaurant_col ) : ?>
<!-- wp:column -->
<div class="wp-block-column">
<?php foreach ( $tapas_restaurant_col as $tapas_restaurant_sec ) : ?>
<!-- wp:group {"className":"tr-menu-section","style":{"spacing":{"blockGap":"0","margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group tr-menu-section" style="margin-bottom:var(--wp--preset--spacing--50)">
<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html( $tapas_restaurant_sec[0] ); ?></h3>
<!-- /wp:heading -->
<?php foreach ( $tapas_restaurant_sec[1] as $tapas_restaurant_item ) : ?>
<!-- wp:paragraph {"className":"tr-item"} -->
<p class="tr-item"><strong><?php echo esc_html( $tapas_restaurant_item[0] ); ?></strong><span class="tr-dots-line"></span><span class="tr-item-price"><?php echo esc_html( tapas_restaurant_price( $tapas_restaurant_item[2] ) ); ?></span></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"tr-item-desc"} -->
<p class="tr-item-desc"><?php echo esc_html( $tapas_restaurant_item[1] ); ?></p>
<!-- /wp:paragraph -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"align":"center","textColor":"olive","fontSize":"small"} -->
<p class="has-text-align-center has-olive-color has-text-color has-small-font-size"><?php esc_html_e( 'Prices include VAT. Ask our team for the allergen list of every dish.', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
