<?php
/**
 * Hero.
 */
return array(
	'title'      => __( 'Hero Section', 'bloggify' ),
	'categories' => array( 'bloggify-basic' ),
	'content'    => '<!-- wp:group {"metadata":{"categories":["bloggify-basic"],"patternName":"bloggify/hero","name":"Hero Section"},"style":{"spacing":{"padding":{"top":"20px","bottom":"50px","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"bloggify-dark-primary","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-bloggify-dark-primary-background-color has-background" style="padding-top:20px;padding-right:var(--wp--preset--spacing--40);padding-bottom:50px;padding-left:var(--wp--preset--spacing--40)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"24px","left":"24px"},"padding":{"left":"16px","right":"16px","top":"16px","bottom":"16px"},"margin":{"top":"0px","bottom":"0px"}},"border":{"radius":{"topLeft":"24px","topRight":"24px","bottomLeft":"24px","bottomRight":"24px"}},"color":{"background":"#f5f5f5"}}} -->
<div class="wp-block-columns has-background" style="border-top-left-radius:24px;border-top-right-radius:24px;border-bottom-left-radius:24px;border-bottom-right-radius:24px;background-color:#f5f5f5;margin-top:0px;margin-bottom:0px;padding-top:16px;padding-right:16px;padding-bottom:16px;padding-left:16px"><!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:group {"metadata":{"categories":["bloggify-basic"],"patternName":"bloggify/list-layout","name":"List Layout"},"style":{"border":{"top":{"width":"0px","style":"none"},"right":[],"bottom":[],"left":[]}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="border-top-style:none;border-top-width:0px"><!-- wp:query {"queryId":5,"query":{"perPage":1,"offset":0,"postType":"post","order":"desc","orderBy":"date","sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"12px"}}} -->
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"30px"},"margin":{"top":"0","bottom":"0"},"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}},"border":{"bottom":{"width":"0px","style":"none"},"radius":"0px","top":[],"right":[],"left":[]}}} -->
<div class="wp-block-columns are-vertically-aligned-center" style="border-radius:0px;border-bottom-style:none;border-bottom-width:0px;margin-top:0;margin-bottom:0;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:column {"verticalAlignment":"center","width":"100%","style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;flex-basis:100%"><!-- wp:post-featured-image {"isLink":true,"style":{"border":{"radius":{"topLeft":"16px","topRight":"16px","bottomLeft":"16px","bottomRight":"16px"}}}} /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"14px","right":"14px"},"margin":{"top":"24px","bottom":"0px"},"blockGap":"16px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="margin-top:24px;margin-bottom:0px;padding-top:0px;padding-right:14px;padding-bottom:0px;padding-left:14px"><!-- wp:group {"className":"bloggify-category","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"blockGap":"10px"}},"layout":{"type":"constrained","contentSize":"","justifyContent":"left"}} -->
<div class="wp-block-group bloggify-category" style="margin-top:0px;margin-bottom:0px"><!-- wp:post-terms {"term":"category","style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-dark-primary"}}},"spacing":{"margin":{"bottom":"0px"}},"typography":{"textDecoration":"none","textAlign":"left","fontSize":"14px","fontStyle":"normal","fontWeight":"600"}},"textColor":"bloggify-text","fontFamily":"Inter"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"padding":{"right":"0px","left":"0px","top":"0px","bottom":"0px"},"blockGap":{"top":"16px","left":"16px"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:post-title {"isLink":true,"className":"bloggify-posts-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|heading-color"},":hover":{"color":{"text":"var:preset|color|primary"}}}},"typography":{"fontSize":"36px","letterSpacing":"-0.05em","fontStyle":"normal","fontWeight":"500"},"spacing":{"margin":{"top":"0px","left":"0px","right":"0px"}}},"textColor":"bloggify-text","fontFamily":"Geist"} /-->

<!-- wp:post-excerpt {"excerptLength":20,"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-secondary"}}},"typography":{"lineHeight":"1.6","fontStyle":"normal","fontWeight":"400","letterSpacing":"-0.04em"},"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"textColor":"bloggify-secondary","fontSize":"tiny","fontFamily":"Inter"} /-->

<!-- wp:group {"metadata":{"name":"Meta"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}},"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"400","lineHeight":"1.6","letterSpacing":"-0.04em"},"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"margin":{"top":"0px","bottom":"0px"},"blockGap":{"top":"10px","left":"10px"}}},"textColor":"bloggify-text","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group has-bloggify-text-color has-text-color has-link-color" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;font-size:14px;font-style:normal;font-weight:400;letter-spacing:-0.04em;line-height:1.6"><!-- wp:post-author {"textAlign":"left","avatarSize":24,"showBio":false,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"},":hover":{"color":{"text":"var:preset|color|bloggify-text"}}}},"spacing":{"margin":{"right":"0px","left":"0px"}},"typography":{"textDecoration":"none","fontSize":"14px","fontStyle":"normal","fontWeight":"500","letterSpacing":"-0.04em","lineHeight":"1.6"}},"textColor":"bloggify-text","fontFamily":"Inter"} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"},":hover":{"color":{"text":"var:preset|color|bloggify-text"}}}},"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"500","lineHeight":"1.6","letterSpacing":"-0.04em"}},"textColor":"bloggify-text","fontFamily":"Inter"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:group {"metadata":{"categories":["bloggify-basic"],"patternName":"bloggify/list-layout","name":"List Layout"},"style":{"border":{"top":{"width":"0px","style":"none"},"right":[],"bottom":[],"left":[]}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="border-top-style:none;border-top-width:0px"><!-- wp:query {"queryId":33,"query":{"perPage":4,"pages":"","offset":"1","postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"bloggify-list-post"} -->
<div class="wp-block-query bloggify-list-post"><!-- wp:post-template {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default","columnCount":3}} -->
<!-- wp:group {"className":"bloggify-post-item is-style-default","style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}},"border":{"radius":"10px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group bloggify-post-item is-style-default" style="border-radius:10px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"24px","left":"24px"},"margin":{"top":"0","bottom":"0"},"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}},"border":{"bottom":{"width":"0px","style":"none"},"radius":"0px","top":[],"right":[],"left":[]}}} -->
<div class="wp-block-columns are-vertically-aligned-center" style="border-radius:0px;border-bottom-style:none;border-bottom-width:0px;margin-top:0;margin-bottom:0;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","sizeSlug":"full","style":{"border":{"radius":{"topLeft":"16px","topRight":"16px","bottomLeft":"16px","bottomRight":"16px"}}}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"margin":{"top":"0px","bottom":"0px"},"blockGap":{"top":"12px","left":"12px"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:group {"className":"bloggify-category","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"blockGap":"10px"}},"layout":{"type":"constrained","contentSize":"","justifyContent":"left"}} -->
<div class="wp-block-group bloggify-category" style="margin-top:0px;margin-bottom:0px"><!-- wp:post-terms {"term":"category","style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-dark-primary"}}},"spacing":{"margin":{"bottom":"0px"}},"typography":{"textDecoration":"none","textAlign":"left","fontSize":"14px","fontStyle":"normal","fontWeight":"600"}},"textColor":"bloggify-text","fontFamily":"Inter"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"padding":{"right":"0px","left":"0px","top":"0px","bottom":"0px"},"blockGap":{"top":"12px","left":"12px"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:post-title {"isLink":true,"className":"bloggify-posts-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|heading-color"},":hover":{"color":{"text":"var:preset|color|primary"}}}},"typography":{"fontSize":"20px","letterSpacing":"-0.05em","fontStyle":"normal","fontWeight":"500"},"spacing":{"margin":{"top":"0px","left":"0px","right":"0px"}}},"textColor":"bloggify-text","fontFamily":"Geist"} /-->

<!-- wp:group {"metadata":{"name":"Meta"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}},"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"400","lineHeight":"1.6","letterSpacing":"-0.04em"},"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"margin":{"top":"0px","bottom":"0px"},"blockGap":{"top":"10px","left":"10px"}}},"textColor":"bloggify-text","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group has-bloggify-text-color has-text-color has-link-color" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;font-size:14px;font-style:normal;font-weight:400;letter-spacing:-0.04em;line-height:1.6"><!-- wp:post-author {"textAlign":"left","avatarSize":24,"showBio":false,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"},":hover":{"color":{"text":"var:preset|color|bloggify-text"}}}},"spacing":{"margin":{"right":"0px","left":"0px"}},"typography":{"textDecoration":"none","fontSize":"14px","fontStyle":"normal","fontWeight":"500","letterSpacing":"-0.04em","lineHeight":"1.6"}},"textColor":"bloggify-text","fontFamily":"Inter"} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"},":hover":{"color":{"text":"var:preset|color|bloggify-text"}}}},"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"500","lineHeight":"1.6","letterSpacing":"-0.04em"}},"textColor":"bloggify-text","fontFamily":"Inter"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->',
);