<?php
/**
 * Title: Welcome with emblem
 * Slug: tapas-restaurant/welcome
 * Categories: tapas-restaurant, about
 */
?>
<!-- wp:group {"metadata":{"name":"Welcome"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"cream","layout":{"type":"constrained","contentSize":"1100px"}} -->
<div class="wp-block-group alignfull has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"center"} -->
<figure class="wp-block-image aligncenter size-full"><img src="<?php echo tapas_restaurant_img( 'emblem.webp' ); ?>" alt="<?php esc_attr_e( 'Tapas Restaurant emblem: olives, a glass of wine and the village by the sea', 'tapas-restaurant' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:paragraph {"className":"tr-kicker"} -->
<p class="tr-kicker"><?php esc_html_e( 'Our story', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Three generations at the same table', 'tapas-restaurant' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'It all started with a grandmother, a clay pot and a handful of fishermen who came in every evening. Today the village has grown, but the kitchen still works the same way: fish bought on the harbour at dawn, olive oil from our own trees and slow recipes with no shortcuts.', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'We are not a luxury restaurant. We are something better: a place where you are treated like family and eat like a king.', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.8rem"}},"textColor":"olive","fontFamily":"hand"} -->
<p class="has-olive-color has-text-color has-hand-font-family" style="font-size:1.8rem"><?php esc_html_e( 'Carmen, Antonio and the whole family', 'tapas-restaurant' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
