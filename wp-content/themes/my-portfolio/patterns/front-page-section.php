<?php
/**
 * Title: フロントページh3セクション
 * Slug: my-portfolio/front-page-section
 * Categories:
 */
?>
<!-- wp:columns {"metadata":{"patternName":"my-portfolio/h3-heading","name":"h3見出し"}} -->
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
<!-- /wp:columns -->
