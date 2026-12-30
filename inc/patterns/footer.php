<?php

/**
 * Footer.
 */
return array(
	'title'      => __( 'Footer', 'blogfy' ),
	'categories' => array( 'blogfy-basic' ),
	'content'    => '<!-- wp:group {"metadata":{"categories":["blogfy-basic"],"patternName":"blogfy/footer","name":"Footer"},"style":{"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40","bottom":"40px"}}},"layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group" style="padding-right:var(--wp--preset--spacing--40);padding-bottom:40px;padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group has-blogfy-text-color has-text-color has-link-color"><!-- wp:group {"style":{"spacing":{"padding":{"top":"32px","bottom":"32px","left":"32px","right":"32px"}},"border":{"radius":{"topLeft":"16px","topRight":"16px","bottomLeft":"16px","bottomRight":"16px"}}},"backgroundColor":"blogfy-background","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-blogfy-background-background-color has-background" style="border-top-left-radius:16px;border-top-right-radius:16px;border-bottom-left-radius:16px;border-bottom-right-radius:16px;padding-top:32px;padding-right:32px;padding-bottom:32px;padding-left:32px"><!-- wp:group {"className":"blogfy-footer","style":{"spacing":{"padding":{"top":"0px","bottom":"0rem","right":"0rem","left":"0rem"}},"border":{"bottom":{"width":"0px","style":"none"},"top":[],"right":[],"left":[]},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"backgroundColor":"background-alt","textColor":"blogfy-text","layout":{"type":"constrained","contentSize":""}} -->
<div class="wp-block-group blogfy-footer has-blogfy-text-color has-background-alt-background-color has-text-color has-background has-link-color" style="border-bottom-style:none;border-bottom-width:0px;padding-top:0px;padding-right:0rem;padding-bottom:0rem;padding-left:0rem"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"40px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":""} -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":{"top":"20px"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"0px"}},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text","layout":{"type":"flex","flexWrap":"nowrap","orientation":"vertical"}} -->
<div class="wp-block-group has-blogfy-text-color has-text-color has-link-color" style="margin-bottom:0px"><!-- wp:site-logo {"shouldSyncIcon":false} /-->

<!-- wp:site-title {"style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"},":hover":{"color":{"text":"var:preset|color|blogfy-primary"}}}},"typography":{"fontSize":"30px","lineHeight":"1.6","letterSpacing":"-0.05em","fontStyle":"normal","fontWeight":"600"}},"textColor":"blogfy-text","fontFamily":"Geist"} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"has-inter-font-family","style":{"typography":{"lineHeight":"1.6","textAlign":"left","fontStyle":"normal","fontWeight":"400","letterSpacing":"-0.04em"},"spacing":{"margin":{"top":"0rem","bottom":"0rem"}},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text","fontSize":"tiny"} -->
<p class="has-text-align-left has-inter-font-family has-blogfy-text-color has-text-color has-link-color has-tiny-font-size" style="margin-top:0rem;margin-bottom:0rem;font-style:normal;font-weight:400;letter-spacing:-0.04em;line-height:1.6">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"blogfy-text","iconColorValue":"#000000","size":"has-normal-icon-size","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"top":"12px","left":"12px"},"margin":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only" style="margin-top:0px;margin-right:0px;margin-bottom:0px;margin-left:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"instagram"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"blogfy-footer-list"} -->
<div class="wp-block-column blogfy-footer-list"><!-- wp:group {"style":{"border":{"bottom":{"width":"0px","style":"none"},"top":[],"right":[],"left":[]},"spacing":{"margin":{"bottom":"20px"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="border-bottom-style:none;border-bottom-width:0px;margin-bottom:20px"><!-- wp:heading {"level":3,"style":{"typography":{"textTransform":"capitalize","fontSize":"20px","textAlign":"center","fontStyle":"normal","fontWeight":"600","lineHeight":"1.65","letterSpacing":"-0.05em"},"spacing":{"margin":{"bottom":"0px"}},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text","fontFamily":"Geist"} -->
<h3 class="wp-block-heading has-text-align-center has-blogfy-text-color has-text-color has-link-color has-geist-font-family" style="margin-bottom:0px;font-size:20px;font-style:normal;font-weight:600;letter-spacing:-0.05em;line-height:1.65;text-transform:capitalize">Categories</h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:terms-query {"termQuery":{"perPage":5,"taxonomy":"category","order":"asc","orderBy":"name","include":[],"hideEmpty":false,"showNested":false,"inherit":false},"layout":{"type":"default"},"style":{"spacing":{"margin":{"right":"0px","left":"0px","top":"0px","bottom":"0px"},"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}}}} -->
<div style="margin-top:0px;margin-right:0px;margin-bottom:0px;margin-left:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px" class="wp-block-terms-query"><!-- wp:term-template {"style":{"spacing":{"blockGap":"8px","padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"margin":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}},"typography":{"fontStyle":"normal","fontWeight":"400","lineHeight":"1.65","letterSpacing":"-0.04em"}},"textColor":"blogfy-text","fontSize":"tiny","fontFamily":"Inter"} -->
<!-- wp:term-name {"isLink":true,"className":"text-decoration-none","style":{"spacing":{"margin":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}}}} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"blogfy-footer-list"} -->
<div class="wp-block-column blogfy-footer-list"><!-- wp:group {"style":{"border":{"bottom":{"width":"0px","style":"none"}},"spacing":{"margin":{"bottom":"20px"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="border-bottom-style:none;border-bottom-width:0px;margin-bottom:20px"><!-- wp:heading {"level":3,"style":{"typography":{"textTransform":"capitalize","fontSize":"20px","textAlign":"center","fontStyle":"normal","fontWeight":"600","lineHeight":"1.65","letterSpacing":"-0.05em"},"spacing":{"margin":{"bottom":"0px"}},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text","fontFamily":"Geist"} -->
<h3 class="wp-block-heading has-text-align-center has-blogfy-text-color has-text-color has-link-color has-geist-font-family" style="margin-bottom:0px;font-size:20px;font-style:normal;font-weight:600;letter-spacing:-0.05em;line-height:1.65;text-transform:capitalize">Latest Posts</h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":33,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"15px"},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text"} -->
<!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"16px"},"padding":{"bottom":"0rem"},"margin":{"top":"0","bottom":"0"}},"border":{"bottom":{"width":"0px","style":"none"}},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text"} -->
<div class="wp-block-columns is-not-stacked-on-mobile has-blogfy-text-color has-text-color has-link-color" style="border-bottom-style:none;border-bottom-width:0px;margin-top:0;margin-bottom:0;padding-bottom:0rem"><!-- wp:column {"verticalAlignment":"center","width":"70px"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:70px"><!-- wp:post-featured-image {"isLink":true,"width":"70px","height":"70px","style":{"border":{"radius":"5px"}}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"65%","style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}},"spacing":{"blockGap":"8px"}},"textColor":"blogfy-text","layout":{"type":"default"}} -->
<div class="wp-block-column is-vertically-aligned-center has-blogfy-text-color has-text-color has-link-color" style="flex-basis:65%"><!-- wp:post-title {"isLink":true,"className":"blogfy-posts-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|heading-color"},":hover":{"color":{"text":"var:preset|color|primary"}}}},"typography":{"fontSize":"16px","letterSpacing":"-0.05em","lineHeight":"1.35","fontStyle":"normal","fontWeight":"500"}},"textColor":"blogfy-text","fontFamily":"Geist"} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"},":hover":{"color":{"text":"var:preset|color|blogfy-text"}}}},"typography":{"fontSize":"13px","fontStyle":"normal","fontWeight":"500","lineHeight":"1.6","letterSpacing":"-0.04em"}},"textColor":"blogfy-text","fontFamily":"Inter"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"var:preset|spacing|50","left":"var:preset|spacing|50","top":"30px","bottom":"0px"}},"border":{"top":{"color":"#ffffff1a","width":"1px"},"right":[],"bottom":[],"left":[]}},"backgroundColor":"background-alt","layout":{"type":"constrained","contentSize":""}} -->
<div class="wp-block-group has-background-alt-background-color has-background" style="border-top-color:#ffffff1a;border-top-width:1px;margin-top:0;margin-bottom:0;padding-top:30px;padding-right:var(--wp--preset--spacing--50);padding-bottom:0px;padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0px"}},"border":{"top":{"width":"0px","style":"none"},"right":[],"bottom":[],"left":[]}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
<div class="wp-block-group" style="border-top-style:none;border-top-width:0px;padding-top:0px"><!-- wp:paragraph {"className":"has-primary-font-family","style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"},":hover":{"color":{"text":"var:preset|color|blogfy-text"}}}},"typography":{"textAlign":"center","fontStyle":"normal","fontWeight":"400","lineHeight":"1.65","letterSpacing":"-0.04em"}},"textColor":"blogfy-text","fontSize":"tiny","fontFamily":"Inter"} -->
<p class="has-text-align-center has-primary-font-family has-blogfy-text-color has-text-color has-link-color has-inter-font-family has-tiny-font-size" style="font-style:normal;font-weight:400;letter-spacing:-0.04em;line-height:1.65">Copyright 2026 — Blogfy. All rights reserved.  <a href="#">Blogfy</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->',
);