<?php
/**
 * Title: Coming Soon
 * Slug: hexakarbon/coming-soon
 * Inserter: yes
 * Categories: featured
 */
?>

<!-- wp:group {"align":"full","className":"hexakarbon-hero"} -->
<div class="wp-block-group alignfull hexakarbon-hero"><!-- wp:columns {"verticalAlignment":"center","align":"full","className":"hexakarbon-hero-columns"} -->
<div class="wp-block-columns alignfull are-vertically-aligned-center hexakarbon-hero-columns"><!-- wp:column {"verticalAlignment":"center","width":"50%","className":"hexakarbon-hero-media-col"} -->
<div class="wp-block-column is-vertically-aligned-center hexakarbon-hero-media-col" style="flex-basis:50%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hexakarbon-hero-image"} -->
<figure class="wp-block-image size-full hexakarbon-hero-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hexakarbon-carbon.png' ) ); ?>" alt="<?php echo esc_attr__( 'HexaKarbon carbon black', 'hexakarbon' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"50%","className":"hexakarbon-hero-content-col"} -->
<div class="wp-block-column is-vertically-aligned-center hexakarbon-hero-content-col" style="flex-basis:50%"><!-- wp:group {"className":"hexakarbon-hero-content-inner","layout":{"type":"constrained"}} -->
<div class="wp-block-group hexakarbon-hero-content-inner"><!-- wp:heading {"textAlign":"center","level":1,"className":"hexakarbon-brand"} -->
<h1 class="wp-block-heading has-text-align-center hexakarbon-brand">HexaKarbon</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"hexakarbon-tagline"} -->
<p class="has-text-align-center hexakarbon-tagline"><?php echo esc_html__( 'Building the next sustainable future', 'hexakarbon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:spacer {"height":"80px"} -->
<div style="height:80px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:html -->
<?php echo hexakarbon_email_signup_shortcode(); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->