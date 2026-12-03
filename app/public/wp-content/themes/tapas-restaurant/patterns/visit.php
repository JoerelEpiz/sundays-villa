<?php
/**
 * Title: Visit us and book
 * Slug: tapas-restaurant/visit
 * Categories: tapas-restaurant, call-to-action
 */
?>
<!-- wp:group {"metadata":{"name":"Visit us"},"anchor":"visit","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"sand","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div id="visit" class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"14px"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo tapas_restaurant_img( 'slider/olive-terrace.webp' ); ?>" alt="<?php esc_attr_e( 'Terrace with an olive tree facing the sea', 'tapas-restaurant' ); ?>" style="border-radius:14px"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:paragraph {"className":"tr-kicker"} -->
<p class="tr-kicker"><?php esc_html_e( 'Come and see us', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Book your table by the sea', 'tapas-restaurant' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Paseo del Puerto, 12, in the old fishing harbour. Terrace tables at sunset go fast in summer: call us a day before.', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"tr-hours","style":{"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group tr-hours" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--40)">
<!-- wp:paragraph -->
<p><span><?php esc_html_e( 'Monday', 'tapas-restaurant' ); ?></span><span><?php esc_html_e( 'Closed', 'tapas-restaurant' ); ?></span></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><span><?php esc_html_e( 'Tuesday to Friday', 'tapas-restaurant' ); ?></span><span><?php
	/* translators: Opening hours (lunch · dinner). Adapt the time format to your locale. */
	esc_html_e( '13:00 – 16:30 · 20:00 – 23:30', 'tapas-restaurant' );
?></span></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><span><?php esc_html_e( 'Saturday and Sunday', 'tapas-restaurant' ); ?></span><span><?php
	/* translators: Opening hours (lunch · dinner). Adapt the time format to your locale. */
	esc_html_e( '12:30 – 17:00 · 20:00 – 00:00', 'tapas-restaurant' );
?></span></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', tapas_restaurant_phone() ) ); ?>"><?php
	/* translators: %s: phone number. */
	printf( esc_html__( 'Call %s', 'tapas-restaurant' ), esc_html( tapas_restaurant_phone() ) );
?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
