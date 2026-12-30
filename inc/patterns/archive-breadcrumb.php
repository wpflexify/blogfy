<?php

/**
 * Archive Breadcrumb.
 */
return array(
	'title'      => __( 'Archive Breadcrumb', 'blogfy' ),
	'categories' => array( 'blogfy-basic' ),
	'content'    => '<!-- wp:group {"metadata":{"categories":["blogfy-basic"],"patternName":"blogfy/archive-breadcrumb","name":"Archive Breadcrumb"},"style":{"spacing":{"padding":{"left":"15px","right":"15px","top":"20px","bottom":"20px"}},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-white-primary"}}}},"textColor":"blogfy-white-primary","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-blogfy-white-primary-color has-text-color has-link-color" style="padding-top:20px;padding-right:15px;padding-bottom:20px;padding-left:15px"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}}},"textColor":"blogfy-text"} -->
<div class="wp-block-column is-vertically-aligned-center has-blogfy-text-color has-text-color has-link-color"><!-- wp:query-title {"type":"archive","style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}},"typography":{"fontSize":"28px","fontStyle":"normal","fontWeight":"500","lineHeight":"1.35","letterSpacing":"-0.05em"}},"textColor":"blogfy-text","fontFamily":"Geist"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:buttons {"style":{"spacing":{"blockGap":{"top":"0px","left":"0"},"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"flex"}} -->
<div class="wp-block-buttons" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:button {"textColor":"blogfy-text","style":{"border":{"radius":"0px"},"spacing":{"padding":{"left":"0px","right":"0px","top":"0rem","bottom":"0rem"}},"color":{"background":"#ffffff00"},"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}},"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":"16px","letterSpacing":"-0.05em","lineHeight":"1"}},"fontFamily":"Geist"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-blogfy-text-color has-text-color has-background has-link-color has-geist-font-family has-custom-font-size wp-element-button" style="border-radius:0px;background-color:#ffffff00;padding-top:0rem;padding-right:0px;padding-bottom:0rem;padding-left:0px;font-size:16px;font-style:normal;font-weight:400;letter-spacing:-0.05em;line-height:1">Home <kbd><sub><sup><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blogfy-secondary-color">&gt;</mark><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blogfy-white-primary-color">&gt;</mark></sup></sub></kbd></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:query-title {"type":"archive","level":2,"style":{"elements":{"link":{"color":{"text":"var:preset|color|blogfy-text"}}},"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400","lineHeight":"1.3","letterSpacing":"-0.05em"}},"textColor":"blogfy-text","fontFamily":"Geist"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->',
);
