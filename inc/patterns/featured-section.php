<?php

/**
 * Featured Section.
 */
return array(
	'title'      => __( 'featured-section', 'bloggify' ),
	'categories' => array( 'bloggify-basic' ),
	'content'    => '<!-- wp:group {"metadata":{"categories":["bloggify-basic"],"patternName":"bloggify/featured-section","name":"Featured Section"},"style":{"spacing":{"padding":{"bottom":"50px","right":"var:preset|spacing|40","left":"var:preset|spacing|40","top":"25px"},"margin":{"top":"0px"}}},"backgroundColor":"bloggify-dark-primary","layout":{"type":"constrained","contentSize":""}} -->
<div class="wp-block-group has-bloggify-dark-primary-background-color has-background" style="margin-top:0px;padding-top:25px;padding-right:var(--wp--preset--spacing--40);padding-bottom:50px;padding-left:var(--wp--preset--spacing--40)"><!-- wp:query {"queryId":19,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"style":{"spacing":{"blockGap":"0px"}}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"24px"}},"backgroundColor":"white","layout":{"type":"default","columnCount":4,"minimumColumnWidth":null}} -->
<!-- wp:cover {"useFeaturedImage":true,"isUserOverlayColor":true,"minHeight":450,"customGradient":"linear-gradient(0deg,rgba(0,0,0,0.7) 0%,rgba(155,82,224,0) 100%)","contentPosition":"bottom left","style":{"border":{"radius":{"topLeft":"16px","topRight":"16px","bottomLeft":"16px","bottomRight":"16px"}},"spacing":{"padding":{"right":"0px","left":"0px","top":"0px","bottom":"0px"}}}} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left" style="border-top-left-radius:16px;border-top-right-radius:16px;border-bottom-left-radius:16px;border-bottom-right-radius:16px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;min-height:450px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient" style="background:linear-gradient(0deg,rgba(0,0,0,0.7) 0%,rgba(155,82,224,0) 100%)"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"is-style-fseboxshadowhover","style":{"spacing":{"padding":{"top":"24px","bottom":"24px","left":"24px","right":"24px"},"margin":{"top":"0","bottom":"0"},"blockGap":"16px"},"border":{"radius":"10px","width":"0px","style":"none"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-fseboxshadowhover" style="border-style:none;border-width:0px;border-radius:10px;margin-top:0;margin-bottom:0;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px"><!-- wp:group {"className":"bloggify-category","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"blockGap":"10px"}},"layout":{"type":"constrained","contentSize":"","justifyContent":"left"}} -->
<div class="wp-block-group bloggify-category" style="margin-top:0px;margin-bottom:0px"><!-- wp:post-terms {"term":"category","style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-dark-primary"}}},"spacing":{"margin":{"bottom":"0px"}},"typography":{"textDecoration":"none","textAlign":"left","fontSize":"14px","fontStyle":"normal","fontWeight":"600"}},"textColor":"bloggify-text","fontFamily":"Inter"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"padding":{"right":"0px","left":"0px","top":"0px","bottom":"0px"},"blockGap":{"top":"12px","left":"12px"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:post-title {"isLink":true,"className":"bloggify-posts-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|heading-color"},":hover":{"color":{"text":"var:preset|color|primary"}}}},"typography":{"fontSize":"3rem","letterSpacing":"-0.05em","fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0px","left":"0px","right":"0px"}}},"textColor":"bloggify-white-primary","fontFamily":"Geist"} /-->

<!-- wp:group {"metadata":{"name":"Meta"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-white-primary"}}},"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400","lineHeight":"1.6","letterSpacing":"-0.04em"},"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"margin":{"top":"0px","bottom":"0px"},"blockGap":{"top":"10px","left":"10px"}}},"textColor":"bloggify-white-primary","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group has-bloggify-white-primary-color has-text-color has-link-color" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;font-size:16px;font-style:normal;font-weight:400;letter-spacing:-0.04em;line-height:1.6"><!-- wp:post-author {"textAlign":"left","showBio":false,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-white-primary"},":hover":{"color":{"text":"var:preset|color|bloggify-white-primary"}}}},"spacing":{"margin":{"right":"0px","left":"0px"}},"typography":{"textDecoration":"none","fontSize":"16px","fontStyle":"normal","fontWeight":"500","letterSpacing":"-0.04em","lineHeight":"1.6"}},"textColor":"bloggify-text","fontFamily":"Inter"} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-white-primary"},":hover":{"color":{"text":"var:preset|color|bloggify-white-primary"}}}},"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"500","lineHeight":"1.6","letterSpacing":"-0.04em"}},"textColor":"bloggify-white-primary","fontFamily":"Inter"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->',
);