<?php

/**
 * Archive Template.
 */
return array(
	'title'      => __( 'Archive Template', 'bloggify' ),
	'categories' => array( 'bloggify-basic' ),
	'content'    => '<!-- wp:group {"tagName":"main","metadata":{"categories":["bloggify-basic"],"patternName":"bloggify/archive-template","name":"Archive Template"},"style":{"border":{"top":{"color":"var:preset|color|background-alt","width":"0px","style":"none"},"right":{"style":"none","width":"0px"},"bottom":{"color":"var:preset|color|background-alt","width":"0px","style":"none"},"left":{"style":"none","width":"0px"}}},"backgroundColor":"bloggify-dark-primary","layout":{"type":"constrained","contentSize":"100%"}} -->
<main class="wp-block-group has-bloggify-dark-primary-background-color has-background" style="border-top-color:var(--wp--preset--color--background-alt);border-top-style:none;border-top-width:0px;border-right-style:none;border-right-width:0px;border-bottom-color:var(--wp--preset--color--background-alt);border-bottom-style:none;border-bottom-width:0px;border-left-style:none;border-left-width:0px"><!-- wp:group {"style":{"spacing":{"padding":{"left":"var:preset|spacing|40","right":"var:preset|spacing|40","top":"70px","bottom":"70px"}}},"layout":{"type":"constrained","contentSize":""}} -->
<div class="wp-block-group" style="padding-top:70px;padding-right:var(--wp--preset--spacing--40);padding-bottom:70px;padding-left:var(--wp--preset--spacing--40)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"30px","left":"30px"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"textColor":"bloggify-text"} -->
<div class="wp-block-columns has-bloggify-text-color has-text-color has-link-color"><!-- wp:column {"width":"70%","style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"textColor":"bloggify-text"} -->
<div class="wp-block-column has-bloggify-text-color has-text-color has-link-color" style="flex-basis:70%"><!-- wp:query {"queryId":33,"query":{"perPage":10,"pages":"","offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"bloggify-list-post"} -->
<div class="wp-block-query bloggify-list-post"><!-- wp:post-template {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"grid","columnCount":2}} -->
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"30px"},"margin":{"top":"0","bottom":"0"},"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}},"border":{"bottom":{"width":"0px","style":"none"},"radius":"0px","top":[],"right":[],"left":[]}}} -->
<div class="wp-block-columns are-vertically-aligned-center" style="border-radius:0px;border-bottom-style:none;border-bottom-width:0px;margin-top:0;margin-bottom:0;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:column {"verticalAlignment":"center","width":"100%","style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;flex-basis:100%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","style":{"border":{"radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"}}}} /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"14px","right":"14px"},"margin":{"top":"24px","bottom":"0px"},"blockGap":"16px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="margin-top:24px;margin-bottom:0px;padding-top:0px;padding-right:14px;padding-bottom:0px;padding-left:14px"><!-- wp:group {"className":"bloggify-category","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"blockGap":"10px"}},"layout":{"type":"constrained","contentSize":"","justifyContent":"left"}} -->
<div class="wp-block-group bloggify-category" style="margin-top:0px;margin-bottom:0px"><!-- wp:post-terms {"term":"category","style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-dark-primary"}}},"spacing":{"margin":{"bottom":"0px"}},"typography":{"textDecoration":"none","textAlign":"left","fontSize":"14px","fontStyle":"normal","fontWeight":"600"}},"textColor":"bloggify-text","fontFamily":"Inter"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"padding":{"right":"0px","left":"0px","top":"0px","bottom":"0px"},"blockGap":{"top":"16px","left":"16px"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:post-title {"isLink":true,"className":"bloggify-posts-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|heading-color"},":hover":{"color":{"text":"var:preset|color|primary"}}}},"typography":{"fontSize":"24px","letterSpacing":"-0.05em","fontStyle":"normal","fontWeight":"500"},"spacing":{"margin":{"top":"0px","left":"0px","right":"0px"}}},"textColor":"bloggify-text","fontFamily":"Geist"} /-->

<!-- wp:post-excerpt {"excerptLength":20,"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-secondary"}}},"typography":{"lineHeight":"1.6","fontStyle":"normal","fontWeight":"400","letterSpacing":"-0.04em"},"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"textColor":"bloggify-secondary","fontSize":"tiny","fontFamily":"Inter"} /-->

<!-- wp:group {"metadata":{"name":"Meta"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}},"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"400","lineHeight":"1.6","letterSpacing":"-0.04em"},"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"margin":{"top":"0px","bottom":"0px"},"blockGap":{"top":"10px","left":"10px"}}},"textColor":"bloggify-text","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group has-bloggify-text-color has-text-color has-link-color" style="margin-top:0px;margin-bottom:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px;font-size:14px;font-style:normal;font-weight:400;letter-spacing:-0.04em;line-height:1.6"><!-- wp:post-author {"textAlign":"left","avatarSize":24,"showBio":false,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"},":hover":{"color":{"text":"var:preset|color|bloggify-text"}}}},"spacing":{"margin":{"right":"0px","left":"0px"}},"typography":{"textDecoration":"none","fontSize":"14px","fontStyle":"normal","fontWeight":"500","letterSpacing":"-0.04em","lineHeight":"1.6"}},"textColor":"bloggify-text","fontFamily":"Inter"} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"},":hover":{"color":{"text":"var:preset|color|bloggify-text"}}}},"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"500","lineHeight":"1.6","letterSpacing":"-0.04em"}},"textColor":"bloggify-text","fontFamily":"Inter"} /--></div>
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
<!-- /wp:column -->

<!-- wp:column {"width":"30%"} -->
<div class="wp-block-column" style="flex-basis:30%"><!-- wp:group {"metadata":{"categories":["bloggify-basic"],"patternName":"bloggify/sidebar","name":"Sidebar"},"className":"bloggify-sidebar bloggify-sticky-sidebar","style":{"spacing":{"padding":{"left":"0px","right":"0px"}}},"backgroundColor":"bloggify-dark-primary","layout":{"type":"constrained","contentSize":"1180px"}} -->
<div class="wp-block-group bloggify-sidebar bloggify-sticky-sidebar has-bloggify-dark-primary-background-color has-background" style="padding-right:0px;padding-left:0px"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"Author"},"className":"is-style-default","style":{"spacing":{"padding":{"top":"28px","bottom":"28px","left":"28px","right":"28px"}},"border":{"radius":{"topLeft":"16px","topRight":"16px","bottomLeft":"16px","bottomRight":"16px"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"backgroundColor":"bloggify-background","textColor":"bloggify-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-default has-bloggify-text-color has-bloggify-background-background-color has-text-color has-background has-link-color" style="border-top-left-radius:16px;border-top-right-radius:16px;border-bottom-left-radius:16px;border-bottom-right-radius:16px;padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px"><!-- wp:group {"className":"is-style-default","style":{"spacing":{"blockGap":{"top":"20px","left":"20px"},"margin":{"top":"0px"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-default" style="margin-top:0px"><!-- wp:image {"width":"135px","height":"135px","scale":"cover","sizeSlug":"full","align":"center","className":"is-style-default","style":{"border":{"radius":"50%","width":"0px","style":"none"},"layout":{"selfStretch":"fit","flexSize":null}}} -->
<figure class="wp-block-image aligncenter size-full is-resized has-custom-border is-style-default"><img src="http://fse-themes.local/wp-content/themes/bloggify/assets/images/authorblog.png" alt="" style="border-style:none;border-width:0px;border-radius:50%;object-fit:cover;width:135px;height:135px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":4,"style":{"typography":{"textAlign":"center","fontSize":"24px","fontStyle":"normal","fontWeight":"600","lineHeight":"1.6","letterSpacing":"-0.05em"},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"textColor":"bloggify-text","fontFamily":"Geist"} -->
<h4 class="wp-block-heading has-text-align-center has-bloggify-text-color has-text-color has-link-color has-geist-font-family" style="font-size:24px;font-style:normal;font-weight:600;letter-spacing:-0.05em;line-height:1.6">Jean Moreau</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"has-inter-font-family","style":{"typography":{"lineHeight":"1.6","textAlign":"left","fontStyle":"normal","fontWeight":"400","letterSpacing":"-0.04em"},"spacing":{"margin":{"top":"0rem","bottom":"0rem"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"textColor":"bloggify-text","fontSize":"tiny"} -->
<p class="has-text-align-left has-inter-font-family has-bloggify-text-color has-text-color has-link-color has-tiny-font-size" style="margin-top:0rem;margin-bottom:0rem;font-style:normal;font-weight:400;letter-spacing:-0.04em;line-height:1.6">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"bloggify-text","iconColorValue":"#000000","size":"has-normal-icon-size","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"top":"12px","left":"12px"},"margin":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only" style="margin-top:0px;margin-right:0px;margin-bottom:0px;margin-left:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"instagram"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"latest posts"},"className":"is-style-default","style":{"spacing":{"margin":{"top":"30px"},"padding":{"left":"28px","right":"28px","top":"28px","bottom":"28px"},"blockGap":"24px"},"border":{"radius":{"topLeft":"16px","topRight":"16px","bottomLeft":"16px","bottomRight":"16px"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"backgroundColor":"bloggify-background","textColor":"bloggify-text","layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group is-style-default has-bloggify-text-color has-bloggify-background-background-color has-text-color has-background has-link-color" style="border-top-left-radius:16px;border-top-right-radius:16px;border-bottom-left-radius:16px;border-bottom-right-radius:16px;margin-top:30px;padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px"><!-- wp:group {"className":"bloggify-section-heading","style":{"spacing":{"margin":{"bottom":"0px"}},"border":{"width":"0px","style":"none"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
<div class="wp-block-group bloggify-section-heading" style="border-style:none;border-width:0px;margin-bottom:0px"><!-- wp:heading {"level":3,"style":{"typography":{"textTransform":"capitalize","fontSize":"22px","textAlign":"center","fontStyle":"normal","fontWeight":"500","lineHeight":"1.65","letterSpacing":"-0.05em"},"spacing":{"margin":{"bottom":"0px"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"textColor":"bloggify-text","fontFamily":"Geist"} -->
<h3 class="wp-block-heading has-text-align-center has-bloggify-text-color has-text-color has-link-color has-geist-font-family" style="margin-bottom:0px;font-size:22px;font-style:normal;font-weight:500;letter-spacing:-0.05em;line-height:1.65;text-transform:capitalize">Featured posts</h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":33,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"15px"},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"textColor":"bloggify-text"} -->
<!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"16px"},"padding":{"bottom":"0rem"},"margin":{"top":"0","bottom":"0"}},"border":{"bottom":{"width":"0px","style":"none"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"textColor":"bloggify-text"} -->
<div class="wp-block-columns is-not-stacked-on-mobile has-bloggify-text-color has-text-color has-link-color" style="border-bottom-style:none;border-bottom-width:0px;margin-top:0;margin-bottom:0;padding-bottom:0rem"><!-- wp:column {"verticalAlignment":"center","width":"70px"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:70px"><!-- wp:post-featured-image {"isLink":true,"width":"70px","height":"70px","style":{"border":{"radius":"5px"}}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"65%","style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}},"spacing":{"blockGap":"8px"}},"textColor":"bloggify-text","layout":{"type":"default"}} -->
<div class="wp-block-column is-vertically-aligned-center has-bloggify-text-color has-text-color has-link-color" style="flex-basis:65%"><!-- wp:post-title {"isLink":true,"className":"bloggify-posts-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|heading-color"},":hover":{"color":{"text":"var:preset|color|primary"}}}},"typography":{"fontSize":"16px","letterSpacing":"-0.05em","lineHeight":"1.35","fontStyle":"normal","fontWeight":"500"}},"textColor":"bloggify-text","fontFamily":"Geist"} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"},":hover":{"color":{"text":"var:preset|color|bloggify-text"}}}},"typography":{"fontSize":"13px","fontStyle":"normal","fontWeight":"500","lineHeight":"1.6","letterSpacing":"-0.04em"}},"textColor":"bloggify-text","fontFamily":"Inter"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"tags"},"className":"is-style-default","style":{"spacing":{"margin":{"top":"30px"},"padding":{"left":"28px","right":"28px","top":"28px","bottom":"28px"},"blockGap":"24px"},"border":{"radius":{"topLeft":"16px","topRight":"16px","bottomLeft":"16px","bottomRight":"16px"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"backgroundColor":"bloggify-background","textColor":"bloggify-text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-default has-bloggify-text-color has-bloggify-background-background-color has-text-color has-background has-link-color" style="border-top-left-radius:16px;border-top-right-radius:16px;border-bottom-left-radius:16px;border-bottom-right-radius:16px;margin-top:30px;padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px"><!-- wp:group {"className":"bloggify-section-heading","style":{"spacing":{"margin":{"bottom":"0px"}},"border":{"width":"0px","style":"none"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group bloggify-section-heading" style="border-style:none;border-width:0px;margin-bottom:0px"><!-- wp:heading {"level":3,"style":{"typography":{"textTransform":"capitalize","fontSize":"22px","textAlign":"center","fontStyle":"normal","fontWeight":"500","lineHeight":"1.65","letterSpacing":"-0.05em"},"spacing":{"margin":{"bottom":"0px"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"textColor":"bloggify-text","fontFamily":"Geist"} -->
<h3 class="wp-block-heading has-text-align-center has-bloggify-text-color has-text-color has-link-color has-geist-font-family" style="margin-bottom:0px;font-size:22px;font-style:normal;font-weight:500;letter-spacing:-0.05em;line-height:1.65;text-transform:capitalize">Tags</h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:terms-query {"termQuery":{"perPage":10,"taxonomy":"post_tag","order":"asc","orderBy":"name","include":[],"hideEmpty":false,"showNested":false,"inherit":false},"className":"bloggify-tags","layout":{"type":"default"},"style":{"spacing":{"margin":{"right":"0px","left":"0px","top":"0px","bottom":"0px"},"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"blockGap":"0px"}}} -->
<div class="wp-block-terms-query bloggify-tags" style="margin-top:0px;margin-right:0px;margin-bottom:0px;margin-left:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:term-template {"style":{"spacing":{"blockGap":"0px","padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"margin":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}},"typography":{"fontSize":"14px"}},"textColor":"bloggify-text","fontFamily":"Inter"} -->
<!-- wp:term-name {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}}}} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Category"},"className":"is-style-default","style":{"spacing":{"margin":{"top":"30px"},"padding":{"left":"28px","right":"28px","top":"28px","bottom":"28px"},"blockGap":"24px"},"border":{"radius":{"topLeft":"16px","topRight":"16px","bottomLeft":"16px","bottomRight":"16px"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"backgroundColor":"bloggify-background","textColor":"bloggify-text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-default has-bloggify-text-color has-bloggify-background-background-color has-text-color has-background has-link-color" style="border-top-left-radius:16px;border-top-right-radius:16px;border-bottom-left-radius:16px;border-bottom-right-radius:16px;margin-top:30px;padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px"><!-- wp:group {"className":"bloggify-section-heading","style":{"spacing":{"margin":{"bottom":"0px"}},"border":{"width":"0px","style":"none"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group bloggify-section-heading" style="border-style:none;border-width:0px;margin-bottom:0px"><!-- wp:heading {"level":3,"style":{"typography":{"textTransform":"capitalize","fontSize":"22px","textAlign":"center","fontStyle":"normal","fontWeight":"500","lineHeight":"1.65","letterSpacing":"-0.05em"},"spacing":{"margin":{"bottom":"0px"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"textColor":"bloggify-text","fontFamily":"Geist"} -->
<h3 class="wp-block-heading has-text-align-center has-bloggify-text-color has-text-color has-link-color has-geist-font-family" style="margin-bottom:0px;font-size:22px;font-style:normal;font-weight:500;letter-spacing:-0.05em;line-height:1.65;text-transform:capitalize">Categories</h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:terms-query {"termQuery":{"perPage":10,"taxonomy":"category","order":"asc","orderBy":"name","include":[],"hideEmpty":false,"showNested":false,"inherit":false},"layout":{"type":"default"},"style":{"spacing":{"margin":{"right":"0px","left":"0px","top":"0px","bottom":"0px"},"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"},"blockGap":"0px"}}} -->
<div style="margin-top:0px;margin-right:0px;margin-bottom:0px;margin-left:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px" class="wp-block-terms-query"><!-- wp:term-template {"style":{"spacing":{"blockGap":"0px"},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}},"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"500","letterSpacing":"-0.04em"}},"textColor":"bloggify-text","fontFamily":"Inter","layout":{"type":"default","columnCount":3}} -->
<!-- wp:term-name {"style":{"spacing":{"margin":{"top":"0rem"}}}} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></main>
<!-- /wp:group -->',
);