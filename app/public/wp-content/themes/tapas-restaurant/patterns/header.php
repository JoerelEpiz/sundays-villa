<?php
/**
 * Title: Header
 * Slug: tapas-restaurant/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 */
?>
<!-- wp:group {"className":"tr-header","style":{"spacing":{"padding":{"top":"0.6rem","bottom":"0.6rem"}}},"backgroundColor":"cream","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group tr-header has-cream-background-color has-background" style="padding-top:0.6rem;padding-bottom:0.6rem">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group">
<!-- wp:image {"width":"210px","sizeSlug":"full","linkDestination":"custom","className":"tr-logo"} -->
<figure class="wp-block-image size-full is-resized tr-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo tapas_restaurant_img( 'logo-horizontal.webp' ); ?>" alt="<?php esc_attr_e( 'Tapas Restaurant', 'tapas-restaurant' ); ?>" style="width:210px"/></a></figure>
<!-- /wp:image -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right"}} -->
<?php
foreach (
	array(
		'specialties' => __( 'Specialties', 'tapas-restaurant' ),
		'menu'        => __( 'Menu', 'tapas-restaurant' ),
		'gallery'     => __( 'Gallery', 'tapas-restaurant' ),
		'visit'       => __( 'Visit us', 'tapas-restaurant' ),
	) as $tapas_restaurant_anchor => $tapas_restaurant_label
) :
	$tapas_restaurant_link = array(
		'label' => $tapas_restaurant_label,
		'url'   => home_url( '/#' . $tapas_restaurant_anchor ),
		'kind'  => 'custom',
	);
	// serialize_block_attributes() wraps wp_json_encode() and escapes characters that would break the block comment.
	echo '<!-- wp:navigation-link ' . serialize_block_attributes( $tapas_restaurant_link ) . " /-->\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block attribute JSON, encoded by core.
endforeach;
?>
<!-- /wp:navigation -->
<!-- wp:buttons {"className":"tr-header-cta"} -->
<div class="wp-block-buttons tr-header-cta"><!-- wp:button {"style":{"typography":{"fontSize":"0.8rem"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( home_url( '/#visit' ) ); ?>" style="font-size:0.8rem"><?php esc_html_e( 'Book a table', 'tapas-restaurant' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
