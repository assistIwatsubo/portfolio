<?php
/**
 * Title: Section
 * Slug: my-portfolio/section
 * Categories: featured
 * Description: h2 見出しとコンテンツ本文を含むセクションブロック
 */
?>
<!-- wp:group {"tagName":"section","className":"section"} -->
<section class="wp-block-group section">

	<!-- wp:group {"className":"section-header"} -->
	<div class="wp-block-group section-header">
		<!-- wp:heading {"level":2,"className":"section-title"} -->
		<h2 class="wp-block-heading section-title">セクションタイトル</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"section-subtitle"} -->
		<p class="section-subtitle">サブタイトル</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"section-body"} -->
	<div class="wp-block-group section-body">
		<!-- wp:paragraph -->
		<p>コンテンツをここに追加してください。</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

</section>
<!-- /wp:group -->
