<?php

/**
 * List Layout With Sidebar.
 */
return array(
	'title'      => __( 'List Layout With Sidebar', 'bloggify' ),
	'categories' => array( 'bloggify-basic' ),
	'content'    => '<!-- wp:group {"metadata":{"categories":["bloggify-basic"],"patternName":"bloggify/list-layout-with-sidebar","name":"List Layout With Sidebar"},"style":{"spacing":{"padding":{"top":"14px","bottom":"60px","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"backgroundColor":"bloggify-dark-primary","textColor":"bloggify-text","layout":{"type":"constrained"}} -->
		<div class="wp-block-group has-bloggify-text-color has-bloggify-dark-primary-background-color has-text-color has-background has-link-color" style="padding-top:14px;padding-right:var(--wp--preset--spacing--40);padding-bottom:60px;padding-left:var(--wp--preset--spacing--40)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"30px","left":"30px"}},"elements":{"link":{"color":{"text":"var:preset|color|bloggify-text"}}}},"textColor":"bloggify-text"} -->
		<div class="wp-block-columns has-bloggify-text-color has-text-color has-link-color"><!-- wp:column {"width":"70%"} -->
		<div class="wp-block-column" style="flex-basis:70%"><!-- wp:group {"metadata":{"categories":["bloggify-basic"],"patternName":"bloggify/list-layout","name":"List Layout"},"style":{"border":{"top":{"width":"0px","style":"none"},"right":[],"bottom":[],"left":[]}},"layout":{"type":"constrained","contentSize":"","wideSize":""}} -->
		<div class="wp-block-group" style="border-top-style:none;border-top-width:0px"><!-- wp:query {"queryId":33,"query":{"perPage":10,"pages":"","offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"bloggify-list-post"} -->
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
		<!-- /wp:group --></div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"30%"} -->
		<div class="wp-block-column" style="flex-basis:30%"><!-- wp:pattern {"slug":"bloggify/sidebar"} /-->
		<!-- /wp:column --></div>
		<!-- /wp:columns --></div>
		<!-- /wp:group -->',
);