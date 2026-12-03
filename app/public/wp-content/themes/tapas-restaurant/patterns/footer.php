<?php
/**
 * Title: Footer
 * Slug: tapas-restaurant/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 */
?>
<!-- wp:group {"className":"tr-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"}}},"backgroundColor":"sand","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group tr-footer has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--40)">
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"width":"200px","sizeSlug":"full","linkDestination":"none","className":"tr-logo"} -->
<figure class="wp-block-image size-full is-resized tr-logo"><img src="<?php echo tapas_restaurant_img( 'logo-horizontal.webp' ); ?>" alt="<?php esc_attr_e( 'Tapas Restaurant', 'tapas-restaurant' ); ?>" style="width:200px"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Spanish cooking by the sea since 1987. Family recipes, local fish and the best products from every corner of Spain.', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'Find us', 'tapas-restaurant' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Paseo del Puerto, 12', 'tapas-restaurant' ); ?><br><?php esc_html_e( 'Old fishing harbour', 'tapas-restaurant' ); ?><br><?php echo esc_html( tapas_restaurant_phone() ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'Opening hours', 'tapas-restaurant' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Tuesday to Sunday', 'tapas-restaurant' ); ?><br><?php esc_html_e( 'Lunch 13:00 to 16:30', 'tapas-restaurant' ); ?><br><?php esc_html_e( 'Dinner 20:00 to 23:30', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:separator {"className":"is-style-wide","style":{"color":{"background":"#2b241826"}}} -->
<hr class="wp-block-separator has-text-color has-alpha-channel-opacity has-background is-style-wide" style="background-color:#2b241826;color:#2b241826"/>
<!-- /wp:separator -->
<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><?php
	/* translators: %s: OK Multimedia link. */
	printf( esc_html__( 'Tapas Restaurant theme by %s', 'tapas-restaurant' ), '<a href="https://okmultimedia.com">OK Multimedia</a>' );
?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
