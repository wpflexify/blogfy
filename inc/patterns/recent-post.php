<?php

/**
 * Top Stories Section.
 */
return array(
	'title'      => __( 'Recent Post', 'blogfy' ),
	'categories' => array( 'blogfy-basic' ),
	'content'    => '<!-- wp:group {"metadata":{"categories":["blogfy-basic"],"patternName":"blogfy/recent-post","name":"Recent Post"},"className":"blogfy-recent-post","style":{"spacing":{"padding":{"bottom":"80px","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"blogfy-dark-primary","layout":{"type":"constrained","contentSize":"1180px"}} -->
<div class="wp-block-group blogfy-recent-post has-blogfy-dark-primary-background-color has-background" style="padding-right:var(--wp--preset--spacing--40);padding-bottom:80px;padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"className":"blogfy-section-heading","style":{"spacing":{"margin":{"bottom":"0px"}},"border":{"bottom":{"width":"0px","style":"none"},"top":[],"right":[],"left":[]}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
<div class="wp-block-group blogfy-section-heading" style="border-bottom-style:none;border-bottom-width:0px;margin-bottom:0px"><!-- wp:heading {"level":5,"style":{"typography":{"textTransform":"capitalize","fontSize":"28px","textAlign":"center","fontStyle":"normal","fontWeight":"500","letterSpacing":"-0.05em"},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}},"layout":{"selfStretch":"fit","flexSize":null},"spacing":{"padding":{"bottom":"0px"}}},"textColor":"blogfy-text","fontFamily":"Geist"} -->
<h5 class="wp-block-heading has-text-align-center has-blogfy-text-color has-text-color has-link-color has-geist-font-family" style="padding-bottom:0px;font-size:28px;font-style:normal;font-weight:500;letter-spacing:-0.05em;text-transform:capitalize">Recent Post</h5>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":36,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"15px"},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text","layout":{"type":"grid","columnCount":4}} -->
<!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"16px"},"padding":{"bottom":"0rem"},"margin":{"top":"0","bottom":"0"}},"border":{"bottom":{"width":"0px","style":"none"}},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text"} -->
<div class="wp-block-columns is-not-stacked-on-mobile has-blogfy-text-color has-text-color has-link-color" style="border-bottom-style:none;border-bottom-width:0px;margin-top:0;margin-bottom:0;padding-bottom:0rem"><!-- wp:column {"verticalAlignment":"center","width":"70px"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:70px"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/4","width":"80px","style":{"border":{"radius":"5px"}}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"65%","style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}},"spacing":{"blockGap":"8px"}},"textColor":"blogfy-text","layout":{"type":"default"}} -->
<div class="wp-block-column is-vertically-aligned-center has-blogfy-text-color has-text-color has-link-color" style="flex-basis:65%"><!-- wp:post-title {"isLink":true,"className":"blogfy-posts-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|heading-color"},":hover":{"color":{"text":"var:preset|color|primary"}}}},"typography":{"fontSize":"16px","letterSpacing":"-0.05em","lineHeight":"1.35","fontStyle":"normal","fontWeight":"500"}},"textColor":"blogfy-text","fontFamily":"Geist"} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"},":hover":{"color":{"text":"var:preset|color|blogfy-text"}}}},"typography":{"fontSize":"13px","fontStyle":"normal","fontWeight":"500","lineHeight":"1.6","letterSpacing":"-0.04em"}},"textColor":"blogfy-text","fontFamily":"Inter"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->',
);
