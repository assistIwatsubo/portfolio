<?php
/**
 * Title: 作品グリッド
 * Slug: my-portfolio/works-grid
 * Categories: query
 * Block Types: core/query
 * Description: アイキャッチ画像を正方形で3列に並べる作品一覧グリッド
 */
?>
<!-- wp:query {"queryId":1,"query":{"perPage":3,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"works-grid"} -->
<div class="wp-block-query works-grid"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3},"style":{"spacing":{"blockGap":"1rem"}}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","scale":"cover","style":{"border":{"width":"8px","color":"#ffffff","style":"solid"},"background":{"color":"#cccccc"}}} /-->
<!-- wp:shortcode -->[login_only][if_no_thumbnail]⚠ アイキャッチ画像が未設定です[/if_no_thumbnail][/login_only]<!-- /wp:shortcode -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
