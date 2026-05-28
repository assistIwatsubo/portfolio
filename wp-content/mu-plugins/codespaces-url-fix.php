<?php
/**
 * Plugin Name: Codespaces URL Fix
 * Description: Rewrites HTTP_HOST to the forwarded host for GitHub Codespaces proxy.
 */

if ( ! empty( $_SERVER['HTTP_X_FORWARDED_HOST'] ) ) {
	$_SERVER['HTTP_HOST'] = $_SERVER['HTTP_X_FORWARDED_HOST'];
}
