<?php
/**
 * Title: front-page
 * Slug: my-portfolio/front-page
 * Inserter: no
 */
?>
<!-- wp:template-part {"slug":"header","tagName":"header","area":"header","className":"is-position-fixed","style":{"css":"position:fixed; top:0; right:0;\n"}} /-->

<!-- wp:columns {"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":{"top":"0","left":"0"},"padding":{"right":"0","left":"0"}},"css":"justify-content: center;"}} -->
<div class="wp-block-columns has-custom-css" style="margin-top:0;margin-bottom:0;padding-right:0;padding-left:0"><!-- wp:column {"verticalAlignment":"stretch","width":"25%","className":"has-sticky-sidebar","style":{"spacing":{"padding":{"right":"0","left":"3rem","top":"0"},"blockGap":"0"},"color":{"background":"#ffffff1a"},"css":"position:relative;"},"layout":{"type":"default"}} -->
<div class="wp-block-column is-vertically-aligned-stretch has-sticky-sidebar has-custom-css has-background" style="background-color:#ffffff1a;padding-top:0;padding-right:0;padding-left:3rem;flex-basis:25%"><!-- wp:template-part {"slug":"sidebar","area":"uncategorized","className":"is-sticky","style":{"css":"position: sticky;\ntop: 0;\nmax-height: 100vh;"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"tagName":"section","metadata":{"categories":["featured"],"patternName":"my-portfolio/section","name":"Section"},"className":"section","style":{"spacing":{"padding":{"top":"5rem","bottom":"0rem"}}}} -->
<section class="wp-block-group section" style="padding-top:5rem;padding-bottom:0rem"><!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|white","width":"2px"},"right":{"width":"0px","style":"none"},"bottom":{"width":"0px","style":"none"},"left":{"width":"0px","style":"none"}},"spacing":{"padding":{"right":"2rem","left":"2rem","top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"blockGap":"2rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--white);border-top-width:2px;border-right-style:none;border-right-width:0px;border-bottom-style:none;border-bottom-width:0px;border-left-style:none;border-left-width:0px;padding-top:var(--wp--preset--spacing--40);padding-right:2rem;padding-bottom:var(--wp--preset--spacing--40);padding-left:2rem"><!-- wp:group {"className":"section-header"} -->
<div class="wp-block-group section-header"><!-- wp:heading {"className":"section-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontSize":"xxl"} -->
<h2 class="wp-block-heading section-title has-white-color has-text-color has-link-color has-xxl-font-size">ABOUT ME</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<p class="has-white-color has-text-color has-link-color">私について</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"section-body","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"2rem","right":"2rem"},"margin":{"top":"2rem"}}}} -->
<div class="wp-block-group section-body" style="margin-top:2rem;padding-top:var(--wp--preset--spacing--40);padding-right:2rem;padding-bottom:var(--wp--preset--spacing--40);padding-left:2rem"><!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":false,"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":{"left":"var:preset|spacing|40"}}},"backgroundColor":"white"} -->
<div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"289px","height":"auto","aspectRatio":"1","scale":"cover","sizeSlug":"thumbnail","linkDestination":"none","className":"is-style-default","style":{"border":{"radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"}}}} -->
<figure class="wp-block-image size-thumbnail is-resized has-custom-border is-style-default"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/image2-150x150.png" alt="Xのアイコン用に書き下ろした自画像です。マンガ調に描きました。" class="" style="border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;aspect-ratio:1;object-fit:cover;width:289px;height:auto"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"60%","style":{"spacing":{"blockGap":"3rem","padding":{"top":"2rem","bottom":"2rem"}}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-top:2rem;padding-bottom:2rem;flex-basis:60%"><!-- wp:paragraph {"placeholder":"コンテンツ…","fontSize":"xxl"} -->
<p class="has-xxl-font-size">岩坪　友佳</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"md"} -->
<p class="has-md-font-size">フロントエンドエンジニア／２級ウェブデザイン技能士／子ども二人／特技はキャラクターイラストを描くこと</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","metadata":{"categories":["featured"],"patternName":"my-portfolio/section","name":"Section"},"className":"section","style":{"spacing":{"padding":{"top":"5rem","bottom":"0rem"}}}} -->
<section class="wp-block-group section" style="padding-top:5rem;padding-bottom:0rem"><!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|white","width":"2px"},"right":{"width":"0px","style":"none"},"bottom":{"width":"0px","style":"none"},"left":{"width":"0px","style":"none"}},"spacing":{"padding":{"right":"2rem","left":"2rem","top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"blockGap":"2rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--white);border-top-width:2px;border-right-style:none;border-right-width:0px;border-bottom-style:none;border-bottom-width:0px;border-left-style:none;border-left-width:0px;padding-top:var(--wp--preset--spacing--40);padding-right:2rem;padding-bottom:var(--wp--preset--spacing--40);padding-left:2rem"><!-- wp:group {"className":"section-header"} -->
<div class="wp-block-group section-header"><!-- wp:heading {"className":"section-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontSize":"xxl"} -->
<h2 class="wp-block-heading section-title has-white-color has-text-color has-link-color has-xxl-font-size">WORKS</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<p class="has-white-color has-text-color has-link-color">イラスト</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:columns {"metadata":{"patternName":"my-portfolio/front-page-section","name":"h3見出し"}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"100%","style":{"spacing":{"padding":{"right":"2rem","left":"2rem"},"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column" style="padding-right:2rem;padding-left:2rem;flex-basis:100%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontSize":"xl"} -->
<p class="has-white-color has-text-color has-link-color has-xl-font-size">-</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontSize":"xl"} -->
<h3 class="wp-block-heading has-white-color has-text-color has-link-color has-xl-font-size">Charactor</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontSize":"md"} -->
<p class="has-white-color has-text-color has-link-color has-md-font-size">キャラクターイラストの制作事例</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":1,"query":{"perPage":3,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"metadata":{"categories":["posts"],"patternName":"my-portfolio/works-grid","name":"作品グリッド"},"className":"works-grid"} -->
<div class="wp-block-query works-grid"><!-- wp:post-template {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","style":{"border":{"width":"8px","color":"#ffffff","style":"solid"},"background":{"color":"#cccccc"}}} /-->

<!-- wp:shortcode -->
[login_only][if_no_thumbnail]⚠ アイキャッチ画像が未設定です[/if_no_thumbnail][/login_only]
<!-- /wp:shortcode -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons {"metadata":{"categories":["buttons"],"patternName":"core/block/109","name":"共通ボタン"},"style":{"spacing":{"padding":{"top":"2rem","bottom":"2rem","left":"2rem","right":"2rem"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons" style="padding-top:2rem;padding-right:2rem;padding-bottom:2rem;padding-left:2rem"><!-- wp:button {"textColor":"white","className":"is-style-outline","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"top":"0.25rem","bottom":"0.25rem"}}},"fontSize":"md"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-white-color has-text-color has-link-color has-md-font-size has-custom-font-size wp-element-button" style="padding-top:0.25rem;padding-bottom:0.25rem">一覧へ</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:columns {"metadata":{"patternName":"my-portfolio/front-page-section","name":"h3見出し"}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"100%","style":{"spacing":{"padding":{"right":"2rem","left":"2rem"},"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column" style="padding-right:2rem;padding-left:2rem;flex-basis:100%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontSize":"xl"} -->
<p class="has-white-color has-text-color has-link-color has-xl-font-size">-</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontSize":"xl"} -->
<h3 class="wp-block-heading has-white-color has-text-color has-link-color has-xl-font-size">Charactor</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontSize":"md"} -->
<p class="has-white-color has-text-color has-link-color has-md-font-size">キャラクターイラストの制作事例</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":1,"query":{"perPage":3,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"metadata":{"categories":["posts"],"patternName":"my-portfolio/works-grid","name":"作品グリッド"},"className":"works-grid"} -->
<div class="wp-block-query works-grid"><!-- wp:post-template {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","style":{"border":{"width":"8px","color":"#ffffff","style":"solid"},"background":{"color":"#cccccc"}}} /-->

<!-- wp:shortcode -->
[login_only][if_no_thumbnail]⚠ アイキャッチ画像が未設定です[/if_no_thumbnail][/login_only]
<!-- /wp:shortcode -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons {"metadata":{"categories":["buttons"],"patternName":"core/block/109","name":"共通ボタン"},"style":{"spacing":{"padding":{"top":"2rem","bottom":"2rem","left":"2rem","right":"2rem"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons" style="padding-top:2rem;padding-right:2rem;padding-bottom:2rem;padding-left:2rem"><!-- wp:button {"textColor":"white","className":"is-style-outline","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"top":"0.25rem","bottom":"0.25rem"}}},"fontSize":"md"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-white-color has-text-color has-link-color has-md-font-size has-custom-font-size wp-element-button" style="padding-top:0.25rem;padding-bottom:0.25rem">一覧へ</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->