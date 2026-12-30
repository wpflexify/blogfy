<?php

/**
 * List Layout With Sidebar.
 */
return array(
	'title'      => __( 'List Layout With Sidebar', 'blogfy' ),
	'categories' => array( 'blogfy-basic' ),
	'content'    => '<!-- wp:group {"metadata":{"categories":["blogfy-basic"],"patternName":"blogfy/post-grid-with-sidebar","name":"List Layout With Sidebar"},"style":{"spacing":{"padding":{"top":"14px","bottom":"60px","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"backgroundColor":"blogfy-dark-primary","textColor":"blogfy-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-blogfy-text-color has-blogfy-dark-primary-background-color has-text-color has-background has-link-color" style="padding-top:14px;padding-right:var(--wp--preset--spacing--40);padding-bottom:60px;padding-left:var(--wp--preset--spacing--40)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"30px","left":"30px"}},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text"} -->
<div class="wp-block-columns has-blogfy-text-color has-text-color has-link-color"><!-- wp:column {"width":"70%"} -->
<div class="wp-block-column" style="flex-basis:70%"><!-- wp:group {"metadata":{"categories":["blogfy-basic"],"patternName":"blogfy/list-layout","name":"List Layout"},"style":{"border":{"top":{"width":"0px","style":"none"},"right":[],"bottom":[],"left":[]}},"layout":{"type":"constrained","contentSize":"","wideSize":""}} -->
<div class="wp-block-group" style="border-top-style:none;border-top-width:0px"><!-- wp:query {"queryId":33,"query":{"perPage":10,"pages":"","offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"blogfy-list-post"} -->
<div class="wp-block-query blogfy-list-post"><!-- wp:post-template {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"grid","columnCount":2}} -->
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"30px"},"margin":{"top":"0","bottom":"0"},"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}},"border":{"bottom":{"width":"0px","style":"none"},"radius":"0px","top":[],"right":[],"left":[]}}} -->
<div class="wp-block-columns are-vertically-aligned-center" style="border-radius:0px;border-bottom-style:none;border-bottom-width:0px;margin-top:0;margin-bottom:0;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:column {"verticalAlignment":"center","width":"100%","style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;flex-basis:100%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","style":{"border":{"radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"}}}} /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"14px","right":"14px"},"margin":{"top":"24px","bottom":"0px"},"blockGap":"16px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="margin-top:24px;margin-bottom:0px;padding-top:0px;padding-right:14px;padding-bottom:0px;padding-left:14px"><!-- wp:group {"className":"blogfy-category","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"blockGap":"10px"}},"layout":{"type":"constrained","contentSize":"","justifyContent":"left"}} -->
<div class="wp-block-group blogfy-category" style="margin-top:0px;margin-bottom:0px"><!-- wp:post-terms {"term":"category","style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-dark-primary"}}},"spacing":{"margin":{"bottom":"0px"}},"typography":{"textDecoration":"none","textAlign":"left","fontSize":"14px","fontStyle":"normal","fontWeight":"600"}},"textColor":"blogfy-text","fontFamily":"Inter"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"padding":{"right":"0px","left":"0px","top":"0px","bottom":"0px"},"blockGap":{"top":"16px","left":"16px"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:post-title {"isLink":true,"className":"blogfy-posts-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|heading-color"},":hover":{"color":{"text":"var:preset|color|primary"}}}},"typography":{"fontSize":"24px","letterSpacing":"-0.05em","fontStyle":"normal","fontWeight":"500"},"spacing":{"margin":{"top":"0px","left":"0px","right":"0px"}}},"textColor":"blogfy-text","fontFamily":"Geist"} /-->

<!-- wp:post-excerpt {"excerptLength":20,"style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-secondary"}}},"typography":{"lineHeight":"1.6","fontStyle":"normal","fontWeight":"400","letterSpacing":"-0.04em"},"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"textColor":"blogfy-secondary","fontSize":"tiny","fontFamily":"Inter"} /-->

<!-- wp:group {"metadata":{"name":"Meta"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}},"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"400","lineHeight":"1.6","letterSpacing":"-0.04em"},"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"margin":{"top":"0px","bottom":"0px"},"blockGap":{"top":"10px","left":"10px"}}},"textColor":"blogfy-text","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group has-blogfy-text-color has-text-color has-link-color" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;font-size:14px;font-style:normal;font-weight:400;letter-spacing:-0.04em;line-height:1.6"><!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"},":hover":{"color":{"text":"var:preset|color|blogfy-text"}}}},"spacing":{"margin":{"top":"0px","bottom":"0px"},"blockGap":{"top":"0px","left":"10px"}},"typography":{"textDecoration":"none","fontSize":"14px","fontStyle":"normal","fontWeight":"500","letterSpacing":"-0.04em","lineHeight":"1.6"}},"textColor":"blogfy-text","fontFamily":"Inter","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group has-blogfy-text-color has-text-color has-link-color has-inter-font-family" style="margin-top:0px;margin-bottom:0px;font-size:14px;font-style:normal;font-weight:500;letter-spacing:-0.04em;line-height:1.6;text-decoration:none"><!-- wp:avatar {"size":24,"isLink":true,"style":{"border":{"radius":{"topLeft":"50px","topRight":"50px","bottomLeft":"50px","bottomRight":"50px"}}}} /-->

<!-- wp:group {"style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:post-author-name {"isLink":true,"className":"text-decoration-none","style":{"typography":{"fontSize":"14px","textAlign":"left","fontStyle":"normal","fontWeight":"500","lineHeight":"1.65","letterSpacing":"-0.04em","textDecoration":"none","textTransform":"capitalize"},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text","fontFamily":"Inter"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"},":hover":{"color":{"text":"var:preset|color|blogfy-text"}}}},"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"500","lineHeight":"1.6","letterSpacing":"-0.04em"}},"textColor":"blogfy-text","fontFamily":"Inter"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"chevron","fontFamily":"Inter","layout":{"type":"flex","justifyContent":"center","orientation":"horizontal"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"30%"} -->
<div class="wp-block-column" style="flex-basis:30%"><!-- wp:pattern {"slug":"blogfy/sidebar"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->',
);